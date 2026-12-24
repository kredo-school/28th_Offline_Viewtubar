<?php

namespace App\Http\Controllers;

use App\Models\CreatorProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\CreatorNews;
use App\Models\CreatorSchedule;


class CreatorPageController extends Controller
{
    public function show($id)
    {
        $profile = CreatorProfile::where('user_id', $id)->first();
        $theme = $profile->design_theme ?? 'sky';

        if (! in_array($theme, ['sky', 'ocean', 'ice'], true)) {
            $theme = 'sky';
        }

        //フォロー中かどうかを判定
        $isFollowing = false;
        if (Auth::check()) {
            $isFollowing = DB::table('follows')
                ->where('follower_id', Auth::id())
                ->where('following_id', $id)
                ->exists();
        }

        // news and schedule
        $news = CreatorNews::where('user_id', $id)
            ->orderByDesc('published_on')
            ->orderByDesc('id')
            ->get()
            ->map(fn($row) => [
                'id' => $row->id,
                'date' => $row->published_on ? $row->published_on->format('Y-m-d') : '',
                'text' => $row->body,
            ])
            ->all();

        $schedules = CreatorSchedule::where('user_id', $id)
            ->orderBy('scheduled_on')
            ->orderBy('id')
            ->get();

        $scheduleYear = (int) request('year', now()->year);
        $scheduleMonth = (int) request('month', now()->month);

        $scheduleEvents = $schedules->map(fn ($row) => [
            'id' => $row->id,
            'date' => optional($row->scheduled_on)->format('Y-m-d') ?? '',
            'type' => $row->type,
            'title' => $row->label,
            'time' => $row->scheduled_time
                ? substr((string) $row->scheduled_time, 0, 5)
                : '',
            'description' => $row->description ?? '',
        ])->all();

        $calendarSchedules = $schedules
            ->filter(fn ($row) =>
                $row->scheduled_on->year === $scheduleYear
                && $row->scheduled_on->month === $scheduleMonth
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
            
        $creator = (object) [
            'id' => $id,
            'account_name' => $profile->account_name ?? 'ピクセルクラブ',
            'category_name' => 'ゲーム',
            'design_theme' => $theme,
            'catchphrase' => '好きが、つながる。次の企画が、生まれる。',
            // ★ ここに追加（avatar を profile_image として渡す）
            'profile_image' => !empty($profile->avatar)
                ? asset('storage/' . $profile->avatar)
                : null,
            'hero_image' => $profile && $profile->hero_image
                ? asset('storage/' . $profile->hero_image)
                : null,
            'overview' => (isset($profile->bio) && trim($profile->bio) !== '')
                ? $profile->bio
                : '',
            'news' => $news,

            'schedule_year' => $scheduleYear,
            'schedule_month' => $scheduleMonth,
            'schedule_events' => [],
            'calendar_schedules' => $calendarSchedules,
            'schedules' => $scheduleEvents,
            'videos' => [
                [
                    'title' => '【マイクラ】みんなで魔王を倒せ！【日常組】',
                    'url' => $profile->featured_video_url ?? 'https://www.youtube.com/watch?v=O6hT_KCkz60',
                    'thumbnail' => 'https://img.youtube.com/vi/O6hT_KCkz60/hqdefault.jpg',
                ],
                [
                    'title' => 'Mr. John',
                    'url' => $profile->featured_video_url_2 ?? 'https://youtube.com/shorts/KbufNlR_tro',
                ],
                [
                    'title' => '【陶芸?】巨匠(?)による名作まとめ',
                    'url' => $profile->featured_video_url_3 ?? 'https://www.youtube.com/watch?v=9bZkp7q19f0',
                    'thumbnail' => 'https://img.youtube.com/vi/9bZkp7q19f0/hqdefault.jpg',
                ],
            ],
            'youtube_url' => $profile->youtube_url ?? 'https://www.youtube.com/',
            'x_url' => $profile->x_url ?? 'https://x.com/',
            'instagram_url' => $profile->instagram_url ?? 'https://www.instagram.com/',
        ];

        return view('creators.show', [
            'creatorId' => $id,
            'profile' => $profile,
            'creator' => $creator,
            'theme' => $theme,
            'isFollowing' => $isFollowing,
        ]);
    }


    // フォロー登録処理 
    public function follow($id)
    {
        if (Auth::id() !== (int) $id) {
            DB::table('follows')->updateOrInsert([
                'follower_id' => Auth::id(),
                'following_id' => $id,
            ], [
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return back();
    }

    // フォロー解除処理 
    public function unfollow($id)
    {
        DB::table('follows')
            ->where('follower_id', Auth::id())
            ->where('following_id', $id)
            ->delete();

        return back();
    }

    // 新着情報の追加処理
    public function storeNews(Request $request, $creatorId)
    {
        abort_unless((int) Auth::id() === (int) $creatorId, 403);

        $validated = $request->validate([
            'date' => ['nullable', 'date'],
            'text' => ['required', 'string', 'max:500'],
        ]);

        CreatorNews::create([
            'user_id' => (int) $creatorId,
            'published_on' => $validated['date'] ?? now()->format('Y-m-d'),
            'body' => $validated['text'],
        ]);

        return redirect()
            ->route('creators.show', $creatorId)
            ->with('status', '新着情報を追加しました。');
    }

    // スケジュールの追加処理
    public function storeSchedule(Request $request, $creatorId)
    {
        abort_unless((int) Auth::id() === (int) $creatorId, 403);

        $validated = $request->validate([
            'date' => ['required', 'date'],
            'type' => ['required', 'in:game,live,radio,event,annivers,other'],
            'title' => ['required', 'string', 'max:255'],
            'time' => ['nullable', 'date_format:H:i'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        CreatorSchedule::create([
            'user_id' => (int) $creatorId,
            'scheduled_on' => $validated['date'],
            'type' => $validated['type'],
            'label' => $validated['title'],
            'scheduled_time' => $validated['time'] ?? null,
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('creators.show', [
                'creator' => $creatorId,
                'year' => (int) $request->input('year', now()->year),
                'month' => (int) $request->input('month', now()->month),
            ])
            ->with('status', 'スケジュールを追加しました。');
    }

    // スケジュールの更新処理
    public function updateSchedule(Request $request, $creatorId, $scheduleId)
    {
        abort_unless((int) Auth::id() === (int) $creatorId, 403);

        $validated = $request->validate([
            'date' => ['required', 'date'],
            'type' => ['required', 'in:game,live,radio,event,annivers,other'],
            'title' => ['required', 'string', 'max:255'],
            'time' => ['nullable', 'date_format:H:i'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $item = CreatorSchedule::where('user_id', (int) $creatorId)
            ->findOrFail($scheduleId);

        $item->update([
            'scheduled_on' => $validated['date'],
            'type' => $validated['type'],
            'label' => $validated['title'],
            'scheduled_time' => $validated['time'] ?? null,
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('creators.show', [
                'creator' => $creatorId,
                'year' => (int) $request->input('year', now()->year),
                'month' => (int) $request->input('month', now()->month),
            ])
            ->with('status', 'スケジュールを更新しました。');
    }

    // スケジュールの削除処理
    public function destroySchedule(Request $request, $creatorId, $scheduleId)
    {
        abort_unless((int) Auth::id() === (int) $creatorId, 403);

        $item = CreatorSchedule::where('user_id', (int) $creatorId)->findOrFail($scheduleId);
        $item->delete();

        return redirect()
            ->route('creators.show', [
                'creator' => $creatorId,
                'year' => (int) $request->input('year', now()->year),
                'month' => (int) $request->input('month', now()->month),
            ])
            ->with('status', 'スケジュールを削除しました。');
    }

    // 新着情報の更新処理
    public function updateNews(Request $request, $creatorId, $newsId)
    {
        abort_unless((int) Auth::id() === (int) $creatorId, 403);

        $validated = $request->validate([
            'date' => ['nullable', 'date'],
            'text' => ['required', 'string', 'max:500'],
        ]);

        $item = CreatorNews::where('user_id', (int) $creatorId)->findOrFail($newsId);
        $item->update([
            'published_on' => $validated['date'] ?? $item->published_on,
            'body' => $validated['text'],
        ]);

        return redirect()
            ->route('creators.show', $creatorId)
            ->with('status', '新着情報を更新しました。');
    }

    public function destroyNews($creatorId, $newsId)
    {
        abort_unless((int) Auth::id() === (int) $creatorId, 403);

        $item = CreatorNews::where('user_id', (int) $creatorId)->findOrFail($newsId);
        $item->delete();

        return redirect()
            ->route('creators.show', $creatorId)
            ->with('status', '新着情報を削除しました。');
    }

public function visit(Request $request, int $creator)
    {
        $authUser = $request->user();

        if (Schema::hasTable('profile_view_histories') && $authUser && $authUser->id !== $creator) {
            DB::table('profile_view_histories')->updateOrInsert(
                [
                    'user_id' => $authUser->id,
                    'creator_user_id' => $creator,
                ],
                [
                    'viewed_at' => now(),
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }

        $profile = CreatorProfile::where('user_id', $creator)->first();
        $targetUrl = $profile?->website_url ?: url('/creators/' . $creator);

        return redirect()->away($targetUrl);
    }
}