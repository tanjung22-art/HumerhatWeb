<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', 'HUMERHAT — Admin Panel')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/humerhat.css') }}" />
  <style>
    body.hh-admin-body {
      background-color: #e9e3d7;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .hh-admin-header {
      background: linear-gradient(90deg, #2b241d 0%, #3a3026 55%, #2b241d 100%);
      color: #faf6ee;
      border-bottom: 2px solid rgba(212, 178, 118, 0.55);
      box-shadow: 0 6px 24px rgba(28, 25, 23, 0.14);
      width: 100%;
    }

    .hh-admin-header-inner {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      min-height: 66px;
      width: 100%;
      padding-inline: clamp(1rem, 2.2vw, 1.75rem);
    }

    .hh-admin-brand {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      font-family: var(--font-serif);
      font-size: 1.32rem;
      letter-spacing: 0.16em;
      text-transform: uppercase;
      color: #faf6ee;
      white-space: nowrap;
    }

    .hh-admin-tag {
      font-family: var(--font-sans);
      font-size: 0.65rem;
      font-weight: 700;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      background-color: rgba(212, 178, 118, 0.2);
      border: 1px solid rgba(212, 178, 118, 0.6);
      color: #f0d7a6;
      padding: 0.22rem 0.58rem;
      border-radius: 2px;
    }

    .hh-admin-nav {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 0.75rem;
    }

    .hh-admin-link {
      font-size: 0.72rem;
      font-weight: 600;
      letter-spacing: 0.11em;
      text-transform: uppercase;
      padding: 0.45rem 0.9rem;
      border: 1px solid rgba(212, 178, 118, 0.55);
      border-radius: 2px;
      background-color: #faf6ee;
      color: #2b241d;
      transition: background-color var(--transition-fast), border-color var(--transition-fast), color var(--transition-fast);
    }

    .hh-admin-link:hover {
      background-color: #e8cfa0;
      border-color: #e8cfa0;
      color: #1c1917;
    }

    .hh-admin-main {
      flex: 1;
    }

    .hh-admin-footer {
      background-color: #f5efe4;
      color: #57534e;
      font-size: 0.75rem;
      padding-block: 1rem;
      border-top: 1px solid rgba(176, 141, 87, 0.28);
      width: 100%;
    }

    .hh-admin-footer-inner {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 0.75rem;
      width: 100%;
      padding-inline: clamp(1rem, 2.2vw, 1.75rem);
    }
  </style>
  @stack('styles')
</head>
<body class="hh-admin-body">
  <header class="hh-admin-header">
    <div class="hh-admin-header-inner">
      <div class="hh-admin-brand">
        <a href="{{ route('dashboard.index') }}">HUMERHAT</a>
        <span class="hh-admin-tag">Admin</span>
      </div>

      <div class="hh-admin-nav">
        @if(session('admin_logged_in'))
          <form method="post" action="{{ route('admin.logout') }}" style="display: inline;">
            @csrf
            <button type="submit" class="hh-admin-link">Log Out</button>
          </form>
        @endif
      </div>
    </div>
  </header>

  @if(session('status'))
    <div class="hh-announcement" style="background-color: #f2ece0; color: #1c1917; border-bottom: 1px solid rgba(176, 141, 87, 0.3);">
      <div class="hh-container hh-announcement-inner">
        <span>{{ session('status') }}</span>
      </div>
    </div>
  @endif

  <main class="hh-admin-main">
    @yield('content')
  </main>

  <footer class="hh-admin-footer">
    <div class="hh-admin-footer-inner">
      <span>HUMERHAT Backoffice · Laravel 12 & MySQL</span>
      <span>1 USD = Rp 16.200</span>
    </div>
  </footer>

  @stack('scripts')
</body>
</html>