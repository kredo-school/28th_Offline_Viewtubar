@extends('layouts.app')

@section('content')
    @php
        $threads = $threads ?? [
            [
                'id' => 1,
                'type' => 'group',
                'name' => 'ViewTubarクリエイターズ',
                'subtitle' => 'メンバー 5人',
                'last_message' => 'みんなで頑張ろう！',
                'time' => '14:32',
                'unread' => 3,
                'avatar' => 'https://placehold.co/96x96/bae6fd/0369a1?text=VT',
                'date_label' => '12月3日 (水)',
                'messages' => [
                    [
                        'sender' => 'Marco Galvez',
                        'mine' => false,
                        'text' => 'みんなで頑張ろう！',
                        'time' => '14:20',
                        'avatar' => 'https://placehold.co/72x72/dbeafe/1e3a8a?text=M',
                    ],
                    [
                        'sender' => 'James Reed',
                        'mine' => false,
                        'text' => '次の企画どうする？',
                        'time' => '14:25',
                        'avatar' => 'https://placehold.co/72x72/e0f2fe/0369a1?text=J',
                    ],
                    [
                        'sender' => '自分',
                        'mine' => true,
                        'text' => "いいですね！\n一緒に考えましょう！✨",
                        'time' => '14:32',
                        'avatar' => null,
                    ],
                ],
            ],
            [
                'id' => 2,
                'type' => 'direct',
                'name' => 'ゲーム好きの会',
                'subtitle' => 'オンライン中',
                'last_message' => '次の配信いつにしますか？',
                'time' => '12:15',
                'unread' => 1,
                'avatar' => 'https://placehold.co/96x96/dbeafe/1d4ed8?text=GM',
                'date_label' => '今日',
                'messages' => [
                    [
                        'sender' => 'ゲーム好きの会',
                        'mine' => false,
                        'text' => '次の配信いつにしますか？',
                        'time' => '12:15',
                        'avatar' => 'https://placehold.co/72x72/dbeafe/1d4ed8?text=GM',
                    ],
                ],
            ],
            [
                'id' => 3,
                'type' => 'group',
                'name' => 'マーケティングチーム',
                'subtitle' => 'メンバー 4人',
                'last_message' => '了解しました！',
                'time' => '昨日',
                'unread' => 0,
                'avatar' => 'https://placehold.co/96x96/e0f2fe/0284c7?text=MK',
                'date_label' => '昨日',
                'messages' => [
                    [
                        'sender' => 'マーケティングチーム',
                        'mine' => false,
                        'text' => '了解しました！',
                        'time' => '昨日',
                        'avatar' => 'https://placehold.co/72x72/e0f2fe/0284c7?text=MK',
                    ],
                ],
            ],
            [
                'id' => 4,
                'type' => 'admin',
                'name' => 'Admin チャット',
                'subtitle' => '運営サポート',
                'last_message' => 'システムの更新が完了しました',
                'time' => '金曜日',
                'unread' => 0,
                'avatar' => 'https://placehold.co/96x96/fef3c7/b45309?text=AD',
                'date_label' => '金曜日',
                'messages' => [
                    [
                        'sender' => 'Admin チャット',
                        'mine' => false,
                        'text' => 'システムの更新が完了しました',
                        'time' => '金曜日',
                        'avatar' => 'https://placehold.co/72x72/fef3c7/b45309?text=AD',
                    ],
                ],
            ],
        ];

        $activeThread = $activeThread ?? $threads[0];
    @endphp

    <style>
        .vt-chat-page {
            background: #f4f8fc;
            min-height: calc(100vh - 64px);
            padding: 20px 16px 36px;
            color: #0f172a;
        }

        .vt-chat-shell {
            max-width: 1200px;
            margin: 0 auto;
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
            margin-bottom: 16px;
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
            grid-template-columns: 350px 1fr;
            min-height: 620px;
        }

        /* 左サイドバー */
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
        }

        .vt-filter-btn.active {
            background: #0f172a;
            color: #ffffff;
            border-color: #0f172a;
        }

        .vt-new-chat-wrap {
            padding: 6px 14px 12px;
            border-bottom: 1px solid #f1f5f9;
        }

        .vt-new-chat-btn {
            width: 100%;
            border: none;
            border-radius: 10px;
            padding: 9px 14px;
            background: #0d6efd;
            color: #ffffff;
            font-size: 0.85rem;
            font-weight: 700;
            cursor: pointer;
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


    <div class="vt-chat-page">
        <div class="vt-chat-shell">
            <div class="mb-2">
                <h1 class="h4 fw-bold mb-2">チャット</h1>
            </div>

            {{-- 上部案内バナー --}}
            <div class="vt-top-banner">
                <div class="vt-banner-icon">•••</div>
                <div>
                    <div class="fw-bold small">気になるクリエイターを見つけよう</div>
                    <div class="text-secondary small">グループで、みんなとつながり、楽しくチャットしよう！</div>
                </div>
            </div>

            <div class="vt-chat-board">
                {{-- 左カラム：フィルター・作成ボタン・チャット一覧 --}}
                <aside class="vt-chat-sidebar" aria-label="チャット一覧">
                    <div class="vt-filter-tabs">
                        <a href="{{ route('messages.index', ['tab' => 'all']) }}"
                            class="vt-filter-btn {{ ($tab ?? 'all') === 'all' ? 'active' : '' }}" data-filter="all">
                            すべて
                        </a>

                        <a href="{{ route('messages.index', ['tab' => 'group']) }}"
                            class="vt-filter-btn {{ ($tab ?? 'all') === 'group' ? 'active' : '' }}" data-filter="group">
                            グループ
                        </a>

                        <a href="{{ route('messages.index', ['tab' => 'direct']) }}"
                            class="vt-filter-btn {{ ($tab ?? 'all') === 'direct' ? 'active' : '' }}" data-filter="direct">
                            個人
                        </a>

                        <a href="{{ route('messages.index', ['tab' => 'admin']) }}"
                            class="vt-filter-btn {{ ($tab ?? 'all') === 'admin' ? 'active' : '' }}" data-filter="admin">
                            Admin
                        </a>
                    </div>

                    <div class="vt-thread-list">
                        @foreach ($threads as $thread)
                            <a href="{{ url('/messages?thread=' . $thread['id']) }}"
                                class="vt-thread-item {{ ($activeThread['id'] ?? 1) === $thread['id'] ? 'is-active' : '' }}"
                                data-type="{{ $thread['type'] }}">
                                <img src="{{ $thread['avatar'] }}" alt="{{ $thread['name'] }}" class="vt-thread-avatar">
                                <div class="vt-thread-meta">
                                    <div class="vt-thread-name">{{ $thread['name'] }}</div>
                                    <div class="vt-thread-preview">{{ $thread['last_message'] }}</div>
                                </div>
                                <div class="vt-thread-right">
                                    <span class="vt-thread-time">{{ $thread['time'] }}</span>
                                    @if (($thread['unread'] ?? 0) > 0)
                                        <span class="vt-unread-badge">{{ $thread['unread'] }}</span>
                                    @endif
                                </div>
                            </a>
                        @endforeach
                    </div>
                </aside>

                {{-- 右カラム：選択中のトーク履歴と入力欄 --}}
                <section class="vt-chat-main" aria-label="トーク画面">
                    <div class="vt-chat-header">
                        <div class="d-flex align-items-center gap-3">
                            <img src="{{ $activeThread['avatar'] }}" alt="{{ $activeThread['name'] }}"
                                class="vt-thread-avatar">
                            <div>
                                <div class="fw-bold">{{ $activeThread['name'] }}</div>
                                <div class="text-secondary small">{{ $activeThread['subtitle'] }}</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2 text-secondary">
                            <i class="bi bi-info-circle" aria-hidden="true"></i>
                            <i class="bi bi-three-dots" aria-hidden="true"></i>
                        </div>
                    </div>

                    <div class="vt-chat-body" id="chatBody">
                        <div class="vt-date-divider">{{ $activeThread['date_label'] ?? '今日' }}</div>

                        @foreach ($activeThread['messages'] as $msg)
                            <div class="vt-msg-row {{ !empty($msg['mine']) ? 'is-mine' : '' }}">
                                @if (empty($msg['mine']))
                                    <img src="{{ $msg['avatar'] ?? $activeThread['avatar'] }}" alt="{{ $msg['sender'] }}"
                                        class="vt-msg-avatar">
                                    <div>
                                        <div class="vt-msg-sender">{{ $msg['sender'] }}</div>
                                        <div class="d-flex align-items-end gap-2">
                                            <div class="vt-bubble">{{ $msg['text'] }}</div>
                                            <span class="vt-msg-time">{{ $msg['time'] }}</span>
                                        </div>
                                    </div>
                                @else
                                    <span class="vt-msg-time">{{ $msg['time'] }} ✓✓</span>
                                    <div class="vt-bubble">{{ $msg['text'] }}</div>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <div class="vt-chat-footer">
                        <form method="POST" action="{{ url('/messages') }}" id="messageForm">
                            @csrf
                            <input type="hidden" name="thread_id" value="{{ $activeThread['id'] }}">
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
                    </div>
                </section>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const filterBtns = document.querySelectorAll('.vt-filter-btn');
            const threadItems = document.querySelectorAll('.vt-thread-item');

            filterBtns.forEach((btn) => {
                btn.addEventListener('click', () => {
                    filterBtns.forEach((b) => b.classList.remove('active'));
                    btn.classList.add('active');

                    const filter = btn.dataset.filter;
                    threadItems.forEach((item) => {
                        const match = filter === 'all' || item.dataset.type === filter;
                        item.style.display = match ? 'flex' : 'none';
                    });
                });
            });

            const form = document.getElementById('messageForm');
            const input = document.getElementById('messageInput');
            const body = document.getElementById('chatBody');

            // ルート未接続でも画面上で即プレビュー確認できるようにする補助
            if (form && input && body) {
                form.addEventListener('submit', (e) => {
                    const text = input.value.trim();
                    if (!text) {
                        e.preventDefault();
                        return;
                    }
                    if (form.getAttribute('action') === '#local') {
                        e.preventDefault();
                        const row = document.createElement('div');
                        row.className = 'vt-msg-row is-mine';
                        row.innerHTML =
                        `<span class="vt-msg-time">今 ✓✓</span><div class="vt-bubble"></div>`;
                        row.querySelector('.vt-bubble').textContent = text;
                        body.appendChild(row);
                        body.scrollTop = body.scrollHeight;
                        input.value = '';
                    }
                });
            }
        });
    </script>
@endsection
