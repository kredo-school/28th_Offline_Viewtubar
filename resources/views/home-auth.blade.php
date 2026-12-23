{{-- @extends('layouts.app')

@section('content') --}}
@php
    // URLに ?lang=en があるときに英語を表示する。
    $language = (request()->query()['lang'] ?? null) === 'en' ? 'en' : 'ja';
    $copy = [
        'ja' => [
            'language' => '表示言語',
            'login' => 'クリエイターログイン',
            'intro' => 'ViewTubarの紹介',
            'tagline' => '好きが、つながる。次の企画が、生まれる。',
            'intro_text' => 'お気に入りのクリエイターを見つけて、公式サイトへ。グループの垣根を越えて、もっと面白く。',
            'for_creators' => 'クリエイター向け',
            'creator_title' => 'あなたの「公式」を、かんたんに。',
            'template_text' => '3つのテンプレートからサイト作成',
            'create_site' => '自分のサイトをつくる',
            'search_title' => 'クリエイターを探す',
            'search_text' => '気になるチャンネルや公式リンクを見つけよう',
            'keyword' => 'チャンネル名・キーワード',
            'search' => '検索',
            'all' => 'すべて',
            'directory' => 'クリエイター一覧',
            'view_profile' => 'Websiteを訪れる',
        ],
        'en' => [
            'language' => 'Display language',
            'login' => 'Creator Login',
            'intro' => 'About ViewTubar',
            'tagline' => 'Find your people. Start your next project.',
            'intro_text' =>
                'Discover your favorite creators, visit their official sites, and connect across communities.',
            'for_creators' => 'For creators',
            'creator_title' => 'An official site of your own, made simple.',
            'template_text' => 'Choose from three templates to create your site.',
            'create_site' => 'Create Your Site',
            'search_title' => 'Find Creators',
            'search_text' => 'Discover channels and find their official links.',
            'keyword' => 'Channel name or keyword',
            'search' => 'Search',
            'all' => 'All',
            'directory' => 'Creator Directory',
            'view_profile' => 'Visit Website',
        ],
    ][$language];

    $selectedCategory = request()->query('category');
    $categoryItems = $categories ?? collect();
    $creatorItems = $creators ?? collect();
@endphp

