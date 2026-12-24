<?php

namespace App\Http\Controllers;

use App\Models\CreatorNews;
use App\Models\CreatorProfile;
use App\Models\CreatorSchedule;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function show(User $user)
    {
        $profile = CreatorProfile::where('user_id', $user->id)->first();
        $theme = $profile->design_theme ?? 'sky';

        if (! in_array($theme, ['sky', 'ocean', 'ice'], true)) {
            $theme = 'sky';
        }

        /** @var User|null $authUser */
        $authUser = Auth::user();

        $isMutualFollow = $authUser ? $authUser->isMutualFollow($user) : false;
        $canChat = $authUser ? $authUser->canChatWith($user) : false;

        $news = CreatorNews::where('user_id', $user->id)
        ->orderByDesc('published_on')
        ->orderByDesc('id')
        ->get()
        ->map(fn ($row) => [
            'id' => $row->id,
            'date' => $row->published_on ? $row->published_on->format('Y-m-d') : '',
            'text' => $row->body,
        ])
        ->all();

        $schedules = CreatorSchedule::where('user_id', $user->id)
            ->orderBy('scheduled_on')
            ->orderBy('id')
            ->get();

        $scheduleDate = \Carbon\Carbon::create(
            (int) request('year', now()->year),
            (int) request('month', now()->month),
            1
        );

        $calendarSchedules = $schedules
            ->filter(fn ($row) =>
                $row->scheduled_on->year === $scheduleDate->year
                && $row->scheduled_on->month === $scheduleDate->month
            )
            ->groupBy(fn ($row) => $row->scheduled_on->day)
            ->map(fn ($rows) => $rows->map(fn ($row) => [
                'id' => $row->id,
                'type' => $row->type,
                'title' => $row->label,
                'date' => $row->scheduled_on->format('Y-m-d'),
                'time' => $row->scheduled_time
                    ? substr((string) $row->scheduled_time, 0, 5)
                    : '',
                'description' => $row->description ?? '',
            ])->values()->all())
            ->all();

        // 追加：新着情報（空なら []）
        $creator = (object) [
            'id' => $user->id,
            'account_name' => $profile->account_name ?? $user->name ?? 'クリエイター',
            'category_name' => 'ゲーム',
            'hero_image' => $profile && $profile->hero_image
                ? asset('storage/' . $profile->hero_image)
                : null,
            'profile_image' => $profile && $profile->avatar
                ? asset('storage/' . $profile->avatar)
                : null,
            'overview' => (isset($profile->bio) && trim($profile->bio) !== '')
                ? $profile->bio
                : ($user->introduction ?? ''),
           'news' => $news,
            'schedule_year' => $scheduleDate->year,
            'schedule_month' => $scheduleDate->month,
            'schedule_events' => [],
            'calendar_schedules' => $calendarSchedules,
            'videos' => [],
            'youtube_url' => $profile->youtube_url ?? 'https://www.youtube.com/',
            'x_url' => $profile->x_url ?? 'https://x.com/',
            'instagram_url' => $profile->instagram_url ?? 'https://www.instagram.com/',
        ];

        return view('users.show', [
            'user' => $user,
            'profile' => $profile,
            'theme' => $theme,
            'isMutualFollow' => $isMutualFollow,
            'canChat' => $canChat,
            'creator' => $creator,
        ]);
    }
}
