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

        $threads = $threads ?? [];
        $activeThread =
            $activeThread ??
            ($threads[0] ?? [
                'id' => 0,
                'name' => 'チャットが選択されていません',
                'subtitle' => '',
                'avatar' => 'https://placehold.co/96x96/e2e8f0/475569?text=VT',
                'date_label' => '今日',
                'messages' => [],
            ]);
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
            margin-top: 4px;
            transition: background-color 0.15s ease, color 0.15s ease;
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

        /* 上部案内バナー */
        .vt-top-banner {
            background: #ffffff;
            border: 1px solid #dbeafe;
            border-radius: 16px;
            padding: 14px 20px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        }

        .vt-banner-icon {
            width: 42px;
            height: 42px;
            border-radius: 999px;
            background: #e0f2fe;
            color: #0284c7;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            flex-shrink: 0;
        }

        /* メイン2カラム枠 */
        .vt-chat-board {
            background: #ffffff;
            border: 1px solid #dbeafe;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.05);
            display: grid;
            grid-template-columns: 320px 1fr;
            min-height: 540px;
        }

        /* チャット左サイドバー */
        .vt-chat-sidebar {
            border-right: 1px solid #e2e8f0;
            background: #ffffff;
            display: flex;
            flex-direction: column;
        }

        .vt-filter-tabs {
            display: flex;
            gap: 6px;
            padding: 14px 14px 8px;
            flex-wrap: wrap;
        }

        .vt-filter-btn {
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            color: #475569;
            border-radius: 999px;
            padding: 5px 12px;
            font-size: 0.78rem;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
        }

        .vt-filter-btn.active {
            background: #0f172a;
            color: #ffffff;
            border-color: #0f172a;
        }

        .vt-thread-list {
            overflow-y: auto;
            flex: 1;
        }

        .vt-thread-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            text-decoration: none;
            color: inherit;
            border-bottom: 1px solid #f8fafc;
            transition: background-color 0.15s ease;
        }

        .vt-thread-item:hover,
        .vt-thread-item.is-active {
            background: #eff6ff;
        }

        .vt-thread-avatar {
            width: 46px;
            height: 46px;
            border-radius: 999px;
            object-fit: cover;
            flex-shrink: 0;
            background: #e0f2fe;
        }

        .vt-thread-meta {
            flex: 1;
            min-width: 0;
        }

        .vt-thread-name {
            font-size: 0.9rem;
            font-weight: 700;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .vt-thread-preview {
            font-size: 0.78rem;
            color: #64748b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .vt-thread-right {
            text-align: right;
            flex-shrink: 0;
        }

        .vt-thread-time {
            font-size: 0.72rem;
            color: #64748b;
            display: block;
        }

        .vt-unread-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            border-radius: 999px;
            background: #0d6efd;
            color: #ffffff;
            font-size: 0.7rem;
            font-weight: 700;
            margin-top: 4px;
        }

        /* 右トークエリア */
        .vt-chat-main {
            display: flex;
            flex-direction: column;
            background: #f8fbff;
            min-width: 0;
        }

        .vt-chat-header {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .vt-chat-body {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .vt-date-divider {
            align-self: center;
            background: #e2e8f0;
            color: #475569;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 999px;
        }

        .vt-msg-row {
            display: flex;
            align-items: flex-end;
            gap: 8px;
        }

        .vt-msg-row.is-mine {
            justify-content: flex-end;
        }

        .vt-msg-avatar {
            width: 34px;
            height: 34px;
            border-radius: 999px;
            object-fit: cover;
            flex-shrink: 0;
        }

        .vt-msg-sender {
            font-size: 0.75rem;
            color: #64748b;
            margin-bottom: 3px;
        }

        .vt-bubble {
            max-width: 440px;
            padding: 10px 14px;
            border-radius: 16px;
            font-size: 0.88rem;
            line-height: 1.5;
            white-space: pre-line;
        }

        .vt-msg-row:not(.is-mine) .vt-bubble {
            background: #f1f5f9;
            color: #0f172a;
            border-bottom-left-radius: 4px;
        }

        .vt-msg-row.is-mine .vt-bubble {
            background: #0d6efd;
            color: #ffffff;
            border-bottom-right-radius: 4px;
        }

        .vt-msg-time {
            font-size: 0.7rem;
            color: #94a3b8;
            white-space: nowrap;
        }

        /* 下部メッセージ入力バー */
        .vt-chat-footer {
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            padding: 12px 16px;
        }

        .vt-input-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #f1f5f9;
            border-radius: 999px;
            padding: 6px 8px 6px 16px;
        }

        .vt-input-pill input[type="text"] {
            flex: 1;
            border: none;
            background: transparent;
            outline: none;
            font-size: 0.88rem;
        }

        .vt-send-btn {
            width: 38px;
            height: 38px;
            border-radius: 999px;
            border: none;
            background: #0d6efd;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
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

            .vt-chat-board {
                grid-template-columns: 1fr;
            }

            .vt-chat-sidebar {
                border-right: none;
                border-bottom: 1px solid #e2e8f0;
                max-height: 260px;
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
                <div>
                    @if (\Illuminate\Support\Facades\Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}">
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

            {{-- 右メインパネル：上部プロフィールバナー＋チャット画面 --}}
            <main class="vt-main-panel" aria-label="チャット">

                <div class="mb-1">
                    <h2 class="h5 fw-bold mb-0">チャット</h2>
                </div>

                @if (session('error'))
                    <div class="alert alert-warning py-2 px-3 small mb-0">{{ session('error') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger py-2 px-3 small mb-0">{{ $errors->first() }}</div>
                @endif

                <div class="vt-chat-board">
                    {{-- 左カラム：フィルター・チャット一覧 --}}
                    <aside class="vt-chat-sidebar" aria-label="チャット一覧">
                        <div class="vt-filter-tabs">
                            <a href="{{ route('messages.index', ['tab' => 'all']) }}"
                                class="vt-filter-btn {{ ($tab ?? 'all') === 'all' ? 'active' : '' }}">
                                すべて
                            </a>

                            <a href="{{ route('messages.index', ['tab' => 'group']) }}"
                                class="vt-filter-btn {{ ($tab ?? 'all') === 'group' ? 'active' : '' }}">
                                グループ
                            </a>

                            <a href="{{ route('messages.index', ['tab' => 'individual']) }}"
                                class="vt-filter-btn {{ ($tab ?? 'all') === 'individual' ? 'active' : '' }}">
                                個人
                            </a>

                            <a href="{{ route('messages.index', ['tab' => 'admin']) }}"
                                class="vt-filter-btn {{ ($tab ?? 'all') === 'admin' ? 'active' : '' }}">
                                Admin
                            </a>
                        </div>

                        <div class="vt-thread-list">
                            @forelse ($threads as $thread)
                                <a href="{{ route('messages.index', ['tab' => $tab ?? 'all', 'user_id' => $thread['id'] ?? '']) }}"
                                    class="vt-thread-item {{ ($activeThread['id'] ?? null) === ($thread['id'] ?? null) ? 'is-active' : '' }}"
                                    data-type="{{ $thread['type'] ?? '' }}" data-thread-id="{{ $thread['id'] ?? '' }}">
                                    <img src="{{ $thread['avatar'] ?? 'https://placehold.co/96x96/e2e8f0/475569?text=VT' }}"
                                        alt="{{ $thread['name'] ?? '' }}" class="vt-thread-avatar">
                                    {{-- <a href="#"
                                    class="vt-thread-item {{ ($activeThread['id'] ?? null) === ($thread['id'] ?? null) ? 'is-active' : '' }}"
                                    data-type="{{ $thread['type'] ?? '' }}" data-thread-id="{{ $thread['id'] ?? '' }}">
                                    <img src="{{ $thread['avatar'] ?? 'https://placehold.co/96x96/e2e8f0/475569?text=VT' }}"
                                        alt="{{ $thread['name'] ?? '' }}" class="vt-thread-avatar"> --}}
                                    <div class="vt-thread-meta">
                                        <div class="vt-thread-name">{{ $thread['name'] ?? '' }}</div>
                                        <div class="vt-thread-preview">{{ $thread['last_message'] ?? '' }}</div>
                                    </div>
                                    <div class="vt-thread-right">
                                        <span class="vt-thread-time">{{ $thread['time'] ?? '' }}</span>
                                        @if (($thread['unread'] ?? 0) > 0)
                                            <span class="vt-unread-badge">{{ $thread['unread'] }}</span>
                                        @endif
                                    </div>
                                </a>
                            @empty
                                <div class="p-4 text-center text-secondary small">
                                    チャットはまだありません。
                                </div>
                            @endforelse
                        </div>
                    </aside>

                    {{-- 右カラム：選択中のトーク履歴と入力欄 --}}
                    <section class="vt-chat-main" aria-label="トーク画面">
                        <div class="vt-chat-header">
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $activeThread['avatar'] ?? 'https://placehold.co/96x96/e2e8f0/475569?text=VT' }}"
                                    alt="{{ $activeThread['name'] ?? '' }}" class="vt-thread-avatar">
                                <div>
                                    <div class="fw-bold">{{ $activeThread['name'] ?? '' }}</div>
                                    <div class="text-secondary small">{{ $activeThread['subtitle'] ?? '' }}</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2 text-secondary">
                                <i class="bi bi-info-circle" aria-hidden="true"></i>
                                <i class="bi bi-three-dots" aria-hidden="true"></i>
                            </div>
                        </div>

                        <div class="vt-chat-body" id="chatBody">
                            @if (!empty($activeThread['messages']))
                                <div class="vt-date-divider">{{ $activeThread['date_label'] ?? '今日' }}</div>

                                @foreach ($activeThread['messages'] as $msg)
                                    <div class="vt-msg-row {{ !empty($msg['mine']) ? 'is-mine' : '' }}">
                                        @if (empty($msg['mine']))
                                            <img src="{{ $msg['avatar'] ?? ($activeThread['avatar'] ?? '') }}"
                                                alt="{{ $msg['sender'] ?? '' }}" class="vt-msg-avatar">
                                            <div>
                                                <div class="vt-msg-sender">{{ $msg['sender'] ?? '' }}</div>
                                                <div class="d-flex align-items-end gap-2">
                                                    <div class="vt-bubble">{{ $msg['text'] ?? '' }}</div>
                                                    <span class="vt-msg-time">{{ $msg['time'] ?? '' }}</span>
                                                </div>
                                            </div>
                                        @else
                                            <span class="vt-msg-time">{{ $msg['time'] ?? '' }} ✓✓</span>
                                            <div class="vt-bubble">{{ $msg['text'] ?? '' }}</div>
                                        @endif
                                    </div>
                                @endforeach
                            @else
                                <div class="text-center text-secondary small my-auto">
                                    メッセージはありません。
                                </div>
                            @endif
                        </div>

                        <div class="vt-chat-footer">
                            @if ($canChat ?? false)
                                <form method="POST" action="{{ route('messages.store') }}" id="messageForm">
                                    @csrf
                                    <input type="hidden" name="receiver_id" value="{{ $activeThread['id'] ?? '' }}">
                                    <input type="hidden" name="tab" value="{{ $tab ?? 'all' }}">
                                    <div class="vt-input-pill">
                                        <i class="bi bi-paperclip text-secondary" aria-hidden="true"></i>
                                        <input type="text" name="body" id="messageInput" placeholder="メッセージを入力..."
                                            autocomplete="off">
                                        <i class="bi bi-emoji-smile text-secondary" aria-hidden="true"></i>
                                        <button type="submit" class="vt-send-btn" aria-label="送信">
                                            <i class="bi bi-send-fill" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </form>
                            @else
                                <div class="text-center text-secondary small py-2">
                                    相互フォローしている相手、またはAdminとだけチャットできます。
                                </div>
                            @endif
                        </div>

                        {{-- <div class="vt-chat-footer">
                            <form method="POST" action="{{ url('/messages') }}" id="messageForm">
                                @csrf
                                <input type="hidden" name="thread_id" value="{{ $activeThread['id'] ?? '' }}">
                                <div class="vt-input-pill">
                                    <i class="bi bi-paperclip text-secondary" aria-hidden="true"></i>
                                    <input type="text" name="body" id="messageInput" placeholder="メッセージを入力..."
                                        autocomplete="off">
                                    <i class="bi bi-emoji-smile text-secondary" aria-hidden="true"></i>
                                    <button type="submit" class="vt-send-btn" aria-label="送信">
                                        <i class="bi bi-send-fill" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </form>
                        </div> --}}
                    </section>
                </div>
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('messageForm');
            const input = document.getElementById('messageInput');

            if (form && input) {
                form.addEventListener('submit', (e) => {
                    if (!input.value.trim()) {
                        e.preventDefault();
                    }
                });
            }
        });
    </script>
@endsection