<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'ViewTubar') }}</title>

    <!-- Fonts & Icons -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito:400,600,700,800" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@700;900&display=swap" rel="stylesheet">
    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        /* white-mode */
        body {
            background-color: #f4f8ff;
            font-family: "Hiragino Kaku Gothic ProN", "Yu Gothic", "Meiryo", "Nunito", sans-serif;
            color: #1e293b;
        }

        /* 光るバブル） */
        .hero-bubble {
            position: absolute;
            border-radius: 50%;
            background: radial-gradient(circle at 30% 30%, rgba(255, 255, 255, 0.55), rgba(255, 255, 255, 0.05));
            pointer-events: none;
            z-index: 0;
            animation: floatY 5s ease-in-out infinite;
        }

        .hero-bubble.slow {
            animation-duration: 7s;
            animation-delay: 1s;
        }

        @keyframes floatY {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        /* 少し大きめのキラキラ */
        .sparkle-lg {
            position: absolute;
            color: rgba(255, 255, 255, 0.92);
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.8);
            pointer-events: none;
            z-index: 0;
            animation: twinkle 2.4s ease-in-out infinite;
        }

        /* banner 雲*/
        .banner-blob-left-top {
            position: absolute;
            top: -60px;
            left: -50px;
            width: 300px;
            height: 200px;
            background: radial-gradient(circle at 60% 40%, rgba(255, 255, 255, 0.16), rgba(30, 64, 175, 0.25));
            border-radius: 42% 58% 65% 35% / 45% 40% 60% 55%;
            pointer-events: none;
            z-index: 0;
        }

        .banner-blob-left-bottom {
            position: absolute;
            bottom: -70px;
            left: -20px;
            width: 240px;
            height: 160px;
            background: rgba(15, 23, 42, 0.12);
            border-radius: 60% 40% 35% 65% / 55% 60% 40% 45%;
            pointer-events: none;
            z-index: 0;

        }

        .banner-blob-right {
            position: absolute;
            bottom: -90px;
            right: -40px;
            width: 360px;
            height: 280px;
            background: rgba(125, 211, 252, 0.22);
            border-radius: 50% 50% 30% 70% / 60% 40% 60% 40%;
            pointer-events: none;
            z-index: 0;
        }

        .banner {
            position: relative;
            overflow: hidden;
            background: linear-gradient(120deg, #0b57d0 0%, #1d7cf2 50%, #3ec7ff 100%);
            color: #fff;
        }

        .banner::before {
            content: "";
            position: absolute;
            top: -40%;
            right: -5%;
            width: 480px;
            height: 480px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.22) 0%, rgba(255, 255, 255, 0) 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .banner-deco {
            position: absolute;
            color: rgba(255, 255, 255, 0.35);
            pointer-events: none;
            z-index: 0;
            user-select: none;
        }

        /* キラキラ */
        .sparkle {
            position: absolute;
            color: rgba(255, 255, 255, 0.85);
            pointer-events: none;
            z-index: 0;
            animation: twinkle 2.8s ease-in-out infinite;
        }

        .sparkle.delay-1 {
            animation-delay: 0.9s;
        }

        .sparkle.delay-2 {
            animation-delay: 1.8s;
        }

        @keyframes twinkle {

            0%,
            100% {
                transform: scale(0.85);
                opacity: 0.5;
            }

            50% {
                transform: scale(1.2);
                opacity: 1;
            }
        }

        .banner-badge {
            background: linear-gradient(90deg, #22d3ee, #38bdf8);
            color: #ffff;
            font-weight: 800;
            letter-spacing: 0.04em;
            box-shadow: 0 2px 10px rgba(34, 211, 238, 0.35);
        }

        .glass-card {
            position: relative;
            z-index: 2;
            background: rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            box-shadow: 0 12px 30px rgba(11, 87, 208, 0.22);
        }

        .btn-banner-cta {
            background: linear-gradient(90deg, #1d7cf2, #2bb5ff);
            border: none;
            color: #fff;
            font-weight: 700;
            border-radius: 12px;
            padding: 10px 16px;
            box-shadow: 0 4px 12px rgba(29, 124, 242, 0.35);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn-banner-cta:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(29, 124, 242, 0.45);
        }

        /* search-area */
        .search-area {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #f0f7ff 0%, #e6f2ff 50%, #eef4ff 100%);
            border: 1px solid #d9e8ff;
            border-radius: 20px;
            box-shadow: 0 6px 20px rgba(13, 110, 253, 0.06);
        }

        .search-title {
            font-family: 'Noto Sans JP', sans-serif;
            letter-spacing: 0.02em;
            display: inline-block;
            font-weight: 900;
        }

        .search-title-text {
            background: linear-gradient(90deg, #0ea5e9 0%, #3b82f6 40%, #8b5cf6 72%, #ec4899 100%);
            background-clip: text;
            color: transparent;
            font-weight: 900;
        }

        .search-bar-glow {
            max-width: 600px;
            margin: 0 auto;
            padding: 2.5px;
            border-radius: 12px;
            background: linear-gradient(90deg, #38bdf8, #818cf8, #f472b6, #fbbf24, #38bdf8);
            background-size: 200% auto;
            box-shadow: 0 6px 18px rgba(56, 189, 248, 0.2);
        }

        .search-bar-inner {
            background: #fff;
            border-radius: 10px;
            padding: 4px 6px 4px 16px;
        }

        .search-bar-inner input:focus {
            box-shadow: none;
        }

        .btn-search-grad {
            background: linear-gradient(90deg, #1d7cf2, #36a3ff);
            border: none;
            color: #fff;
            font-weight: 700;
            border-radius: 8px;
            padding: 6px 22px;
        }

        .btn-search-grad:hover {
            color: #fff;
            opacity: 0.92;
        }

        /* category-button */
        .category-pill {
            border-radius: 999px;
            padding: 7px 18px;
            font-size: 0.88rem;
            font-weight: 700;
            transition: all 0.15s ease;
        }

        .category-pill.active-pill {
            background: linear-gradient(90deg, #0d6efd, #2b8dff);
            color: #fff;
            box-shadow: 0 4px 10px rgba(13, 110, 253, 0.28);
        }

        .category-pill.inactive-pill {
            background: #fff;
            color: #334155;
            border: 1px solid #dbe4f0;
        }

        .category-pill.inactive-pill:hover {
            border-color: #93c5fd;
            color: #0d6efd;
        }

        /* creator-card */
        .creator-card {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .creator-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 26px rgba(13, 110, 253, 0.12);
        }

        .badge-category {
            background-color: #e8f2ff;
            color: #1668e3;
            font-weight: 700;
            border-radius: 999px;
            padding: 5px 12px;
            font-size: 0.78rem;
        }

        .btn-visit-site {
            background-color: #f3f7ff;
            color: #1e293b;
            border: 1px solid #e2ecfb;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.9rem;
            transition: all 0.15s ease;
        }

        .btn-visit-site:hover {
            background-color: #e0edff;
            color: #0d6efd;
            border-color: #b8d4ff;
        }

        /* dark-mode */
        /* ドロップダウンメニューの中もダークモードにする  */
        body.dark-mode header .dropdown-menu {
            background-color: #1e293b !important;
            border: 1px solid #334155 !important;
        }

        body.dark-mode header .dropdown-item {
            color: #f8fafc !important;
        }

        body.dark-mode header .dropdown-item:hover {
            background-color: #334155 !important;
        }

        body.dark-mode header .dropdown-item.active {
            background-color: #0d6efd !important;
            color: #ffffff !important;
        }

        body.dark-mode {
            background-color: #0b1120;
            color: #e2e8f0;
        }

        body.dark-mode header {
            background-color: #0f172a !important;
            border-bottom-color: #1e293b !important;
        }

        body.dark-mode .banner {
            background: linear-gradient(120deg, #071e46 0%, #0d367a 50%, #114b8c 100%);
        }

        body.dark-mode .glass-card {
            background: rgba(15, 23, 42, 0.72);
            border-color: rgba(148, 163, 184, 0.35);
            color: #f1f5f9;
        }

        body.dark-mode .glass-card p {
            color: #e2e8f0 !important;
        }

        body.dark-mode .search-bar-inner {
            background: #0f172a;
        }

        body.dark-mode .search-bar-inner input {
            color: #f8fafc;
        }

        body.dark-mode .search-bar-inner input::placeholder {
            color: #94a3b8;
        }

        body.dark-mode .category-pill.inactive-pill {
            background: #1e293b;
            color: #e2e8f0;
            border-color: #334155;
        }

        body.dark-mode .creator-card {
            background: #1e293b;
            color: #f1f5f9;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.35);
        }

        body.dark-mode .creator-card .text-secondary {
            color: #94a3b8 !important;
        }

        body.dark-mode .badge-category {
            background-color: #0f172a;
            color: #60a5fa;
        }

        body.dark-mode .btn-visit-site {
            background-color: #0f172a;
            color: #f1f5f9;
            border-color: #334155;
        }

        body.dark-mode .btn-visit-site:hover {
            background-color: #1d4ed8;
            border-color: #3b82f6;
            color: #fff;
        }

        /* ヘッダーの「ViewTubar」の文字を白くする */
        body.dark-mode header a,
        body.dark-mode header .text-dark,
        body.dark-mode header span:not(.text-primary):not(.small) {
            color: #f8fafc !important;
        }

        /* 検索エリア全体の背景を暗い色にして浮かないようにする */
        body.dark-mode .search-area {
            background: linear-gradient(135deg, #111c33 0%, #162440 100%) !important;
            border-color: #243b61 !important;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35);
        }

        /* 検索エリアの説明文を明るいグレーにして読みやすくする */
        body.dark-mode .search-area p {
            color: #cbd5e1 !important;
        }

        /* 検索バーの中の入力欄 */
        body.dark-mode .search-bar-inner {
            background: #0f172a !important;
        }

        {{-- サイドバー --}} .vt-mypage-wrap {
            min-height: calc(100vh - 64px);
            background: #f4f8fc;
            padding: 20px 16px 48px;
            color: #0f172a;
        }
/*変更*/
        .vt-mypage-shell {
            max-width: 1220px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 220px 1fr;
            gap: 20px;
            align-items: start;
            transition: grid-template-columns 0.25s ease;
        }

        .vt-mypage-shell.is-collapsed {
            grid-template-columns: 72px 1fr;
        }

        /* 左サイドバー（ViewTubarネイビー） ここを変更*/
        .vt-left-nav {
            position: sticky;
            top: 76px;
            height: calc(100vh - 96px); /* 画面の高さから上下の余白を引いた分いっぱいまで伸ばす*/
            background: #1e3a5f;
            color: #ffffff;
            border-radius: 18px;
            padding: 16px 12px;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }

        /* ロゴの代わりに置く折りたたみボタンの行 */
        .vt-toggle-header {
            display: flex;
            justify-content: flex-start;
            padding-bottom: 10px;
            margin-bottom: 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }
        .vt-toggle-btn i {
            font-size: 1.25rem;
        }

        .vt-mypage-shell.is-collapsed .vt-toggle-header {
            justify-content: center;
        }

        .vt-toggle-btn {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: #e2e8f0;
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .vt-toggle-btn:hover {
            background: rgba(56, 189, 248, 0.35);
            color: #ffffff;
        }
        .vt-toggle-btn i {
            font-size: 1.25rem;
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
            gap: 12px;
            padding: 10px 12px;
            border-radius: 12px;
            color: #e2e8f0;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            white-space: nowrap;
            transition: background-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease;
        }

        /* カーソルを乗せた時に水色に明るく光る演出 */
        .vt-nav-link:hover,
        .vt-nav-link.is-active {
            background: rgba(56, 189, 248, 0.28);
            color: #ffffff;
            box-shadow: 0 0 12px rgba(56, 189, 248, 0.35);
        }

        .vt-logout-btn {
            width: 100%;
            border: none;
            background: transparent;
            color: #fca5a5;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 12px;
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            text-align: left;
            white-space: nowrap;
        }

        .vt-logout-btn:hover {
            background: rgba(248, 113, 113, 0.15);
            box-shadow: 0 0 12px rgba(248, 113, 113, 0.25);
        }

        .vt-nav-link i,
        .vt-logout-btn i {
            font-size: 1.25rem;
            line-height: 1;
        }

        /* 畳んだ時に文字（span）を消してアイコンだけにする */
        .vt-mypage-shell.is-collapsed .vt-nav-link,
        .vt-mypage-shell.is-collapsed .vt-logout-btn {
            justify-content: center;
            padding: 10px 0;
        }


        .vt-mypage-shell.is-collapsed .vt-nav-link span,
        .vt-mypage-shell.is-collapsed .vt-logout-btn span {
            display: none;
        }


        @media (max-width: 991.98px) {
            .vt-mypage-shell {
                grid-template-columns: minmax(0, 1fr);
            }

            .vt-left-nav {
                position: static;
                min-height: 0;
                padding: 10px;
            }
            /*変更*/
            .vt-toggle-header {
                display: none;
            }

            .vt-left-nav>div {
                min-width: 0;
            }

            .vt-nav-list {
                flex-direction: row;
                gap: 4px;
                overflow-x: auto;
                scrollbar-width: thin;
            }

            .vt-nav-list>li {
                flex: 0 0 auto;
            }

            .vt-nav-link {
                white-space: nowrap;
                padding: 9px 10px;
            }

            .vt-left-nav>form {
                margin-top: 4px !important;
            }

            .vt-logout-btn {
                width: auto;
                padding: 8px 10px;
                white-space: nowrap;
            }
        }
    </style>
</head>

<body>
    <!-- header -->
    <header class="bg-white border-bottom sticky-top">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 py-2">
            <x-logo />
            <div class="d-flex flex-wrap align-items-center gap-2">
                <!-- change dark mode -->
                <button type="button" id="darkModeToggle"
                    class="btn btn-light border rounded-pill px-3 d-inline-flex aligin-items-center"aria-label="change dark mode">
                    <i class="bi bi-moon-stars-fill text-primary" id="darkModeIcon"></i>
                </button>
                <div class="dropdown">
                    <button type="button" id="languageDropdownButton"
                        class="btn btn-light border dropdown-toggle d-inline-flex align-items-center gap-1 rounded-pill px-3"
                        data-bs-toggle="dropdown" aria-expanded="false" aria-label="{{ $copy['language'] }}">
                        <i class="bi bi-globe text-primary" aria-hidden="true"></i>
                        <span class="small fw-bold">{{ $language === 'en' ? 'English' : '日本語' }}</span>
                    </button>
                    <script>
                        const darkModeToggle = document.getElementById('darkModeToggle');
                        const darkModeIcon = document.getElementById('darkModeIcon');

                        // 前回の設定を反映
                        if (localStorage.getItem('viewtubar-dark') === 'on') {
                            document.body.classList.add('dark-mode');
                            darkModeIcon.classList.replace('bi-moon-stars-fill', 'bi-sun-fill');
                            darkModeIcon.classList.replace('text-primary', 'text-warning');
                        }

                        // ボタンをクリックしたときの切り替え
                        darkModeToggle.addEventListener('click', () => {
                            const isDark = document.body.classList.toggle('dark-mode');
                            localStorage.setItem('viewtubar-dark', isDark ? 'on' : 'off');

                            if (isDark) {
                                darkModeIcon.classList.replace('bi-moon-stars-fill', 'bi-sun-fill');
                                darkModeIcon.classList.replace('text-primary', 'text-warning');
                            } else {
                                darkModeIcon.classList.replace('bi-sun-fill', 'bi-moon-stars-fill');
                                darkModeIcon.classList.replace('text-warning', 'text-primary');
                            }
                        });
                    </script>

                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0"
                        aria-labelledby="languageDropdownButton">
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

                @if (\Illuminate\Support\Facades\Route::has('login'))
                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.home') : route('profile.index') }}"
                            class="btn btn-outline-primary">
                            {{ $language === 'en' ? 'My Profile' : 'マイページ' }}
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                            {{ $copy['login'] }}
                        </a>
                    @endauth
                @else
                    <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold" disabled>
                        {{ $copy['login'] }}
                    </button>
                @endif
            </div>
        </div>
    </header>

    <div class="vt-mypage-wrap">
        {{--変更--}}
        <div class="vt-mypage-shell" id="vtSidebarShell">
            {{-- 左ナビゲーション --}}
            <aside class="vt-left-nav" aria-label="サイドメニュー">
                <div>
                    <div class="vt-toggle-header">
                        <button type="button" id="vtSidebarToggleBtn" class="vt-toggle-btn" title="メニューを開閉">
                            <i class="bi bi-layout-sidebar-inset" id="vtSidebarToggleIcon"></i>
                        </button>
                    </div>

                    <ul class="vt-nav-list">
                        <li>
                             <a href="{{ route('profile.index') }}" 
                                class="vt-nav-link" title="マイページ">
                                <i class="bi bi-person" aria-hidden="true"></i>
                                <span>マイページ</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('notifications.index') }}"
                                class="vt-nav-link {{ request()->routeIs('notifications.*') ? 'is-active' : '' }}" title="お知らせ">
                                <i class="bi bi-bell" aria-hidden="true"></i>
                                <span>お知らせ</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('messages.index') }}"
                                class="vt-nav-link {{ request()->routeIs('messages.*') ? 'is-active' : '' }}" title="チャット">
                                <i class="bi bi-chat-dots" aria-hidden="true"></i>
                                <span>チャット</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('creators.show', ['creator' => auth()->id()]) }}"
                                class="vt-nav-link {{ request()->routeIs('creators.show') ? 'is-active' : '' }}" title="ウェブサイトを見る">
                                <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                                <span>ウェブサイトを見る</span>
                            </a>
                        </li>
                        {{-- モーダル起動用のボタン --}}
                        <li>
                            <a href="{{ route('profile.edit') }}" class="vt-nav-link" title="プロフィール編集">
                                <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                <span>プロフィール編集</span>
                            </a>
                        </li>
                    </ul>
                </div>

                @if (\Illuminate\Support\Facades\Route::has('logout'))
                    <form method="POST" action="{{ route('logout') }}" class="mt-4">
                        @csrf
                        <button type="submit" class="vt-logout-btn" title="ログアウト">
                            <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                            <span>ログアウト</span>
                        </button>
                    </form>
                @endif
            </aside>
            <div class="min-w-0">

                <!-- banner -->
                <section class="banner py-5" aria-label="{{ $copy['intro'] }}">

                    <!-- キラキラ＆バブル -->
                    <span class="sparkle-lg" style="top: 14%; left: 6%; font-size: 1.4rem;">✦</span>
                    <span class="sparkle delay-1" style="top: 28%; left: 16%; font-size: 0.9rem;">✦</span>
                    <span class="sparkle-lg delay-2" style="bottom: 20%; left: 8%; font-size: 1.1rem;">✦</span>
                    <span class="sparkle" style="bottom: 14%; left: 28%; font-size: 0.85rem;">✦</span>
                    <span class="sparkle-lg delay-1" style="top: 16%; left: 42%; font-size: 1.2rem;">✦</span>

                    <!-- 光るバブル -->
                    <div class="hero-bubble" style="width: 34px; height: 34px; top: 18%; left: 3%; opacity: 0.45;">
                    </div>
                    <div class="hero-bubble slow"
                        style="width: 18px; height: 18px; bottom: 26%; left: 13%; opacity: 0.55;">
                    </div>
                    <div class="hero-bubble" style="width: 24px; height: 24px; top: 12%; left: 34%; opacity: 0.4;">
                    </div>
                    <div class="hero-bubble slow"
                        style="width: 42px; height: 42px; bottom: -8px; left: 46%; opacity: 0.3;">
                    </div>

                    <!-- 飾りアイコン -->
                    <i class="bi bi-stars banner-deco"
                        style="font-size: 2.4rem; top: 10%; left: 2%; transform: rotate(-10deg); opacity: 0.25;"></i>
                    <i class="bi bi-camera-video banner-deco"
                        style="font-size: 2.2rem; bottom: 10%; left: 20%; transform: rotate(12deg); opacity: 0.18;"></i>

                    <div class="banner-blob-left-top"></div>
                    <div class="banner-blob-left-bottom"></div>
                    <div class="banner-blob-right"></div>
                    <span class="sparkle delay-1" style="top: 18%; left: 4%; font-size: 0.9rem;">✦</span>
                    <span class="sparkle delay-2" style="bottom: 18%; left: 2%; font-size: 0.8rem;">✦</span> <i
                        class="bi bi-headphones banner-deco"
                        style="font-size: 3.2rem; top: 18%; right: 32%; transform: rotate(-12deg);"></i>

                    <i class="bi bi-controller banner-deco"
                        style="font-size: 3rem; bottom: 10%; right: 29%; transform: rotate(10deg);"></i>
                    <i class="bi bi-music-note-beamed banner-deco"
                        style="font-size: 2.2rem; top: 14%; right: 4%; transform: rotate(15deg);"></i>
                    <i class="bi bi-play-btn banner-deco"
                        style="font-size: 2.2rem; bottom: 12%; right: 4%; transform: rotate(-10deg);"></i>
                    <span class="sparkle" style="top: 22%; left: 58%; font-size: 1.2rem;">✦</span>
                    <span class="sparkle delay-1" style="bottom: 24%; left: 62%; font-size: 1.5rem;">✦</span>
                    <span class="sparkle delay-2" style="top: 15%; right: 16%; font-size: 1rem;">✦</span>

                    <div class="container position-relative" style="z-index: 1;">
                        <div class="row align-items-center g-4">
                            <div class="col-lg-10">
                                <span class="badge rounded-pill banner-badge mb-3 px-3 py-2" lang="en">FIND YOUR
                                    PEOPLE</span>
                                <h1 class="h1 fw-bold mb-3"
                                    style="text-shadow: 0 2px 10px rgba(255, 255, 255, 0.92);">
                                    {{ $copy['tagline'] }}
                                </h1>
                                <p class="mb-0 fs-6" style="color: rgba(255, 255, 255, 0.92);">
                                    {{ $copy['intro_text'] }}
                                </p>
                            </div>

                            {{-- 新規登録ボタン --}}
                            {{-- <div class="col-lg-4">
                    <div class="glass-card p-4 text-dark">
                        <p class="fw-bold mb-1 fs-6">{{ $copy['creator_title'] }}</p>
                        <p class="small mb-3" style="color: #1e293b;">
                            {{ $copy['template_text'] }}
                        </p>

                        @if (\Illuminate\Support\Facades\Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="btn btn-banner-cta w-100 d-flex justify-content-between align-items-center">
                                <span>{{ $copy['create_site'] }}</span>
                                <span aria-hidden="true">→</span>
                            </a>
                        @else
                            <button type="button" class="btn btn-banner-cta w-100" disabled>
                                {{ $copy['create_site'] }}
                            </button>
                        @endif
                    </div>
                </div> --}}

                        </div>
                    </div>
                </section>

                <main class="container py-4">
                    <!-- search area -->
                    <section class="search-area p-4 p-md-5 text-center mb-4">
                        <span class="sparkle"
                            style="top: 18px; left: 26%; color: #38bdf8; font-size: 1.2rem;">✦</span>
                        <span class="sparkle delay-1"
                            style="top: 30px; right: 24%; color: #fb923c; font-size: 1.3rem;">✦</span>
                        <span class="sparkle delay-2"
                            style="bottom: 22px; left: 20%; color: #a78bfa; font-size: 1rem;">✦</span>
                        <span class="sparkle"
                            style="bottom: 26px; right: 20%; color: #f472b6; font-size: 1.1rem;">✦</span>

                        <h2 class="search-title h3 mb-1">
                            <span class="me-1">✨</span>
                            <span class="search-title-text">{{ $copy['search_title'] }}</span>
                            <span class="ms-1">✨</span>
                        </h2>
                        <p class="text-black fw-bold small mb-3">{{ $copy['search_text'] }}</p>

                        <div class="search-bar-glow">
                            <form action="{{ url()->current() }}" method="GET"
                                class="search-bar-inner d-flex align-items-center">
                                <i class="bi bi-search text-secondary me-2"></i>
                                <input type="search" name="keyword" value="{{ request('keyword') }}"
                                    class="form-control border-0 bg-transparent" aria-label="{{ $copy['keyword'] }}"
                                    placeholder="{{ $copy['keyword'] }}">
                                <button type="submit" class="btn btn-search-grad flex-shrink-0">
                                    {{ $copy['search'] }}
                                </button>
                            </form>
                        </div>
                    </section>

                    <!-- category -->
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <a href="{{ request()->fullUrlWithQuery(['category' => null]) }}"
                            class="text-decoration-none category-pill {{ empty($selectedCategory) ? 'active-pill' : 'inactive-pill' }}">
                            {{ $copy['all'] }}
                        </a>

                        @foreach ($categoryItems as $category)
                            @php
                                $categoryKey = $category->slug ?? $category->id;
                                $categoryLabel =
                                    $language === 'en' && !empty($category->name_en)
                                        ? $category->name_en
                                        : $category->name;
                                $isSelected = (string) $selectedCategory === (string) $categoryKey;
                            @endphp
                            <a href="{{ request()->fullUrlWithQuery(['category' => $categoryKey]) }}"
                                class="text-decoration-none category-pill {{ $isSelected ? 'active-pill' : 'inactive-pill' }}">
                                {{ $categoryLabel }}
                            </a>
                        @endforeach
                    </div>

                    <!-- creator -->
                    <h2 class="h4 fw-bold mb-3">{{ $copy['directory'] }}</h2>

                    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
                        @foreach ($creatorItems as $creator)
                            @php
                                $categoryId = is_array($creator)
                                    ? $creator['category_id'] ?? ($creator['category']['id'] ?? null)
                                    : $creator->category_id ?? ($creator->category->id ?? null);

                                $matchedCategory = collect($categoryItems)->first(function ($cat) use ($categoryId) {
                                    $catId = is_array($cat) ? $cat['id'] ?? null : $cat->id ?? null;
                                    return (string) $catId === (string) $categoryId;
                                });

                                $catName = is_array($matchedCategory)
                                    ? $matchedCategory['name'] ?? null
                                    : $matchedCategory->name ?? null;
                                $catNameEn = is_array($matchedCategory)
                                    ? $matchedCategory['name_en'] ?? null
                                    : $matchedCategory->name_en ?? null;
                                $categoryLabel = $matchedCategory
                                    ? ($language === 'en' && !empty($catNameEn)
                                        ? $catNameEn
                                        : $catName ?? '未分類')
                                    : $copy['uncategorized'] ?? '未分類';

                                $imageUrl = !empty($creator->hero_image)
                                    ? asset('storage/' . $creator->hero_image)
                                    : null;
                            @endphp
                            <div class="col">
                                <article class="card creator-card h-100">
                                    @if ($imageUrl)
                                        <img src="{{ $imageUrl }}" alt="{{ $creator->account_name }}"
                                            class="card-img-top object-fit-cover" style="height: 165px;">
                                    @else
                                        <div class="d-grid align-items-center text-center text-white"
                                            style="height: 165px; background: linear-gradient(135deg, #60a5fa, #38bdf8);"
                                            aria-hidden="true">
                                        </div>
                                    @endif

                                    <div class="card-body d-flex flex-column p-3">
                                        <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                            <h3 class="h6 fw-bold mb-0 text-truncate">{{ $creator->account_name }}
                                            </h3>
                                            <span class="badge-category flex-shrink-0">{{ $categoryLabel }}</span>
                                        </div>

                                        @if (!empty($creator->bio))
                                            <p class="card-text small text-secondary mb-3">{{ $creator->bio }}</p>
                                        @endif

                                        <a href="{{ route('users.show', $creator->user_id ?? ($creator->id ?? 1)) }}"
                                            class="btn btn-visit-site w-100 mt-auto d-flex justify-content-between align-items-center px-3 py-2">
                                            <span>{{ $copy['view_profile'] }}</span>
                                            <i class="bi bi-arrow-right text-primary"></i>
                                        </a>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                </main>
            </div>
        </div>
    </div>
</body>

<script>
        document.addEventListener('DOMContentLoaded', () => {
            const shell = document.getElementById('vtSidebarShell');
            const toggleBtn = document.getElementById('vtSidebarToggleBtn');

            if (shell && toggleBtn) {
                toggleBtn.addEventListener('click', () => {
                    shell.classList.toggle('is-collapsed');
                });
            }
        });
    </script>
</body>


</html>
{{-- @endsection --}}
