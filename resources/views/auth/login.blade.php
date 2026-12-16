@extends('layouts.app')

@section('content')
    <style>
        /* 背景 */
        body {
            min-height: 100vh;
            background: linear-gradient(
                135deg, #d6e7fc, #edf4ff, #c6dffa
            );
            font-family: Arial, sans-serif;
            position: relative;
            isolation: isolate;
        }

        /* 背景の波 */
        body::before {
            content: "";
            position: fixed;
            top: -300px;
            left: -200px;
            width: 900px;
            height: 500px;
            background: rgba(130, 185, 245, 0.2);
            border-radius: 50%;
            transform: rotate(-25deg);
            z-index: -1;
        }

        body::after {
            content: "";
            position: fixed;
            bottom: -300px;
            right: -200px;
            width: 1000px;
            height: 500px;
            background: rgba(130, 185, 245, 0.3);
            border-radius: 50%;
            transform: rotate(-25deg);
            z-index: -1;
        }

        /* 白いログインカード */
        .login-card {
            width: 100%;
            max-width: 380px;
            padding: 22px 28px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(30, 90, 160, 0.15);
        }

        /* ロゴ */
        .logo {
            width: 210px;
            max-width: 100%;
            max-height: 75px;
            object-fit: contain;
            margin-bottom: 12px;
        }

        /* タイトル */
        .login-title {
            color: #102341;
            font-size: 22px;
            font-weight: bold;
        }

        /* 説明文 */
        .description {
            color: #667085;
            font-size: 12px;
        }

        /* 入力欄 */
        .form-control {
            height: 38px;
            font-size: 13px;
            border-left: none;
        }

        .input-group-text {
            background: white;
            color: #667085;
            border-right: none;
            padding: 0 12px;
        }

        .input-group:focus-within {
            border-radius: 6px;
            box-shadow: 0 0 0 2px #408cff;
        }

        .form-control:focus {
            border-color: #dee2e6;
            box-shadow: none;
        }

        /* パスワード表示ボタン */
        .password-toggle {
            background: white;
            color: #667085;
            border: 1px solid #dee2e6;
            border-left: none;
        }

        #password {
            border-right: none;
        }

        /* ログインボタン */
        .login-btn {
            background: linear-gradient(
                90deg, #006aff, #004ce5
            );
            color: white;
            border: none;
            border-radius: 12px;
            height: 40px;
            font-size: 15px;
            font-weight: bold;
        }

        .login-btn:hover {
            background: #0045cc;
            color: white;
        }

        /* パスワードリセット */
        .reset-link {
            color: #005bff;
            font-weight: bold;
        }

        .login-card small {
            font-size: 11px;
        }

        a {
            text-decoration: none;
        }
    </style>

    <div class="container d-flex justify-content-center pt-3 pb-4">

        <div class="login-card">

            <!-- ロゴ・タイトル -->
            <div class="text-center">

                <img src="{{ asset('images/viewtubar-logo.jpg.jpg') }}"
                     class="logo"
                     alt="ViewTubar">

                <h2 class="login-title">
                    ログイン
                </h2>

                <p class="description mb-3">
                    ViewTubarにログインして、<br>
                    クリエイターやコンテンツを楽しもう
                </p>

            </div>

            <!-- ログインフォーム -->
            <form action="{{ url('/login') }}" method="POST">

                @csrf

                <!-- メールアドレス -->
                <div class="mb-3">

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="bi bi-envelope"></i>
                        </span>

                        <input type="email"
                               name="email"
                               class="form-control"
                               placeholder="メールアドレス"
                               aria-label="メールアドレス"
                               value="{{ old('email') }}"
                               autocomplete="email"
                               required autofocus>

                    </div>

                    @error('email')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                </div>

                <!-- パスワード -->
                <div class="mb-3">

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </span>

                        <input type="password"
                               name="password"
                               id="password"
                               class="form-control"
                               placeholder="パスワード"
                               aria-label="パスワード"
                               autocomplete="current-password"
                               required>

                        <button type="button"
                                class="btn password-toggle"
                                aria-label="パスワードの表示・非表示"
                                onclick="togglePassword()">

                            <i class="bi bi-eye-slash"
                               id="eyeIcon"></i>

                        </button>

                    </div>

                    @error('password')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror

                </div>

                <!-- ログインボタン -->
                <button type="submit"
                        class="btn login-btn w-100 mt-2">

                    ログイン

                </button>

            </form>

            <!-- 新規登録へのリンク -->
            <div class="text-center mt-3">

                <small>
                    アカウントをお持ちでないですか？

                    @if (Route::has('register'))

                        <a href="{{ route('register') }}"
                           class="reset-link">
                            新規登録
                        </a>

                    @else

                        <a href="{{ url('/register') }}"
                           class="reset-link">
                            新規登録
                        </a>

                    @endif
                </small>

            </div>

        </div>

    </div>

    <!-- パスワードの表示・非表示 -->
    <script>
        function togglePassword() {

            const password = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            if (password.type === 'password') {

                password.type = 'text';
                eyeIcon.className = 'bi bi-eye';

            } else {

                password.type = 'password';
                eyeIcon.className = 'bi bi-eye-slash';

            }
        }
    </script>
@endsection