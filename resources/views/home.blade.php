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
            'view_profile' => 'プロフィールを見る',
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
            'view_profile' => 'View Profile',
        ],
    ][$language];

   $selectedCategory = request()->query('category');

    // Controllerから $categories が渡されていればそれを使い、なければ空コレクションにする
    $categoryItems = $categories ?? collect();

    // Controllerから $creators が渡されていればそれを使う（モデルでも配列でも扱えるようにする）
    $creatorItems = $creators ?? collect();
@endphp

<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet"
        href="[https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css](https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css)">


    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>

<body class="bg-light">
    <header class="bg-white border-bottom">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
          <x-logo />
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

                @if (\Illuminate\Support\Facades\Route::has('login'))
                    <a href="{{ auth()->check() ? route('profile.index') : route('login') }}"
                        class="btn btn-outline-primary">
                        {{ auth()->check() ? ($language === 'en' ? 'My Profile' : 'マイページ') : $copy['login'] }}
                    </a>
                @else
                    <button type="button" class="btn btn-outline-primary" disabled>{{ $copy['login'] }}</button>
                @endif
            </div>
        </div>
    </header>

    <main class="container py-4">
        <section class="bg-primary-subtle rounded-4 p-4 p-lg-5 mb-4" aria-label="{{ $copy['intro'] }}">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <p class="small fw-bold text-primary mb-2" lang="en">FIND YOUR PEOPLE.</p>
                    <p class="h2 fw-bold mb-3">{{ $copy['tagline'] }}</p>
                    <p class="text-body-secondary mb-0">{{ $copy['intro_text'] }}</p>
                </div>

                <div class="col-lg-4">
                    <div class="bg-white rounded-4 p-3 p-xl-4">
                        <p class="small fw-semibold text-primary mb-2">{{ $copy['for_creators'] }}</p>
                        <p class="fw-bold mb-2">{{ $copy['creator_title'] }}</p>
                        <p class="small text-body-secondary mb-3">{{ $copy['template_text'] }}</p>

                        @if (\Illuminate\Support\Facades\Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="btn btn-primary w-100 d-flex justify-content-between align-items-center">
                                {{ $copy['create_site'] }}
                                <span aria-hidden="true">→</span>
                            </a>
                        @else
                            <button type="button" class="btn btn-primary w-100"
                                disabled>{{ $copy['create_site'] }}</button>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-primary-subtle rounded-4 p-4 p-md-5 text-center">
            <h1 class="fw-bold">{{ $copy['search_title'] }}</h1>
            <p>{{ $copy['search_text'] }}</p>

            <div class="input-group mx-auto" style="max-width: 600px;">
                <input type="search" class="form-control" aria-label="{{ $copy['keyword'] }}"
                    placeholder="{{ $copy['keyword'] }}">
                <button type="button" class="btn btn-primary" disabled>{{ $copy['search'] }}</button>
            </div>
        </section>

<div class="d-flex flex-wrap gap-2 my-4">
            <a href="{{ request()->fullUrlWithQuery(['category' => null]) }}"
                class="badge text-decoration-none p-2 {{ empty($selectedCategory) ? 'text-bg-primary' : 'bg-white text-dark border' }}">
                {{ $copy['all'] }}
            </a>

            @foreach ($categoryItems as $category)
                @php
                    $categoryKey = $category->slug ?? $category->id;
                    $categoryLabel = $language === 'en' && !empty($category->name_en) ? $category->name_en : $category->name;
                    $isSelected = (string) $selectedCategory === (string) $categoryKey;
                @endphp
                <a href="{{ request()->fullUrlWithQuery(['category' => $categoryKey]) }}"
                    class="badge text-decoration-none p-2 {{ $isSelected ? 'text-bg-primary' : 'bg-white text-dark border' }}">
                    {{ $categoryLabel }}
                </a>
            @endforeach
        </div>

        <h2 class="h4 fw-bold mb-3">{{ $copy['directory'] }}</h2>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3">
            @foreach ($creatorItems as $creator)
                @php
                    $categoryId = is_array($creator)
                        ? ($creator['category_id'] ?? ($creator['category']['id'] ?? null))
                        : ($creator->category_id ?? ($creator->category->id ?? null));

                    $matchedCategory = collect($categoryItems)->first(function ($cat) use ($categoryId) {
                        $catId = is_array($cat) ? ($cat['id'] ?? null) : ($cat->id ?? null);
                        return (string) $catId === (string) $categoryId;
                    });

                    $catName = is_array($matchedCategory) ? ($matchedCategory['name'] ?? null) : ($matchedCategory->name ?? null);
                    $catNameEn = is_array($matchedCategory) ? ($matchedCategory['name_en'] ?? null) : ($matchedCategory->name_en ?? null);
                    $categoryLabel = $matchedCategory
                        ? ($language === 'en' && !empty($catNameEn) ? $catNameEn : ($catName ?? '未分類'))
                        : ($copy['uncategorized'] ?? '未分類');

                    $imageName = is_array($creator)
                        ? ($creator['image'] ?? ($creator['avatar'] ?? null))
                        : ($creator->image ?? ($creator->avatar ?? null));
                    $imagePath = !empty($imageName) ? 'images/' . ltrim($imageName, '/') : null;
                @endphp
                <div class="col">
                    <article class="card h-100 overflow-hidden">
                        @if ($imagePath && is_file(public_path($imagePath)))
                            <img src="{{ asset($imagePath) }}" alt="{{ $creator->account_name }}" class="card-img-top object-fit-cover"
                                style="height: 160px;">
                        @else
                            <div class="bg-primary-subtle d-grid align-items-center text-center text-primary"
                                style="height: 160px;" aria-hidden="true">
                                <span class="fw-bold">{{ $categoryLabel }}</span>
                            </div>
                        @endif

                        <div class="card-body d-flex flex-column">
                            <span class="badge text-bg-light align-self-start">{{ $categoryLabel }}</span>
                            <h3 class="h5 fw-bold mt-2">{{ $creator->account_name }}</h3>
                            @if (!empty($creator->bio))
                                <p class="card-text small text-secondary">{{ $creator->bio }}</p>
                            @endif
                            <a href="{{ route('users.show', $creator->user_id ?? ($creator->id ?? 1)) }}"
                                class="btn btn-outline-primary w-100 mt-auto">
                                {{ $copy['view_profile'] }}
                            </a>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </main>
</body>
 
</html>
{{-- @endsection --}}
