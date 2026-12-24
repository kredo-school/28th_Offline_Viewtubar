<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/css/style.css', 'resources/js/app.js'])

    

    <style>
        /*  ダークモード  */
        body.dark-mode {
            background-color: #0b1120;
            color: #e2e8f0;
        }
        body.dark-mode header {
            background-color: #0f172a !important;
            border-bottom-color: #1e293b !important;
        }
        /* ヘッダーのロゴや文字を白くする */
        body.dark-mode header a,
        body.dark-mode header .text-dark,
        body.dark-mode header span:not(.text-primary):not(.small) {
            color: #f8fafc !important;
        }
        /* ドロップダウンメニュー */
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

        /* バナー・カード */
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

        /* 検索エリア */
        body.dark-mode .search-area {
            background: linear-gradient(135deg, #111c33 0%, #162440 100%) !important;
            border-color: #243b61 !important;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35);
        }
        body.dark-mode .search-area p {
            color: #cbd5e1 !important;
        }
        body.dark-mode .search-bar-inner {
            background: #0f172a !important;
        }
        body.dark-mode .search-bar-inner input {
            color: #f8fafc;
        }
        body.dark-mode .search-bar-inner input::placeholder {
            color: #94a3b8;
        }

        /* カテゴリ・クリエイターカード */
        body.dark-mode .category-pill.inactive-pill {
            background: #1e293b;
            color: #e2e8f0;
            border-color: #334155;
        }

        /* プロフィール、新着情報、公式リンクのアイコン枠を見やすくする */
        body.dark-mode .vt-section-card h2 .bi,
        body.dark-mode .vt-section-card h3 .bi,
        body.dark-mode .vt-section-card h4 .bi,
        body.dark-mode .vt-section-card h5 .bi,
        body.dark-mode #schedule-news-section .d-flex > .bi{
            color:#60a5fa !important;
            background-color:transparent !important;
        }

        /* アイコンを囲んでいる白い四角い枠（背景）をダークブルーにする */
        body.dark-mode .vt-section-card [class*="icon-box"],
        body.dark-mode .vt-section-card [class*="icon-wrap"],
        body.dark-mode .vt-section-card .rounded:has(> .bi),
        body.dark-mode .vt-section-card .rounded-3:has(> .bi),
        body.dark-mode .vt-section-card .rounded-2:has(> .bi) {
            background-color: rgba(59, 130, 246, 0.18) !important;
            border-color: rgba(96, 165, 250, 0.3) !important;
            color: #60a5fa !important;
        }

        /* 公式リンクのボタン（YouTube / X / Instagram）の中の文字とアイコンは白に戻す */
        body.dark-mode a[href*="youtube"] .bi,
        body.dark-mode a[href*="twitter"] .bi,
        body.dark-mode a[href*="x.com"] .bi,
        body.dark-mode a[href*="instagram"] .bi,
        body.dark-mode .vt-section-card a.btn .bi {
            color: #ffffff !important;
        }

        /* 新着情報の日付を青くする */
        body.dark-mode #schedule-news-section time,
        body.dark-mode #schedule-news-section [class*="data"],
        body.dark-mode #schedule-news-section li > span:first-child,
        body.dark-mode #schedule-news-section li > a > span:first-child {
            color:#60a5fa !important;
        }

        /* ===== 3. カレンダー右上の「2026年 12月」を青くする ===== */
        body.dark-mode #schedule-news-section .col-lg-6:last-child .d-flex > span:last-child,
        body.dark-mode #schedule-news-section .col-lg-6:last-child .d-flex > div:last-child,
        body.dark-mode #schedule-news-section .col-lg-6:last-child .text-primary {
            color: #60a5fa !important;
        }

        /* ページ全体と左右の余白をダークネイビーにする */
        html:has(body.dark-mode),
        body.dark-mode,
        body.dark-mode main,
        body.dark-mode .creator-detail-page{
            background-color:#0b1120 !important;
            background-image:none !important;
        }

        /* スケジュールやバナー、新着情報などの角背景もダーク化 */
        body.dark-mode main .vt-section-card,
        body.dark-mode #schedule-news-section .vt-section-card,
        body.dark-mode #overview-section,
        body.dark-mode main .card,
        body.dark-mode main [class*="hero"],
        body.dark-mode main [class*="banner"],
        body.dark-mode main [class*="visual"],
        body.dark-mode main [class*="news"],
        body.dark-mode main [class*="info"],
        body.dark-mode main [class*="schedule"],
        body.dark-mode main [class*="calendar"],
        body.dark-mode main [class*="profile-card"],
        body.dark-mode main [class*="overview"],
        body.dark-mode main section > div {
            background-color:#1e293b !important;
            background-image:none !important;
            border-color:#334155!important;
            color:#f1f5f9 !important;
        }

        /* カレンダーの日付マスをダーク化 */
        body.dark-mode .vt-calendar-grid{
            background-color:transparent !important;
        }
        body.dark-mode .vt-calendar-grid > div:not(.vt-calendar-dow),
        body.dark-mode main table,
        body.dark-mode main thead,
        body.dark-mode main tbody,
        body.dark-mode main tr,
        body.dark-mode main th,
        body.dark-mode main td,{
            background-color:#0f172a !important;
            border-color:#334155 !important;
            color:#e2e8f0 !important;
        }

        /* スケジュールで予定が入っているマスを青く強調 */
        body.dark-mode .vt-calendar-grid > div:has([class*="badge"]),
        body.dark-mode .vt-calendar-grid > div:has([class*="event"]){
            background-color:rgba(37,99,235,0.22) !important;
            border-color:#3b82f6 !important;
        }

        /* カレンダーの曜日や日付、新着情報の文字をくっきり見せる */
        body.dark-mode .vt-calendar-dow{
            color:#94a3b8 !important;
            background-color:transparent !important;
        }
        body.dark-mode .vt-calendar-dow.is-sun{
            color:#f87171 !important;
        }

        /* 新着情報、スケジュールの文字と区切り線を見やすくする */
        body.dark-mode #schedule-news-section li,
        body.dark-mode #schedule-news-section p,
        body.dark-mode #schedule-news-section a,
        body.dark-mode #schedule-news-section span,
        body.dark-mode main [class*="news"] li,
        body.dark-mode main [class*="news"] a,
        body.dark-mode main [class*="news"] span,
        body.dark-mode main [class*="schedule"] span,
        body.dark-mode main [class*="calendar"] span{
            color:#e2e8f0 !important;
            border-color:#334155 !important;
        }
        
        /* 日付バッジなどの青系バッジを見やすく調整 */
        body.dark-mode main [class*="badge"],
        body.dark-mode main [class*="event"],
        body.dark-mode main [class*="pill"]{
            color:#f8fafc !important;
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

        /* ヘッダーの丸いユーザーアイコン */
        .vt-nav-avatar-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            overflow: hidden;
            border: 2px solid #7dd3fc;
            background-color: #e0f2fe;
            color: #0369a1;
            text-decoration: none;
            flex-shrink: 0;
            transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
        }

        .vt-nav-avatar-link:hover {
            transform: translateY(-1px);
            border-color: #0284c7;
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.25);
        }

        .vt-nav-avatar-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* ページ全体の背景（薄い水色のグラデーションを上書き） */
        body.dark-mode,
        body.dark-mode main,
        body.dark-mode .bg-light,
        body.dark-mode .bg-white {
            background-color: #0b1120 !important;
            background-image: none !important;
        }

        /* 1. main とその中の container は完全に透明にする */
        body.dark-mode main,
        body.dark-mode main > .container,
        body.dark-mode main > .container-fluid,
        body.dark-mode main > .container.d-flex {
            background-color: transparent !important;
            background-image: none !important;
            border: none !important;
            box-shadow: none !important;
        }

        /* 2. 中央のカード（フォームの箱）だけ「半透明のすりガラス」にする */
        body.dark-mode main .card,
        body.dark-mode main .bg-white,
        body.dark-mode main .rounded-4 {
            background-color: rgba(15, 23, 42, 0.72) !important; /* 最後の0.72を小さくするとさらに透けます */
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(148, 163, 184, 0.25) !important;
        }


        /* 後ろの模様を消す記述（display: none）を打ち消して、うっすら表示させる */
        body.dark-mode .login-bg-shape,
        body.dark-mode .auth-bg-shape,
        body.dark-mode [class*="blob"],
        body.dark-mode [class*="wave"],
        body.dark-mode [class*="shape"],
        body.dark-mode main::before,
        body.dark-mode main::after {
            display: block !important;
            opacity: 0.18 !important;
            pointer-events: none;
        }


        /* 中央の白いカード（ログインフォームの箱） */
        body.dark-mode .card {
            background-color: #1e293b !important;
            border-color: #334155 !important;
            color: #f1f5f9 !important;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.45) !important;
        }

        /* カードの中の文字（タイトル・説明文・ラベル） */
        body.dark-mode .card h1,
        body.dark-mode .card h2,
        body.dark-mode .card h3,
        body.dark-mode .card p,
        body.dark-mode .card label,
        body.dark-mode .card .text-dark,
        body.dark-mode .card .text-muted,
        body.dark-mode .card .text-secondary {
            color: #e2e8f0 !important;
        }

        /* カードの中の「ViewTubar」の黒い文字も白くする */
        body.dark-mode .card span:not(.text-primary) {
            color: #f8fafc !important;
        }

        /* メールアドレス・パスワードの入力欄 */
        body.dark-mode .form-control,
        body.dark-mode .input-group-text {
            background-color: #0f172a !important;
            border-color: #334155 !important;
            color: #f8fafc !important;
        }
        body.dark-mode .form-control::placeholder {
            color: #94a3b8 !important;
        }
        /* 入力欄のアイコン（メール・鍵・目アイコン） */
        body.dark-mode .input-group-text i,
        body.dark-mode .card .bi {
            color: #94a3b8 !important;
        }

        body.dark-mode main a {
            color:#60a5fa !important;
        }

        /* 「新規登録」などのリンクを見やすい明るい青に */
        body.dark-mode .card a {
            color: #60a5fa !important;
        }

        body.dark-mode{
            background-color:#0b1120 !important;
            color:#e2e8f0 !important;
        }
        body.dark-mode main{
            background-color:transparent !important;
        }

        /* 右下の背景模様 */
        /* ダークモード時にログイン画面などの背景模様が角張って崩れるのを防ぐ */
        body.dark-mode .login-bg-shape,
        body.dark-mode .auth-bg-shape,
        body.dark-mode [class*="blob"],
        body.dark-mode [class*="wave"],
        body.dark-mode [class*="shape"],
        body.dark-mode main::before,
        body.dark-mode main::after {
            display: none !important;
        }

        /* ログインの中の文字 */
        body.dark-mode main h1,
        body.dark-mode main h2,
        body.dark-mode main h3,
        body.dark-mode main p,
        body.dark-mode main label,
        body.dark-mode main .text-dark,
        body.dark-mode main .text-muted,
        body.dark-mode main .text-secondary {
            color: #e2e8f0 !important;
        }

        

        /* viewtubarの文字を白くする */
        body.dark-mode main span:not(.text-primary){
            color:#f8fafc !important;
        }

        /* 入力欄 */
        body.dark-mode .form-control,
        body.dark-mode .input-group-text,
        body.dark-mode input:-webkit-autofill{
            background-color:#0f172a !important;
            border-color:#334155 !important;
            color:#f8fafc !important;
            -webkit-text-fill-color:#f8fafc !important;
            box-shadow:0 0 0 1000px #0f172a inset !important;
        }
        body.dark-mode .form-control::placeholder{
            color:#94a3b8 !important;
        }

        /* 入力欄のアイコン */
        body.dark-mode .input-group-text i,
        body.dark-mode main .bi{
            color:#94a3b8 !important;
        }
        body.dark-mode main a {
            color:#60a5fa !important;
        }

        main .text-muted,
        main p{
            color:#475569;
        }

        /* ヘッダーの丸いユーザーアイコン */
        .vt-nav-avatar-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            overflow: hidden;
            border: 2px solid #7dd3fc;
            background-color: #e0f2fe;
            color: #0369a1;
            text-decoration: none;
            flex-shrink: 0;
            transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
        }
        .vt-nav-avatar-link:hover {
            transform: translateY(-1px);
            border-color: #0284c7;
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.25);
        }
        .vt-nav-avatar-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* ===== ダークモード共通 ===== */
        body.dark-mode {
            background-color: #0b1120 !important;
            color: #e2e8f0 !important;
        }
        body.dark-mode main {
            background-color: transparent !important;
        }

        /* ヘッダー */
        body.dark-mode header {
            background-color: #0f172a !important;
            border-bottom-color: #1e293b !important;
        }
        body.dark-mode header a,
        body.dark-mode header .text-dark,
        body.dark-mode header span:not(.text-primary):not(.small) {
            color: #f8fafc !important;
        }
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

        /* バナー・検索・クリエイターカード（home用） */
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
        body.dark-mode .search-area {
            background: linear-gradient(135deg, #111c33 0%, #162440 100%) !important;
            border-color: #243b61 !important;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35);
        }
        body.dark-mode .search-area p {
            color: #cbd5e1 !important;
        }
        body.dark-mode .search-bar-inner {
            background: #0f172a !important;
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

        /* ===== ログイン・新規登録画面（カード全体） ===== */
        body.dark-mode main .card,
        body.dark-mode main > div > div,
        body.dark-mode main .shadow,
        body.dark-mode main .shadow-sm,
        body.dark-mode main .shadow-lg,
        body.dark-mode main .rounded-4 {
            background-color: #1e293b !important;
            border-color: #334155 !important;
        }
        body.dark-mode main .bg-white {
            background-color: #1e293b !important;
            border-color: #334155 !important;
            color: #f1f5f9 !important;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.45) !important;
        }

        /* 登録画面 */
        body.dark-mode main .custom-input-group {
            background-color: rgba(15, 23, 42, 0.85) !important;
            border: 1px solid #334155 !important;
            border-radius: 0.75rem !important;
            overflow: hidden !important;
        }

        body.dark-mode main .custom-input-group:focus-within {
            border-color: #38bdf8 !important;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.25) !important;
        }

        /*  目のアイコンボタン（背景の四角い浮きを消す） */
        body.dark-mode main .custom-input-group button.toggle-password-btn {
            background-color: transparent !important;
            border: none !important;
            box-shadow: none !important;
        }
        body.dark-mode main .custom-input-group button.toggle-password-btn i {
            color: #94a3b8 !important;
        }
        body.dark-mode main .custom-input-group button.toggle-password-btn:hover i {
            color: #e2e8f0 !important;
        }

        /* ===== 個人・グループボタン（未選択時） ===== */
        body.dark-mode main .account-type-card {
            background-color: #1e293b !important;
            border: 1px solid #475569 !important;
            color: #e2e8f0 !important;
        }
        body.dark-mode main .account-type-card span,
        body.dark-mode main .account-type-card i,
        body.dark-mode main .account-type-card .bi {
            color: #cbd5e1 !important;
        }
        body.dark-mode main .account-type-card:hover {
            background-color: #273549 !important;
            border-color: #64748b !important;
        }

        body.dark-mode main .btn-outline-secondary i,
        body.dark-mode main .btn-outline-primary i,
        body.dark-mode main .account-type-btn i,
        body.dark-mode main .role-option i {
            color: #cbd5e1 !important;
        }

        /*  個人・グループボタン（選択中：見やすいブルー）  */
        body.dark-mode main .account-type-radio:checked + .account-type-card {
            background-color: rgba(56, 189, 248, 0.2) !important;
            border: 2px solid #38bdf8 !important;
            color: #7dd3fc !important;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.18) !important;
        }
        body.dark-mode main .account-type-radio:checked + .account-type-card span,
        body.dark-mode main .account-type-radio:checked + .account-type-card i,
        body.dark-mode main .account-type-radio:checked + .account-type-card .bi {
            color: #7dd3fc !important;
        }

        body.dark-mode main .btn-check:checked + .btn i,
        body.dark-mode main input[type="radio"]:checked + label i,
        body.dark-mode main .account-type-btn.active i,
        body.dark-mode main .role-option.active i {
            color: #7dd3fc !important;
        }

        /* formタグの背景は透明にする（四角く黒くなるのを防ぐ） */
        body.dark-mode main form {
            background-color: transparent !important;
        }

        /* 水色の背景だったクラス名を暗いネイビーに */
        body.dark-mode .vt-edit-card {
            background-color: #0b1120 !important;
            background-image: none !important;
        }


        /* プロフィール編集画面の外側の余白（padding）をダークモードにする */
        body.dark-mode .vt-edit-page,
        body.dark-mode .vt-theme-scope {
            background-color: #0b1120 !important;
            background-image: none !important;
        }
        
        /* カードの中の文字を見やすい白・明るいグレーにする */
        body.dark-mode main h1,
        body.dark-mode main h2,
        body.dark-mode main h3,
        body.dark-mode main p,
        body.dark-mode main label,
        body.dark-mode main .text-dark,
        body.dark-mode main .text-muted,
        body.dark-mode main .text-secondary {
            color: #e2e8f0 !important;
        }
        /* フォームの中の「ViewTubar」の「View」を白くする */
        body.dark-mode main span:not(.text-primary) {
            color: #f8fafc !important;
        }

        /* ▼ 入力欄と左側アイコンの色に差をつける（ライトモードと同じメリハリ） ▼ */
        /* 入力欄（濃い色） */
        body.dark-mode .form-control,
        body.dark-mode input:-webkit-autofill {
            background-color: #0f172a !important;
            border-color: #334155 !important;
            color: #f8fafc !important;
            -webkit-text-fill-color: #f8fafc !important;
            box-shadow: 0 0 0 1000px #0f172a inset !important;
        }
        body.dark-mode .form-control::placeholder {
            color: #94a3b8 !important;
        }
        /* 左側のアイコン枠・右側の目ボタン（少し明るい色） */
        body.dark-mode .input-group-text,
        body.dark-mode main button[type="button"] {
            background-color: #334155 !important;
            border-color: #475569 !important;
            color: #f1f5f9 !important;
        }
        body.dark-mode .input-group-text i,
        body.dark-mode main .bi {
            color: #cbd5e1 !important;
        }
        /* 「新規登録」などのリンク */
        body.dark-mode main a {
            color: #60a5fa !important;
        }

        /* ライトモード時の「アカウントをお持ちでないですか？」をくっきり読める色にする */
        main .text-muted,
        main p {
            color: #475569;
        }

        /* ユーザーアイコンを見やすくする */
        body.dark-mode .vt-nav-avatar-link{
            background-color:#1e293b !important;
            border-color:#38bdf8 !important;
            color:#38bdf8 !important;
        }

        /* ホーム内の白いカードをダークグレーにする */
        body.dark-mode .vt-mypage-wrap .bg-white,
        body.dark-mode .vt-mypage-wrap .card,
        body.dark-mode .vt-follow.grid,
        body.dark-mode .vt-section.mt-4{
            background-color:#1e293b !important;
            border-color:#334155 !important;
            color:#f8fafc !important;
        }

        /* 1. フォロー中のハート（いいね）アイコンをピンク/赤にする */
        body.dark-mode main a.vt-follow-card i.bi-heart-fill,
        body.dark-mode main a.vt-follow-card i.bi-heart {
            color: #f43f5e !important; /* ピンク系の赤 */
        }

        /* 2. 名前の横の公式バッジを鮮やかな青にする */
        body.dark-mode main .vt-profile-banner i,
        body.dark-mode main .vt-profile-banner svg,
        body.dark-mode main i.bi-patch-check-fill {
            color: #38bdf8 !important; /* 鮮やかな水色/青 */
        }

        /* 3. （おまけ）フォロー中・フォロワー数の白いカードもダークグレーにする */
        body.dark-mode main a.vt-follow-card,
        body.dark-mode main .vt-follow-card {
            background-color: #1e293b !important;
            border-color: #334155 !important;
            color: #f8fafc !important;    
        }
        
        /* 1. 「フォロー中」「フォロワー数」のカード内の文字を明るくしてくっきり見せる */
        body.dark-mode main a.vt-follow-card,
        body.dark-mode main a.vt-follow-card div,
        body.dark-mode main a.vt-follow-card span,
        body.dark-mode main a.vt-follow-card strong {
            color: #f8fafc !important; /* 白に近い明るい文字色 */
        }

        /* 「フォロー中」「フォロワー数」のラベル文字だけ少し落ち着いたグレーにしたい場合（任意） */
        body.dark-mode main a.vt-follow-card .text-muted {
            color: #cbd5e1 !important;
        }

        /* 2. 「最近チェックしたクリエイター」の白い枠をダークグレーにして、文字を見やすくする */
        body.dark-mode main .vt-history-card {
            background-color: #1e293b !important; /* フォロー中と同じダークグレー */
            border: 1px solid #334155 !important; /* さりげない枠線 */
            color: #cbd5e1 !important;            /* 読みやすい明るいグレー文字 */
        }
        
        /* プロフィール編集、チャット、お知らせなどの白い背景をダーク化 */
        body.dark-mode .vt-mypage-wrap{
            background:#0f172a !important;
            color:#f8fafc !important;
        }
        body.dark-mode main .bg-white,
        body.dark-mode main .bg-light,
        body.dark-mode main .card,
        body.dark-mode main section,
        body.dark-mode main [class*="chat-"],
        body.dark-mode main [class*="message-"],
        body.dark-mode main [class*="panel"],
        body.dark-mode main [class*="container"]>div{
            background-color:#1e293b !important;
            border-color: #334155 !important;
            color:#f1f5f9 !important;  
        }

        /* 全て既読にする */
        body.dark-mode .vt-notif-header form {
            background-color: transparent !important;
            border: none !important;
        }

        /* ボタン自体の見た目 */
        body.dark-mode .vt-mark-read-btn {
            background-color: #1e293b !important;
            border: 1px solid #334155 !important;
            color: #cbd5e1 !important;
            border-radius: 9999px !important;
            padding: 6px 14px !important;
        }

        body.dark-mode .vt-mark-read-btn:hover {
            background-color: #334155 !important;
            color: #f8fafc !important;
        }        

        /* design theme の3つのカード＆プロフィール画像の枠 */
        body.dark-mode .vt-theme-box {
            background: #1e293b !important;
            border-color: #475569 !important;
            color: #f8fafc !important;
        }
            .dark-mode .profile-image-box{
            background-color:#1e293b !important;
            border-color:#475569 !important;
            color:#f8fafc !important;
        }

        /* 選択中のテーマカード */
        body.dark-mode .vt-theme-option input[type="radio"]:checked + .vt-theme-box {
            border-color: #38bdf8 !important; /* 明るい水色の枠線 */
            background-color: #1e3a5f !important; /* 背景もほんのり青っぽくする */
            box-shadow: 0 0 0 2px rgba(56, 189, 248, 0.3), 
                        0 0 18px rgba(56, 189, 248, 0.65) !important; /* 水色の光（グロー効果） */
        }
        /* ソロ、グループの文字をはっきり */
        .dark-mode .vt-style-toggle,
        .dark-mode .form-check-label{
            background-color:#1e293b !important;
            border-color:#475569 !important;
            color:#f8fafc !important;
        }

        /* カテゴリーやURL入力欄 */
        .dark-mode .vt-input,
        .dark-mode .form-select{
            background-color:#1e293b !important;
            border-color:#475569 !important;
            color:#f8fafc !important;
        }
        .dark-mode .vt-select-square{
            background-color:#1e293b !important;
            border-color:#475569 !important;
            color:#f8fafc !important;
        }

        /* 薄く見えない文字を濃くはっきり */
        .dark-mode .form-control::placeholder{
            color:#94a3b8 !important;
        }

        /* 画像枠のiconやmainの薄い背景 */
        .dark-mode .vt-avatar-box,
        .dark-mode .main-preview-box{
            background-color:#334155 !important;
            color:#e2e8f0 !important;
        }

        /*　外側の不自然な白い枠線を消す */
        body.dark-mode main,
        body.dark-mode main > .container,
        body.dark-mode main > .container-fluid {
            border-color: transparent !important;
            background-color: transparent !important;
        }
        body.dark-mode .border,
        body.dark-mode .border-top,
        body.dark-mode .border-bottom,
        body.dark-mode .border-start,
        body.dark-mode .border-end {
            border-color: #334155 !important;
        }

        /* ページ全体をダークモードにする */
        body.dark-mode,
        body.dark-mode main,
        body.dark-mode .min-vh-100,
        body.dark-mode .container-fluid{
            background-color:#0b1120 !important;
            background-image:none !important;
        }

        /* 文字を見やすくする */
        body.dark-mode main label,
        body.dark-mode main .form-label,
        body.dark-mode main .form-text,
        body.dark-mode main small,
        body.dark-mode main .text-muted,
        body.dark-mode main .text-secondary,
        body.dark-mode main p{
            color:#cbd5e1 !important;
        }

        /* セレクトボックスやテキストエリア  */
        body.dark-mode .form-select,
        body.dark-mode textarea.form-control{
            background-color:#0f172a !important;
            border-color:#334155 !important;
            color:#f8fafc !important;
        }

        /* チャット画面（白いカテゴリーボタン・白い入力欄）をダーク化 */
        /* 「グループ」「個人」「Admin」の白いボタン */
        body.dark-mode main .btn-light,
        body.dark-mode main .btn-white,
        body.dark-mode main .btn-outline-secondary,
        body.dark-mode main [class*="tab"],
        body.dark-mode main [class*="filter"] button {
            background-color: #1e293b !important;
            border-color: #334155 !important;
            color: #e2e8f0 !important;
        }
        /* 選択中の「すべて」ボタン */
        body.dark-mode main .btn-dark,
        body.dark-mode main .active {
            background-color: #0d6efd !important;
            border-color: #0d6efd !important;
            color: #ffffff !important;
        }
        /* 下部の「メッセージを入力...」の白い枠 */
        body.dark-mode main .input-group,
        body.dark-mode main form .rounded-pill{
            background-color:#0f172a !important;
            border-color:#334155 !important;
            color:#f8fafc !important;
        }


        /* 入力欄の中身（濃い二重のライン・背景）を消して馴染ませる*/
        body.dark-mode main .input-group input[type="text"],
        body.dark-mode main .input-group textarea,
        body.dark-mode main form .rounded-pill input[type="text"],
        body.dark-mode main form .rounded-pill input[type="search"],
        body.dark-mode main form .rounded-pill textarea{
            background-color:transparent !important;
            border:none !important;
            box-shadow:none !important;
            color:#f8fafc !important;
        }

        /* ===== ログイン画面（.input-group）だけ修正 ===== */
        body.dark-mode main .input-group {
            background-color: #0f172a !important;
            border: 1px solid #334155 !important;
            border-radius: 0.75rem !important;
            overflow: hidden !important;
        }

        body.dark-mode main .input-group .form-control,
        body.dark-mode main .input-group input:-webkit-autofill,
        body.dark-mode main .input-group input:-webkit-autofill:hover,
        body.dark-mode main .input-group input:-webkit-autofill:focus {
            background-color: #0f172a !important;
            color: #f8fafc !important;
            -webkit-text-fill-color: #f8fafc !important;
            -webkit-box-shadow: 0 0 0 1000px #0f172a inset !important;
            box-shadow: 0 0 0 1000px #0f172a inset !important;
            caret-color: #f8fafc !important;
            border: none !important;
        }

        body.dark-mode main .input-group .input-group-text,
        body.dark-mode main .input-group button {
            background-color: transparent !important;
            border: none !important;
            box-shadow: none !important;
            color: #94a3b8 !important;
        }
        /* 他のページの通常の入力欄（ログインやプロフィールなど）はそのままダーク維持 */
        body.dark-mode main input[type="text"]:not(.input-group input):not(.rounded-pill input),
        body.dark-mode main input[type="search"]:not(.input-group input):not(.rounded-pill input),
        body.dark-mode main textarea:not(.input-group textarea):not(.rounded-pill textarea){
            background-color:#0f172a !important;
            border-color:#334155 !important;
            color:#f8fafc !important;
        }

        body.dark-mode main input::placeholder,
        body.dark-mode main textarea::placeholder{
            color:#94a3b8 !important;
        }
        /* サイドバーのチャットアイコンなどの不自然な黒背景を消す*/
        body.dark-mode nav i,
        body.dark-mode aside i,
        body.dark-mode nav button,
        body.dark-mode aside button,
        body.dark-mode nav .bi,
        body.dark-mode aside .bi {
            background-color: transparent !important;
            box-shadow: none !important;
        }

        /*　チャット画面のフィルター、入力、枠線  */
        body.dark-mode main .btn-light,
        body.dark-mode main .btn-outline-secondary{
            background-color:#0f172a !important;
            border-color:#334155 !important;
            color:#e2e8f0 !important;
        }

        /* お知らせなどの白いとこをダークモードに */
        body.dark-mode main .border,
        body.dark-mode main .border-bottom,
        body.dark-mode main .border-top,
        body.dark-mode main .border-end{
            border-color:#334155 !important;
        }

        /* プロフィール */
        /* ダークモード時、消えていたラベル・小文字を明るいグレー/白にする */
        body.dark-mode main label,
        body.dark-mode main .form-label,
        body.dark-mode main .small,
        body.dark-mode main small,
        body.dark-mode main .text-muted,
        body.dark-mode main .text-secondary {
            color: #cbd5e1 !important;
        }

        /* ===== 6. ライトモード時に文字が暗く/薄くなっていたのを防止 ===== */
        body:not(.dark-mode) main p {
            color: inherit;
        }

        /* ログアウト（通常時） */
        body.dark-mode a[href*="logout"],
        body.dark-mode button[type="submit"]:has(.bi-box-arrow-right),
        body.dark-mode form[action*="logout"] button,
        body.dark-mode form[action*="logout"] i,
        body.dark-mode form[action*="logout"] span,
        body.dark-mode .text-danger,
        body.dark-mode .text-danger i {
            color: #f87171 !important;
            background-color: transparent !important;
        }

        /* ログアウト（カーソルを置いた時：ホバー時） */
        body.dark-mode a[href*="logout"]:hover,
        body.dark-mode button[type="submit"]:has(.bi-box-arrow-right):hover,
        body.dark-mode form[action*="logout"] button:hover {
            background-color: rgba(248, 113, 113, 0.15) !important; /* うっすら赤い背景 */
            border-radius: 12px;
        }

        /* ホバーした時の文字とアイコンの色を少しはっきりさせる */
        a[href*="logout"]:hover i,
        a[href*="logout"]:hover span,
        form[action*="logout"] button:hover i,
        form[action*="logout"] button:hover span {
            color: #fca5a5 !important; /* 少し明るい赤 */
        }

        /* ===== 登録画面：フォーム周りの背景を透明化して、カードを半透明にする ===== */
        body.dark-mode main,
        body.dark-mode main > .container,
        body.dark-mode main > .container-fluid,
        body.dark-mode main > div {
            background-color: transparent !important;
            background-image: none !important;
        }

        /* カード本体（半透明のすりガラス） */
        body.dark-mode main .card,
        body.dark-mode main .bg-white,
        body.dark-mode main .rounded-4,
        body.dark-mode main form.card {
            background-color: rgba(15, 23, 42, 0.55) !important; /* ← 数字が小さいほど後ろが透けます */
            backdrop-filter: blur(8px) !important;
            -webkit-backdrop-filter: blur(8px) !important;
            border: 1px solid rgba(148, 163, 184, 0.25) !important;
        }

        /* 入力欄（白い外枠と目のアイコンの段差を消して1つの枠に統一） */
        body.dark-mode main .input-group {
            background-color: rgba(15, 23, 42, 0.85) !important;
            border: 1px solid #334155 !important;
            border-radius: 0.5rem !important;
            overflow: hidden !important;
        }
        body.dark-mode main .input-group .form-control,
        body.dark-mode main .input-group .input-group-text,
        body.dark-mode main .input-group button {
            background-color: transparent !important;
            border: none !important;
            box-shadow: none !important;
            color: #f8fafc !important;
        }
        body.dark-mode main .input-group .input-group-text i,
        body.dark-mode main .input-group button i {
            color: #94a3b8 !important;
        }

        /* 「個人」「グループ」ボタン（未選択） */
        body.dark-mode main .btn-outline-secondary,
        body.dark-mode main .btn-outline-primary,
        body.dark-mode main label.btn {
            background-color: #1e293b !important;
            border: 1px solid #475569 !important;
            color: #e2e8f0 !important;
        }
        body.dark-mode main label.btn i,
        body.dark-mode main .btn-outline-secondary i,
        body.dark-mode main .btn-outline-primary i {
            color: #cbd5e1 !important;
        }

        /* 「個人」「グループ」ボタン（選択中・見やすいブルー） */
        body.dark-mode main .btn-check:checked + label,
        body.dark-mode main input[type="radio"]:checked + label,
        body.dark-mode main .active {
            background-color: rgba(56, 189, 248, 0.22) !important;
            border: 2px solid #38bdf8 !important;
            color: #7dd3fc !important;
        }
        body.dark-mode main .btn-check:checked + label i,
        body.dark-mode main input[type="radio"]:checked + label i,
        body.dark-mode main .active i {
            color: #7dd3fc !important;
        }

        /*マイページの白い余白を完全にダーク化*/
        html:has(body.dark-mode),
        body.dark-mode,
        body.dark-mode .vt-mypage-wrap,
        body.dark-mode .vt-mypage-shell,
        body.dark-mode .vt-mypage-shell > div,
        body.dark-mode .vt-mypage-shell > div > main,
        body.dark-mode main.container.py-4 {
            background-color: #0b1120 !important;
            background-image: none !important;
        }

        /* 左サイドメニューの背景もダークスレートで統一 */
        body.dark-mode .vt-left-nav {
            background-color: #0f172a !important;
            border-color: #1e293b !important;
        }
    </style>
</head>

@php
    $language = $language ?? (request('lang') === 'en' ? 'en' : 'ja');
    $copy =
        $copy ??
        ($language === 'en'
            ? [
                'language' => 'Language',
                'login' => 'Login',
            ]
            : [
                'language' => '言語',
                'login' => 'ログイン',
            ]);

    $authUser = auth()->user();
    $navAvatarPath = $authUser?->creatorProfile?->avatar ?? ($authUser?->avatar ?? null);
    $navAvatarUrl = $navAvatarPath ? asset('storage/' . $navAvatarPath) : null;
@endphp

<body>
    
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const darkModeToggle = document.getElementById('darkModeToggle');
        const darkModeIcon = document.getElementById('darkModeIcon');

        // 前回の設定を反映（ボタンがないページでも背景色は反映する）
        if (localStorage.getItem('viewtubar-dark') === 'on') {
            document.body.classList.add('dark-mode');
            if (darkModeIcon) {
                darkModeIcon.classList.replace('bi-moon-stars-fill', 'bi-sun-fill');
                darkModeIcon.classList.replace('text-primary', 'text-warning');
            }
        }

        // ボタンがあるページだけクリックイベントを登録
        if (darkModeToggle) {
            darkModeToggle.addEventListener('click', () => {
                const isDark = document.body.classList.toggle('dark-mode');
                localStorage.setItem('viewtubar-dark', isDark ? 'on' : 'off');

                if (darkModeIcon) {
                    if (isDark) {
                        darkModeIcon.classList.replace('bi-moon-stars-fill', 'bi-sun-fill');
                        darkModeIcon.classList.replace('text-primary', 'text-warning');
                    } else {
                        darkModeIcon.classList.replace('bi-sun-fill', 'bi-moon-stars-fill');
                        darkModeIcon.classList.replace('text-warning', 'text-primary');
                    }
                }
            });
        }
    });
    </script>

    <header class="bg-white border-bottom">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
           <x-logo />
            <div class="d-flex flex-wrap align-items-center gap-2">
                <button type="button" id="darkModeToggle"
                    class="btn btn-light border rounded-pill px-3 d-inline-flex align-items-center"
                    aria-label="ダークモード切り替え">
                    <i class="bi bi-moon-stars-fill text-primary" id="darkModeIcon"></i>
                </button>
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

                {{-- 丸いユーザーアイコン（押すとマイページへ） --}}
                <a href="{{ auth()->check() && auth()->user()->isAdmin() ? route('admin.home') : route('profile.index') }}"
                    class="vt-nav-avatar-link"
                    title="マイページ"
                    aria-label="マイページ">
                    @if ($navAvatarUrl)
                        <img src="{{ $navAvatarUrl }}"
                            alt="{{ $authUser->name ?? 'ユーザー' }}"
                            class="vt-nav-avatar-img">
                    @else
                        <i class="bi bi-person-fill fs-5" aria-hidden="true"></i>
                    @endif
                </a>
            </div>
        </div>
    </header>

    <main class="py-4">
        @yield('content')
    </main>
</body>

</html>