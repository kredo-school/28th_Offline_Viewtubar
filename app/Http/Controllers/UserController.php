<?php

namespace App\Http\Controllers;

use App\Models\CreatorProfile;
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

        // 追加：新着情報（空なら []）
        $creator = (object) [
            'id' => $user->id,
            'account_name' => $profile->account_name ?? $user->name ?? 'クリエイター',
            'category_name' => 'ゲーム',
            'overview' => (isset($profile->bio) && trim($profile->bio) !== '')
                ? $profile->bio
                : ($user->introduction ?? ''),
            'news' => session()->get("creator_news_{$user->id}", []),
            'schedule_year' => 2026,
            'schedule_month' => 12,
            'schedule_events' => [],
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