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

        $days = $days ?? 60; //本番は60を1に変えること（withdrow.contllolも同様）
        $isWithdrawing = $isWithdrawing ?? !is_null($user->withdraw_scheduled_at);
        $scheduledAt = $scheduledAt ?? ($isWithdrawing ? $user->withdraw_scheduled_at : now()->addDays($days));
        $remainingDays = $remainingDays ?? max(0, (int) ceil(now()->floatDiffInDays($scheduledAt, false)));
    @endphp

    <style>
        /* 左サイドバー */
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

        /* 赤い警告ばなー*/
        .vt-alert-danger-box {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 12px;
            padding: 20px 24px;
        }

        .vt-deadline-badge {
            display: inline-block;
            background-color: #fee2e2;
            color: #dc2626;
            font-size: 0.8rem;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 6px;
        }

        /* 退会前のボックス*/
        .vt-alert-info-box {
            background-color: #f0f9ff;
            border: 1px solid #bae6fd;
            border-radius: 12px;
            padding: 20px 24px;
        }

        /*カード共通*/
        .vt-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px 24px;
        }

        /* タイムラインの丸ぽち　*/
        .timeline-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 8px;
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
                                class="vt-nav-link {{ request()->routeIs('profile.index') ? 'is-active' : '' }}">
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

            {{-- 右側メインコンテンツ　（退会手続き画面） --}}
            <main class="vt-main-panel" aria-label="退会手続き">
                {{-- パンくずリスト＋検索バー --}}
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pb-3 mb-3 border-bottom">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 fw-bold" style="font-size: 0.95rem;">
                            <li class="breadcrumb-item text-dark">マイページ</li>
                            <li class="breadcrumb-item text-secondary">アカウント設定</li>
                            <li class="breadcrumb-item active text-dark" aria-current="page">退会手続き</li>
                        </ol>
                    </nav>

                    <form action="#" method="GET" class="position-relative d-none d-md-block" style="width: 240px;">
                        <i
                            class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted small"></i>
                        <input type="text" name="q"
                            class="form-control form-control-sm bg-light border ps-5 rounded-3"
                            placeholder="クリエイター・キーワードを検索..." style="height: 34px;">
                    </form>
                </div>

                @if (session('status'))
                    <div class="alert alert-success rounded-3 mb-3 small fw-semibold">
                        {{ session('status') }}
                    </div>
                @endif

                {{-- 戻るボタン --}}
                <div class="mb-3">
                    <a href="{{ route('profile.index') }}"
                        class="btn bg-white border btn-sm fw-semibold text-dark px-3 py-2 rounded-3 shadow-sm">
                        ← マイページトップに戻る
                    </a>
                </div>

                {{-- 1. 赤い警告バナー --}}
                @if ($isWithdrawing)
                    <section class="vt-alert-danger-box mb-4">
                        <div class="d-flex align-items-start gap-3">
                            <i class="bi bi-clock text-danger fs-5 mt-1"></i>
                            <div>
                                <h1 class="h6 fw-bold text-danger mb-2">【退会手続き中】アカウントは{{ $days }}日後に自動消去されます</h1>
                                <p class="small text-dark mb-3" style="line-height: 1.6;">
                                    現在、退会申請の猶予期間中です。退会手続きを完了してから、データが完全に消去されるまで<strong>あと {{ $remainingDays }}日</strong>
                                    です。期間中であればいつでもマイページから退会をキャンセルし、データを復元できます。
                                </p>
                                <div class="vt-deadline-badge" id="countdown-box"
                                    data-target="{{ $scheduledAt->format('Y-m-d\TH:i:s') }}">
                                    完全消去まで
                                    <span id="countdown">あと {{ $remainingDays }}日</span>
                                    （{{ $scheduledAt->format('Y年n月j日 H:i') }} 自動消去）
                                </div>
                            </div>
                        </div>
                    </section>
                    {{-- 退会前の案内バーナー --}}
                @else
                    <section class="vt-alert-info-box mb-4">
                        <div class="d-flex align-items-start gap-3">
                            <i class="bi bi-info-circle text-primary fs-5 mt-1"></i>
                            <div>
                                <h1 class="h6 fw-bold text-dark mb-2">アカウントの退会手続きについて</h1>
                                <p class="small text-dark mb-0" style="line-height: 1.6;">
                                    退会申請を行うと、<strong>{{ $days }}日間の猶予期間</strong>に入ります。猶予期間が過ぎるとすべてのデータが自動的に完全消去されます。期間中であればいつでも復元可能です。
                                </p>
                            </div>
                        </div>
                    </section>
                @endif

                {{-- 2. アカウント情報＆ルールカード --}}
                <section class="vt-withdraw-card mb-4">
                    <div class="d-flex align-items-center gap-3 pb-3 mb-3 border-bottom">
                        <img src="{{ $avatarUrl }}" alt="{{ $displayName }}" class="rounded-circle border"
                            width="52" height="52" style="object-fit: cover;">
                        <div>
                            <div class="d-flex align-items-center gap-1">
                                <span class="fw-bold">{{ $displayName }}</span>
                                <i class="bi bi-patch-check-fill text-primary small"></i>
                            </div>
                            <div class="text-muted small">
                                <span>{{ $handle }}</span>
                                <span class="ms-2">視聴者・クリエイターアカウント</span>
                            </div>
                            <div class="text-muted mt-1" style="font-size: 0.78rem;">
                                退会ステータス:
                                @if ($isWithdrawing)
                                    <span class="text-danger fw-bold">猶予期間中（{{ $days }}日後に自動完全消去）</span>
                                @else
                                    <span class="text-success fw-bold">通常利用中</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div>
                        <h2 class="small fw-bold text-dark mb-3">重要な削除ルール＆タイムライン</h2>
                        <ul class="list-unstyled small mb-0 d-flex flex-column gap-2">
                            <li>
                                <span class="timeline-dot" style="background-color: #fda4af;"></span>
                                <strong>1. 退会申請済み（本日）</strong>
                            </li>
                            <li>
                                <span class="timeline-dot" style="background-color: #cbd5e1;"></span>
                                <strong>2. 猶予期間（30日間）</strong>
                                <span class="text-muted">→ 開くたびに残り日数が表示されます。ログインすると再開・復元可能です。</span>
                            </li>
                            <li>
                                <span class="timeline-dot" style="background-color: #cbd5e1;"></span>
                                <strong>3. 30日後に自動完全消去（復元不可）</strong>
                                <span class="text-muted">→ すべてのデータ、投稿スレッド、プロフィールが完全に消去されます。</span>
                            </li>
                        </ul>
                    </div>
                </section>


                {{-- 3. 退会キャンセル・復元ボックス --}}
                <section class="vt-withdraw-card mb-4">
                    @if ($isWithdrawing)
                        <h2 class="small fw-bold text-dark mb-1">退会手続きを取り消して、アカウントを元に戻す</h2>
                        <p class="small text-muted mb-3">
                            「退会をやめる」ボタンを押すと、いつでも即座にアカウントを通常状態に復元し、これまでのデータをそのまま利用再開できます。
                        </p>

                        {{-- モーダルを開くボタンに変更 --}}
                        <button type="button"
                            class="btn btn-primary fw-semibold px-3 py-2 rounded-3 d-inline-flex align-items-center gap-2"
                            style="background-color: #2563eb; border: none;" data-bs-toggle="modal"
                            data-bs-target="#cancelWithdrawModal">
                            <i class="bi bi-arrow-repeat"></i>
                            <span>退会手続きをキャンセルして復元する</span>
                        </button>
                    @else
                        {{-- まだ退会していない時（退会を申し込むボタン） --}}
                        <h2 class="small fw-bold text-dark mb-1">退会手続きを開始する</h2>
                        <p class="small text-muted mb-3">
                            下のボタンを押すと退会申請が完了し、{{ $days }}日間の猶予期間に入ります。
                        </p>

                        <form method="POST" action="{{ route('profile.withdraw.request') }}">
                            @csrf
                            <button type="submit"
                                class="btn btn-danger fw-semibold px-3 py-2 rounded-3 d-inline-flex align-items-center gap-2">
                                <i class="bi bi-person-x"></i>
                                <span>退会を申し込む {{ $days }}日後に消去</span>
                            </button>
                        </form>
                    @endif
                </section>

                {{-- 4. 削除の影響のお知らせ --}}
                <section class="px-1">
                    <h2 class="small fw-bold text-dark mb-2">削除の影響のお知らせ</h2>
                    <ul class="small text-muted ps-3 mb-0" style="line-height: 1.8;">
                        <li>猶予期間終了後（あと30日後）、データは完全に消去され復旧できません。</li>
                        <li>これまでの登録チャンネル情報、フォロー履歴、投稿した掲示板データ等も削除されます。</li>
                    </ul>
                </section>

            </main>
        </div>
    </div>

    {{-- ▼ 退会キャンセル確認モーダル --}}
    <div class="modal fade" id="cancelWithdrawModal" tabindex="-1" aria-labelledby="cancelWithdrawModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <div class="modal-body p-4">
                    {{-- 上部：タイトルと閉じる「×」ボタン --}}
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-exclamation-circle fs-5" style="color: #d97706;"></i>
                            <h5 class="modal-title fw-bold mb-0 text-dark" id="cancelWithdrawModalLabel"
                                style="font-size: 1.05rem;">
                                退会手続きをキャンセルしますか？
                            </h5>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="閉じる"></button>
                    </div>

                    {{-- 説明文 --}}
                    <p class="small text-secondary mb-4" style="line-height: 1.6;">
                        退会申請を取り消し、アカウントを通常状態に復元します。<br>
                        これまでのデータや設定はすべて引き継がれます。
                    </p>

                    {{-- 下部：右寄せの「復元する」「閉じる」ボタン --}}
                    <div class="d-flex justify-content-end align-items-center gap-2">
                        <form method="POST" action="{{ route('profile.withdraw.cancel') }}">
                            @csrf
                            <button type="submit"
                                class="btn btn-primary fw-semibold px-3 py-2 rounded-3 d-inline-flex align-items-center gap-1"
                                style="background-color: #2563eb; border: none; font-size: 0.9rem;">
                                <i class="bi bi-arrow-repeat"></i>
                                <span>復元する</span>
                            </button>
                        </form>

                        <button type="button" class="btn bg-white border fw-semibold text-dark px-3 py-2 rounded-3"
                            data-bs-dismiss="modal" style="font-size: 0.9rem;">
                            閉じる
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const box = document.getElementById('countdown-box');
            const countdownEl = document.getElementById('countdown');
            if (!box || !countdownEl) return;

            const targetTime = new Date(box.dataset.target).getTime();

            function updateTimer() {
                const now = new Date().getTime();
                const diff = targetTime - now;

                if (diff <= 0) {
                    countdownEl.textContent = "あと 0日 0時間 0分 0秒";
                    return;
                }

                const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((diff % (1000 * 60)) / 1000);

                countdownEl.textContent = `あと ${days}日 ${hours}時間 ${minutes}分 ${seconds}秒`;
            }

            updateTimer();
            setInterval(updateTimer, 1000);
        });
    </script>
@endsection
