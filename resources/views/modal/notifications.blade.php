@extends('layouts.app')

@section('content')
    @php
        $user = $user ?? auth()->user();
        $profile = $profile ?? null;

        $displayName = $profile->account_name ?? ($user->name ?? 'test');
        $handle = $user->handle ?? '@' . \Illuminate\Support\Str::slug($user->name ?? 'test', '');
        $bio = $profile->overview ?? "ゲームと音楽が大好きです！\n一緒に楽しい時間を過ごしましょう！🎮";
        $avatarUrl = !empty($profile?->hero_image)
            ? (\Illuminate\Support\Str::startsWith($profile->hero_image, ['http://', 'https://'])
                ? $profile->hero_image
                : asset('storage/' . $profile->hero_image))
            : 'https://placehold.co/180x180/dbeafe/0369a1?text=VT';

        $youtubeUrl = $profile->youtube_url ?? 'https://www.youtube.com/';
        $xUrl = $profile->x_url ?? 'https://x.com/';
        $instagramUrl = $profile->instagram_url ?? 'https://www.instagram.com/';
        $websiteUrl = $profile->featured_video_url ?? url('/');

        $notifications = $notifications ?? [];

        $unreadCount = collect($notifications)->where('unread', true)->count();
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
            align-items: stretch;
        }

        /* 左サイドバー（マイページから引き継ぎ） */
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
        }

        /* 退会リンク用の背景 */
        .vt-withdraw-link:hover {
            background: rgba(248, 113, 113, 0.12);
            color: #fecaca;
        }

        /* 右メインパネル */
        .vt-main-panel {
            display: flex;
            flex-direction: column;
            gap: 18px;
            min-width: 0;
        }

        /* 上部プロフィールバナー（マイページから引き継ぎ） */
        .vt-profile-banner {
            background: #ffffff;
            border: 1px solid #dbeafe;
            border-radius: 18px;
            padding: 18px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        }

        .vt-profile-left {
            display: flex;
            align-items: center;
            gap: 18px;
            min-width: 0;
        }

        .vt-avatar-ring {
            width: 84px;
            height: 84px;
            border-radius: 999px;
            padding: 3px;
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
            font-size: 1.3rem;
            font-weight: 800;
            margin-bottom: 2px;
            color: #0f172a;
        }

        .vt-handle {
            font-size: 0.85rem;
            color: #475569;
            margin-bottom: 6px;
        }

        .vt-bio-text {
            font-size: 0.86rem;
            line-height: 1.5;
            color: #1e293b;
            margin-bottom: 0;
            white-space: pre-line;
        }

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

        /* お知らせカード */
        .vt-notif-card {
            width: 100%;
            background: #ffffff;
            border: 1.5px solid #dbeafe;
            border-radius: 22px;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.05);
            overflow: hidden;
        }

        .vt-notif-header {
            padding: 18px 24px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .vt-unread-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 22px;
            height: 22px;
            padding: 0 7px;
            border-radius: 999px;
            background: #ef4444;
            color: #ffffff;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .vt-mark-read-btn {
            border: none;
            background: transparent;
            color: #2563eb;
            font-size: 0.85rem;
            font-weight: 700;
            cursor: pointer;
        }

        .vt-notif-tabs {
            padding: 14px 24px;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            border-bottom: 1px solid #f1f5f9;
        }

        .vt-tab-btn {
            border: none;
            background: #f1f5f9;
            color: #475569;
            border-radius: 10px;
            padding: 7px 14px;
            font-size: 0.85rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .vt-tab-btn.is-active {
            background: #0d6efd;
            color: #ffffff;
        }

        .vt-notif-list {
            display: flex;
            flex-direction: column;
        }

        .vt-notif-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 16px 24px;
            border-bottom: 1px solid #f1f5f9;
            text-decoration: none;
            color: inherit;
            transition: background-color 0.15s ease;
        }

        .vt-notif-item.is-unread {
            background: #eff6ff;
        }

        .vt-notif-item:hover {
            background: #e0f2fe;
        }

        .vt-notif-left {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .vt-unread-dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: #0d6efd;
            flex-shrink: 0;
        }

        .vt-notif-avatar {
            width: 46px;
            height: 46px;
            border-radius: 999px;
            object-fit: cover;
            flex-shrink: 0;
            background: #e0f2fe;
        }

        .vt-notif-title {
            font-size: 0.92rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 2px;
        }

        .vt-notif-msg {
            font-size: 0.84rem;
            color: #475569;
            margin-bottom: 4px;
        }

        .vt-notif-time {
            font-size: 0.76rem;
            color: #64748b;
        }

        .vt-thumb-box {
            width: 84px;
            height: 52px;
            border-radius: 10px;
            background: #e2e8f0;
            border: 1px dashed #94a3b8;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.72rem;
            color: #64748b;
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
            {{-- 左ナビゲーション（マイページから引き継ぎ） --}}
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
                        <li>
                            <a href="{{ route('profile.edit') }}" class="vt-nav-link">
                                <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                <span>プロフィール編集</span>
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- ログアウト --}}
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
                        <i class="bi bi-person-x" aria-hidden="true"></i>
                        <span>退会手続き</span>
                    </a>
                </div>

            </aside>

            {{-- 右メインパネル：上部プロフィールバナー＋お知らせ画面 --}}
            <main class="vt-main-panel" aria-label="お知らせ">

                {{-- お知らせカード --}}
                <div class="vt-notif-card">
                    {{-- 上部ヘッダー --}}
                    <div class="vt-notif-header">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-bell fs-5" aria-hidden="true"></i>
                            <h2 class="h5 fw-bold mb-0">お知らせ</h2>
                            <span class="vt-unread-pill" id="unreadCountBadge">{{ $unreadCount }}</span>
                        </div>

                        <button type="button" class="vt-mark-read-btn" id="markAllReadBtn">
                            ✓ すべて既読にする
                        </button>
                    </div>

                    {{-- フィルタータブ（フォロー / コメント / Admin） --}}
                    <div class="vt-notif-tabs" role="tablist" aria-label="通知フィルター">
                        <button type="button" class="vt-tab-btn is-active" data-filter="all">
                            <span>すべて</span>
                            <span class="badge rounded-pill bg-white text-primary"
                                id="allTabCount">{{ count($notifications) }}</span>
                        </button>
                        <button type="button" class="vt-tab-btn" data-filter="follow">フォロー</button>
                        <button type="button" class="vt-tab-btn" data-filter="comment">コメント</button>
                        <button type="button" class="vt-tab-btn" data-filter="admin">Admin</button>
                    </div>

                    {{-- 通知一覧（枠組み） --}}
                    <div class="vt-notif-list" id="notificationList">
                        @forelse ($notifications as $item)
                            <a href="{{ $item['url'] ?? '#' }}"
                                class="vt-notif-item {{ !empty($item['unread']) ? 'is-unread' : '' }}"
                                data-type="{{ $item['type'] }}">
                                <div class="vt-notif-left">
                                    <span class="vt-unread-dot"
                                        style="{{ empty($item['unread']) ? 'opacity: 0;' : '' }}"></span>
                                    <img src="{{ $item['avatar'] }}" alt="{{ $item['actor_name'] ?? '通知' }}"
                                        class="vt-notif-avatar">
                                    <div class="min-w-0">
                                        <div class="vt-notif-title">{{ $item['title'] }}</div>
                                        @if (!empty($item['message']))
                                            <div class="vt-notif-msg">{{ $item['message'] }}</div>
                                        @endif
                                        <div class="vt-notif-time">🕒 {{ $item['time_ago'] }}</div>
                                    </div>
                                </div>

                                @if ($item['type'] === 'comment')
                                    <div class="vt-thumb-box">投稿枠</div>
                                @endif
                            </a>
                        @empty
                            <div class="text-center text-secondary py-5">
                                まだ通知はありません。
                            </div>
                        @endforelse
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const tabBtns = document.querySelectorAll('.vt-tab-btn');
            const items = document.querySelectorAll('.vt-notif-item');
            const markAllBtn = document.getElementById('markAllReadBtn');
            const badge = document.getElementById('unreadCountBadge');

            tabBtns.forEach((btn) => {
                btn.addEventListener('click', () => {
                    tabBtns.forEach((b) => b.classList.remove('is-active'));
                    btn.classList.add('is-active');

                    const filter = btn.dataset.filter;
                    items.forEach((item) => {
                        const match = filter === 'all' || item.dataset.type === filter;
                        item.style.display = match ? 'flex' : 'none';
                    });
                });
            });

            if (markAllBtn) {
                markAllBtn.addEventListener('click', () => {
                    items.forEach((item) => {
                        item.classList.remove('is-unread');
                        const dot = item.querySelector('.vt-unread-dot');
                        if (dot) dot.style.opacity = '0';
                    });
                    if (badge) badge.textContent = '0';
                });
            }
        });
    </script>
@endsection
