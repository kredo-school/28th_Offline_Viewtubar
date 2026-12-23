@extends('layouts.app')

@section('content')
    @php
        $currentType = $type ?? 'all';
        $sampleUsers = [
            (object) [
                'id' => 1,
                'name' => 'Marco Galvez',
                'handle' => '@MarcoGalvez',
                'account_type' => 'individual',
                'date' => '2024年12月3日',
                'mutual' => true,
            ],
            (object) [
                'id' => 2,
                'name' => 'James Reed',
                'handle' => '@JamesReed',
                'account_type' => 'individual',
                'date' => '2024年12月2日',
                'mutual' => false,
            ],
            (object) [
                'id' => 3,
                'name' => 'そらいろスタジオ',
                'handle' => '@sorairo',
                'account_type' => 'group',
                'date' => '2024年11月24日',
                'mutual' => true,
            ],
            (object) [
                'id' => 4,
                'name' => 'ラボの3人',
                'handle' => '@labo3',
                'account_type' => 'group',
                'date' => '2024年11月22日',
                'mutual' => false,
            ],
        ];
        $list =
            isset($users) && count($users) > 0
                ? $users
                : collect($sampleUsers)->filter(function ($u) use ($currentType) {
                    return match ($currentType) {
                        'group' => $u->account_type === 'group',
                        'individual' => $u->account_type !== 'group',
                        default => true,
                    };
                });
    @endphp

    <style>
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

        .vt-list-banner {
            background: linear-gradient(135deg, #e0f2fe 0%, #eff6ff 100%);
            border: 1.5px solid #bae6fd;
            border-radius: 18px;
        }

        .vt-list-card {
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 18px;
            overflow: hidden;
        }

        .vt-member-row {
            padding: 16px 20px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .vt-member-row:last-child {
            border-bottom: none;
        }

        .vt-member-avatar {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            object-fit: cover;
            background: #e0f2fe;
            color: #0369a1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            flex-shrink: 0;
        }
    </style>

    <div class="container py-4">
        <div class="row g-4 align-items-start">
            {{-- 左ナビゲーション --}}
            <div class="col-12 col-lg-3">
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

                    @if (\Illuminate\Support\Facades\Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}" class="mt-4">
                            @csrf
                            <button type="submit" class="vt-logout-btn">
                                <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                                <span>ログアウト</span>
                            </button>
                        </form>
                    @endif
                </aside>
            </div>

            <div class="col-12 col-lg-9">
                <div class="mb-3 d-flex justify-content-between align-items-center">
                    <a href="{{ route('profile.following') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                        フォロー中一覧へ
                    </a>
                </div>

                {{-- 水色バナー（総フォロワー・今月のフォロワー・相互フォローは非表示） --}}
                <div class="vt-list-banner p-4 mb-4 d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-primary text-white d-flex align-items-center justify-content-center"
                        style="width: 48px; height: 48px;">
                        <i class="bi bi-people-fill fs-4" aria-hidden="true"></i>
                    </div>
                    <div>
                        <h1 class="h4 fw-bold mb-1">フォロワー一覧</h1>
                        <p class="text-secondary small mb-0">あなたのチャンネルや専用サイトをフォローしているアカウント一覧です。</p>
                    </div>
                </div>

                {{-- 切り替えボタン：【すべて】【グループ】【個人】 --}}
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <a href="{{ route('profile.followers', ['type' => 'all']) }}"
                        class="btn rounded-pill px-4 fw-semibold {{ $currentType === 'all' ? 'btn-primary' : 'btn-light border' }}">
                        すべて
                    </a>
                    <a href="{{ route('profile.followers', ['type' => 'group']) }}"
                        class="btn rounded-pill px-4 fw-semibold {{ $currentType === 'group' ? 'btn-primary' : 'btn-light border' }}">
                        グループ
                    </a>
                    <a href="{{ route('profile.followers', ['type' => 'individual']) }}"
                        class="btn rounded-pill px-4 fw-semibold {{ $currentType === 'individual' ? 'btn-primary' : 'btn-light border' }}">
                        個人
                    </a>
                </div>

                <div class="vt-list-card">
                    @forelse ($list as $member)
                        @php
                            $creatorType = $member->creator_type ?? ($member->account_type ?? 'solo');
                            $isGroup = $creatorType === 'group';
                            $displayName = $member->account_name ?: $member->name ?? 'ユーザー';
                            $handle = $member->handle ?? '@' . ($member->id ?? 'user');
                            $imagePath = $member->avatar ?: $member->hero_image;

                            $memberId = (int) ($member->id ?? 0);
                            $isFollowing = in_array($memberId, $followingIds ?? [], true);
                            $isFollower = in_array($memberId, $followerIds ?? [], true);
                        @endphp

                        <div class="vt-member-row">
                            <div class="d-flex align-items-center gap-3">
                                @if (!empty($imagePath))
                                    <img src="{{ asset('storage/' . $imagePath) }}" alt="{{ $displayName }}"
                                        class="vt-member-avatar">
                                @else
                                    <div class="vt-member-avatar">
                                        {{ mb_substr($displayName, 0, 1) }}
                                    </div>
                                @endif
                                <div>
                                    <div class="fw-bold">{{ $displayName }}</div>
                                    <div class="small text-secondary d-flex align-items-center gap-2">
                                        <span
                                            class="badge {{ $isGroup ? 'bg-info-subtle text-info-emphasis' : 'bg-primary-subtle text-primary-emphasis' }}">
                                            {{ $isGroup ? 'グループ' : '個人' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center gap-2">
                                @if ($isFollowing && $isFollower)
                                    {{-- 相互フォロー：メッセージ --}}
                                    <a href="{{ route('messages.index', ['user_id' => $member->id ?? 1]) }}"
                                        class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        <i class="bi bi-chat-dots me-1" aria-hidden="true"></i> メッセージ
                                    </a>
                                @elseif ($isFollowing)
                                    {{-- フォロー中（片思い）：フォロー解除 --}}
                                    <form action="{{ route('creators.unfollow', ['creator' => $member->id]) }}"
                                        method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-secondary rounded-pill px-3">
                                            フォロー中
                                        </button>
                                    </form>
                                @else
                                    {{-- フォロワー（自分が未フォロー）：フォローする --}}
                                    <form action="{{ route('creators.follow', ['creator' => $member->id]) }}"
                                        method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3">
                                            フォローする
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="p-4 text-center text-secondary">
                            該当するアカウントはありません。
                        </div>
                    @endforelse
                </div>
            </div>
        @endsection
