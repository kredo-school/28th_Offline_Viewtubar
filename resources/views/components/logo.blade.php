@props(['dark' => false, 'size' => 'md'])

@once
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@800&display=swap" rel="stylesheet">

<style>
    .viewtubar-logo {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        font-family: 'Inter', sans-serif;
        user-select: none;
    }

    .logo-icon .play-badge {
        width: 46px;
        height: 32px;
        display: block;
    }

    .logo-text {
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -0.03em;
        line-height: 1;
        display: inline-flex;
    }

    .text-view{
        color: #1A1D20;
    }

    /*　暗い背景用（viewを白文字にする）　*/
    .viewtubar-logo.is-dark .text-view{
        color: #FFFFFF;
    }

    /*　サイドバー用の少し小さめのサイズ*/
    .viewtubar-logo.is-sm {
        gap: 8px;
    }

    .viewtubar-logo.is-sm .logo-icon .play-badge{
        width: 34px;
        height: 24px;
    }

    .viewtubar-logo.is-sm .logo-text{
        font-size: 22px;
    }

    .text-tubar {
        background: linear-gradient(90deg, #00D2FF 0%, #007BFF 50%, #0044FF 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color:  transparent;
        background-clip: text;
        color: transparent;
    }
</style>   
@endonce

<a href="{{ url('/') . (request('lang') === 'en' ? '?lang=en' : '') }}"
   class="viewtubar-logo {{ $dark ? 'is-dark' : '' }} {{ $size === 'sm' ? 'is-sm' : '' }}">

    <div class="logo-icon">
        <svg viewBox="0 0 100 70" class="play-badge">
            <defs>
                <linearGradient id="icon-grad" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#00D2FF" />
                    <stop offset="50%" stop-color="#007BFF" />
                    <stop offset="100%" stop-color="#0039E6" />
                </linearGradient>
            </defs>
            <rect width="100" height="70" rx="18" fill="url(#icon-grad)" />
            <polygon points="40,20 40,50 68,35" fill="#FFFFFF" />
        </svg>
    </div>
    <span class="logo-text">
        <span class="text-view">View</span><span class="text-tubar">Tubar</span>
    </span>
</a>