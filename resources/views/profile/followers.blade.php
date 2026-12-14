@extends('layouts.app')

@section('content')
@php
    $currentType = $type ?? 'all';
    $sampleUsers = [
        (object) ['id' => 1, 'name' => 'Marco Galvez', 'handle' => '@MarcoGalvez', 'account_type' => 'individual', 'date' => '2024年12月3日', 'mutual' => true],
        (object) ['id' => 2, 'name' => 'James Reed', 'handle' => '@JamesReed', 'account_type' => 'individual', 'date' => '2024年12月2日', 'mutual' => false],
        (object) ['id' => 3, 'name' => 'そらいろスタジオ', 'handle' => '@sorairo', 'account_type' => 'group', 'date' => '2024年11月24日', 'mutual' => true],
        (object) ['id' => 4, 'name' => 'ラボの3人', 'handle' => '@labo3', 'account_type' => 'group', 'date' => '2024年11月22日', 'mutual' => false],
    ];
    $list = (isset($users) && count($users) > 0) ? $users : collect($sampleUsers)->filter(function ($u) use ($currentType) {
        return match ($currentType) {
            'group' => $u->account_type === 'group',
            'individual' => $u->account_type !== 'group',
            default => true,
        };
    });
@endphp

<style>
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
    <div class="mb-3 d-flex justify-content-between align-items-center">
        <a href="{{ route('profile.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> マイページに戻る
        </a>
        <a href="{{ route('profile.following') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
            フォロー中一覧へ
        </a>
    </div>

    {{-- 水色バナー（総フォロワー・今月のフォロワー・相互フォローは非表示） --}}
    <div class="vt-list-banner p-4 mb-4 d-flex align-items-center gap-3">
        <div class="rounded-3 bg-primary text-white d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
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
                $isGroup = ($member->account_type ?? 'individual') === 'group';
                $displayName = $member->name ?? $member->account_name ?? 'ユーザー';
                $handle = $member->handle ?? ('@' . ($member->id ?? 'user'));
            @endphp
            <div class="vt-member-row">
                <div class="d-flex align-items-center gap-3">
                    <div class="vt-member-avatar">
                        {{ mb_substr($displayName, 0, 1) }}
                    </div>
                    <div>
                        <div class="fw-bold">{{ $displayName }}</div>
                        <div class="small text-secondary d-flex align-items-center gap-2">
                            <span>{{ $handle }}</span>
                            <span class="badge {{ $isGroup ? 'bg-info-subtle text-info-emphasis' : 'bg-primary-subtle text-primary-emphasis' }}">
                                {{ $isGroup ? 'グループ' : '個人' }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('messages.index', ['user_id' => $member->id ?? 1]) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                        <i class="bi bi-chat-dots me-1" aria-hidden="true"></i> メッセージ
                    </a>
                </div>
            </div>
        @empty
            <div class="p-4 text-center text-secondary">
                該当するフォロワーはいません。
            </div>
        @endforelse
    </div>
</div>
@endsection