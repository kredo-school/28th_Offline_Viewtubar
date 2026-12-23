@extends('layouts.app')

@section('content')
    @php
        $user = $user ?? auth()->user();
        $profile = $profile ?? null;

        $displayName = $profile->account_name ?? ($user->name ?? 'Marco Galvez');
        $handle = $user->handle ?? '@' . \Illuminate\Support\Str::slug($user->name ?? 'marcogalvez', '');
        $bio = $profile->bio ?? ''; // ← 「ゲームと音楽…」の固定文言を削除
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

    {{-- サイドバー --}}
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
            grid-template-columns: 220px minmax(0, 1fr);
            gap: 20px;
            align-items: start;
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
            /* 右側の高さに合わせる（必要なら height: 100%; に変更） */
            min-height: 100%;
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
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 12px;
            /* 18px → 12px で全体を上に詰める */
        }

        .vt-profile-banner {
            background: linear-gradient(90deg, #e0f2fe 0%, #f0f9ff 60%, #dbeafe 100%);
            border: 1.5px solid #bfdbfe;
            border-radius: 16px;
            padding: 16px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            flex-wrap: nowrap;
        }

        .vt-profile-left {
            display: flex;
            align-items: center;
            gap: 20px;
            min-width: 0;
        }

        .vt-avatar-ring {
            width: 104px;
            height: 104px;
            border-radius: 50%;
            flex-shrink: 0;
            overflow: hidden;
        }

        .vt-avatar-img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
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

        /* 右側SNSアイコン群 */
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

        /* フォロー状況（2カラム横並び） */
        .vt-follow-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .vt-follow-card {
            background: #ffffff;
            border: 1.5px solid #cbd5e1;
            border-radius: 12px;
            padding: 18px 22px;
            text-decoration: none;
            color: #0f172a;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            min-height: 96px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
        }

        .vt-follow-card:hover {
            border-color: #93c5fd;
            background: #f8fbff;
        }

        .vt-follow-label {
            font-size: 0.85rem;
            font-weight: 700;
            color: #475569;
            margin-bottom: 6px;
        }

        .vt-follow-num {
            font-size: 1.45rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
        }

        .vt-follow-icon-heart {
            color: #ec4899;
            font-size: 1.25rem;
            line-height: 1;
        }

        .vt-follow-icon-users {
            color: #64748b;
            font-size: 1.25rem;
            line-height: 1;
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
            margin-bottom: 6px;
        }

        /* セクション見出し */
        .vt-section {
            margin-top: 0;
        }

        .vt-section-title {
            /* font-size: 1rem;
                                    font-weight: 800;
                                    color: #0f172a;
                                    margin-bottom: 10px; */
            font-size: 1rem;
            /* フォロー状況・閲覧履歴と同じサイズ */
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 8px;
            line-height: 1.4;
        }

        /* 閲覧履歴カード */
        .vt-history-card,
        .vt-visitors-card {
            background: #ffffff;
            border: 1.5px solid #cbd5e1;
            border-radius: 12px;
            padding: 14px 16px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        }

        .vt-mini-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #eff6ff;
            color: #2563eb;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
        }

        .vt-mini-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .vt-site-link {
            display: block;
            text-align: center;
            font-size: 0.85rem;
            font-weight: 600;
            color: #475569;
            text-decoration: none;
            padding-top: 10px;
            margin-top: 12px;
            border-top: 1px solid #e2e8f0;
        }

        .vt-site-link:hover {
            color: #1d4ed8;
        }

        /* 来てくれた人（JS不要のラジオタブ） */
        .vt-tab-radio {
            display: none;
        }

        .vt-visitor-tab-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 10px;
            margin-bottom: 6px;
        }

        .vt-tab-label {
            cursor: pointer;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.88rem;
            font-weight: 700;
            color: #334155;
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
        }

        #vt-tab-login:checked~.vt-visitor-tab-bar label[for="vt-tab-login"],
        #vt-tab-guest:checked~.vt-visitor-tab-bar label[for="vt-tab-guest"] {
            background: #e2e8f0;
            color: #0f172a;
            border-color: #94a3b8;
        }

        .vt-tab-panel {
            display: none;
        }

        #vt-tab-login:checked~.vt-tab-panels .vt-panel-login,
        #vt-tab-guest:checked~.vt-tab-panels .vt-panel-guest {
            display: block;
        }

        .vt-visitor-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 4px;
            border-bottom: 1px solid #f1f5f9;
        }

        .vt-visitor-row:last-child {
            border-bottom: none;
        }

        .vt-visitor-dot {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #dbeafe;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
        }

        .vt-visitor-dot img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        @media (max-width: 900px) {
            .vt-mypage-shell {
                grid-template-columns: 1fr;
            }

            .vt-left-nav {
                min-height: auto;
            }

            .vt-profile-banner {
                flex-wrap: wrap;
                align-items: flex-start;
            }

            .vt-follow-grid {
                grid-template-columns: 1fr;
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
                        <i class="bi bi-person-x" aria-hidden="true"></i>
                        <span>退会手続き</span>
                    </a>
                </div>
            </aside>

            @php
                $profile = $profile ?? ($user->creatorProfile ?? null);
                $avatarPath = $profile->avatar ?? null;

                if ($avatarPath) {
                    $avatarUrl = \Illuminate\Support\Str::startsWith($avatarPath, ['http://', 'https://'])
                        ? $avatarPath
                        : asset('storage/' . ltrim($avatarPath, '/'));
                } else {
                    $avatarUrl = null;
                }

                $displayName = $profile->account_name ?? ($user->name ?? 'VT');
            @endphp

            {{-- メインコンテンツ（ヘッダーバナー + 投稿・フォロワー・フォロー中まで） --}}
            <main class="vt-main-panel" aria-label="マイページ">
                <section class="vt-profile-banner">
                    <div class="vt-profile-left">
                        <div class="vt-avatar-ring">
                            @if ($avatarUrl)
                                <img src="{{ $avatarUrl }}" alt="{{ $displayName }}" class="vt-avatar-img">
                            @else
                                <span class="vt-avatar-fallback">VT</span>
                            @endif
                        </div>

                        <div class="min-w-0">
                            <div class="d-flex align-items-center gap-2">
                                <h1 class="vt-display-name mb-0">{{ $displayName }}</h1>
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

                {{-- 1. フォロー状況 --}}
                <section class="vt-section">
                    <h2 class="vt-section-title">フォロー状況</h2>
                    <div class="vt-follow-grid">
                        <a href="{{ route('profile.following') }}" class="vt-follow-card">
                            <div>
                                <div class="vt-follow-label">フォロー中</div>
                                <div class="vt-follow-num">{{ $followingCountNum }} 人</div>
                            </div>
                            <i class="bi bi-heart-fill vt-follow-icon-heart" aria-hidden="true"></i>
                        </a>

                        <a href="{{ route('profile.followers') }}" class="vt-follow-card">
                            <div>
                                <div class="vt-follow-label">フォロワー数</div>
                                <div class="vt-follow-num">{{ $followersCountNum }} 人</div>
                            </div>
                            <i class="bi bi-people vt-follow-icon-users" aria-hidden="true"></i>
                        </a>
                    </div>
                </section>

                {{-- 2. 最近チェックしたクリエイター（閲覧履歴） --}}
                <section class="vt-section" aria-label="最近チェックしたクリエイター">
                    <h2 class="vt-section-title">最近チェックしたクリエイター（閲覧履歴）</h2>
                    <div class="row g-3 row-cols-1 row-cols-sm-2 row-cols-xl-4">
                        @forelse ($recentCreators ?? [] as $creator)
                            <div class="col">
                                <div class="vt-history-card h-100 d-flex flex-column justify-content-between">
                                    <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                                        <div class="d-flex align-items-center gap-2 min-w-0">
                                            @if (!empty($creator['avatar']))
                                                <img src="{{ $creator['avatar'] }}" alt="{{ $creator['name'] }}"
                                                    class="vt-mini-avatar object-fit-cover rounded-circle" width="40"
                                                    height="40">
                                            @else
                                                <span class="vt-mini-avatar">
                                                    <i class="bi bi-controller" aria-hidden="true"></i>
                                                </span>
                                            @endif
                                            <div class="min-w-0">
                                                <div class="fw-bold text-dark text-truncate">{{ $creator['name'] }}</div>
                                                <span
                                                    class="badge rounded-pill {{ $creator['badge_class'] ?? 'bg-primary-subtle text-primary' }}">
                                                    {{ $creator['badge'] }}
                                                </span>
                                            </div>
                                        </div>
                                        <small class="text-muted text-nowrap flex-shrink-0" style="font-size: 0.78rem;">
                                            {{ $creator['time'] }}
                                        </small>
                                    </div>
                                    <a href="{{ $creator['url'] }}" class="vt-site-link">
                                        専用サイトを見る →
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="vt-history-card text-muted">
                                    まだ閲覧履歴はありません。クリエイターページを見るとここに表示されます。
                                </div>
                            </div>
                        @endforelse
                    </div>
                </section>

                {{-- 来てくれたクリエイター（ログインユーザー履歴枠の上） --}}
                <section class="vt-section mt-4" aria-label="足あと">
                    <h2 class="vt-section-title">足あと</h2>
                    <div class="row g-3 row-cols-1 row-cols-sm-2 row-cols-xl-4">
                        @forelse ($footprintCreators ?? [] as $creator)
                            <div class="col">
                                <div class="vt-history-card h-100 d-flex flex-column justify-content-between">
                                    <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                                        <div class="d-flex align-items-center gap-2 min-w-0">
                                            @if (!empty($creator['avatar']))
                                                <img src="{{ $creator['avatar'] }}" alt="{{ $creator['name'] }}"
                                                    class="vt-mini-avatar object-fit-cover rounded-circle" width="40"
                                                    height="40">
                                            @else
                                                <span class="vt-mini-avatar">
                                                    <i class="bi bi-controller" aria-hidden="true"></i>
                                                </span>
                                            @endif
                                            <div class="min-w-0">
                                                <div class="fw-bold text-dark text-truncate">{{ $creator['name'] }}</div>
                                                <span
                                                    class="badge rounded-pill {{ $creator['badge_class'] ?? 'bg-primary-subtle text-primary' }}">
                                                    {{ $creator['badge'] }}
                                                </span>
                                            </div>
                                        </div>
                                        <small class="text-muted text-nowrap flex-shrink-0" style="font-size: 0.78rem;">
                                            {{ $creator['time'] }}
                                        </small>
                                    </div>
                                    <a href="{{ $creator['url'] }}" class="vt-site-link">
                                        専用サイトを見る →
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="vt-history-card text-muted">
                                    まだ足あとはありません。
                                </div>
                            </div>
                        @endforelse
                    </div>
                </section>
            </main>
        </div>
    </div>
@endsection
