<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', '管理者ダッシュボード') - ViewTubar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f4f7fa;
            font-family: 'Helvetica Neue', Arial, 'Hiragino Kaku Gothic ProN', 'Hiragino Sans', Meiryo, sans-serif;
            color: #333;
        }

        /* 左サイドバー（nav） */
        .sidebar {
            width: 220px;
            min-height: 100vh;
            background-color: #eef3f9;
            border-right: 1px solid #e0e6ed;
            padding: 20px 12px;
        }

        .brand-logo {
            font-weight: bold;
            font-size: 1.25rem;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0 12px 24px;
            text-decoration: none;
        }

        .brand-icon {
            background-color: #1d6ce0;
            color: white;
            width: 28px;
            height: 28px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
        }

        .nav-link-custom {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
            color: #475569;
            text-decoration: none;
            border-radius: 24px;
            margin-bottom: 6px;
            font-weight: 500;
            transition: background-color 0.2s;
        }

        .nav-link-custom:hover {
            background-color: #e2e8f0;
            color: #1e293b;
        }

        .nav-link-custom.active {
            background-color: #dbeafe;
            color: #1e40af;
            font-weight: 600;
        }

        /* 上部nav（ヘッダー） */
        .top-navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 24px;
        }

        .top-search-input {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 8px 14px 8px 38px;
            font-size: 0.9rem;
            background-color: #ffffff;
            width: 100%;
        }

        .top-search-input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
        }

        .top-status-select {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 8px 14px;
            font-size: 0.9rem;
            color: #334155;
            background-color: #ffffff;
            min-width: 180px;
        }

        .top-status-select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
        }

        .btn-top-search {
            background-color: #1d6ce0;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            padding: 8px 20px;
            font-size: 0.9rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .btn-top-search:hover {
            background-color: #1558bd;
            color: #ffffff;
        }

        .user-avatar-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: #e2e8f0;
            color: #475569;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        /* メインカード */
        .dashboard-card {
            background-color: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
        }

        .table-custom th {
            color: #475569;
            font-weight: 600;
            font-size: 0.9rem;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 16px;
            background-color: #f8fafc;
        }

        .table-custom td {
            padding: 16px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            height: 56px;
        }
    </style>
</head>

<body>

    <div class="d-flex">
       <!-- 左サイドバー（nav） -->
    <aside class="sidebar d-flex flex-column justify-content-between">
        <div>
            <a href="{{ url('/admin/home') }}" class="brand-logo">
                <span class="brand-icon"><i class="bi bi-play-fill"></i></span>
                <span>ViewTubar</span>
            </a>

            <nav class="nav flex-column">
                <a href="{{ url('/admin/home') }}" class="nav-link-custom {{ request()->is('admin/home') ? 'active' : '' }}">
                    <i class="bi bi-house-door"></i>
                    <span>Home</span>
                </a>
                <a href="{{ route('admin.users') }}" class="nav-link-custom {{ request()->is('admin/users*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span>ユーザー管理</span>
                </a>
                <a href="{{ route('admin.messages') }}" class="nav-link-custom {{ request()->is('admin/message*') ? 'active' : '' }}">
                    <i class="bi bi-folder"></i>
                    <span>メッセージ管理</span>
                </a>
                <a href="{{ route('admin.contents') }}" class="nav-link-custom {{ request()->is('admin/contents*') ? 'active' : '' }}">
                    <i class="bi bi-hand-thumbs-up"></i>
                    <span>コンテンツ管理</span>
                </a>
                <a href="#" class="nav-link-custom {{ request()->is('admin/settings*') ? 'active' : '' }}">
                    <i class="bi bi-gear"></i>
                    <span>設定</span>
                </a>
            </nav>
        </div>

        {{-- @if(Auth::check() && (int) Auth::user()->role_id === \App\Models\User::ADMIN_ROLE_ID)
            <div class="mt-auto pt-4">
                <a href="{{ route('admin.home') }}" class="nav-link-custom {{ request()->is('admin*') ? 'active' : '' }}">
                    <i class="fa-solid fa-code-fork"></i>
                    <span>管理画面</span>
                </a>
            </div>
        @endif --}}
    </aside>

        <!-- 右側メインエリア nav -->
        <div class="flex-grow-1 d-flex flex-column">
            <!-- 上部nav -->
            <header class="top-navbar d-flex align-items-center justify-content-between gap-4">
                {{-- <!-- 検索フォーム群 -->
                <form action="#" method="GET" class="d-flex align-items-center gap-2 flex-grow-1"
                    style="max-width: 780px;">
                    <div class="position-relative flex-grow-1">
                        <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                        <input type="text" name="keyword" value="{{ request('keyword') }}" class="top-search-input"
                            placeholder="ユーザー名・メールアドレスで検索...">
                    </div>

                    <select name="status" class="top-status-select">
                        <option value=""
                            {{ request('status') === null || request('status') === '' ? 'selected' : '' }}>ステータス: すべて
                        </option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>アクティブ</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>非アクティブ
                        </option>
                    </select>

                    <button type="submit" class="btn-top-search">検索</button>
                </form> --}}

                <!-- 右端：丸アイコン + user -->
                {{-- <div class="d-flex align-items-center gap-2 ms-auto">
                    <div class="user-avatar-circle">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <span class="fw-medium text-secondary">{{ Auth::user()->name ?? 'user' }}</span>
                </div> --}}
                <!-- 右端：丸アイコン + user（ドロップダウン） -->
                <div class="dropdown ms-auto">
                    <button
                        type="button"
                        class="btn p-0 border-0 bg-transparent d-flex align-items-center gap-2 dropdown-toggle"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                    >
                        <div class="user-avatar-circle">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <span class="fw-medium text-secondary">{{ Auth::user()->name ?? 'user' }}</span>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end shadow-sm mt-2">
                        <li>
                            {{-- ユーザー画面（トップやホームなど）へのリンクに書き換えてください --}}
                            <a class="dropdown-item d-flex align-items-center gap-2" href="{{ url('/') }}">
                                <i class="bi bi-arrow-left-right"></i>
                                <span>ユーザー画面へ切り替え</span>
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            {{-- ルート名はプロジェクトに合わせて変更してください（例: logout / admin.logout） --}}
                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="dropdown-item d-flex align-items-center gap-2 text-danger">
                                    <i class="bi bi-box-arrow-right"></i>
                                    <span>ログアウト</span>
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </header>

            <!-- 各ページの内容が入る場所 -->
            <main class="p-4">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
