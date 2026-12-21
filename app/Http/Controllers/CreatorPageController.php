<?php

namespace App\Http\Controllers;

use App\Models\CreatorProfile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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


        $creator = (object) [
            'id' => $id,
            'account_name' => $profile->account_name ?? 'ピクセルクラブ',
            'category_name' => 'ゲーム',
            'design_theme' => $theme,
            'catchphrase' => '好きが、つながる。次の企画が、生まれる。',
            'hero_image' => !empty($profile->hero_image)
                ? asset('storage/' . $profile->hero_image)
                : null,
            'overview' => $profile->bio
                ?? 'ゲーム実況や企画動画を中心に活動するクリエイター／チームの概要欄です。個人ごとの紹介ではなく、チャンネル全体の活動方針や配信スタイル、コラボやお問い合わせの案内をまとめています。',
            'news' => [
                ['date' => '2026.12.10', 'text' => '新作コラボ企画動画を公開しました！'],
                ['date' => '2026.12.03', 'text' => '12月の配信スケジュールを更新しました。'],
                ['date' => '2026.11.25', 'text' => 'オリジナルグッズの予約受付を開始しました。'],
            ],
            'schedule_year' => 2026,
            'schedule_month' => 12,
            'schedule_events' => [
                7  => '配信',
                12 => '動画',
                19 => 'コラボ',
                25 => '特別企画',
            ],
            'videos' => [
                [
                    'title' => '【マイクラ】みんなで魔王を倒せ！【日常組】',
                    'url' => $profile->featured_video_url ?? 'https://www.youtube.com/watch?v=O6hT_KCkz60',
                    'thumbnail' => 'https://img.youtube.com/vi/O6hT_KCkz60/hqdefault.jpg',
                ],
                [
                    'title' => '【マインクラフト】リアクションとってはいけない日常劇場【日常組】',
                    'url' => $profile->featured_video_url_2 ?? 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                    'thumbnail' => 'https://img.youtube.com/vi/dQw4w9WgXcQ/hqdefault.jpg',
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
}
