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

                {{-- 丸いユーザーアイコン（押すとマイページへ） --}}
                <a href="{{ route('profile.index') }}"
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