@extends('layouts.app')

@section('content')
    @php
        $user = $user ?? auth()->user();
        $profile = $profile ?? null;

        $displayName = $profile->account_name ?? ($user->name ?? 'Marco Galvez');
        $handle = $user->handle ?? '@' . \Illuminate\Support\Str::slug($user->name ?? 'marcogalvez', '');
        $bio = $profile->overview ?? "ゲームと音楽が大好きです！\n一緒に楽しい時間を過ごしましょう！🎮";
        $avatarUrl = !empty($profile?->hero_image)
            ? (\Illuminate\Support\Str::startsWith($profile->hero_image, ['http://', 'https://'])
                ? $profile->hero_image
                : asset('storage/' . $profile->hero_image))
            : 'https://placehold.co/180x180/dbeafe/0369a1?text=VT';

        $postsCount = $postsCount ?? 128;
        $followersCount = $followersCount ?? '2.5K';
        $followingCount = $followingCount ?? 150;

        $youtubeUrl = $profile->youtube_url ?? 'https://www.youtube.com/';
        $xUrl = $profile->x_url ?? 'https://x.com/';
        $instagramUrl = $profile->instagram_url ?? 'https://www.instagram.com/';
        $websiteUrl = $profile->featured_video_url ?? url('/');
    @endphp

    <style>
        .vt-mypage-wrap {
            min-height: calc(100vh - 64px);
            background: #f4f8fc;
            padding: 20px 16px 48px;
            color: #0f172a;
        }

        .vt-mypage-shell {
            max-width: 1220px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 220px 1fr;
            gap: 20px;
            /* 左右のカラムの高さを揃える */
            align-items: stretch;
        }

        /* 左サイドバー（ViewTubarネイビー） */
        .vt-left-nav {
            background: #1e3a5f;
            color: #ffffff;
            border-radius: 18px;
            padding: 18px 12px;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 540px;
        }

        .vt-brand-box {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 4px 10px 18px;
            font-weight: 800;
            font-size: 1.05rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            margin-bottom: 12px;
        }

        .vt-nav-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .vt-nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 12px;
            color: #e2e8f0;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .vt-nav-link:hover,
        .vt-nav-link.is-active {
            background: rgba(56, 189, 248, 0.2);
            color: #ffffff;
        }

        .vt-logout-btn {
            width: 100%;
            border: none;
            background: transparent;
            color: #fca5a5;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 12px;
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            text-align: left;
        }

        .vt-logout-btn:hover {
            background: rgba(248, 113, 113, 0.12);
        }

        /* 退会ボタン*/
        .vt-withdraw-link {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 10px 12px;
            border-radius: 12px;
            color: #fca5a5;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 700;
            margin-top: 4px;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .vt-withdraw-link:hover {
            background: rgba(248, 113, 113, 0.15);
            color: #fecaca;
        }

        /* 右メインエリア */
        .vt-main-panel {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 18px;
            /* 左のnavの高さに合わせて右パネル全体を伸ばす */
            height: 100%;
        }

        .vt-profile-banner {
            /* 下の「投稿・フォロワー・フォロー中」カードを押し下げつつ、水色エリアを縦に広げる */
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .vt-profile-left {
            display: flex;
            align-items: center;
            gap: 22px;
            min-width: 0;
        }

        .vt-avatar-ring {
            width: 112px;
            height: 112px;
            border-radius: 999px;
            padding: 4px;
            background: linear-gradient(135deg, #38bdf8, #2563eb);
            flex-shrink: 0;
        }

        .vt-avatar-img {
            width: 100%;
            height: 100%;
            border-radius: 999px;
            object-fit: cover;
            background: #ffffff;
            display: block;
        }

        .vt-display-name {
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 2px;
            color: #0f172a;
        }

        .vt-handle {
            font-size: 0.88rem;
            color: #475569;
            margin-bottom: 8px;
        }

        .vt-bio-text {
            font-size: 0.9rem;
            line-height: 1.6;
            color: #1e293b;
            margin-bottom: 0;
            white-space: pre-line;
        }

        /* 右側SNSアイコン群（「プロフィールを編集」ボタンは非表示・削除） */
        .vt-sns-row {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .vt-sns-icon-btn {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            text-decoration: none;
            font-size: 1rem;
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.12);
            transition: transform 0.15s ease, opacity 0.15s ease;
        }

        .vt-sns-icon-btn:hover {
            transform: translateY(-2px);
            opacity: 0.92;
        }

        .vt-icon-yt {
            background: #dc2626;
        }

        .vt-icon-x {
            background: #0f172a;
        }

        .vt-icon-ig {
            background: linear-gradient(45deg, #f59e0b, #ec4899, #8b5cf6);
        }

        .vt-icon-ln {
            background: #64748b;
        }

        /* 投稿 / フォロワー / フォロー中 エリア */
        .vt-stats-card {
            background: #ffffff;
            border: 1.5px solid #dbeafe;
            border-radius: 20px;
            padding: 20px 28px;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.04);
        }

        .vt-stats-grid {
            display: flex;
            align-items: center;
            gap: 40px;
            flex-wrap: wrap;
        }

        .vt-stat-num {
            font-size: 1.25rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
        }

        .vt-stat-label {
            font-size: 0.85rem;
            color: #64748b;
            margin-top: 2px;
        }

        @media (max-width: 900px) {
            .vt-mypage-shell {
                grid-template-columns: 1fr;
            }

            .vt-left-nav {
                min-height: auto;
            }

            .vt-profile-banner {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>

    <div class="vt-mypage-wrap">
        <div class="vt-mypage-shell">
            {{-- 左ナビゲーション --}}
            <aside class="vt-left-nav" aria-label="サイドメニュー">
                <div>
                    <div class="vt-brand-box">
                        <x-logo :dark="true" size="sm" />
                    </div>

                    <ul class="vt-nav-list">
                        <li>
                            <a href="{{ route('profile.index') }}"
                                class="vt-nav-link {{ request()->routeIs('profile.*') ? 'is-active' : '' }}">
                                 <i class="bi bi-house-door" aria-hidden="true"></i>
                                <span>ホーム</span>
                            </a>
                        </li>
                    
                        <li>
                            <a href="{{ route('notifications.index') }}"
                                class="vt-nav-link {{ request()->routeIs('notifications.*') ? 'is-active' : '' }}">
                                <i class="bi bi-bell" aria-hidden="true"></i>
                                <span>お知らせ</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('messages.index') }}"
                                class="vt-nav-link {{ request()->routeIs('messages.*') ? 'is-active' : '' }}">
                                <i class="bi bi-chat-dots" aria-hidden="true"></i>
                                <span>チャット</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('creators.show', ['creator' => auth()->id()]) }}"
                                class="vt-nav-link {{ request()->routeIs('creators.show') ? 'is-active' : '' }}">
                                <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                                <span>ウェブサイトを見る</span>
                            </a>
                        </li>                        
                        {{-- モーダル起動用のボタン --}}
                        <li>
                            <a href="{{ route('profile.edit') }}" class="vt-nav-link">
                                <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                <span>プロフィール編集</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    @if (\Illuminate\Support\Facades\Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}" class="mt-4">
                            @csrf
                            <button type="submit" class="vt-logout-btn">
                                <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                                <span>ログアウト</span>
                            </button>
                        </form>
                    @endif

                    <a href="{{ route('profile.withdraw') }}" class="vt-withdraw-link">
                        <i class="bi bi-person-x" aria-hidden="turn"></i>
                        <span>退会手続き</span>
                    </a>
                </div>
            </aside>


            {{-- メインコンテンツ（ヘッダーバナー + 投稿・フォロワー・フォロー中まで） --}}
            <main class="vt-main-panel" aria-label="マイページ">
                <section class="vt-profile-banner">
                    <div class="vt-profile-left">
                        <div class="vt-avatar-ring">
                            <img src="{{ $avatarUrl }}" alt="{{ $displayName }}" class="vt-avatar-img">
                        </div>

                        <div class="min-w-0">
                            <div class="d-flex align-items-center gap-2">
                                <h1 class="vt-display-name mb-0">{{ $displayName }}</h1>
                                <i class="bi bi-patch-check-fill text-primary" aria-hidden="true"></i>
                            </div>
                            <div class="vt-handle">{{ $handle }}</div>
                            <p class="vt-bio-text">{{ $bio }}</p>
                        </div>
                    </div>

                    {{-- SNSアイコンのみ（上部の「プロフィールを編集」ボタンは削除） --}}
                    <div class="vt-sns-row">
                        <a href="{{ $youtubeUrl }}" target="_blank" rel="noopener noreferrer"
                            class="vt-sns-icon-btn vt-icon-yt" aria-label="YouTube">
                            <i class="bi bi-youtube" aria-hidden="true"></i>
                        </a>
                        <a href="{{ $xUrl }}" target="_blank" rel="noopener noreferrer"
                            class="vt-sns-icon-btn vt-icon-x" aria-label="X">
                            <i class="bi bi-twitter-x" aria-hidden="true"></i>
                        </a>
                        <a href="{{ $instagramUrl }}" target="_blank" rel="noopener noreferrer"
                            class="vt-sns-icon-btn vt-icon-ig" aria-label="Instagram">
                            <i class="bi bi-instagram" aria-hidden="true"></i>
                        </a>
                        <a href="{{ $websiteUrl }}" target="_blank" rel="noopener noreferrer"
                            class="vt-sns-icon-btn vt-icon-ln" aria-label="リンク">
                            <i class="bi bi-link-45deg" aria-hidden="true"></i>
                        </a>
                    </div>
                </section>

                {{-- フォロワー / フォロー中 --}}
                <div class="d-flex align-items-center gap-4">
                    <a href="{{ route('profile.followers') }}" class="text-decoration-none text-dark">
                        <span class="fw-bold fs-5">{{ $followersCount ?? '2.5K' }}</span>
                        <span class="text-secondary ms-1">フォロワー</span>
                    </a>

                    <a href="{{ route('profile.following') }}" class="text-decoration-none text-dark">
                        <span class="fw-bold fs-5">{{ $followingCount ?? '150' }}</span>
                        <span class="text-secondary ms-1">フォロー中</span>
                    </a>
                </div>
            </main>
        </div>
    </div>
    {{-- モーダル本体を追加 --}}
    {{-- <div class="modal fade" id="chatModal" tabindex="-1" aria-labelledby="chatModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="chatModalLabel">チャット</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="閉じる"></button>
                </div>
                <div class="modal-body"> --}}
                    <!-- ここにチャット画面の内容を入れる -->
                </div>
            </div>
        </div>
    </div>
@endsection
