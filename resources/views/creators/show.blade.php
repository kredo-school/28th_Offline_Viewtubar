@extends('layouts.app')

@section('content')
    @php
        // コントローラーから $creator が渡されていなくても表示確認できるサンプルデータ
        $creator =
            $creator ??
            (object) [
                'id' => 1,
                'account_name' => 'ピクセルクラブ',
                'category_name' => 'ゲーム',
                'design_theme' => 'sky',
                'catchphrase' => '好きが、つながる。次の企画が、生まれる。',
                'hero_image' => null,
                'overview' =>
                    'ゲーム実況や企画動画を中心に活動するクリエイター／チームの概要欄です。個人ごとの紹介ではなく、チャンネル全体の活動方針や配信スタイル、コラボやお問い合わせの案内をまとめています。',
                'news' => [
                    ['date' => '2026.12.10', 'text' => '新作コラボ企画動画を公開しました！'],
                    ['date' => '2026.12.03', 'text' => '12月の配信スケジュールを更新しました。'],
                    ['date' => '2026.11.25', 'text' => 'オリジナルグッズの予約受付を開始しました。'],
                ],
                'schedule_year' => 2026,
                'schedule_month' => 12,
                'schedule_events' => [
                    7 => '配信',
                    12 => '動画',
                    19 => 'コラボ',
                    25 => '特別企画',
                ],
                'videos' => [
                    [
                        'title' => '【マイクラ】みんなで魔王を倒せ！【日常組】',
                        'url' => 'https://www.youtube.com/watch?v=O6hT_KCkz60',
                        'thumbnail' => 'https://img.youtube.com/vi/O6hT_KCkz60/hqdefault.jpg',
                    ],
                    [
                        'title' => '【マインクラフト】リアクションとってはいけない日常劇場【日常組】',
                        'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                        'thumbnail' => 'https://img.youtube.com/vi/dQw4w9WgXcQ/hqdefault.jpg',
                    ],
                    [
                        'title' => '【陶芸?】巨匠(?)による名作まとめ',
                        'url' => 'https://www.youtube.com/watch?v=9bZkp7q19f0',
                        'thumbnail' => 'https://img.youtube.com/vi/9bZkp7q19f0/hqdefault.jpg',
                    ],
                ],
                'youtube_url' => 'https://www.youtube.com/',
                'x_url' => 'https://x.com/',
                'instagram_url' => 'https://www.instagram.com/',
            ];

        $theme = $creator->design_theme ?? ($profile->design_theme ?? 'sky');
        if (!in_array($theme, ['sky', 'ocean', 'ice'], true)) {
            $theme = 'sky';
        }

        $year = $creator->schedule_year ?? now()->year;
        $month = $creator->schedule_month ?? now()->month;
        $firstDayOfWeek = (int) \Carbon\Carbon::create($year, $month, 1)->dayOfWeek;
        $daysInMonth = \Carbon\Carbon::create($year, $month, 1)->daysInMonth;
        $events = $creator->schedule_events ?? [];
        $calendarSchedules = $creator->calendar_schedules ?? [];
        $videos = $creator->videos ?? [];
        $currentMonth = \Carbon\Carbon::create($year, $month, 1);
    @endphp

    <style>
        .creator-detail-page {
            --vt-page-bg: linear-gradient(160deg, #e0f2fe 0%, #dbeafe 55%, #eff6ff 100%);
            --vt-card-bg: #ffffff;
            --vt-hero-bg: linear-gradient(135deg, #e0f2fe 0%, #eff6ff 55%, #ffffff 100%);
            --vt-hero-media-bg: linear-gradient(135deg, #dbeafe, #bae6fd);
            --vt-blue: #0d6efd;
            --vt-blue-dark: #0052cc;
            --vt-blue-soft: #eef5ff;
            --vt-border: #dbeafe;
            --vt-ink: #0f172a;
            --vt-muted: #475569;
            --vt-day-bg: #ffffff;
            --vt-day-empty-bg: #f8fafc;
            --vt-day-event-bg: #eff6ff;
            min-height: 100vh;
            background: var(--vt-page-bg);
            color: var(--vt-ink);
            transition: background 0.25s ease, color 0.25s ease;
            overflow-x: hidden;
        }

        /* 1. スカイブルー（sky） */
        .creator-detail-page[data-theme="sky"] {
            --vt-page-bg: linear-gradient(160deg, #e0f2fe 0%, #dbeafe 55%, #eff6ff 100%);
            --vt-card-bg: rgba(255, 255, 255, 0.94);
            --vt-hero-bg: linear-gradient(135deg, #e0f2fe 0%, #eff6ff 55%, #ffffff 100%);
            --vt-hero-media-bg: linear-gradient(135deg, #dbeafe, #bae6fd);
            --vt-blue: #0284c7;
            --vt-blue-dark: #0369a1;
            --vt-blue-soft: #e0f2fe;
            --vt-border: #bae6fd;
            --vt-ink: #0f172a;
            --vt-muted: #475569;
            --vt-day-bg: #ffffff;
            --vt-day-empty-bg: #f8fafc;
            --vt-day-event-bg: #e0f2fe;
        }

        /* 2. ディープネオン（ocean） */
        .creator-detail-page[data-theme="ocean"] {
            --vt-page-bg: linear-gradient(160deg, #020617 0%, #0f172a 55%, #172554 100%);
            --vt-card-bg: rgba(15, 23, 42, 0.94);
            --vt-hero-bg: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            --vt-hero-media-bg: linear-gradient(135deg, #020617, #1d4ed8);
            --vt-blue: #38bdf8;
            --vt-blue-dark: #7dd3fc;
            --vt-blue-soft: rgba(56, 189, 248, 0.16);
            --vt-border: #1e3a8a;
            --vt-ink: #f8fafc;
            --vt-muted: #94a3b8;
            --vt-day-bg: #0f172a;
            --vt-day-empty-bg: #020617;
            --vt-day-event-bg: rgba(56, 189, 248, 0.2);
        }

        /* 3.ブラウン（brown） */
        .creator-detail-page[data-theme="ice"] {
            background: linear-gradient(135deg, #fce7f3 0%, #fdf6f0 45%, #ffedd5 100%);
            --vt-card-bg: #fffcf9;
            --vt-hero-bg: linear-gradient(135deg, #fbcfe8 0%, #fed7aa 100%);
            --vt-hero-media-bg: linear-gradient(135deg, #fce7f3, #ffedd5);
            --vt-blue: #ec4899;
            --vt-blue-dark: #db2777;
            --vt-blue-soft: #fce7f3;
            --vt-border: #f9a8d4;
            --vt-ink: #5c4033;
            --vt-muted: #8c6d5e;
            --vt-day-bg: #fffaf5;
            --vt-day-empty-bg: #fdf2f8;
            --vt-day-event-bg: #fce7f3;
        }

        .creator-detail-page[data-theme="ice"] .vt-section-card,
        .creator-detail-page[data-theme="ice"] .vt-hero-box {
            border-radius: 28px;
            border-width: 2px;
            box-shadow: 0 10px 25px rgba(244, 144, 182, 0.14);
        }

        .creator-detail-page .text-secondary {
            color: var(--vt-muted) !important;
        }

        .vt-section-card {
            background-color: var(--vt-card-bg);
            border: 2px solid var(--vt-border);
            border-radius: 20px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
            transition: background-color 0.25s ease, border-color 0.25s ease;
        }



        /* 1. メイン画面（ヒーロー） */
        .vt-hero-box {
            background: var(--vt-hero-bg);
            border: 2px solid var(--vt-border);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 12px 28px rgba(13, 110, 253, 0.08);
        }

        .vt-hero-media {
            min-height: 360px;
            max-height: 520px;
            background: var(--vt-hero-media-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .vt-hero-media img {
            width: 100%;
            height: 100%;
            max-height: 360px;
            object-fit: cover;
        }

        .vt-section-title {
            font-size: 1.25rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 1rem;
            color: var(--vt-ink);
        }

        .vt-section-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 10px;
            background-color: var(--vt-blue-soft);
            color: var(--vt-blue);
            font-size: 1rem;
        }

        /* 3. 新着情報（箇条書き） */
        .vt-news-list {
            list-style: disc;
            padding-left: 1.25rem;
            margin-bottom: 0;
        }

        .vt-news-list li {
            padding: 0.55rem 0;
            border-bottom: 1px dashed var(--vt-border);
            line-height: 1.6;
        }

        .vt-news-list li:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .vt-news-date {
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--vt-blue);
            margin-right: 6px;
        }

        /* 3. SCHEDULE（カレンダー） */
        .vt-calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 6px;
            text-align: center;
        }

        .vt-calendar-dow {
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--vt-muted);
            padding: 4px 0;
        }

        .vt-calendar-dow.is-sun {
            color: #dc2626;
        }

        .vt-calendar-dow.is-sat {
            color: #2563eb;
        }

        .vt-calendar-day {
            min-height: 52px;
            border: 1px solid var(--vt-border);
            border-radius: 10px;
            padding: 4px;
            background-color: var(--vt-day-bg);
            color: var(--vt-ink);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            font-size: 0.85rem;
        }

        .vt-calendar-day.is-empty {
            background-color: var(--vt-day-empty-bg);
            border-style: dashed;
            border-color: var(--vt-border);
        }

        .vt-calendar-day.has-event {
            background-color: var(--vt-day-event-bg);
            border-color: var(--vt-blue);
            font-weight: 700;
        }

        .vt-event-tag {
            border: 0;
            cursor: pointer;
            margin-top: 2px;
            font-size: 0.65rem;
            line-height: 1.2;
            padding: 2px 5px;
            border-radius: 999px;
            background-color: var(--vt-blue);
            color: #ffffff;
            max-width: 100%;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .vt-event-tag--game { background-color: #e75a9e; }
        .vt-event-tag--live { background-color: #ef4444; }
        .vt-event-tag--radio { background-color: #0ea5e9; }
        .vt-event-tag--event { background-color: #eab308; color: #172554; }
        .vt-event-tag--annivers { background-color: #a855f7; }
        .vt-event-tag--other { background-color: #64748b; }

        .vt-event-tag:focus-visible {
            outline: 2px solid var(--vt-ink);
            outline-offset: 2px;
        }

        /* 4. VIDEO カルーセル（中央に1枚ずつ表示） */
        .video-section {
            padding: 40px 0;
            overflow: hidden;
        }

        .video-heading {
            text-align: center;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: 0.08em;
            margin-bottom: 16px;
            color: var(--vt-ink);
        }

        .video-heading span {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-top: 4px;
            color: var(--vt-muted);
        }

        .carousel-wrapper {
            position: relative;
            width: 100%;
            margin: 0 auto;
            box-sizing: border-box;
        }

        .carousel-track {
            display: flex;
            align-items: flex-start;
            gap: 24px;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            scroll-behavior: smooth;
            padding: 36px 16%;
            scrollbar-width: none;
            min-width: 0;
            box-sizing: border-box;
        }

        .carousel-track::-webkit-scrollbar {
            display: none;
        }

        .carousel-card {
            flex: 0 0 100%;
            scroll-snap-align: center;
            color: var(--vt-ink);
            display: block;
            user-select: none;
            min-width: 0;
            box-sizing: border-box;
            position: relative;
            transition: z-index 0s;
        }

        .carousel-card:hover {
            z-index: 5;
        }

        .thumb-box {
            width: 100%;
            aspect-ratio: 16 / 9;
            overflow: hidden;
            border-radius: 8px;
            background: #1a2234;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.12);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            cursor: pointer;
        }

        .thumb-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .carousel-card:hover .thumb-box {
            transform: scale(1.06);
            box-shadow: 0 16px 32px rgba(15, 23, 42, 0.24);
        }

        .video-title {
            margin-top: 18px;
            font-size: 15px;
            font-weight: 700;
            line-height: 1.5;
            text-align: center;
            color: var(--vt-ink);
            transition: transform 0.25s ease;
        }

        .carousel-card:hover .video-title {
            transform: translateY(6px);
            /* 拡大した画像にタイトルが被らないよう少し下げる */
        }

        .carousel-btn {
            position: absolute;
            top: calc(50% - 26px);
            transform: translateY(-50%);
            z-index: 10;
            width: 44px;
            height: 44px;
            border: none;
            background: rgba(255, 255, 255, 0.92);
            border-radius: 999px;
            color: #111;
            font-size: 30px;
            line-height: 1;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15);
            opacity: 0.95;
            transition: transform 0.2s ease, background-color 0.2s ease;
        }

        .carousel-btn:hover {
            background: #ffffff;
        }

        .carousel-btn.prev {
            left: 16px;
        }

        .carousel-btn.next {
            right: 16px;
        }


        @media (min-width: 768px) {
            .carousel-card {
                flex: 0 0 54%;
            }

            .carousel-track {
                padding: 28px 23%;
            }
        }



        /* 5. SNS横並びボタン */
        .vt-sns-btn {
            border-radius: 14px;
            padding: 12px 16px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            transition: opacity 0.15s ease, transform 0.15s ease;
        }

        .vt-sns-btn:hover {
            opacity: 0.92;
            transform: translateY(-1px);
        }

        .vt-btn-youtube {
            background-color: #dc2626;
            color: #ffffff;
            border: none;
        }

        .vt-btn-x {
            background-color: #0f172a;
            color: #ffffff;
            border: none;
        }

        .vt-btn-instagram {
            background: linear-gradient(45deg, #f59e0b, #ec4899, #8b5cf6);
            color: #ffffff;
            border: none;
        }

        /* フォローボタン*/

        .vt-hero-box {
            position: relative;
            overflow: hidden;
            border-radius: 16px;
            min-height: 260px;
        }

        .vt-hero-actions {
            position: absolute;
            right: 20px;
            bottom: 20px;
            z-index: 10;
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .vt-follow-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 20px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 700;
            color: #ffffff;
            border: 2px solid rgba(255, 255, 255, 0.85);
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.25);
            cursor: pointer;
            transition: transform 0.2s ease, filter 0.2s ease;
        }

        .vt-follow-btn:hover {
            transform: translateY(-2px);
            filter: brightness(1.06);
        }

        .vt-follow-btn.is-follow {
            background: linear-gradient(135deg, #22d3ee, #0284c7);
        }

        .vt-follow-btn.is-unfollow {
            background: linear-gradient(135deg, #fb7185, #e11d48);
        }

        @media (max-width: 576px) {
            .vt-hero-actions {
                right: 12px;
                bottom: 12px;
                gap: 8px;
            }

            .vt-follow-btn {
                padding: 8px 14px;
                font-size: 12px;
            }
        }
    </style>

    <div class="creator-detail-page" data-theme="{{ $theme }}">
        <div class="container py-4">
            {{-- 1. メイン画面 --}}
            <section class="vt-hero-box mb-4" aria-label="メイン画面">
                <div class="row g-0 align-items-center">
                    <div class="col-lg-12 vt-hero-media">
                        @if (!empty($creator->hero_image))
                            <img src="{{ $creator->hero_image }}" alt="{{ $creator->account_name }} メインビジュアル">
                        @else
                            <div class="text-center p-4">
                                <span class="badge rounded-pill bg-primary mb-2 px-3 py-2">
                                    {{ $creator->category_name ?? 'クリエイター' }}
                                </span>
                                <h1 class="fw-bold mb-1">{{ $creator->account_name }}</h1>
                                <p class="text-secondary mb-0">メインビジュアル画像エリア</p>
                            </div>
                        @endif
                    </div>
                </div>
                {{-- フォロのボタンー --}}
                <div class="vt-hero-actions">
                    @auth
                        @if (Auth::id() !== (int) $creator->id)
                            @if ($isFollowing ?? false)
                                {{-- フォロー中のとき：ピンクの「フォロー解除」ボタンを表示 --}}
                                <form action="{{ route('creators.unfollow', $creator->id) }}" method="POST" class="m-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="vt-follow-btn is-unfollow">
                                        <i class="bi bi-dash-circle-fill" aria-hidden="true"></i>
                                        <span>フォロー解除</span>
                                    </button>
                                </form>
                            @else
                                {{-- 未フォローのとき：水色の「フォロー」ボタンを表示 --}}
                                <form action="{{ route('creators.follow', $creator->id) }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit" class="vt-follow-btn is-follow">
                                        <i class="bi bi-plus-lg" aria-hidden="true"></i>
                                        <span>フォロー</span>
                                    </button>
                                </form>
                            @endif
                        @endif
                    @else
                        {{-- ログインしていないときはログイン画面へ誘導 --}}
                        <a href="{{ route('login') }}" class="vt-follow-btn is-follow text-decoration-none">
                            <i class="bi bi-plus-lg" aria-hidden="true"></i>
                            <span>フォロー</span>
                        </a>
                    @endauth
                </div>
            </section>

            {{-- 2. プロフィール（概要欄） --}}
            <section id="overview-section" class="vt-section-card p-4 p-md-5 mb-4" aria-label="プロフィール概要">
                <h2 class="vt-section-title mb-4">
                    <span class="vt-section-badge"><i class="bi bi-card-text" aria-hidden="true"></i></span>
                    プロフィール（概要欄）
                </h2>

                <div style="display: flex; align-items: center; gap: 24px; flex-wrap: wrap; min-width: 0;">
                    @if (!empty($creator->profile_image))
                        <div
                            style="width: clamp(76px, 18vw, 112px); aspect-ratio: 1 / 1; border-radius: 999px; padding: 4px; background: linear-gradient(135deg, #fff, #fff); flex-shrink: 0;">
                            <img src="{{ $creator->profile_image }}" alt="{{ $creator->account_name }}"
                                style="width: 100%; height: 100%; border-radius: 999px; object-fit: cover; object-position: top; background: #fff; display: block;">
                        </div>
                    @endif

                    <div style="min-width: 0; flex: 1 1 240px;">
                        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 2px; flex-wrap: wrap;">
                            <span
                                style="font-size: clamp(1.15rem, 3vw, 1.5rem); font-weight: 800; color: #0f172a; line-height: 1.25; overflow-wrap: anywhere;">
                                {{ $creator->account_name }}
                            </span>
                        </div>

                        @if (!empty($creator->handle))
                            <div style="font-size: 0.92rem; color: #64748b; margin-bottom: 10px; overflow-wrap: anywhere;">
                                {{ $creator->handle }}
                            </div>
                        @endif

                        <p
                            style="margin: 0; font-size: 0.95rem; color: #1e293b; white-space: pre-line; line-height: 1.65; overflow-wrap: anywhere;">
                            {{ $creator->overview }}
                        </p>
                    </div>
                </div>
            </section>

            {{-- 3. 新着情報と SCHEDULE を横並び --}}
            <section id="schedule-news-section" class="mb-4" aria-label="新着情報とスケジュール">
                <div class="row g-4">
                    {{-- 左：新着情報（箇条書き） --}}
                    <div class="col-lg-6 d-flex flex-column">
                        @if (auth()->check() && (int) auth()->id() === (int) $creator->id)
                            <div class="d-flex justify-content-end mb-2">
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3"
                                    data-bs-toggle="modal" data-bs-target="#addNewsModal">
                                    <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>追加
                                </button>
                            </div>
                        @endif

                        <div class="vt-section-card p-4 flex-grow-1 mb-0">
                            <h2 class="vt-section-title">
                                <span class="vt-section-badge"><i class="bi bi-megaphone" aria-hidden="true"></i></span>
                                新着情報
                            </h2>

                            @if (!empty($creator->news))
                                <ul class="vt-news-list mb-0">
                                    @foreach ($creator->news as $index => $item)
                                        <li class="d-flex align-items-center justify-content-between gap-2">
                                            <div>
                                                @if (!empty($item['date']))
                                                    <span class="vt-news-date">{{ $item['date'] }}</span>
                                                @endif
                                                <span>{{ $item['text'] ?? $item }}</span>
                                            </div>

                                            @if (auth()->check() && (int) auth()->id() === (int) $creator->id)
                                                <div class="d-flex align-items-center gap-1 flex-shrink-0">
                                                    <button type="button" class="btn btn-sm btn-outline-secondary"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editNewsModal-{{ $item['id'] }}">
                                                        編集
                                                    </button>

                                                    <form method="POST"
                                                        action="{{ route('creators.news.destroy', [$creator->id, $item['id']]) }}"
                                                        onsubmit="return confirm('この新着情報を削除しますか？');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                                            削除
                                                        </button>
                                                    </form>
                                                </div>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <ul class="vt-news-list mb-0">
                                    <li class="text-secondary">現在、新着情報はありません。</li>
                                </ul>
                            @endif
                        </div>
                    </div>

                    {{-- 右：SCHEDULE（カレンダー） --}}
                    <div class="col-lg-6 d-flex flex-column">
                        @if (auth()->check() && (int) auth()->id() === (int) $creator->id)
                            <div class="d-flex justify-content-end mb-2">
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3"
                                    data-bs-toggle="modal" data-bs-target="#addScheduleModal">
                                    <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>追加
                                </button>
                            </div>
                        @endif

                        <div class="vt-section-card p-4 flex-grow-1 mb-0">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h2 class="vt-section-title mb-0">
                                    <span class="vt-section-badge"><i class="bi bi-calendar3" aria-hidden="true"></i></span>
                                    スケジュール
                                </h2>
                                <div class="d-flex align-items-center gap-2">
                                    <a class="btn btn-sm btn-outline-primary"
                                        href="{{ route('creators.show', ['creator' => $creator->id, 'year' => $currentMonth->copy()->subMonth()->year, 'month' => $currentMonth->copy()->subMonth()->month]) }}"
                                        aria-label="前月"><i class="bi bi-chevron-left" aria-hidden="true"></i></a>
                                    <span class="fw-bold text-primary">{{ $year }}年 {{ $month }}月</span>
                                    <a class="btn btn-sm btn-outline-primary"
                                        href="{{ route('creators.show', ['creator' => $creator->id, 'year' => $currentMonth->copy()->addMonth()->year, 'month' => $currentMonth->copy()->addMonth()->month]) }}"
                                        aria-label="翌月"><i class="bi bi-chevron-right" aria-hidden="true"></i></a>
                                </div>
                            </div>

                            {{-- ここから下はそのまま --}}

                            <div class="vt-calendar-grid" role="table"
                                aria-label="{{ $year }}年{{ $month }}月のスケジュール">
                                <div class="vt-calendar-dow is-sun">日</div>
                                <div class="vt-calendar-dow">月</div>
                                <div class="vt-calendar-dow">火</div>
                                <div class="vt-calendar-dow">水</div>
                                <div class="vt-calendar-dow">木</div>
                                <div class="vt-calendar-dow">金</div>
                                <div class="vt-calendar-dow is-sat">土</div>

                                @for ($i = 0; $i < $firstDayOfWeek; $i++)
                                    <div class="vt-calendar-day is-empty" aria-hidden="true"></div>
                                @endfor

                                @for ($day = 1; $day <= $daysInMonth; $day++)
                                    @php
                                        $daySchedules = $calendarSchedules[$day] ?? [];
                                        $eventLabel = $events[$day] ?? null;
                                        $hasSchedule = count($daySchedules) > 0 || $eventLabel;
                                    @endphp
                                    <div class="vt-calendar-day {{ $hasSchedule ? 'has-event' : '' }}">
                                        <span>{{ $day }}</span>
                                        @if (count($daySchedules))
                                            @foreach ($daySchedules as $schedule)
                                                @php
                                                    $scheduleType = $schedule['type'] ?? 'other';
                                                    $typeLabels = [
                                                        'game' => 'ゲーム配信',
                                                        'live' => 'LIVE',
                                                        'radio' => 'ラジオ',
                                                        'event' => 'イベント',
                                                        'annivers' => '記念日',
                                                        'other' => 'その他',
                                                    ];
                                                    $typeLabel = $typeLabels[$scheduleType] ?? 'その他';
                                                @endphp
                                                <button type="button"
                                                    class="vt-event-tag vt-event-tag--{{ array_key_exists($scheduleType, $typeLabels) ? $scheduleType : 'other' }}"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#scheduleDetailModal-{{ $schedule['id'] }}"
                                                    aria-label="{{ $typeLabel }}の予定詳細を表示">
                                                    {{ $typeLabel }}
                                                </button>
                                            @endforeach
                                        @elseif ($eventLabel)
                                            <span class="vt-event-tag"
                                                title="{{ $eventLabel }}">{{ $eventLabel }}</span>
                                        @endif
                                    </div>
                                @endfor
                            </div>

                            @foreach (collect($calendarSchedules)->flatten(1) as $schedule)
                                @php
                                    $scheduleType = $schedule['type'] ?? 'other';
                                    $typeLabels = [
                                        'game' => 'ゲーム配信',
                                        'live' => 'LIVE',
                                        'radio' => 'ラジオ',
                                        'event' => 'イベント',
                                        'annivers' => '記念日',
                                        'other' => 'その他',
                                    ];
                                    $typeLabel = $typeLabels[$scheduleType] ?? 'その他';
                                @endphp
                                <div class="modal fade" id="scheduleDetailModal-{{ $schedule['id'] }}" tabindex="-1"
                                    aria-labelledby="scheduleDetailModalLabel-{{ $schedule['id'] }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h2 class="modal-title fs-5" id="scheduleDetailModalLabel-{{ $schedule['id'] }}">
                                                    {{ $typeLabel }}
                                                </h2>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="閉じる"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="fw-bold mb-2">{{ $schedule['title'] }}</p>
                                                <p class="text-muted mb-2">
                                                    {{ \Carbon\Carbon::parse($schedule['date'])->format('Y年n月j日') }}
                                                    @if (!empty($schedule['time']))・{{ $schedule['time'] }}@endif
                                                </p>
                                                @if (!empty($schedule['description']))
                                                    <div class="text-break">{{ $schedule['description'] }}</div>
                                                @else
                                                    <p class="text-muted mb-0">詳細はありません。</p>
                                                @endif
                                            </div>
                                            @if (auth()->check() && (int) auth()->id() === (int) $creator->id)
                                                <div class="modal-footer">
                                                    <form method="POST"
                                                        action="{{ route('creators.schedules.destroy', [$creator->id, $schedule['id']]) }}"
                                                        onsubmit="return confirm('このスケジュールを削除しますか？');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <input type="hidden" name="year" value="{{ $year }}">
                                                        <input type="hidden" name="month" value="{{ $month }}">
                                                        <button type="submit" class="btn btn-outline-danger">削除</button>
                                                    </form>
                                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                                        data-bs-target="#editScheduleModal-{{ $schedule['id'] }}">
                                                        編集する
                                                    </button>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>

            {{-- 4. VIDEO カルーセル --}}
            <section class="video-section" aria-label="おすすめのYouTube動画">
                <h2 class="video-heading">VIDEO <span>動画紹介</span></h2>

                <div class="carousel-wrapper">
                    <button type="button" class="carousel-btn prev" aria-label="前の動画">&lsaquo;</button>

                    <div class="carousel-track" id="videoCarousel">
                        @foreach ($videos as $video)
                            <div class="carousel-card">
                                <div class="thumb-box">
                                    <img src="{{ $video['thumbnail'] ?? 'https://img.youtube.com/vi/O6hT_KCkz60/hqdefault.jpg' }}"
                                        alt="{{ $video['title'] ?? '動画サムネイル' }}">
                                </div>
                                <p class="video-title">{{ $video['title'] ?? '動画タイトル' }}</p>
                            </div>
                        @endforeach
                    </div>

                    <button type="button" class="carousel-btn next" aria-label="次の動画">&rsaquo;</button>
                </div>
            </section>

            {{-- 5. YouTube・X・Instagram 横並びボタン --}}
            <section class="vt-section-card p-4" aria-label="公式SNSリンク">
                <h2 class="vt-section-title">
                    <span class="vt-section-badge" style="width: auto; padding: 0 10px; gap: 4px;">
                        <i class="bi bi-laptop" aria-hidden="true"></i>
                        <i class="bi bi-phone" aria-hidden="true"></i>
                    </span>
                    公式リンク
                </h2>
                <div class="row g-3">
                    <div class="col-sm-4">
                        <a href="{{ $creator->youtube_url ?? 'https://www.youtube.com/' }}" target="_blank"
                            rel="noopener noreferrer" class="vt-sns-btn vt-btn-youtube w-100">
                            <i class="bi bi-youtube fs-5" aria-hidden="true"></i>
                            <span>YouTube</span>
                        </a>
                    </div>
                    <div class="col-sm-4">
                        <a href="{{ $creator->x_url ?? 'https://x.com/' }}" target="_blank" rel="noopener noreferrer"
                            class="vt-sns-btn vt-btn-x w-100">
                            <i class="bi bi-twitter-x fs-5" aria-hidden="true"></i>
                            <span>X</span>
                        </a>
                    </div>
                    <div class="col-sm-4">
                        <a href="{{ $creator->instagram_url ?? 'https://www.instagram.com/' }}" target="_blank"
                            rel="noopener noreferrer" class="vt-sns-btn vt-btn-instagram w-100">
                            <i class="bi bi-instagram fs-5" aria-hidden="true"></i>
                            <span>Instagram</span>
                        </a>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const track = document.getElementById('videoCarousel');
            const prevBtn = document.querySelector('.carousel-btn.prev');
            const nextBtn = document.querySelector('.carousel-btn.next');

            if (!track || !prevBtn || !nextBtn) return;

            const cards = track.querySelectorAll('.carousel-card');

            // 2枚目を最初から真ん中に持ってくる処理
            const centerSecondCard = () => {
                if (cards.length < 2) return;
                const secondCard = cards[1];
                const targetLeft = secondCard.offsetLeft - (track.clientWidth - secondCard.clientWidth) / 2;
                track.scrollTo({
                    left: targetLeft,
                    behavior: 'instant'
                });
            };

            window.addEventListener('load', centerSecondCard);
            centerSecondCard();

            const getStep = () => {
                if (!cards.length) return 400;
                const gap = parseFloat(getComputedStyle(track).gap) || 24;
                return cards[0].getBoundingClientRect().width + gap;
            };

            prevBtn.addEventListener('click', () => {
                track.scrollBy({
                    left: -getStep(),
                    behavior: 'smooth'
                });
            });

            nextBtn.addEventListener('click', () => {
                track.scrollBy({
                    left: getStep(),
                    behavior: 'smooth'
                });
            });
        });
    </script>
    {{-- 新着情報 追加モーダル --}}
    <div class="modal fade" id="addNewsModal" tabindex="-1" aria-labelledby="addNewsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="{{ route('creators.news.store', $creator->id) }}">
                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title" id="addNewsModalLabel">新着情報を追加</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="閉じる"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="newsDate" class="form-label">日付</label>
                            <input type="date" id="newsDate" name="date" class="form-control"
                                value="{{ old('date', now()->format('Y-m-d')) }}">
                        </div>

                        <div class="mb-3">
                            <label for="newsText" class="form-label">内容</label>
                            <textarea id="newsText" name="text" rows="3" class="form-control" required
                                placeholder="例：新しい配信スケジュールを公開しました">{{ old('text') }}</textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">キャンセル</button>
                        <button type="submit" class="btn btn-primary">保存する</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- 編集modal --}}
    @if (!empty($creator->news) && auth()->check() && (int) auth()->id() === (int) $creator->id)
        @foreach ($creator->news as $index => $item)
            <div class="modal fade" id="editNewsModal-{{ $item['id'] }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <form class="modal-content" method="POST"
                        action="{{ route('creators.news.update', [$creator->id, $item['id']]) }}">
                        @csrf
                        @method('PATCH')
                        <div class="modal-header">
                            <h5 class="modal-title">新着情報を編集</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="閉じる"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">日付</label>
                                <input type="date" name="date" class="form-control"
                                    value="{{ $item['date'] ?? '' }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">内容</label>
                                <textarea name="text" rows="3" class="form-control" required>{{ $item['text'] ?? '' }}</textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary"
                                data-bs-dismiss="modal">キャンセル</button>
                            <button type="submit" class="btn btn-primary">更新</button>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach
    @endif

    {{-- スケジュール 追加モーダル --}}
    <div class="modal fade" id="addScheduleModal" tabindex="-1" aria-labelledby="addScheduleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="{{ route('creators.schedules.store', $creatorId) }}">
                    @csrf
                    <input type="hidden" name="year" value="{{ $year }}">
                    <input type="hidden" name="month" value="{{ $month }}">

                    <div class="modal-header">
                        <h5 class="modal-title" id="addScheduleModalLabel">
                            スケジュールを追加
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="閉じる">
                        </button>
                    </div>

                    <div class="modal-body">
                        {{-- 日付 --}}
                        <div class="mb-3">
                            <label for="scheduleDate" class="form-label">
                                日付
                            </label>
                            <input type="date" id="scheduleDate" name="date" class="form-control"
                                value="{{ old('date', now()->format('Y-m-d')) }}" required>
                        </div>

                        {{-- 種類 --}}
                        <div class="mb-3">
                            <label for="scheduleType" class="form-label">
                                種類
                            </label>
                            <select id="scheduleType" name="type" class="form-select" required>
                                <option value="" selected disabled hidden>選択してください</option>
                                <option value="game">ゲーム配信</option>
                                <option value="live">LIVE</option>
                                <option value="radio">ラジオ</option>
                                <option value="event">イベント</option>
                                <option value="annivers">記念日</option>
                                <option value="other">その他</option>
                            </select>
                        </div>

                        {{-- タイトル --}}
                        <div class="mb-3">
                            <label for="scheduleTitle" class="form-label">
                                タイトル
                            </label>
                            <input type="text" id="scheduleTitle" name="title" class="form-control"
                                placeholder="例：マイクラ配信" value="{{ old('title') }}" required>
                        </div>

                        {{-- 時間 --}}
                        <div class="mb-3">
                            <label for="scheduleTime" class="form-label">
                                時間
                            </label>
                            <input type="time" id="scheduleTime" name="time" class="form-control"
                                value="{{ old('time') }}">
                        </div>

                        {{-- 詳細 --}}
                        <div class="mb-3">
                            <label for="scheduleDescription" class="form-label">
                                詳細
                            </label>
                            <textarea id="scheduleDescription" name="description" rows="3" class="form-control"
                                placeholder="例：20時からYouTubeで配信します">{{ old('description') }}</textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            キャンセル
                        </button>
                        <button type="submit" class="btn btn-primary">
                            保存する
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- スケジュール 編集モーダル --}}
    @if (!empty($creator->schedules) && auth()->check() && (int) auth()->id() === (int) $creator->id)
        @foreach ($creator->schedules as $item)
            <div class="modal fade" id="editScheduleModal-{{ $item['id'] }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <form class="modal-content" method="POST"
                        action="{{ route('creators.schedules.update', [$creator->id, $item['id']]) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="year" value="{{ $year }}">
                        <input type="hidden" name="month" value="{{ $month }}">

                        <div class="modal-header">
                            <h5 class="modal-title">
                                スケジュールを編集
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="閉じる">
                            </button>
                        </div>

                        <div class="modal-body">
                            {{-- 日付 --}}
                            <div class="mb-3">
                                <label class="form-label">
                                    日付
                                </label>
                                <input type="date" name="date" class="form-control"
                                    value="{{ $item['date'] ?? '' }}" required>
                            </div>

                            {{-- 種類 --}}
                            <div class="mb-3">
                                <label class="form-label">
                                    種類
                                </label>
                                <select name="type" class="form-select" required>
                                    <option value="game" {{ ($item['type'] ?? '') === 'game' ? 'selected' : '' }}>
                                        ゲーム配信
                                    </option>
                                    <option value="live" {{ ($item['type'] ?? '') === 'live' ? 'selected' : '' }}>
                                        LIVE
                                    </option>
                                    <option value="radio" {{ ($item['type'] ?? '') === 'radio' ? 'selected' : '' }}>
                                        ラジオ
                                    </option>
                                    <option value="event" {{ ($item['type'] ?? '') === 'event' ? 'selected' : '' }}>
                                        イベント
                                    </option>
                                    <option value="annivers" {{ ($item['type'] ?? '') === 'annivers' ? 'selected' : '' }}>
                                        記念日
                                    </option>
                                    <option value="other" {{ ($item['type'] ?? '') === 'other' ? 'selected' : '' }}>
                                        その他
                                    </option>
                                </select>
                            </div>

                            {{-- タイトル --}}
                            <div class="mb-3">
                                <label class="form-label">
                                    タイトル
                                </label>
                                <input type="text" name="title" class="form-control"
                                    value="{{ $item['title'] ?? '' }}" required>
                            </div>

                            {{-- 時間 --}}
                            <div class="mb-3">
                                <label class="form-label">
                                    時間
                                </label>
                                <input type="time" name="time" class="form-control"
                                    value="{{ $item['time'] ?? '' }}">
                            </div>

                            {{-- 詳細 --}}
                            <div class="mb-3">
                                <label class="form-label">
                                    詳細
                                </label>
                                <textarea name="description" rows="3" class="form-control">{{ $item['description'] ?? '' }}</textarea>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                キャンセル
                            </button>
                            <button type="submit" class="btn btn-primary">
                                更新
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach
    @endif
@endsection
