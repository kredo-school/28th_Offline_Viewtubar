@extends('layouts.app')

@section('content')
@php
    $notifications = $notifications ?? [
        [
            'id' => 1,
            'type' => 'comment',
            'actor_name' => 'ユーザー名（枠）',
            'title' => 'ユーザー名（枠）さんからコメントがありました',
            'message' => 'コメント内容の枠（ここにメッセージが入ります）',
            'time_ago' => '2分前',
            'unread' => true,
            'url' => '#',
            'avatar' => 'https://placehold.co/88x88/dbeafe/1d4ed8?text=CM',
        ],
        [
            'id' => 2,
            'type' => 'follow',
            'actor_name' => 'ユーザー名（枠）',
            'title' => 'ユーザー名（枠）さんがあなたをフォローしました',
            'message' => 'フォロー通知の補足枠',
            'time_ago' => '15分前',
            'unread' => true,
            'url' => '#',
            'avatar' => 'https://placehold.co/88x88/e0f2fe/0369a1?text=FL',
        ],
        [
            'id' => 3,
            'type' => 'admin',
            'actor_name' => 'Admin',
            'title' => 'Adminからの通知タイトル枠',
            'message' => '運営からのお知らせメッセージが入る枠です。',
            'time_ago' => '1時間前',
            'unread' => false,
            'url' => '#',
            'avatar' => 'https://placehold.co/88x88/fef3c7/b45309?text=AD',
        ],
    ];

    $unreadCount = collect($notifications)->where('unread', true)->count();
@endphp

<style>
    .vt-notif-page {
        background: #f4f8fc;
        min-height: calc(100vh - 64px);
        padding: 24px 16px 48px;
        color: #0f172a;
    }

    .vt-notif-card {
        max-width: 920px;
        margin: 0 auto;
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
</style>

<div class="vt-notif-page">
    <div class="vt-notif-card">
        {{-- 上部ヘッダー --}}
        <div class="vt-notif-header">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-bell fs-5" aria-hidden="true"></i>
                <h1 class="h5 fw-bold mb-0">お知らせ</h1>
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
                <span class="badge rounded-pill bg-white text-primary" id="allTabCount">{{ count($notifications) }}</span>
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
                        <span class="vt-unread-dot" style="{{ empty($item['unread']) ? 'opacity: 0;' : '' }}"></span>
                        <img src="{{ $item['avatar'] }}" alt="{{ $item['actor_name'] ?? '通知' }}" class="vt-notif-avatar">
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