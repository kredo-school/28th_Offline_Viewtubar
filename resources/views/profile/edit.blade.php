@extends('layouts.app')

@section('content')
    <style>
        .vt-edit-page {
            min-height: 100vh;
            padding: 32px 16px 64px;
            background: linear-gradient(160deg, #e0f2fe 0%, #dbeafe 50%, #eff6ff 100%);
            color: #0f172a;
        }

        .vt-edit-card {
            max-width: 720px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            border: 1.5px solid #bfdbfe;
            border-radius: 28px;
            padding: 28px 24px;
            box-shadow: 0 18px 40px rgba(2, 132, 199, 0.12);
        }

        .vt-header-banner {
            background: linear-gradient(120deg, #0284c7 0%, #2563eb 100%);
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
            color: #0369a1;
            margin-bottom: 8px;
            text-transform: uppercase;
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
            border: 2px solid #bae6fd;
            border-radius: 18px;
            padding: 12px 8px;
            text-align: center;
            cursor: pointer;
            background: #f8fafc;
            transition: all 0.2s ease;
        }

        .vt-theme-option input[type="radio"]:checked+.vt-theme-box {
            border-color: #0284c7;
            background: #f0f9ff;
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.25);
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
            gap: 12px;
            background: #f0f9ff;
            padding: 10px 16px;
            border-radius: 999px;
            border: 1.5px solid #bae6fd;
        }

        .vt-style-toggle .form-check-input:checked {
            background-color: #0284c7;
            border-color: #0284c7;
        }

        /* アイコンプレビュー＆アップロード枠 */
        .vt-upload-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 16px;
        }

        .vt-avatar-preview {
            width: 88px;
            height: 88px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #7dd3fc;
            box-shadow: 0 6px 16px rgba(2, 132, 199, 0.16);
            background: #e0f2fe;
        }

        .vt-dropzone {
            flex: 1;
            min-width: 200px;
            border: 2px dashed #38bdf8;
            border-radius: 18px;
            padding: 14px;
            text-align: center;
            background: #f0f9ff;
            cursor: pointer;
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }

        .vt-dropzone:hover {
            background: #e0f2fe;
            border-color: #0284c7;
        }

        .vt-input,
        .vt-textarea {
            width: 100%;
            border-radius: 14px;
            border: 1.5px solid #bae6fd;
            padding: 10px 14px;
            background: #ffffff;
            color: #0f172a;
        }

        .vt-input:focus,
        .vt-textarea:focus {
            outline: none;
            border-color: #0284c7;
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.2);
        }

        .vt-submit-btn {
            width: 100%;
            border: none;
            border-radius: 999px;
            padding: 14px 24px;
            font-weight: 800;
            font-size: 1rem;
            color: #ffffff;
            background: linear-gradient(90deg, #0284c7, #2563eb);
            box-shadow: 0 10px 24px rgba(2, 132, 199, 0.28);
            cursor: pointer;
            transition: transform 0.15s ease, opacity 0.15s ease;
        }

        .vt-submit-btn:hover {
            opacity: 0.95;
            transform: translateY(-1px);
        }



        /* ===== 追加：カテゴリー選択（水色系・角なし） ===== */
        .vt-select-square {
            width: 100%;
            border-radius: 0;
            border: 1.5px solid #38bdf8;
            padding: 10px 14px;
            background-color: #f0f9ff;
            color: #0284c7;
            font-weight: 600;
        }

        .vt-select-square:focus {
            outline: none;
            border-color: #0284c7;
            background-color: #ffffff;
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.2);
        }
    </style>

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

            @php
                $currentAccountType = (string) old('account_type', $profile->account_type ?? 1);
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
            @endphp

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- DESIGN THEME --}}
                <div class="mb-4">
                    <span class="vt-label">DESIGN THEME</span>
                    @php $currentTheme = old('design_theme', $profile->design_theme ?? 'sky'); @endphp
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
                            <input type="radio" name="design_theme" value="ice"
                                {{ $currentTheme === 'ice' ? 'checked' : '' }}>
                            <div class="vt-theme-box">
                                <div class="vt-theme-thumb theme-ice">❄</div>
                                <div class="small fw-bold">アイスホワイト</div>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- 1. STYLE（ソロ / グループ） --}}
                <div class="mb-4">
                    <span class="vt-label">STYLE</span>
                    <div class="vt-style-toggle">
                        <label class="vt-style-item">
                            <input type="radio" name="account_type" value="1" class="vt-style-check"
                                {{ $currentAccountType === '1' ? 'checked' : '' }}>
                            <span>ソロ</span>
                        </label>
                        <label class="vt-style-item">
                            <input type="radio" name="account_type" value="2" class="vt-style-check"
                                {{ $currentAccountType === '2' ? 'checked' : '' }}>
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
                            @php
                                $avatarSrc = !empty($profile->avatar)
                                    ? asset('storage/' . $profile->avatar)
                                    : 'https://placehold.co/160x160/e0f2fe/0369a1?text=ICON';
                            @endphp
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
                            @php
                                $heroSrc = !empty($profile->hero_image)
                                    ? asset('storage/' . $profile->hero_image)
                                    : 'https://placehold.co/224x136/e0f2fe/0369a1?text=MAIN';
                            @endphp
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

                {{-- カテゴリー選択（画像変更の下・水色の角なしセレクトボックス） --}}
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

                <script>
                    document.addEventListener('DOMContentLoaded', () => {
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

                {{-- BIO TEXT（DB: overview） --}}
                <div class="mb-4">
                    <label for="bio" class="vt-label">BIO TEXT / 概要欄（長文OK）</label>
                    <textarea id="bio" name="bio" rows="4" class="vt-textarea"
                        placeholder="活動内容や配信スタイル、見どころ、コラボ・ご連絡先などを自由に詳しく記入できます。">{{ old('bio', $profile->bio ?? '') }}</textarea>
                </div>

                {{-- おすすめ動画URL（DB: featured_video_url） --}}
                <div class="mb-4">
                    <label for="featured_video_url" class="vt-label">おすすめ動画URL</label>
                    <input type="url" id="featured_video_url" name="featured_video_url" class="vt-input"
                        value="{{ old('featured_video_url', $profile->featured_video_url ?? '') }}"
                        placeholder="https://www.youtube.com/watch?v=...">
                </div>
                <div class="mb-4">
                    {{-- <label for="featured_video_url" class="vt-label">おすすめ動画URL</label> --}}
                    <input type="url" id="featured_video_url" name="featured_video_url" class="vt-input"
                        value="{{ old('featured_video_url', $profile->featured_video_url ?? '') }}"
                        placeholder="https://www.youtube.com/watch?v=...">
                </div>
                <div class="mb-4">
                    {{-- <label for="featured_video_url" class="vt-label">おすすめ動画URL</label> --}}
                    <input type="url" id="featured_video_url" name="featured_video_url" class="vt-input"
                        value="{{ old('featured_video_url', $profile->featured_video_url ?? '') }}"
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

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const fileInput = document.getElementById('hero_image');
            const preview = document.getElementById('heroPreview');
            if (!fileInput || !preview) return;

            fileInput.addEventListener('change', (e) => {
                const file = e.target.files[0];
                if (!file) return;
                preview.src = URL.createObjectURL(file);
            });
        });
    </script>
@endsection
