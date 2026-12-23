@extends('layouts.app')

@section('content')
    <style>
        .vt-theme-scope {
            --vt-page-bg: linear-gradient(160deg, #e0f2fe 0%, #dbeafe 50%, #eff6ff 100%);
            --vt-card-bg: rgba(255, 255, 255, 0.92);
            --vt-border: #bae6fd;
            --vt-card-border: #bfdbfe;
            --vt-text: #0f172a;
            --vt-muted: #475569;
            --vt-label: #0369a1;
            --vt-surface: #f8fafc;
            --vt-soft-bg: #f0f9ff;
            --vt-soft-hover: #e0f2fe;
            --vt-input-bg: #ffffff;
            --vt-focus-ring: rgba(14, 165, 233, 0.22);
            --vt-banner-bg: linear-gradient(120deg, #0284c7 0%, #2563eb 100%);
            --vt-btn-bg: linear-gradient(90deg, #0284c7, #2563eb);
            --vt-shadow: 0 18px 40px rgba(2, 132, 199, 0.12);
        }

        /* 1. スカイブルー（sky） */
        .vt-theme-scope[data-theme="sky"] {
            --vt-page-bg: linear-gradient(160deg, #e0f2fe 0%, #dbeafe 50%, #eff6ff 100%);
            --vt-card-bg: rgba(255, 255, 255, 0.92);
            --vt-border: #bae6fd;
            --vt-card-border: #bfdbfe;
            --vt-text: #0f172a;
            --vt-muted: #475569;
            --vt-label: #0369a1;
            --vt-surface: #f8fafc;
            --vt-soft-bg: #f0f9ff;
            --vt-soft-hover: #e0f2fe;
            --vt-input-bg: #ffffff;
            --vt-focus-ring: rgba(14, 165, 233, 0.22);
            --vt-banner-bg: linear-gradient(120deg, #0284c7 0%, #2563eb 100%);
            --vt-btn-bg: linear-gradient(90deg, #0284c7, #2563eb);
            --vt-shadow: 0 18px 40px rgba(2, 132, 199, 0.12);
        }

        /* 2. ディープネオン（ocean） */
        .vt-theme-scope[data-theme="ocean"] {
            --vt-page-bg: linear-gradient(160deg, #020617 0%, #0f172a 55%, #172554 100%);
            --vt-card-bg: rgba(15, 23, 42, 0.94);
            --vt-border: #1e3a8a;
            --vt-card-border: #1d4ed8;
            --vt-text: #f8fafc;
            --vt-muted: #94a3b8;
            --vt-label: #38bdf8;
            --vt-surface: #0f172a;
            --vt-soft-bg: rgba(30, 58, 138, 0.35);
            --vt-soft-hover: rgba(37, 99, 235, 0.45);
            --vt-input-bg: #020617;
            --vt-focus-ring: rgba(56, 189, 248, 0.28);
            --vt-banner-bg: linear-gradient(120deg, #0369a1 0%, #1d4ed8 100%);
            --vt-btn-bg: linear-gradient(90deg, #0ea5e9, #3b82f6);
            --vt-shadow: 0 18px 40px rgba(2, 6, 23, 0.55);
        }

        /* 3. ブラウン（brown） */
        .vt-theme-scope[data-theme="brown"] {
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

        .vt-theme-option input[value="brown"]:checked + .vt-theme-box {
            border-color: #78350f !important;
            background-color: #fdf8f6 !important;
            box-shadow: 0 0 0 3px rgba(120, 53, 15, 0.25) !important;
        }

        .vt-theme-thumb.theme-brown {
            background: linear-gradient(135deg, #f5ebe0 0%, #e3d5ca 100%);
        }

        .vt-edit-page {
            min-height: 100vh;
            padding: 32px 16px 64px;
            background: var(--vt-page-bg);
            color: var(--vt-text);
            transition: background 0.25s ease, color 0.25s ease;
        }

        .vt-edit-card {
            max-width: 720px;
            margin: 0 auto;
            background: var(--vt-card-bg);
            backdrop-filter: blur(12px);
            border: 1.5px solid var(--vt-card-border);
            border-radius: 28px;
            padding: 28px 24px;
            box-shadow: var(--vt-shadow);
            transition: background-color 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .vt-header-banner {
            background: var(--vt-banner-bg);
            color: #ffffff;
            border-radius: 20px;
            padding: 20px 22px;
            margin-bottom: 24px;
            box-shadow: 0 10px 24px rgba(37, 99, 235, 0.18);
        }

        .vt-label {
            display: block;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            color: var(--vt-label);
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        .vt-theme-scope .text-muted {
            color: var(--vt-muted) !important;
        }

        .vt-theme-scope .text-primary {
            color: var(--vt-label) !important;
        }

        /* DESIGN THEME カード選択 */
        .vt-theme-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        .vt-theme-option input[type="radio"] {
            display: none;
        }

        .vt-theme-box {
            border: 2px solid var(--vt-border);
            border-radius: 18px;
            padding: 12px 8px;
            text-align: center;
            cursor: pointer;
            background: var(--vt-surface);
            color: var(--vt-text);
            transition: all 0.2s ease;
        }

        .vt-theme-option input[type="radio"]:checked+.vt-theme-box {
            border-color: var(--vt-label);
            background: var(--vt-soft-bg);
            box-shadow: 0 0 0 3px var(--vt-focus-ring);
            transform: translateY(-2px);
        }

        .vt-theme-thumb {
            width: 56px;
            height: 56px;
            margin: 0 auto 8px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            font-weight: 700;
        }

        .theme-sky {
            background: #e0f2fe;
            color: #0369a1;
        }

        .theme-ocean {
            background: #0f172a;
            color: #38bdf8;
            border: 1px solid #1e3a8a;
        }

        .theme-ice {
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }

        /* STYLE（ソロ / グループ） */
        .vt-style-toggle {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            background: var(--vt-soft-bg);
            padding: 10px 18px;
            border-radius: 999px;
            border: 1.5px solid var(--vt-border);
            color: var(--vt-text);
        }

        .vt-style-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin: 0;
            cursor: pointer;
            font-weight: 600;
        }

        .vt-style-toggle .form-check-input:checked {
            background-color: var(--vt-label);
            border-color: var(--vt-label);
        }

        /* プロフィール画像（左）＆ メイン画像（右）横並び */
        .vt-media-pair {
            display: flex;
            flex-wrap: wrap;
            align-items: stretch;
            gap: 16px;
        }

        .vt-avatar-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-width: 140px;
            padding: 14px 12px;
            border-radius: 18px;
            background: var(--vt-surface);
            border: 1.5px solid var(--vt-border);
        }

        .vt-avatar-wrap {
            position: relative;
            width: 88px;
            height: 88px;
        }

        .vt-avatar-preview {
            width: 88px;
            height: 88px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--vt-border);
            box-shadow: 0 6px 16px rgba(2, 132, 199, 0.16);
            background: var(--vt-soft-bg);
            display: block;
        }

        .vt-avatar-cam-btn {
            position: absolute;
            right: 0;
            bottom: 0;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--vt-btn-bg);
            color: #ffffff;
            border: 2.5px solid var(--vt-card-bg);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(2, 132, 199, 0.3);
            transition: transform 0.15s ease, opacity 0.15s ease;
        }

        .vt-avatar-cam-btn:hover {
            transform: scale(1.06);
            opacity: 0.95;
        }

        .vt-hero-box {
            flex: 1 1 260px;
            display: flex;
            align-items: center;
            gap: 14px;
            border: 2px dashed var(--vt-border);
            border-radius: 18px;
            padding: 14px;
            background: var(--vt-soft-bg);
            cursor: pointer;
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }

        .vt-hero-box:hover {
            background: var(--vt-soft-hover);
            border-color: var(--vt-label);
        }

        .vt-hero-preview {
            width: 120px;
            height: 76px;
            border-radius: 12px;
            object-fit: cover;
            border: 1.5px solid var(--vt-border);
            background: var(--vt-soft-bg);
            flex-shrink: 0;
        }

        .vt-input,
        .vt-textarea,
        .vt-select-square {
            width: 100%;
            border-radius: 14px;
            border: 1.5px solid var(--vt-border);
            padding: 10px 14px;
            background-color: var(--vt-input-bg);
            color: var(--vt-text);
            transition: border-color 0.2s ease, background-color 0.2s ease, color 0.2s ease;
        }

        .vt-input:focus,
        .vt-textarea:focus,
        .vt-select-square:focus {
            outline: none;
            border-color: var(--vt-label);
            box-shadow: 0 0 0 3px var(--vt-focus-ring);
        }

        .vt-submit-btn {
            width: 100%;
            border: none;
            border-radius: 999px;
            padding: 14px 24px;
            font-weight: 800;
            font-size: 1rem;
            color: #ffffff;
            background: var(--vt-btn-bg);
            box-shadow: 0 10px 24px rgba(2, 132, 199, 0.28);
            cursor: pointer;
            transition: transform 0.15s ease, opacity 0.15s ease;
        }

        .vt-submit-btn:hover {
            opacity: 0.95;
            transform: translateY(-1px);
        }
    </style>

    @php
        $currentTheme = old('design_theme', $profile->design_theme ?? 'sky');
        if (!in_array($currentTheme, ['sky', 'ocean', 'brown'], true)) {
            $currentTheme = 'sky';
        }

        $currentCreatorType = (string) old(
            'creator_type',
            $profile->creator_type ?? \App\Models\CreatorProfile::TYPE_SOLO,
        );
        $currentCategoryId = (string) old('category_id', $profile->category_id ?? '');

        $categoryOptions = $categories ?? [
            (object) ['id' => 1, 'name' => 'ゲーム'],
            (object) ['id' => 2, 'name' => 'バラエティー'],
            (object) ['id' => 3, 'name' => '音楽'],
            (object) ['id' => 4, 'name' => '教育'],
            (object) ['id' => 5, 'name' => '旅・観光'],
            (object) ['id' => 6, 'name' => 'スポーツ'],
            (object) ['id' => 7, 'name' => '食・グルメ'],
            (object) ['id' => 8, 'name' => '動物'],
            (object) ['id' => 9, 'name' => 'アート'],
            (object) ['id' => 10, 'name' => '金融'],
        ];

        $avatarSrc = !empty($profile->avatar)
            ? asset('storage/' . $profile->avatar)
            : 'https://placehold.co/160x160/e0f2fe/0369a1?text=ICON';

        $heroSrc = !empty($profile->hero_image)
            ? asset('storage/' . $profile->hero_image)
            : 'https://placehold.co/224x136/e0f2fe/0369a1?text=MAIN';
    @endphp

    <div id="vtThemeScope" class="vt-theme-scope" data-theme="{{ $currentTheme }}">
        <div class="vt-edit-page">
            <div class="vt-edit-card">
                <div class="vt-header-banner">
                    <div class="small fw-bold opacity-75">PROFILE SETUP</div>
                    <h1 class="h4 fw-bold mb-1">プロフィール編集</h1>
                    <p class="small mb-0 opacity-90">チャンネルや活動ページに表示する基本情報・動画・SNSリンクを設定しましょう。</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger rounded-4 mb-4">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- DESIGN THEME --}}
                    <div class="mb-4">
                        <span class="vt-label">DESIGN THEME</span>
                        <div class="vt-theme-grid">
                            <label class="vt-theme-option">
                                <input type="radio" name="design_theme" value="sky"
                                    {{ $currentTheme === 'sky' ? 'checked' : '' }}>
                                <div class="vt-theme-box">
                                    <div class="vt-theme-thumb theme-sky">☁</div>
                                    <div class="small fw-bold">スカイブルー</div>
                                </div>
                            </label>
                            <label class="vt-theme-option">
                                <input type="radio" name="design_theme" value="ocean"
                                    {{ $currentTheme === 'ocean' ? 'checked' : '' }}>
                                <div class="vt-theme-box">
                                    <div class="vt-theme-thumb theme-ocean">✦</div>
                                    <div class="small fw-bold">ディープネオン</div>
                                </div>
                            </label>
                            <label class="vt-theme-option">
                                <input type="radio" name="design_theme" value="brown"
                                    {{ $currentTheme === 'browm' ? 'checked' : '' }}>
                                <div class="vt-theme-box">
                                     <div class="vt-theme-thumb theme-brown">☕</div>
                                    <div class="small fw-bold">ブラウン</div>
                                </div>
                            </label>
                        </div>
                    </div>

                    {{-- STYLE（ソロ / グループ） --}}
                    <div class="mb-4">
                        <span class="vt-label">STYLE</span>
                        <div class="vt-style-toggle">
                            <label class="vt-style-item">
                                <input type="radio" name="creator_type" value="{{ \App\Models\CreatorProfile::TYPE_SOLO }}"
                                    class="vt-style-check"
                                    {{ $currentCreatorType === \App\Models\CreatorProfile::TYPE_SOLO ? 'checked' : '' }}
                                    required>
                                <span>ソロ</span>
                            </label>
                            <label class="vt-style-item">
                                <input type="radio" name="creator_type" value="{{ \App\Models\CreatorProfile::TYPE_GROUP }}"
                                    class="vt-style-check"
                                    {{ $currentCreatorType === \App\Models\CreatorProfile::TYPE_GROUP ? 'checked' : '' }}>
                                <span>グループ</span>
                            </label>
                        </div>
                    </div>

                    {{-- CHANNEL NAME（DB: account_name） --}}
                    <div class="mb-4">
                        <label for="account_name" class="vt-label">CHANNEL NAME / アカウント名</label>
                        <input type="text" id="account_name" name="account_name" class="vt-input"
                            value="{{ old('account_name', $profile->account_name ?? '') }}" placeholder="例：日常組 / ピクセルクラブ"
                            required>
                    </div>

                    {{-- プロフィール画像（左・丸アイコン右下にカメラ）＆ メイン画像（右・横並び） --}}
                    <div class="mb-4">
                        <span class="vt-label">PROFILE PIC &amp; メイン画像</span>

                        <div class="vt-media-pair">
                            {{-- プロフィール画像 --}}
                            <div class="vt-avatar-box">
                                <div class="vt-avatar-wrap">
                                    <img id="avatarPreview" src="{{ $avatarSrc }}" alt="プロフィール画像プレビュー"
                                        class="vt-avatar-preview">

                                    {{-- カメラアイコン（押すと avatar のファイル選択が開く） --}}
                                    <label for="avatar" class="vt-avatar-cam-btn" title="プロフィール画像を選択"
                                        aria-label="プロフィール画像を選択">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path
                                                d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z">
                                            </path>
                                            <circle cx="12" cy="13" r="4"></circle>
                                        </svg>
                                    </label>
                                </div>
                                <input type="file" id="avatar" name="avatar" accept="image/*" class="d-none">
                                <div class="small fw-bold text-primary mt-2">プロフィール画像</div>
                                <div class="text-muted" style="font-size: 0.72rem;">カメラから選択（最大4MB）</div>
                            </div>

                            {{-- メイン画像（HERO IMAGE） --}}
                            <label for="hero_image" class="vt-hero-box">
                                <img id="heroPreview" src="{{ $heroSrc }}" alt="メイン画像プレビュー" class="vt-hero-preview">

                                <div class="text-start">
                                    <div class="fw-bold small text-primary">クリックしてメイン画像を選択（JPG / PNG / WebP）</div>
                                    <div class="text-muted small">ページのトップに表示されるメインビジュアル画像（最大4MB）</div>
                                    <input type="file" id="hero_image" name="hero_image" accept="image/*"
                                        class="d-none">
                                </div>
                            </label>
                        </div>
                    </div>

                    {{-- カテゴリー選択 --}}
                    <div class="mb-4">
                        <label for="category_id" class="vt-label">CATEGORY / カテゴリー</label>
                        <select id="category_id" name="category_id" class="vt-select-square">
                            <option value="" class="vt-placeholder-option">カテゴリーを選択してください</option>
                            @foreach ($categoryOptions as $category)
                                @php
                                    $catId = (string) (is_array($category) ? $category['id'] : $category->id);
                                    $catName = is_array($category) ? $category['name'] : $category->name;
                                @endphp
                                <option value="{{ $catId }}" {{ $currentCategoryId === $catId ? 'selected' : '' }}>
                                    {{ $catName }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- BIO TEXT --}}
                    <div class="mb-4">
                        <label for="bio" class="vt-label">BIO TEXT / 概要欄（長文OK）</label>
                        <textarea id="bio" name="bio" rows="4" class="vt-textarea"
                            placeholder="活動内容や配信スタイル、見どころ、コラボ・ご連絡先などを自由に詳しく記入できます。">{{ old('bio', $profile->bio ?? '') }}</textarea>
                    </div>

                    {{-- おすすめ動画URL（3つ） --}}
                    <div class="mb-4">
                        <label for="featured_video_url" class="vt-label">おすすめ動画URL 1</label>
                        <input type="url" id="featured_video_url" name="featured_video_url" class="vt-input"
                            value="{{ old('featured_video_url', $profile->featured_video_url ?? '') }}"
                            placeholder="https://www.youtube.com/watch?v=...">
                    </div>
                    <div class="mb-4">
                        <label for="featured_video_url_2" class="vt-label">おすすめ動画URL 2</label>
                        <input type="url" id="featured_video_url_2" name="featured_video_url_2" class="vt-input"
                            value="{{ old('featured_video_url_2', $profile->featured_video_url_2 ?? '') }}"
                            placeholder="https://www.youtube.com/watch?v=...">
                    </div>
                    <div class="mb-4">
                        <label for="featured_video_url_3" class="vt-label">おすすめ動画URL 3</label>
                        <input type="url" id="featured_video_url_3" name="featured_video_url_3" class="vt-input"
                            value="{{ old('featured_video_url_3', $profile->featured_video_url_3 ?? '') }}"
                            placeholder="https://www.youtube.com/watch?v=...">
                    </div>

                    {{-- SNS URLs --}}
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label for="youtube_url" class="vt-label">YOUTUBE URL</label>
                            <input type="url" id="youtube_url" name="youtube_url" class="vt-input"
                                value="{{ old('youtube_url', $profile->youtube_url ?? '') }}"
                                placeholder="https://www.youtube.com/@...">
                        </div>
                        <div class="col-md-4">
                            <label for="x_url" class="vt-label">X URL</label>
                            <input type="url" id="x_url" name="x_url" class="vt-input"
                                value="{{ old('x_url', $profile->x_url ?? '') }}" placeholder="https://x.com/...">
                        </div>
                        <div class="col-md-4">
                            <label for="instagram_url" class="vt-label">INSTAGRAM URL</label>
                            <input type="url" id="instagram_url" name="instagram_url" class="vt-input"
                                value="{{ old('instagram_url', $profile->instagram_url ?? '') }}"
                                placeholder="https://www.instagram.com/...">
                        </div>
                    </div>

                    <button type="submit" class="vt-submit-btn">プロフィールを保存する</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const scope = document.getElementById('vtThemeScope');
            const themeRadios = document.querySelectorAll('input[name="design_theme"]');

            if (scope && themeRadios.length) {
                themeRadios.forEach((radio) => {
                    radio.addEventListener('change', () => {
                        if (radio.checked) {
                            scope.setAttribute('data-theme', radio.value);
                        }
                    });
                });
            }

            const bindImagePreview = (inputId, previewId) => {
                const input = document.getElementById(inputId);
                const preview = document.getElementById(previewId);
                if (!input || !preview) return;

                input.addEventListener('change', (e) => {
                    const file = e.target.files[0];
                    if (!file) return;
                    preview.src = URL.createObjectURL(file);
                });
            };

            bindImagePreview('avatar', 'avatarPreview');
            bindImagePreview('hero_image', 'heroPreview');
        });
    </script>
@endsection