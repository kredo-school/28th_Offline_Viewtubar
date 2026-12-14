<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>

    {{-- Bootstrap 5 & Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @vite(['resources/css/style.css'])

    @php
        $language = $language ?? (request('lang') === 'en' ? 'en' : 'ja');
        $copy =
            $copy ??
            ($language === 'en'
                ? [
                    'language' => 'Language',
                    'register' => 'Sign Up',
                ]
                : [
                    'language' => '言語',
                    'register' => 'アカウント登録',
                ]);

        $creator = $creator ?? (object) [
            'id' => 1,
            'account_name' => 'ピクセルクラブ',
            'category_name' => 'ゲーム',
            'catchphrase' => '好きが、つながる。次の企画が、生まれる。',
            'hero_image' => null,
            'overview' => 'ゲーム実況や企画動画を中心に活動するクリエイター／チームの概要欄です。個人ごとの紹介ではなく、チャンネル全体の活動方針や配信スタイル、コラボやお問い合わせの案内をまとめています。',
            'news' => [
                ['date' => '2026.12.10', 'text' => '新作コラボ企画動画を公開しました！'],
                ['date' => '2026.12.03', 'text' => '12月の配信スケジュールを更新しました。'],
                ['date' => '2026.11.25', 'text' => 'オリジナルグッズの予約受付を開始しました。'],
            ],
            'schedule_year' => 2026,
            'schedule_month' => 12,
            'schedule_events' => [
                7  => '配信',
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

        $year = $creator->schedule_year ?? now()->year;
        $month = $creator->schedule_month ?? now()->month;
        $firstDayOfWeek = (int) \Carbon\Carbon::create($year, $month, 1)->dayOfWeek;
        $daysInMonth = \Carbon\Carbon::create($year, $month, 1)->daysInMonth;
        $events = $creator->schedule_events ?? [];
        $videos = $creator->videos ?? [];
    @endphp

    <style>
        body {
            background-color: #f8fafc;
        }

        .creator-detail-page {
            --vt-blue: #0d6efd;
            --vt-blue-dark: #0052cc;
            --vt-blue-soft: #eef5ff;
            --vt-border: #dbeafe;
            --vt-ink: #0f172a;
            --vt-muted: #475569;
            color: var(--vt-ink);
        }

        .vt-section-card {
            background: #ffffff;
            border: 1.5px solid var(--vt-border);
            border-radius: 20px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        }

        /* 1. メイン画面（ヒーロー） */
        .vt-hero-box {
            background: linear-gradient(135deg, #e0f2fe 0%, #eff6ff 55%, #ffffff 100%);
            border: 2px solid #bfdbfe;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 12px 28px rgba(13, 110, 253, 0.08);
        }

        .vt-hero-media {
            min-height: 360px;
            max-height: 520px;
            background: linear-gradient(135deg, #dbeafe, #bae6fd);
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

        /* 3. 新着情報 */
        .vt-news-list {
            list-style: disc;
            padding-left: 1.25rem;
            margin-bottom: 0;
        }

        .vt-news-list li {
            padding: 0.55rem 0;
            border-bottom: 1px dashed #e2e8f0;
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

        .vt-calendar-dow.is-sun { color: #dc2626; }
        .vt-calendar-dow.is-sat { color: #2563eb; }

        .vt-calendar-day {
            min-height: 52px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 4px;
            background-color: #ffffff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            font-size: 0.85rem;
        }

        .vt-calendar-day.is-empty {
            background-color: #f8fafc;
            border-style: dashed;
            border-color: #e2e8f0;
        }

        .vt-calendar-day.has-event {
            background-color: #eff6ff;
            border-color: #93c5fd;
            font-weight: 700;
        }

        .vt-event-tag {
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

        /* 4. VIDEO カルーセル */
        .video-section {
            padding: 40px 0;
            overflow: hidden;
        }

        .video-heading {
            text-align: center;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: 0.08em;
            margin-bottom: 24px;
        }

        .video-heading span {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-top: 4px;
        }

        .carousel-wrapper {
            position: relative;
            max-width: 1100px;
            margin: 0 auto;
        }

        .carousel-track {
            display: flex;
            gap: 24px;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            scroll-behavior: smooth;
            padding: 8px 22%;
            scrollbar-width: none;
        }

        .carousel-track::-webkit-scrollbar {
            display: none;
        }

        .carousel-card {
            flex: 0 0 100%;
            scroll-snap-align: center;
            color: #111;
            display: block;
            user-select: none;
        }

        @media (min-width: 768px) {
            .carousel-card {
                flex: 0 0 58%;
            }
        }

        .thumb-box {
            width: 100%;
            aspect-ratio: 16 / 9;
            overflow: hidden;
            border-radius: 6px;
            background: #1a2234;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.12);
        }

        .thumb-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.25s ease;
        }

        .carousel-card:hover .thumb-box img {
            transform: scale(1.03);
        }

        .video-title {
            margin-top: 12px;
            font-size: 15px;
            font-weight: 700;
            line-height: 1.5;
            text-align: center;
        }

        .carousel-btn {
            position: absolute;
            top: calc(50% - 24px);
            transform: translateY(-50%);
            z-index: 10;
            width: 44px;
            height: 44px;
            border: none;
            background: rgba(255, 255, 255, 0.85);
            border-radius: 999px;
            color: #111;
            font-size: 30px;
            line-height: 1;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.12);
            opacity: 0.85;
            transition: opacity 0.2s ease, transform 0.2s ease;
        }

        .carousel-btn:hover {
            opacity: 1;
        }

        .carousel-btn.prev {
            left: 15%;
        }

        .carousel-btn.next {
            right: 15%;
        }

        @media (max-width: 767px) {
            .carousel-track {
                padding: 8px 10%;
                gap: 16px;
            }

            .carousel-btn.prev {
                left: calc(10% - 18px);
                width: 36px;
                height: 36px;
                font-size: 24px;
            }

            .carousel-btn.next {
                right: calc(10% - 18px);
                width: 36px;
                height: 36px;
                font-size: 24px;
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
    </style>
</head>

<body>
    {{-- 一般ユーザー専用ヘッダー：言語のすぐ横に「アカウント登録」 --}}
    <header class="bg-white border-bottom">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
            <a href="{{ url('/') . ($language === 'en' ? '?lang=en' : '') }}" class="fs-4 fw-bold text-decoration-none">
                <span aria-hidden="true">▶</span> ViewTubar
            </a>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <div class="dropdown">
                    <button type="button" id="languageDropdownButton"
                        class="btn btn-outline-primary dropdown-toggle d-inline-flex align-items-center gap-1"
                        data-bs-toggle="dropdown" aria-expanded="false" aria-label="{{ $copy['language'] }}">
                        <i class="bi bi-globe fs-5" aria-hidden="true"></i>
                        <span class="small fw-semibold">{{ strtoupper($language) }}</span>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="languageDropdownButton">
                        <li>
                            <a href="{{ request()->fullUrlWithQuery(['lang' => 'ja']) }}" lang="ja"
                                class="dropdown-item {{ $language === 'ja' ? 'active' : '' }}"
                                @if ($language === 'ja') aria-current="true" @endif>
                                日本語
                            </a>
                        </li>
                        <li>
                            <a href="{{ request()->fullUrlWithQuery(['lang' => 'en']) }}" lang="en"
                                class="dropdown-item {{ $language === 'en' ? 'active' : '' }}"
                                @if ($language === 'en') aria-current="true" @endif>
                                English
                            </a>
                        </li>
                    </ul>
                </div>

                @if (\Illuminate\Support\Facades\Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-primary rounded-pill px-3 fw-semibold">
                        {{ $copy['register'] }}
                    </a>
                @endif
            </div>
        </div>
    </header>

    <main class="py-4">
        <div class="container creator-detail-page">
            {{-- <div class="mb-3">
                <a href="{{ url('/') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                    <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> 一覧に戻る
                </a>
            </div> --}}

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
            </section>

            {{-- 2. プロフィール（概要欄） --}}
            <section id="overview-section" class="vt-section-card p-4 p-md-5 mb-4" aria-label="プロフィール概要">
                <h2 class="vt-section-title">
                    <span class="vt-section-badge"><i class="bi bi-card-text" aria-hidden="true"></i></span>
                    プロフィール（概要欄）
                </h2>
                <p class="mb-0 lh-lg" style="white-space: pre-line;">{{ $creator->overview }}</p>
            </section>

            {{-- 3. 新着情報と SCHEDULE を横並び --}}
            <section id="schedule-news-section" class="mb-4" aria-label="新着情報とスケジュール">
                <div class="row g-4">
                    {{-- 左：新着情報 --}}
                    <div class="col-lg-6">
                        <div class="vt-section-card p-4 h-100">
                            <h2 class="vt-section-title">
                                <span class="vt-section-badge"><i class="bi bi-megaphone" aria-hidden="true"></i></span>
                                新着情報
                            </h2>

                            @if (!empty($creator->news))
                                <ul class="vt-news-list">
                                    @foreach ($creator->news as $item)
                                        <li>
                                            @if (!empty($item['date']))
                                                <span class="vt-news-date">{{ $item['date'] }}</span>
                                            @endif
                                            <span>{{ $item['text'] ?? $item }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <ul class="vt-news-list">
                                    <li class="text-secondary">現在、新着情報はありません。</li>
                                </ul>
                            @endif
                        </div>
                    </div>

                    {{-- 右：SCHEDULE（カレンダー） --}}
                    <div class="col-lg-6">
                        <div class="vt-section-card p-4 h-100">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h2 class="vt-section-title mb-0">
                                    <span class="vt-section-badge"><i class="bi bi-calendar3" aria-hidden="true"></i></span>
                                    SCHEDULE
                                </h2>
                                <span class="fw-bold text-primary">{{ $year }}年 {{ $month }}月</span>
                            </div>

                            <div class="vt-calendar-grid" role="table" aria-label="{{ $year }}年{{ $month }}月のスケジュール">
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
                                    @php $eventLabel = $events[$day] ?? null; @endphp
                                    <div class="vt-calendar-day {{ $eventLabel ? 'has-event' : '' }}">
                                        <span>{{ $day }}</span>
                                        @if ($eventLabel)
                                            <span class="vt-event-tag" title="{{ $eventLabel }}">{{ $eventLabel }}</span>
                                        @endif
                                    </div>
                                @endfor
                            </div>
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
                    <span class="vt-section-badge"><i class="bi bi-share" aria-hidden="true"></i></span>
                    公式リンク
                </h2>
                <div class="row g-3">
                    <div class="col-sm-4">
                        <a href="{{ $creator->youtube_url ?? 'https://www.youtube.com/' }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="vt-sns-btn vt-btn-youtube w-100">
                            <i class="bi bi-youtube fs-5" aria-hidden="true"></i>
                            <span>YouTube</span>
                        </a>
                    </div>
                    <div class="col-sm-4">
                        <a href="{{ $creator->x_url ?? 'https://x.com/' }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="vt-sns-btn vt-btn-x w-100">
                            <i class="bi bi-twitter-x fs-5" aria-hidden="true"></i>
                            <span>X</span>
                        </a>
                    </div>
                    <div class="col-sm-4">
                        <a href="{{ $creator->instagram_url ?? 'https://www.instagram.com/' }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="vt-sns-btn vt-btn-instagram w-100">
                            <i class="bi bi-instagram fs-5" aria-hidden="true"></i>
                            <span>Instagram</span>
                        </a>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const track = document.getElementById('videoCarousel');
            const prevBtn = document.querySelector('.carousel-btn.prev');
            const nextBtn = document.querySelector('.carousel-btn.next');

            if (!track || !prevBtn || !nextBtn) return;

            const getStep = () => {
                const card = track.querySelector('.carousel-card');
                if (!card) return 400;
                const gap = parseFloat(getComputedStyle(track).gap) || 24;
                return card.getBoundingClientRect().width + gap;
            };

            prevBtn.addEventListener('click', () => {
                track.scrollBy({ left: -getStep(), behavior: 'smooth' });
            });

            nextBtn.addEventListener('click', () => {
                track.scrollBy({ left: getStep(), behavior: 'smooth' });
            });
        });
    </script>
</body>

</html>