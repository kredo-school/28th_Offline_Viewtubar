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
        /* カード全体 */
        .register-card {
            width: 100%;
            max-width: 420px;
            padding: 28px 32px;
            border-radius: 24px;
            background-color: #ffffff;
        }

        /* ロゴ・見出し */
        .logo {
            width: 210px;
            max-height: 75px;
            object-fit: contain;
            margin-bottom: 12px;
        }

        .register-title {
            font-size: 24px;
            font-weight: 700;
            color: #0f172a;
        }

        .description {
            font-size: 13px;
            color: #475569;
        }

        /* 1つの枠に見せる input-group */
        .custom-input-group {
            display: flex;
            align-items: center;
            height: 46px;
            padding: 0 14px;
            background-color: #ffffff;
            border: 1.5px solid #cbd5e1;
            border-radius: 12px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        /* フォーカス時に枠線を青くする（画像1枚目のような状態） */
        .custom-input-group:focus-within {
            border-color: #0d6efd;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.15);
        }

        /* 左アイコン */
        .custom-input-group .input-icon-left {
            color: #64748b;
            font-size: 18px;
            margin-right: 10px;
            display: flex;
            align-items: center;
        }

        /* 枠内の input */
        .custom-input-group .form-control {
            border: none !important;
            box-shadow: none !important;
            background-color: transparent !important;
            padding: 0;
            height: 100%;
            font-size: 14px;
            color: #0f172a;
        }

        .custom-input-group .form-control::placeholder {
            color: #94a3b8;
        }

        /* 右側の目のアイコンボタン */
        .toggle-password-btn {
            border: none;
            background: transparent;
            color: #64748b;
            font-size: 18px;
            padding: 0 0 0 8px;
            display: flex;
            align-items: center;
            cursor: pointer;
        }

        .toggle-password-btn:hover {
            color: #0f172a;
        }

        /* 登録ボタン */
        .register-btn {
            height: 46px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 12px;
            background-color: #0066ff;
            border: none;
            color: #ffffff;
        }

        .register-btn:hover {
            background-color: #0052cc;
            color: #ffffff;
        }

        /* アカウント種別（個人・グループ）のラジオ選択 */
        .account-type-group {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .account-type-option {
            position: relative;
            cursor: pointer;
            margin: 0;
        }

        .account-type-radio {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .account-type-card {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 44px;
            padding: 0 12px;
            border: 1.5px solid #cbd5e1;
            border-radius: 12px;
            background-color: #ffffff;
            color: #334155;
            font-size: 14px;
            font-weight: 600;
            transition: border-color 0.2s ease, background-color 0.2s ease, color 0.2s ease, box-shadow 0.2s ease;
        }

        .account-type-option:hover .account-type-card {
            border-color: #93c5fd;
            background-color: #f8fafc;
        }

        .account-type-radio:checked+.account-type-card {
            border-color: #0066ff;
            background-color: #eff6ff;
            color: #0066ff;
            box-shadow: 0 0 0 3px rgba(0, 102, 255, 0.12);
        }

        .account-type-radio:focus-visible+.account-type-card {
            border-color: #0d6efd;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.2);
        }
    </style>

    <div class="container d-flex justify-content-center pt-3 pb-4">
        <div class="register-card">

            <!-- ロゴ・タイトル -->
            <div class="text-center">
                <img src="{{ asset('images/viewtubar-logo.jpg.jpg') }}" class="logo" alt="ViewTubar">
                <h2 class="register-title">アカウントを登録</h2>
                <p class="description mb-4">ViewTubarでクリエイターやコンテンツを楽しもう</p>
            </div>

            <!-- 登録フォーム -->
            <form action="{{ route('register') }}" method="POST">
                @csrf

                <!-- アカウント名 -->
                <div class="mb-3">
                    <div class="custom-input-group">
                        <span class="input-icon-left">
                            <i class="bi bi-person"></i>
                        </span>
                        <input type="text" name="name" class="form-control" placeholder="アカウント名" aria-label="アカウント名"
                            value="{{ old('name') }}" required autofocus>
                    </div>
                    @error('name')
                        <small class="text-danger d-block mt-1">{{ $message }}</small>
                    @enderror
                </div>

                <!-- メールアドレス -->
                <div class="mb-3">
                    <div class="custom-input-group">
                        <span class="input-icon-left">
                            <i class="bi bi-envelope"></i>
                        </span>
                        <input type="email" name="email" class="form-control" placeholder="メールアドレス" aria-label="メールアドレス"
                            value="{{ old('email') }}" required>
                    </div>
                    @error('email')
                        <small class="text-danger d-block mt-1">{{ $message }}</small>
                    @enderror
                </div>

                <!-- パスワード -->
                <div class="mb-3">
                    <div class="custom-input-group">
                        <span class="input-icon-left">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input type="password" name="password" class="form-control password-input" placeholder="パスワード"
                            aria-label="パスワード" autocomplete="new-password" required>
                        <button type="button" class="toggle-password-btn" aria-label="パスワードを表示">
                            <i class="bi bi-eye-slash"></i>
                        </button>
                    </div>
                    @error('password')
                        <small class="text-danger d-block mt-1">{{ $message }}</small>
                    @enderror
                </div>

                <!-- パスワード確認 -->
                <div class="mb-4">
                    <div class="custom-input-group">
                        <span class="input-icon-left">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input type="password" name="password_confirmation" class="form-control password-input"
                            placeholder="パスワード確認" aria-label="パスワード確認" autocomplete="new-password" required>
                        <button type="button" class="toggle-password-btn" aria-label="パスワード確認を表示">
                            <i class="bi bi-eye-slash"></i>
                        </button>
                    </div>
                </div>

                <!-- アカウント種別（個人・グループ） -->
                <div class="mb-3">
                    <div class="account-type-group" role="radiogroup" aria-label="アカウント種別">
                        <label class="account-type-option">
                            <input type="radio" name="account_type" value="individual" class="account-type-radio"
                                {{ old('account_type', 'individual') === 'individual' ? 'checked' : '' }} required>
                            <span class="account-type-card">
                                <i class="bi bi-person-fill" aria-hidden="true"></i>
                                <span>個人</span>
                            </span>
                        </label>

                        <label class="account-type-option">
                            <input type="radio" name="account_type" value="group" class="account-type-radio"
                                {{ old('account_type') === 'group' ? 'checked' : '' }} required>
                            <span class="account-type-card">
                                <i class="bi bi-people-fill" aria-hidden="true"></i>
                                <span>グループ</span>
                            </span>
                        </label>
                    </div>
                    @error('account_type')
                        <small class="text-danger d-block mt-1">{{ $message }}</small>
                    @enderror
                </div>

                <!-- 登録ボタン -->
                <button type="submit" class="btn register-btn w-100">
                    登録する
                </button>

            </form>

            <!-- ログインへのリンク -->
            <div class="text-center mt-4">
                <small class="text-secondary">
                    すでにアカウントをお持ちですか？
                    <a href="{{ url('/login') }}" class="text-primary fw-semibold text-decoration-none">
                        ログイン
                    </a>
                </small>
            </div>

        </div>
    </div>

    <script>
        document.querySelectorAll('.toggle-password-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                const group = btn.closest('.custom-input-group');
                const input = group.querySelector('.password-input');
                const icon = btn.querySelector('i');

                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';

                icon.classList.toggle('bi-eye-slash', !isPassword);
                icon.classList.toggle('bi-eye', isPassword);
            });
        });
    </script>
@endsection
