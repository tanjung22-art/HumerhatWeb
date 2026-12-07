<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', currentLang()) }}">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', 'HUMERHAT — ' . hhLang('Arsip Headwear Terbatas', 'Limited Archival Headwear'))</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,600&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

  <style>
    :root {
      --font-sans: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      --font-serif: 'Cormorant Garamond', Georgia, serif;
      --bg-page: #f6f3ec;
      --bg-surface: #ffffff;
      --bg-surface-alt: #ece7dc;
      --text-primary: #181817;
      --text-secondary: #52504a;
      --text-muted: #78746c;
      --text-inverse: #ffffff;
      --accent-primary: #181817;
      --accent-hover: #2e2d2b;
      --espresso-gold: #c5a065;
      --espresso-gold-soft: #dfc292;
      --footer-bg: #11171a;
      --footer-input-bg: #1c2428;
      --footer-border: rgba(230, 223, 211, 0.14);
      --footer-cream: #e6dfd3;
      --footer-muted: #9aa3a7;
      --border-subtle: rgba(24, 24, 23, 0.12);
      --border-strong: rgba(24, 24, 23, 0.24);
      --radius-sm: 4px;
      --transition-fast: 0.2s ease;
    }

    * {
      box-sizing: border-box;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      margin: 0;
      background-color: var(--bg-page);
      color: var(--text-primary);
      font-family: var(--font-sans);
      line-height: 1.55;
      -webkit-font-smoothing: antialiased;
    }

    a {
      color: inherit;
      text-decoration: none;
    }

    .hh-container {
      width: 100%;
      max-width: 1240px;
      margin-inline: auto;
      padding-inline: clamp(1rem, 3vw, 2.25rem);
    }

    .hh-heading-serif {
      font-family: var(--font-serif);
      font-weight: 600;
      letter-spacing: -0.01em;
      line-height: 1.1;
      margin: 0;
    }

    .hh-eyebrow {
      font-size: 0.7rem;
      font-weight: 700;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      color: var(--text-muted);
    }

    .hh-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.45rem;
      padding: 0.65rem 1.25rem;
      border-radius: var(--radius-sm);
      font-size: 0.76rem;
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      cursor: pointer;
      border: 1px solid var(--accent-primary);
      font-family: inherit;
      transition: background-color var(--transition-fast), color var(--transition-fast), transform var(--transition-fast);
    }

    .hh-btn:hover:not(:disabled) {
      transform: translateY(-1px);
    }

    .hh-btn:disabled {
      opacity: 0.48;
      cursor: not-allowed;
    }

    .hh-btn-primary {
      background-color: var(--accent-primary);
      color: var(--text-inverse);
    }

    .hh-btn-primary:hover:not(:disabled) {
      background-color: var(--accent-hover);
    }

    .hh-btn-outline {
      background-color: var(--bg-surface);
      color: var(--text-primary);
      border-color: var(--border-strong);
    }

    .hh-btn-outline:hover:not(:disabled) {
      background-color: var(--bg-surface-alt);
    }

    .hh-header {
      position: sticky;
      top: 0;
      z-index: 40;
      background-color: rgba(246, 243, 236, 0.94);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid var(--border-subtle);
    }

    .hh-header-inner {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      min-height: 68px;
    }

    .hh-brand {
      font-family: var(--font-serif);
      font-size: 1.65rem;
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
    }

    .hh-nav {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 1.25rem;
      font-size: 0.78rem;
      font-weight: 600;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--text-secondary);
    }

    .hh-nav a:hover {
      color: var(--text-primary);
    }

    .hh-header-right {
      display: flex;
      align-items: center;
      gap: 0.65rem;
    }

    .hh-lang-switch {
      display: inline-flex;
      border: 1px solid var(--border-strong);
      border-radius: var(--radius-sm);
      overflow: hidden;
      background-color: var(--bg-surface);
      font-size: 0.7rem;
      font-weight: 700;
    }

    .hh-lang-switch a {
      padding: 0.34rem 0.58rem;
      color: var(--text-secondary);
    }

    .hh-lang-switch a.is-active {
      background-color: var(--accent-primary);
      color: var(--text-inverse);
    }

    .hh-flash {
      background-color: #181817;
      color: #ffffff;
      font-size: 0.82rem;
      padding: 0.65rem 0;
      border-bottom: 1px solid rgba(255, 255, 255, 0.12);
    }

    /* Footer Statis Berkelas & Berwarna */
    .hh-footer {
      background-color: var(--footer-bg);
      color: var(--footer-cream);
      border-top: 2px solid var(--espresso-gold);
      padding-top: clamp(2.75rem, 4.5vw, 3.75rem);
      overflow: hidden;
    }

    .hh-footer-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 0.85fr)) minmax(280px, 1.45fr);
      gap: 2.25rem 2.5rem;
      align-items: start;
      padding-bottom: 2.75rem;
      border-bottom: 1px solid var(--footer-border);
    }

    .hh-footer-col-title {
      font-size: 0.78rem;
      font-weight: 800;
      letter-spacing: 0.09em;
      text-transform: uppercase;
      color: var(--espresso-gold);
      margin: 0 0 1.15rem;
    }

    .hh-footer-links {
      list-style: none;
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      gap: 0.65rem;
      font-size: 0.78rem;
      font-weight: 600;
      letter-spacing: 0.06em;
      text-transform: uppercase;
      color: var(--footer-cream);
    }

    .hh-footer-links a {
      display: inline-flex;
      align-items: center;
      gap: 0.45rem;
      color: var(--footer-cream);
      transition: color var(--transition-fast);
    }

    .hh-footer-links a:hover,
    .hh-footer-links a.is-highlight {
      color: var(--espresso-gold);
    }

    .hh-footer-news-title {
      font-size: 0.8rem;
      font-weight: 800;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--espresso-gold-soft);
      margin: 0 0 1.1rem;
    }

    .hh-footer-news-form {
      position: relative;
      display: flex;
      align-items: center;
      max-width: 440px;
    }

    .hh-footer-news-input {
      width: 100%;
      padding: 0.92rem 3.25rem 0.92rem 1.05rem;
      font-size: 0.86rem;
      border: 1px solid rgba(197, 160, 101, 0.28);
      border-radius: 6px;
      background-color: var(--footer-input-bg);
      color: var(--footer-cream);
      font-family: inherit;
    }

    .hh-footer-news-input::placeholder {
      color: var(--footer-muted);
    }

    .hh-footer-news-input:focus {
      outline: none;
      border-color: var(--espresso-gold);
    }

    .hh-footer-news-submit {
      position: absolute;
      right: 0.55rem;
      width: 34px;
      height: 34px;
      border: none;
      background: transparent;
      color: var(--espresso-gold);
      font-size: 1.05rem;
      font-weight: 700;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      transition: color var(--transition-fast);
    }

    .hh-footer-news-submit:hover {
      color: var(--footer-cream);
    }

    .hh-footer-meta-bar {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 1rem;
      padding-block: 1.15rem;
      font-size: 0.78rem;
      color: var(--footer-muted);
    }

    .hh-footer-meta-bar a {
      color: var(--footer-cream);
      text-decoration: underline;
      text-underline-offset: 3px;
    }

    .hh-footer-meta-bar a:hover {
      color: var(--espresso-gold);
    }

    .hh-footer-prefs {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 1.5rem;
      color: var(--footer-cream);
      font-size: 0.78rem;
    }

    .hh-footer-pref-item {
      display: inline-flex;
      align-items: center;
      gap: 0.45rem;
      padding-bottom: 0.15rem;
      border-bottom: 1px solid rgba(230, 223, 211, 0.28);
    }

    .hh-footer-wordmark-wrap {
      padding-top: clamp(0.75rem, 2vw, 1.5rem);
      padding-bottom: clamp(0.6rem, 1.5vw, 1.2rem);
      user-select: none;
      line-height: 0.84;
    }

    .hh-footer-wordmark {
      display: block;
      width: 100%;
      font-family: var(--font-sans);
      font-weight: 800;
      font-size: clamp(3.3rem, 12.6vw, 10.6rem);
      line-height: 0.84;
      letter-spacing: -0.045em;
      text-transform: uppercase;
      text-align: center;
      color: var(--footer-cream);
    }

    @media (max-width: 900px) {
      .hh-footer-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
    }

    @media (max-width: 640px) {
      .hh-nav {
        display: none;
      }

      .hh-footer-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>

  @stack('styles')
</head>
<body>
  <header class="hh-header">
    <div class="hh-container hh-header-inner">
      <a href="{{ url('/') }}" class="hh-brand">HUMERHAT</a>

      <nav class="hh-nav" aria-label="{{ hhLang('Navigasi Utama', 'Main Navigation') }}">
        <a href="{{ url('/#history') }}">{{ hhLang('Sejarah', 'History') }}</a>
        <a href="{{ url('/#catalog') }}">{{ hhLang('Katalog', 'Catalog') }}</a>
        <a href="{{ url('/#bag') }}">{{ hhLang('Tas', 'Bag') }}</a>
        <a href="{{ url('/#orders') }}">{{ hhLang('Cek Pesanan', 'Orders') }}</a>
        <a href="{{ url('/dashboard') }}">{{ hhLang('Admin', 'Admin') }}</a>
      </nav>

      <div class="hh-header-right">
        <div class="hh-lang-switch" aria-label="{{ hhLang('Bahasa', 'Language') }}">
          <a href="{{ request()->fullUrlWithQuery(['lang' => 'id']) }}" class="{{ currentLang() === 'id' ? 'is-active' : '' }}">ID</a>
          <a href="{{ request()->fullUrlWithQuery(['lang' => 'en']) }}" class="{{ currentLang() === 'en' ? 'is-active' : '' }}">EN</a>
        </div>
        <a href="{{ url('/#bag') }}" class="hh-btn hh-btn-primary" style="padding: 0.45rem 0.9rem;">
          {{ hhLang('Tas', 'Bag') }} ({{ count(session('cart', [])) }})
        </a>
      </div>
    </div>
  </header>

  @if(session('status'))
    <div class="hh-flash">
      <div class="hh-container">{{ session('status') }}</div>
    </div>
  @endif

  @yield('content')

  <footer id="hh-footer" class="hh-footer">
    <div class="hh-container">
      <div class="hh-footer-grid">
        <div>
          <h3 class="hh-footer-col-title">{{ hhLang('Peta Situs', 'Sitemap') }}</h3>
          <ul class="hh-footer-links">
            <li><a href="{{ url('/') }}">{{ hhLang('Beranda', 'Home') }}</a></li>
            <li><a href="{{ url('/#history') }}">{{ hhLang('Sejarah Studio', 'History') }}</a></li>
            <li><a href="{{ url('/#catalog') }}">{{ hhLang('Katalog Headwear', 'Catalog') }}</a></li>
            <li><a href="{{ url('/#bag') }}" class="is-highlight">{{ hhLang('Tas Belanja', 'Bag') }} <span>→</span></a></li>
          </ul>
        </div>

        <div>
          <h3 class="hh-footer-col-title">{{ hhLang('Bantuan', 'Support') }}</h3>
          <ul class="hh-footer-links">
            <li><a href="{{ url('/#orders') }}">{{ hhLang('Layanan Pelanggan', 'Customer Support') }}</a></li>
            <li><a href="{{ url('/#history') }}">{{ hhLang('Keaslian Arsip', 'Genuine Archive') }}</a></li>
            <li><a href="{{ url('/#history') }}">{{ hhLang('Kebijakan & Ketentuan', 'Policies') }}</a></li>
            <li><a href="{{ url('/#orders') }}">{{ hhLang('Status Pesanan', 'Order Status') }}</a></li>
            <li><a href="{{ url('/#orders') }}">{{ hhLang('Retur & Penukaran', 'Returns + Exchanges') }}</a></li>
            <li><a href="{{ url('/dashboard') }}">{{ hhLang('Panel Studio', 'Studio Panel') }}</a></li>
          </ul>
        </div>

        <div>
          <h3 class="hh-footer-col-title">{{ hhLang('Jelajahi', 'Discover') }}</h3>
          <ul class="hh-footer-links">
            <li><a href="{{ url('/#newsletter') }}">{{ hhLang('Akses Rilisan Awal', 'Early Drops') }}</a></li>
            <li><a href="{{ url('/#catalog') }}">{{ hhLang('Edisi Terbatas', 'Limited Editions') }}</a></li>
            <li><a href="{{ url('/#history') }}">{{ hhLang('Perawatan Headwear', 'Care Guide') }}</a></li>
            <li><a href="{{ url('/#history') }}">{{ hhLang('Tentang Kami', 'About Us') }}</a></li>
            <li><a href="{{ url('/#catalog') }}" class="is-highlight">{{ hhLang('Panduan Ukuran', 'Size Guide') }} <span>→</span></a></li>
          </ul>
        </div>

        <div id="newsletter">
          <h3 class="hh-footer-news-title">{{ hhLang('Daftar Untuk Pembaruan Eksklusif', 'Sign Up For Exclusive Updates') }}</h3>
          <form method="post" action="{{ url('/') }}" class="hh-footer-news-form">
            @csrf
            <input type="email"
                   name="email"
                   required
                   class="hh-footer-news-input"
                   placeholder="{{ hhLang('Masukkan email Anda', 'Enter your email') }}" />
            <button type="submit" class="hh-footer-news-submit" aria-label="{{ hhLang('Kirim', 'Submit') }}">
              →
            </button>
          </form>
        </div>
      </div>

      <div class="hh-footer-meta-bar">
        <div>
          {{ hhLang('Hak Cipta Dilindungi', 'All Rights Reserved') }} HUMERHAT © {{ date('Y') }}
          ·
          <a href="{{ url('/#history') }}">{{ hhLang('Ketentuan & Privasi', 'Terms & Privacy') }}</a>
        </div>

        <div class="hh-footer-prefs">
          <span class="hh-footer-pref-item">
            <span>{{ currentLang() === 'id' ? 'Bahasa Indonesia' : 'English' }}</span>
          </span>
          <span class="hh-footer-pref-item">
            <span>Indonesia (IDR Rp)</span>
          </span>
        </div>
      </div>

      <div class="hh-footer-wordmark-wrap">
        <span class="hh-footer-wordmark">HUMERHAT</span>
      </div>
    </div>
  </footer>

  @stack('scripts')
</body>
</html>