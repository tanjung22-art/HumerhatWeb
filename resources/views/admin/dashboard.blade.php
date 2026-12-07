@extends('layouts.admin')

@section('title', 'HUMERHAT — ' . hhLang('Dasbor Operasional Studio', 'Studio Operations Dashboard'))

@push('styles')
<style>
  :root {
    --lux-bg: #e9e3d7;
    --lux-surface: #fbfaf7;
    --lux-surface-soft: #f2ece0;
    --lux-ink: #1c1917;
    --lux-ink-muted: #57534e;
    --lux-gold: #b08d57;
    --lux-gold-light: #ebd3a6;
    --lux-gold-soft: rgba(176, 141, 87, 0.14);
    --lux-border: rgba(28, 25, 23, 0.11);
    --lux-border-strong: rgba(28, 25, 23, 0.22);
  }

  .hh-pro-shell {
    background:
      radial-gradient(circle at top right, rgba(176, 141, 87, 0.12), transparent 42%),
      var(--lux-bg);
    min-height: 100%;
  }

  .hh-pro-layout {
    display: flex;
    align-items: stretch;
    min-height: calc(100vh - 108px);
    width: 100%;
  }

  .hh-pro-sidebar {
    width: 264px;
    flex-shrink: 0;
    background: linear-gradient(180deg, #1c1917 0%, #241f1c 100%);
    color: #fbfaf7;
    border-right: 1px solid rgba(176, 141, 87, 0.35);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }

  .hh-pro-side-top {
    position: sticky;
    top: 0;
  }

  .hh-pro-side-brand {
    padding: 1.15rem 1.35rem;
    border-bottom: 1px solid rgba(176, 141, 87, 0.25);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
  }

  .hh-pro-side-brand-title {
    font-family: var(--font-serif);
    font-size: 1.2rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: #fbfaf7;
  }

  .hh-pro-side-env {
    font-size: 0.64rem;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    padding: 0.2rem 0.52rem;
    border-radius: 2px;
    background-color: rgba(176, 141, 87, 0.18);
    border: 1px solid rgba(176, 141, 87, 0.55);
    color: var(--lux-gold-light);
  }

  .hh-pro-side-body {
    padding: 1.15rem 1rem;
  }

  .hh-pro-side-title {
    font-size: 0.65rem;
    font-weight: 700;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: var(--lux-gold);
    padding-inline: 0.65rem;
    margin-bottom: 0.55rem;
  }

  .hh-pro-nav-list {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
    margin-bottom: 1.25rem;
  }

  .hh-pro-nav-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.62rem 0.72rem;
    border-radius: var(--radius-sm);
    border-left: 3px solid transparent;
    font-size: 0.82rem;
    font-weight: 500;
    color: rgba(251, 250, 247, 0.76);
    transition: background-color var(--transition-fast), color var(--transition-fast), border-color var(--transition-fast);
  }

  .hh-pro-nav-link:hover {
    background-color: rgba(251, 250, 247, 0.07);
    color: #fbfaf7;
  }

  .hh-pro-nav-link.is-active {
    background-color: rgba(176, 141, 87, 0.18);
    color: var(--lux-gold-light);
    font-weight: 600;
    border-left-color: var(--lux-gold);
  }

  .hh-pro-nav-link.is-external {
    border: 1px solid rgba(176, 141, 87, 0.42);
    border-left: 3px solid var(--lux-gold);
    background-color: rgba(176, 141, 87, 0.12);
    color: var(--lux-gold-light);
    font-weight: 600;
  }

  .hh-pro-nav-link.is-external:hover {
    background-color: rgba(176, 141, 87, 0.22);
    color: #ffffff;
  }

  .hh-pro-nav-pill {
    font-size: 0.68rem;
    font-weight: 600;
    padding: 0.12rem 0.5rem;
    border-radius: 999px;
    background-color: rgba(251, 250, 247, 0.1);
    color: #fbfaf7;
    border: 1px solid rgba(251, 250, 247, 0.18);
    font-variant-numeric: tabular-nums;
  }

  .hh-pro-side-meta {
    padding: 1rem 1.35rem 1.35rem;
    border-top: 1px solid rgba(176, 141, 87, 0.2);
    font-size: 0.75rem;
    color: rgba(251, 250, 247, 0.72);
    display: flex;
    flex-direction: column;
    gap: 0.6rem;
  }

  .hh-pro-meta-row {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    gap: 0.5rem;
  }

  .hh-pro-meta-label {
    font-size: 0.64rem;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--lux-gold);
  }

  .hh-pro-meta-val {
    font-weight: 600;
    color: #fbfaf7;
    text-align: right;
    word-break: break-word;
  }

  .hh-pro-status-dot {
    display: inline-block;
    width: 7px;
    height: 7px;
    border-radius: 999px;
    background-color: #d4af72;
    margin-right: 0.35rem;
  }

  .hh-pro-main {
    flex: 1;
    min-width: 0;
    padding: clamp(1.75rem, 3.5vw, 2.5rem) clamp(1.25rem, 3vw, 2.5rem);
  }

  .hh-pro-main-inner {
    max-width: 1180px;
    margin-inline: auto;
  }

  .hh-pro-head {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: flex-end;
    gap: 1rem;
    margin-bottom: 1.5rem;
    padding-bottom: 1.15rem;
    border-bottom: 1px solid var(--lux-border-strong);
  }

  .hh-pro-head .hh-eyebrow {
    color: #8c6a35;
  }

  .hh-pro-title {
    font-size: clamp(1.8rem, 3.1vw, 2.4rem);
    margin-top: 0.2rem;
    color: var(--lux-ink);
  }

  .hh-pro-toolbar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.55rem;
  }

  .hh-pro-curr-group {
    display: inline-flex;
    border: 1px solid var(--lux-border-strong);
    border-radius: var(--radius-sm);
    overflow: hidden;
    background-color: var(--lux-surface);
  }

  .hh-pro-curr-group a {
    padding: 0.44rem 0.72rem;
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.08em;
    color: var(--lux-ink-muted);
  }

  .hh-pro-curr-group a.is-active {
    background-color: #1c1917;
    color: var(--lux-gold-light);
  }

  .hh-pro-kpis {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 1rem;
    margin-bottom: 1.5rem;
  }

  .hh-pro-kpi {
    background-color: var(--lux-surface);
    border: 1px solid var(--lux-border);
    border-top: 3px solid var(--lux-gold);
    border-radius: var(--radius-sm);
    padding: 1.15rem 1.25rem;
    box-shadow: 0 8px 24px rgba(28, 25, 23, 0.04);
  }

  .hh-pro-kpi-label {
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: #8c6a35;
  }

  .hh-pro-kpi-num {
    font-family: var(--font-serif);
    font-size: 1.72rem;
    line-height: 1.15;
    margin-top: 0.35rem;
    color: var(--lux-ink);
  }

  .hh-pro-kpi-sub {
    font-size: 0.76rem;
    color: var(--lux-ink-muted);
    margin-top: 0.3rem;
  }

  .hh-pro-card {
    background-color: var(--lux-surface);
    border: 1px solid var(--lux-border);
    border-radius: var(--radius-sm);
    padding: 1.45rem 1.55rem;
    margin-bottom: 1.5rem;
    scroll-margin-top: 1.5rem;
    box-shadow: 0 10px 28px rgba(28, 25, 23, 0.04);
  }

  .hh-pro-card-top {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: flex-end;
    gap: 0.75rem 1rem;
    padding-bottom: 0.9rem;
    border-bottom: 1px solid var(--lux-border);
  }

  .hh-pro-card-top .hh-eyebrow {
    color: #8c6a35;
  }

  .hh-pro-card-title {
    font-family: var(--font-serif);
    font-size: 1.48rem;
    margin-top: 0.15rem;
    color: var(--lux-ink);
  }

  .hh-pro-filter-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 0.4rem;
    margin-top: 0.9rem;
  }

  .hh-pro-tab-btn {
    padding: 0.34rem 0.72rem;
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    border-radius: var(--radius-sm);
    border: 1px solid var(--lux-border-strong);
    background-color: var(--lux-surface-soft);
    color: var(--lux-ink-muted);
    cursor: pointer;
  }

  .hh-pro-tab-btn.is-active {
    background-color: #1c1917;
    border-color: #1c1917;
    color: var(--lux-gold-light);
  }

  .hh-pro-filter-input {
    width: 250px;
    max-width: 100%;
    padding: 0.48rem 0.75rem;
    font-size: 0.8rem;
    background-color: var(--lux-surface-soft);
    border: 1px solid var(--lux-border-strong);
    border-radius: var(--radius-sm);
    font-family: inherit;
    color: var(--lux-ink);
  }

  .hh-pro-filter-input:focus {
    outline: none;
    border-color: var(--lux-gold);
    background-color: #ffffff;
  }

  .hh-pro-table-wrap {
    width: 100%;
    overflow-x: auto;
    margin-top: 0.75rem;
  }

  .hh-pro-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.84rem;
  }

  .hh-pro-table th,
  .hh-pro-table td {
    text-align: left;
    padding: 0.75rem 0.62rem;
    border-bottom: 1px solid var(--lux-border);
    vertical-align: top;
  }

  .hh-pro-table th {
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: #785b2c;
    background-color: var(--lux-surface-soft);
  }

  .hh-pro-table tbody tr:hover {
    background-color: var(--lux-gold-soft);
  }

  .hh-pro-prod-cell {
    display: flex;
    align-items: flex-start;
    gap: 0.7rem;
  }

  .hh-pro-thumb {
    width: 48px;
    height: 48px;
    object-fit: cover;
    border-radius: var(--radius-sm);
    border: 1px solid var(--lux-border-strong);
    flex-shrink: 0;
  }

  .hh-pro-thumb-empty {
    width: 48px;
    height: 48px;
    border-radius: var(--radius-sm);
    border: 1px solid var(--lux-border);
    background-color: var(--lux-surface-soft);
    color: var(--lux-ink-muted);
    font-size: 0.62rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }

  .hh-pro-code {
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-size: 0.78rem;
    font-weight: 600;
    padding: 0.22rem 0.48rem;
    border-radius: 2px;
    background-color: var(--lux-surface-soft);
    border: 1px solid var(--lux-border-strong);
    color: var(--lux-ink);
    white-space: nowrap;
  }

  .hh-pro-badge {
    display: inline-block;
    font-size: 0.68rem;
    font-weight: 600;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    padding: 0.22rem 0.52rem;
    border-radius: 2px;
    white-space: nowrap;
  }

  .hh-badge-ok {
    background-color: #e3ede6;
    color: #1f4d31;
  }

  .hh-badge-low {
    background-color: #f6e8d0;
    color: #844a0b;
  }

  .hh-badge-out {
    background-color: #f5dfdf;
    color: #7d1b18;
  }

  .hh-status-form {
    display: flex;
    flex-direction: column;
    gap: 0.4rem;
    min-width: 155px;
  }

  .hh-status-select {
    padding: 0.38rem 0.55rem;
    font-size: 0.76rem;
    background-color: var(--lux-surface-soft);
    border: 1px solid var(--lux-border-strong);
    border-radius: var(--radius-sm);
    font-family: inherit;
    color: var(--lux-ink);
  }

  .hh-row-links {
    display: flex;
    flex-wrap: wrap;
    gap: 0.55rem;
    margin-top: 0.45rem;
  }

  .hh-mini-link {
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: #785b2c;
    text-decoration: underline;
  }

  .hh-pro-form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1rem;
    margin-top: 1rem;
  }

  .hh-pro-field label {
    display: block;
    font-size: 0.7rem;
    font-weight: 600;
    letter-spacing: 0.09em;
    text-transform: uppercase;
    color: var(--lux-ink-muted);
    margin-bottom: 0.35rem;
  }

  .hh-pro-input {
    width: 100%;
    padding: 0.62rem 0.8rem;
    font-size: 0.84rem;
    background-color: var(--lux-surface-soft);
    border: 1px solid var(--lux-border-strong);
    border-radius: var(--radius-sm);
    font-family: inherit;
    color: var(--lux-ink);
  }

  .hh-pro-input:focus {
    outline: none;
    border-color: var(--lux-gold);
    background-color: #ffffff;
  }

  .hh-pro-file-input {
    padding: 0.5rem 0.75rem;
    background-color: var(--lux-surface);
  }

  .hh-pro-file-hint {
    font-size: 0.75rem;
    color: var(--lux-ink-muted);
    margin-top: 0.3rem;
  }

  .hh-pro-preview-box {
    display: none;
    align-items: center;
    gap: 0.75rem;
    margin-top: 0.65rem;
    padding: 0.55rem 0.7rem;
    border: 1px solid var(--lux-border-strong);
    border-radius: var(--radius-sm);
    background-color: var(--lux-surface-soft);
  }

  .hh-pro-preview-box.is-visible {
    display: flex;
  }

  .hh-pro-preview-img {
    width: 56px;
    height: 56px;
    object-fit: cover;
    border-radius: var(--radius-sm);
    border: 1px solid var(--lux-border-strong);
  }

  .hh-pro-form-span-2 {
    grid-column: 1 / -1;
  }

  .hh-pro-form-footer {
    grid-column: 1 / -1;
    display: flex;
    flex-wrap: wrap;
    justify-content: flex-end;
    align-items: center;
    gap: 0.75rem;
    padding-top: 0.35rem;
  }

  .hh-pro-stock-form {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
  }

  .hh-pro-stock-input {
    width: 68px;
    padding: 0.38rem 0.5rem;
    font-size: 0.8rem;
    background-color: var(--lux-surface-soft);
    border: 1px solid var(--lux-border-strong);
    border-radius: var(--radius-sm);
    font-family: inherit;
    color: var(--lux-ink);
  }

  .hh-pro-edit-btn {
    font-size: 0.7rem;
    font-weight: 600;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    padding: 0.42rem 0.8rem;
    border-radius: var(--radius-sm);
    border: 1px solid var(--lux-border-strong);
    background-color: var(--lux-surface-soft);
    color: var(--lux-ink);
    cursor: pointer;
    transition: background-color var(--transition-fast), border-color var(--transition-fast);
  }

  .hh-pro-edit-btn:hover {
    background-color: #1c1917;
    border-color: #1c1917;
    color: var(--lux-gold-light);
  }

  .hh-pro-modal-backdrop {
    position: fixed;
    inset: 0;
    z-index: 90;
    background-color: rgba(28, 25, 23, 0.62);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 1rem;
  }

  .hh-pro-modal-backdrop.is-open {
    display: flex;
  }

  .hh-pro-modal {
    width: 100%;
    max-width: 640px;
    max-height: 92vh;
    overflow-y: auto;
    background-color: var(--lux-surface);
    border: 1px solid var(--lux-gold);
    border-radius: var(--radius-sm);
    box-shadow: 0 24px 60px rgba(28, 25, 23, 0.35);
    padding: 1.5rem;
  }

  .hh-pro-modal-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 1rem;
    padding-bottom: 0.85rem;
    border-bottom: 1px solid var(--lux-border);
  }

  .hh-pro-modal-close {
    border: 1px solid var(--lux-border-strong);
    background-color: var(--lux-surface-soft);
    color: var(--lux-ink);
    border-radius: var(--radius-sm);
    padding: 0.32rem 0.65rem;
    font-size: 0.72rem;
    font-weight: 600;
    cursor: pointer;
  }

  .hh-pro-muted {
    font-size: 0.78rem;
    color: var(--lux-ink-muted);
  }

  .hh-pro-alert {
    background-color: var(--lux-surface);
    border: 1px solid #7d1b18;
    border-left: 4px solid #7d1b18;
    color: #7d1b18;
    border-radius: var(--radius-sm);
    padding: 0.85rem 1.05rem;
    margin-bottom: 1.25rem;
    font-size: 0.84rem;
  }

  @media (max-width: 1024px) {
    .hh-pro-layout {
      flex-direction: column;
      min-height: auto;
    }

    .hh-pro-sidebar {
      width: 100%;
      border-right: none;
      border-bottom: 1px solid rgba(176, 141, 87, 0.35);
    }

    .hh-pro-nav-list {
      flex-direction: row;
      flex-wrap: wrap;
      margin-bottom: 0.5rem;
    }

    .hh-pro-kpis {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (max-width: 640px) {
    .hh-pro-kpis,
    .hh-pro-form-grid {
      grid-template-columns: 1fr;
    }

    .hh-pro-filter-input {
      width: 100%;
    }
  }
</style>
@endpush

@section('content')
  @php
    $lang = currentLang();
    $currency = strtoupper((string) session('currency', 'IDR'));
    $currency = in_array($currency, ['IDR', 'USD'], true) ? $currency : 'IDR';
    $rate = 16200;

    $formatHarga = function (int $hargaIdr) use ($currency, $rate): string {
        if ($currency === 'USD') {
            return '$' . number_format(round($hargaIdr / $rate, 2), 2, '.', ',');
        }
        return 'Rp ' . number_format($hargaIdr, 0, ',', '.');
    };

    $statusList = $statusLabels ?? [
        'pending_payment' => hhLang('Menunggu Pembayaran', 'Pending Payment'),
        'payment_review'  => hhLang('Verifikasi Pembayaran', 'Payment Review'),
        'paid'            => hhLang('Sudah Dibayar', 'Paid'),
        'processing'      => hhLang('Diproses Studio', 'Processing'),
        'shipped'         => hhLang('Dikirim', 'Shipped'),
        'completed'       => hhLang('Selesai', 'Completed'),
        'cancelled'       => hhLang('Dibatalkan', 'Cancelled'),
    ];

    $paidOrdersCount = $orders->filter(
        fn ($o) => in_array($o->status ?: 'pending_payment', ['paid', 'processing', 'shipped', 'completed'], true)
    )->count();

    $totalRevenueIdr = (int) $orders->sum('subtotal_idr');
    $totalUnitsSold = 0;
    foreach ($orders as $ord) {
        if (is_array($ord->items)) {
            foreach ($ord->items as $it) {
                $totalUnitsSold += (int) ($it['qty'] ?? 0);
            }
        }
    }
    $lowStockCount = $products->filter(fn ($p) => (int) $p->stock <= 5)->count();
  @endphp

  <div class="hh-pro-shell">
    <div class="hh-pro-layout">
      <aside class="hh-pro-sidebar" aria-label="{{ hhLang('Bilah Samping Dasbor', 'Dashboard Sidebar') }}">
        <div class="hh-pro-side-top">
          <div class="hh-pro-side-brand">
            <span class="hh-pro-side-brand-title">{{ hhLang('Studio Ops', 'Studio Ops') }}</span>
            <span class="hh-pro-side-env"><span class="hh-pro-status-dot"></span>{{ hhLang('Aktif', 'Live') }}</span>
          </div>

          <div class="hh-pro-side-body">
            <div class="hh-pro-side-title">{{ hhLang('Menu Panel', 'Panel Menu') }}</div>
            <nav class="hh-pro-nav-list">
              <a href="#overview" class="hh-pro-nav-link is-active" data-side-link>
                <span>{{ hhLang('Ringkasan', 'Overview') }}</span>
                <span class="hh-pro-nav-pill">{{ $currency }}</span>
              </a>
              <a href="#orders-panel" class="hh-pro-nav-link" data-side-link>
                <span>{{ hhLang('Pesanan', 'Orders') }}</span>
                <span class="hh-pro-nav-pill">{{ $orders->count() }}</span>
              </a>
              <a href="#add-product-panel" class="hh-pro-nav-link" data-side-link>
                <span>{{ hhLang('Tambah Produk', 'Add Piece') }}</span>
              </a>
              <a href="#inventory-panel" class="hh-pro-nav-link" data-side-link>
                <span>{{ hhLang('Inventaris', 'Inventory') }}</span>
                <span class="hh-pro-nav-pill">{{ $products->count() }}</span>
              </a>
            </nav>

            <div class="hh-pro-side-title">{{ hhLang('Toko Utama', 'Storefront') }}</div>
            <nav class="hh-pro-nav-list" style="margin-bottom: 0;">
              <a href="{{ url('/') }}" class="hh-pro-nav-link is-external">
                <span>{{ hhLang('Halaman Index', 'Index Page') }}</span>
                <span class="hh-pro-nav-pill">→</span>
              </a>
            </nav>
          </div>
        </div>

        <div class="hh-pro-side-meta">
          <div class="hh-pro-meta-row">
            <span class="hh-pro-meta-label">{{ hhLang('Operator', 'Operator') }}</span>
            <span class="hh-pro-meta-val">{{ session('admin_email', 'admin@humerhat.com') }}</span>
          </div>
          <div class="hh-pro-meta-row">
            <span class="hh-pro-meta-label">{{ hhLang('Bahasa', 'Language') }}</span>
            <span class="hh-pro-meta-val">{{ strtoupper($lang) }}</span>
          </div>
          <div class="hh-pro-meta-row">
            <span class="hh-pro-meta-label">{{ hhLang('Kurs FX', 'FX Rate') }}</span>
            <span class="hh-pro-meta-val">1 USD = Rp 16.200</span>
          </div>
        </div>
      </aside>

      <main class="hh-pro-main" id="overview">
        <div class="hh-pro-main-inner">
          <div class="hh-pro-head">
            <div>
              <span class="hh-eyebrow">HUMERHAT · {{ hhLang('Operasional Studio', 'Studio Operations') }}</span>
              <h1 class="hh-heading-serif hh-pro-title">{{ hhLang('Operasional & Inventaris', 'Operations & Inventory') }}</h1>
            </div>

            <div class="hh-pro-toolbar">
              <div class="hh-pro-curr-group" title="{{ hhLang('Ganti Bahasa', 'Switch Language') }}">
                <a href="{{ request()->fullUrlWithQuery(['lang' => 'id']) }}"
                   class="{{ $lang === 'id' ? 'is-active' : '' }}">ID</a>
                <a href="{{ request()->fullUrlWithQuery(['lang' => 'en']) }}"
                   class="{{ $lang === 'en' ? 'is-active' : '' }}">EN</a>
              </div>

              <div class="hh-pro-curr-group" title="{{ hhLang('Ganti Mata Uang', 'Switch Display Currency') }}">
                <a href="{{ request()->fullUrlWithQuery(['currency' => 'IDR']) }}"
                   class="{{ $currency === 'IDR' ? 'is-active' : '' }}">IDR</a>
                <a href="{{ request()->fullUrlWithQuery(['currency' => 'USD']) }}"
                   class="{{ $currency === 'USD' ? 'is-active' : '' }}">USD</a>
              </div>

              <a href="#add-product-panel" class="hh-btn hh-btn-primary" style="padding: 0.5rem 0.95rem;">
                + {{ hhLang('Tambah Produk', 'Add Piece') }}
              </a>
            </div>
          </div>

          @if($errors->any())
            <div class="hh-pro-alert">
              <strong>{{ hhLang('Periksa kembali input form:', 'Please review your form input:') }}</strong>
              <ul style="margin-top: 0.35rem; padding-left: 1.15rem;">
                @foreach($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <div class="hh-pro-kpis">
            <div class="hh-pro-kpi">
              <div class="hh-pro-kpi-label">{{ hhLang('Pendapatan Kotor', 'Gross Revenue') }} ({{ $currency }})</div>
              <div class="hh-pro-kpi-num">{{ $formatHarga($totalRevenueIdr) }}</div>
              <div class="hh-pro-kpi-sub">{{ hhLang('Dasar:', 'Base:') }} Rp {{ number_format($totalRevenueIdr, 0, ',', '.') }}</div>
            </div>

            <div class="hh-pro-kpi">
              <div class="hh-pro-kpi-label">{{ hhLang('Total Pesanan', 'Total Orders') }}</div>
              <div class="hh-pro-kpi-num">{{ $orders->count() }}</div>
              <div class="hh-pro-kpi-sub">{{ $paidOrdersCount }} {{ hhLang('sudah dibayar / aktif', 'paid / active') }}</div>
            </div>

            <div class="hh-pro-kpi">
              <div class="hh-pro-kpi-label">{{ hhLang('Produk Terjual', 'Pieces Sold') }}</div>
              <div class="hh-pro-kpi-num">{{ $totalUnitsSold }}</div>
              <div class="hh-pro-kpi-sub">{{ hhLang('Dari seluruh batch', 'Across all batches') }}</div>
            </div>

            <div class="hh-pro-kpi">
              <div class="hh-pro-kpi-label">{{ hhLang('Pantauan Stok', 'Stock Watch') }} (≤ 5)</div>
              <div class="hh-pro-kpi-num">{{ $lowStockCount }}</div>
              <div class="hh-pro-kpi-sub">{{ hhLang('Dari', 'Of') }} {{ $products->count() }} {{ hhLang('SKU katalog', 'catalog SKUs') }}</div>
            </div>
          </div>

          {{-- PANEL 1: PESANAN PELANGGAN --}}
          <section id="orders-panel" class="hh-pro-card">
            <div class="hh-pro-card-top">
              <div>
                <span class="hh-eyebrow">{{ hhLang('Log Pesanan & Gateway', 'Fulfillment & Gateway Log') }}</span>
                <h2 class="hh-pro-card-title">{{ hhLang('Pesanan Pelanggan Terbaru', 'Recent Customer Orders') }}</h2>
              </div>
              <input type="search" id="orderFilterInput" class="hh-pro-filter-input"
                     placeholder="{{ hhLang('Cari kode order, nama, ref, bayar...', 'Search order code, name, ref, pay...') }}"
                     aria-label="{{ hhLang('Filter Pesanan', 'Filter Orders') }}" />
            </div>

            <div class="hh-pro-filter-tabs" role="group" aria-label="{{ hhLang('Filter Status Pesanan', 'Order Status Filter') }}">
              <button type="button" class="hh-pro-tab-btn is-active" data-status-filter="all">
                {{ hhLang('Semua', 'All') }} ({{ $orders->count() }})
              </button>
              @foreach($statusList as $stKey => $stLabel)
                <button type="button" class="hh-pro-tab-btn" data-status-filter="{{ $stKey }}">
                  {{ $stLabel }}
                </button>
              @endforeach
            </div>

            @if($orders->isEmpty())
              <p class="hh-pro-muted" style="margin-top: 1rem;">
                {{ hhLang(
                  'Belum ada pesanan masuk. Lakukan uji coba checkout di halaman utama untuk melihat data pesanan di sini.',
                  'No orders yet. Place a test order from the storefront to view order records here.'
                ) }}
              </p>
            @else
              <div class="hh-pro-table-wrap">
                <table class="hh-pro-table" id="ordersTable">
                  <thead>
                    <tr>
                      <th>{{ hhLang('Kode Order', 'Order Code') }}</th>
                      <th>{{ hhLang('Pelanggan & Tujuan', 'Customer & Destination') }}</th>
                      <th>{{ hhLang('Item & Fit', 'Items & Fit') }}</th>
                      <th>{{ hhLang('Gateway & Ref', 'Gateway & Ref') }}</th>
                      <th>{{ hhLang('Total', 'Total') }}</th>
                      <th>{{ hhLang('Status & Aksi', 'Status & Actions') }}</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($orders as $order)
                      @php
                        $st = $order->status ?: 'pending_payment';
                        $method = $order->payment_method ?: 'bank_transfer';
                        $channel = $order->payment_channel ?: ($method === 'qris' ? 'QRIS' : 'BCA');
                        $statusBadgeClass = in_array($st, ['paid', 'processing', 'shipped', 'completed'], true)
                            ? 'hh-badge-ok'
                            : ($st === 'cancelled' ? 'hh-badge-out' : 'hh-badge-low');
                      @endphp
                      <tr data-order-row
                          data-status="{{ $st }}"
                          data-search="{{ strtolower($order->order_code . ' ' . $order->customer_name . ' ' . $order->customer_email . ' ' . $order->shipping_address . ' ' . $method . ' ' . $channel . ' ' . ($order->payment_reference ?? '') . ' ' . ($order->sender_name ?? '') . ' ' . $st) }}">
                        <td>
                          <span class="hh-pro-code">{{ $order->order_code }}</span><br />
                          <span class="hh-pro-muted">{{ $order->created_at?->format('d M Y, H:i') }}</span>
                          @if($order->payment_expires_at && $st === 'pending_payment')
                            <br /><span class="hh-pro-muted">{{ hhLang('Exp:', 'Exp:') }} {{ $order->payment_expires_at->format('d M H:i') }}</span>
                          @endif
                        </td>
                        <td>
                          <strong>{{ $order->customer_name }}</strong><br />
                          <span class="hh-pro-muted">{{ $order->customer_email }}</span><br />
                          <span class="hh-pro-muted">{{ $order->shipping_address }}</span>
                        </td>
                        <td>
                          @if(is_array($order->items))
                            @foreach($order->items as $item)
                              <div>
                                {{ $item['qty'] ?? 1 }}× {{ $item['name'] ?? hhLang('Produk', 'Piece') }}
                                @if(!empty($item['size']))
                                  <span style="color: #8c6a35; font-weight: 600;">({{ $item['size'] }})</span>
                                @endif
                              </div>
                            @endforeach
                          @endif
                        </td>
                        <td>
                          <strong>
                            {{ $method === 'qris' ? 'QR Code (QRIS)' : hhLang('Transfer / Debit', 'Bank / Debit') }}
                          </strong><br />
                          <span class="hh-pro-muted">{{ $channel }}</span>
                          @if(!empty($order->sender_name))
                            <br /><span class="hh-pro-muted">{{ hhLang('Pengirim:', 'Sender:') }} {{ $order->sender_name }}</span>
                          @endif
                          @if(!empty($order->payment_reference))
                            <br /><span class="hh-pro-code" style="margin-top: 0.25rem; display: inline-block;">{{ $order->payment_reference }}</span>
                          @endif
                        </td>
                        <td>
                          <strong>{{ $formatHarga((int) $order->subtotal_idr) }}</strong><br />
                          <span class="hh-pro-muted">Rp {{ number_format((int) $order->subtotal_idr, 0, ',', '.') }}</span>
                        </td>
                        <td>
                          <div style="margin-bottom: 0.45rem;">
                            <span class="hh-pro-badge {{ $statusBadgeClass }}">
                              {{ $statusList[$st] ?? $st }}
                            </span>
                            @if($order->paid_at)
                              <div class="hh-pro-muted" style="margin-top: 0.22rem;">
                                {{ hhLang('Bayar:', 'Paid:') }} {{ $order->paid_at->format('d M H:i') }}
                              </div>
                            @endif
                          </div>

                          @if($st === 'paid')
                            <form method="post" action="{{ route('dashboard.orders.status', $order->id) }}" style="margin-bottom: 0.35rem;">
                              @csrf
                              <input type="hidden" name="status" value="processing" />
                              <button type="submit" class="hh-pro-edit-btn" style="width: 100%;">
                                {{ hhLang('Proses Studio', 'Start Processing') }}
                              </button>
                            </form>
                          @elseif($st === 'processing')
                            <form method="post" action="{{ route('dashboard.orders.status', $order->id) }}" style="margin-bottom: 0.35rem;">
                              @csrf
                              <input type="hidden" name="status" value="shipped" />
                              <button type="submit" class="hh-pro-edit-btn" style="width: 100%;">
                                {{ hhLang('Tandai Dikirim', 'Mark Shipped') }}
                              </button>
                            </form>
                          @elseif($st === 'shipped')
                            <form method="post" action="{{ route('dashboard.orders.status', $order->id) }}" style="margin-bottom: 0.35rem;">
                              @csrf
                              <input type="hidden" name="status" value="completed" />
                              <button type="submit" class="hh-pro-edit-btn" style="width: 100%;">
                                {{ hhLang('Tandai Selesai', 'Mark Completed') }}
                              </button>
                            </form>
                          @endif

                          <form method="post" action="{{ route('dashboard.orders.status', $order->id) }}" class="hh-status-form">
                            @csrf
                            <select name="status" class="hh-status-select" aria-label="{{ hhLang('Ubah Status Pesanan', 'Update Order Status') }}">
                              @foreach($statusList as $statusKey => $statusLabel)
                                <option value="{{ $statusKey }}" {{ $st === $statusKey ? 'selected' : '' }}>
                                  {{ $statusLabel }}
                                </option>
                              @endforeach
                            </select>
                            <button type="submit" class="hh-pro-edit-btn">
                              {{ hhLang('Simpan Status', 'Save Status') }}
                            </button>
                          </form>

                          <div class="hh-row-links">
                            <a href="{{ route('order.pay.show', $order->order_code) }}" target="_blank" class="hh-mini-link">
                              {{ hhLang('Terminal', 'Terminal') }}
                            </a>
                            <a href="{{ route('order.receipt', $order->order_code) }}" target="_blank" class="hh-mini-link">
                              {{ hhLang('Struk', 'Receipt') }}
                            </a>
                          </div>
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            @endif
          </section>

          {{-- PANEL 2: TAMBAH PRODUK BARU --}}
          <section id="add-product-panel" class="hh-pro-card">
            <div class="hh-pro-card-top">
              <div>
                <span class="hh-eyebrow">{{ hhLang('Rilisan Studio Baru', 'New Studio Release') }}</span>
                <h2 class="hh-pro-card-title">{{ hhLang('Tambah Artikel Headwear', 'Add Headwear Piece') }}</h2>
              </div>
              <span class="hh-pro-muted">{{ hhLang('Format foto: JPG, PNG, WEBP (Maks 2 MB)', 'Photo formats: JPG, PNG, WEBP (Max 2 MB)') }}</span>
            </div>

            <form method="post" action="{{ route('dashboard.products.store') }}" enctype="multipart/form-data" class="hh-pro-form-grid">
              @csrf
              <div class="hh-pro-field">
                <label for="addName">{{ hhLang('Nama Artikel', 'Piece Name') }}</label>
                <input type="text" id="addName" name="name" class="hh-pro-input"
                       value="{{ old('name') }}"
                       placeholder="{{ hhLang('Mis. Brushed Twill Field Cap', 'e.g. Brushed Twill Field Cap') }}" required />
              </div>

              <div class="hh-pro-field">
                <label for="addEdition">{{ hhLang('Edisi / Batch', 'Edition / Batch') }}</label>
                <input type="text" id="addEdition" name="edition" class="hh-pro-input"
                       value="{{ old('edition') }}"
                       placeholder="{{ hhLang('Mis. Archive Drop 04 · 25 pcs', 'e.g. Archive Drop 04 · 25 pcs') }}" required />
              </div>

              <div class="hh-pro-field">
                <label for="addPrice">{{ hhLang('Harga Dasar (IDR)', 'Base Price (IDR)') }}</label>
                <input type="number" id="addPrice" name="price_idr" min="10000" step="1000" class="hh-pro-input"
                       value="{{ old('price_idr') }}"
                       placeholder="450000" required />
              </div>

              <div class="hh-pro-field">
                <label for="addStock">{{ hhLang('Alokasi Stok Awal', 'Initial Stock Allocation') }}</label>
                <input type="number" id="addStock" name="stock" min="0" class="hh-pro-input"
                       value="{{ old('stock', 12) }}" required />
              </div>

              <div class="hh-pro-field hh-pro-form-span-2">
                <label for="addDesc">{{ hhLang('Deskripsi Material & Konstruksi', 'Material & Construction Description') }}</label>
                <textarea id="addDesc" name="description" rows="2" class="hh-pro-input"
                          placeholder="{{ hhLang('Tuliskan komposisi kain, struktur crown, dan detail jahitan...', 'Describe fabric composition, crown structure, and stitching details...') }}" required>{{ old('description') }}</textarea>
              </div>

              <div class="hh-pro-field hh-pro-form-span-2">
                <label for="addImage">{{ hhLang('Foto Produk (Opsional)', 'Product Photo (Optional)') }}</label>
                <input type="file" id="addImage" name="image" accept=".jpg,.jpeg,.png,.webp" class="hh-pro-input hh-pro-file-input" />
                <p class="hh-pro-file-hint">
                  {{ hhLang('Otomatis disimpan sebagai public/images/{slug}.{ext} dan langsung tampil di katalog depan.', 'Automatically stored as public/images/{slug}.{ext} and displayed on the storefront.') }}
                </p>

                <div id="addImagePreviewBox" class="hh-pro-preview-box">
                  <img id="addImagePreviewImg" src="" alt="Preview" class="hh-pro-preview-img" />
                  <div>
                    <strong id="addImagePreviewName" style="font-size: 0.8rem;"></strong>
                    <div class="hh-pro-muted">{{ hhLang('Siap diunggah ke arsip studio', 'Ready to upload to studio archive') }}</div>
                  </div>
                </div>
              </div>

              <div class="hh-pro-form-footer">
                <button type="submit" class="hh-btn hh-btn-primary">
                  + {{ hhLang('Publikasikan ke Katalog', 'Publish to Catalog') }}
                </button>
              </div>
            </form>
          </section>

          {{-- PANEL 3: INVENTARIS & KONTROL STOK --}}
          <section id="inventory-panel" class="hh-pro-card">
            <div class="hh-pro-card-top">
              <div>
                <span class="hh-eyebrow">{{ hhLang('Katalog Aktif', 'Active Catalog') }}</span>
                <h2 class="hh-pro-card-title">{{ hhLang('Inventaris & Kontrol Stok', 'Inventory & Stock Control') }}</h2>
              </div>
              <input type="search" id="inventoryFilterInput" class="hh-pro-filter-input"
                     placeholder="{{ hhLang('Cari nama produk, kategori, edisi...', 'Search piece name, category, edition...') }}"
                     aria-label="{{ hhLang('Filter Inventaris', 'Filter Inventory') }}" />
            </div>

            <div class="hh-pro-table-wrap">
              <table class="hh-pro-table" id="inventoryTable">
                <thead>
                  <tr>
                    <th>{{ hhLang('Artikel', 'Piece') }}</th>
                    <th>{{ hhLang('Kategori', 'Category') }}</th>
                    <th>{{ hhLang('Harga', 'Price') }}</th>
                    <th>{{ hhLang('Status Stok', 'Stock Status') }}</th>
                    <th>{{ hhLang('Update Stok Cepat', 'Quick Stock Update') }}</th>
                    <th>{{ hhLang('Detail', 'Details') }}</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($products as $product)
                    @php
                      $imgUrl = resolveProductImageAsset($product);
                      $catLabel = inferProductCategory($product);
                      $stk = (int) $product->stock;
                      $stockBadge = $stk <= 0 ? 'hh-badge-out' : ($stk <= 5 ? 'hh-badge-low' : 'hh-badge-ok');
                      $stockText = $stk <= 0
                          ? hhLang('Habis', 'Sold Out')
                          : ($stk <= 5 ? hhLang('Menipis', 'Low Stock') : hhLang('Tersedia', 'In Stock'));
                    @endphp
                    <tr data-inv-row
                        data-inv-search="{{ strtolower($product->name . ' ' . $product->edition . ' ' . $catLabel . ' ' . $product->description) }}">
                      <td>
                        <div class="hh-pro-prod-cell">
                          @if($imgUrl)
                            <img src="{{ $imgUrl }}" alt="{{ $product->name }}" class="hh-pro-thumb" />
                          @else
                            <div class="hh-pro-thumb-empty">NO IMG</div>
                          @endif
                          <div>
                            <strong>{{ $product->name }}</strong><br />
                            <span class="hh-pro-muted">{{ $product->edition }}</span>
                          </div>
                        </div>
                      </td>
                      <td>
                        <span class="hh-pro-code">{{ $catLabel }}</span>
                      </td>
                      <td>
                        <strong>{{ $formatHarga((int) $product->price_idr) }}</strong><br />
                        <span class="hh-pro-muted">Rp {{ number_format((int) $product->price_idr, 0, ',', '.') }}</span>
                      </td>
                      <td>
                        <span class="hh-pro-badge {{ $stockBadge }}">
                          {{ $stockText }} ({{ $stk }})
                        </span>
                      </td>
                      <td>
                        <form method="post" action="{{ route('dashboard.products.stock', $product->id) }}" class="hh-pro-stock-form">
                          @csrf
                          <input type="number" name="stock" min="0" value="{{ $stk }}" class="hh-pro-stock-input"
                                 aria-label="{{ hhLang('Jumlah Stok', 'Stock Quantity') }}" />
                          <button type="submit" class="hh-pro-edit-btn">
                            {{ hhLang('Simpan', 'Save') }}
                          </button>
                        </form>
                      </td>
                      <td>
                        <button type="button"
                                class="hh-pro-edit-btn"
                                data-edit-trigger
                                data-action="{{ route('dashboard.products.update', $product->id) }}"
                                data-name="{{ $product->name }}"
                                data-edition="{{ $product->edition }}"
                                data-price="{{ $product->price_idr }}"
                                data-stock="{{ $product->stock }}"
                                data-description="{{ $product->description }}"
                                data-image="{{ $imgUrl ?? '' }}">
                          {{ hhLang('Edit Produk', 'Edit Piece') }}
                        </button>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </section>
        </div>
      </main>
    </div>
  </div>

  {{-- MODAL EDIT PRODUK --}}
  <div id="editProductModal" class="hh-pro-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="editModalTitle">
    <div class="hh-pro-modal">
      <div class="hh-pro-modal-head">
        <div>
          <span class="hh-eyebrow">{{ hhLang('Sunting Arsip Katalog', 'Edit Catalog Archive') }}</span>
          <h3 id="editModalTitle" class="hh-heading-serif" style="font-size: 1.45rem; margin-top: 0.15rem;">
            {{ hhLang('Perbarui Detail Headwear', 'Update Headwear Details') }}
          </h3>
        </div>
        <button type="button" id="closeEditModalBtn" class="hh-pro-modal-close">
          {{ hhLang('Tutup', 'Close') }} ×
        </button>
      </div>

      <form id="editProductForm" method="post" action="" enctype="multipart/form-data" class="hh-pro-form-grid">
        @csrf
        <div class="hh-pro-field">
          <label for="editName">{{ hhLang('Nama Artikel', 'Piece Name') }}</label>
          <input type="text" id="editName" name="name" class="hh-pro-input" required />
        </div>

        <div class="hh-pro-field">
          <label for="editEdition">{{ hhLang('Edisi / Batch', 'Edition / Batch') }}</label>
          <input type="text" id="editEdition" name="edition" class="hh-pro-input" required />
        </div>

        <div class="hh-pro-field">
          <label for="editPrice">{{ hhLang('Harga Dasar (IDR)', 'Base Price (IDR)') }}</label>
          <input type="number" id="editPrice" name="price_idr" min="10000" class="hh-pro-input" required />
        </div>

        <div class="hh-pro-field">
          <label for="editStock">{{ hhLang('Stok Tersedia', 'Available Stock') }}</label>
          <input type="number" id="editStock" name="stock" min="0" class="hh-pro-input" required />
        </div>

        <div class="hh-pro-field hh-pro-form-span-2">
          <label for="editDesc">{{ hhLang('Deskripsi Produk', 'Product Description') }}</label>
          <textarea id="editDesc" name="description" rows="3" class="hh-pro-input" required></textarea>
        </div>

        <div class="hh-pro-field hh-pro-form-span-2">
          <label for="editImage">{{ hhLang('Ganti Foto Produk (Opsional)', 'Replace Product Photo (Optional)') }}</label>
          <input type="file" id="editImage" name="image" accept=".jpg,.jpeg,.png,.webp" class="hh-pro-input hh-pro-file-input" />

          <div id="editImagePreviewBox" class="hh-pro-preview-box">
            <img id="editImagePreviewImg" src="" alt="Preview" class="hh-pro-preview-img" />
            <div>
              <strong id="editImagePreviewName" style="font-size: 0.8rem;">{{ hhLang('Foto saat ini', 'Current photo') }}</strong>
              <div class="hh-pro-muted">{{ hhLang('Pilih file baru di atas jika ingin mengganti foto.', 'Choose a new file above to replace this photo.') }}</div>
            </div>
          </div>
        </div>

        <div class="hh-pro-form-footer">
          <button type="button" id="cancelEditModalBtn" class="hh-pro-edit-btn">
            {{ hhLang('Batal', 'Cancel') }}
          </button>
          <button type="submit" class="hh-btn hh-btn-primary">
            {{ hhLang('Simpan Perubahan', 'Save Changes') }}
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  (function () {
    /* 1. Filter Tab Status & Pencarian Pesanan */
    const statusButtons = Array.from(document.querySelectorAll('[data-status-filter]'));
    const orderFilterInput = document.getElementById('orderFilterInput');
    const orderRows = Array.from(document.querySelectorAll('[data-order-row]'));
    let activeOrderStatus = 'all';

    function filterOrders() {
      const keyword = orderFilterInput ? orderFilterInput.value.trim().toLowerCase() : '';
      orderRows.forEach(function (row) {
        const rowStatus = row.getAttribute('data-status') || '';
        const rowSearch = row.getAttribute('data-search') || '';
        const matchStatus = activeOrderStatus === 'all' || rowStatus === activeOrderStatus;
        const matchKeyword = !keyword || rowSearch.indexOf(keyword) !== -1;
        row.style.display = matchStatus && matchKeyword ? '' : 'none';
      });
    }

    statusButtons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        activeOrderStatus = btn.getAttribute('data-status-filter') || 'all';
        statusButtons.forEach(function (b) { b.classList.remove('is-active'); });
        btn.classList.add('is-active');
        filterOrders();
      });
    });

    if (orderFilterInput) {
      orderFilterInput.addEventListener('input', filterOrders);
    }

    /* 2. Filter Pencarian Inventaris */
    const inventoryFilterInput = document.getElementById('inventoryFilterInput');
    const inventoryRows = Array.from(document.querySelectorAll('[data-inv-row]'));

    if (inventoryFilterInput) {
      inventoryFilterInput.addEventListener('input', function () {
        const keyword = inventoryFilterInput.value.trim().toLowerCase();
        inventoryRows.forEach(function (row) {
          const hay = row.getAttribute('data-inv-search') || '';
          row.style.display = !keyword || hay.indexOf(keyword) !== -1 ? '' : 'none';
        });
      });
    }

    /* 3. Live Image Preview (Form Tambah & Form Edit) */
    function bindImagePreview(inputEl, boxEl, imgEl, nameEl) {
      if (!inputEl || !boxEl || !imgEl) return;
      inputEl.addEventListener('change', function () {
        const file = inputEl.files && inputEl.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function (ev) {
          imgEl.src = ev.target && ev.target.result ? ev.target.result : '';
          if (nameEl) nameEl.textContent = file.name;
          boxEl.classList.add('is-visible');
        };
        reader.readAsDataURL(file);
      });
    }

    bindImagePreview(
      document.getElementById('addImage'),
      document.getElementById('addImagePreviewBox'),
      document.getElementById('addImagePreviewImg'),
      document.getElementById('addImagePreviewName')
    );

    bindImagePreview(
      document.getElementById('editImage'),
      document.getElementById('editImagePreviewBox'),
      document.getElementById('editImagePreviewImg'),
      document.getElementById('editImagePreviewName')
    );

    /* 4. Modal Edit Produk */
    const editModal = document.getElementById('editProductModal');
    const editForm = document.getElementById('editProductForm');
    const editName = document.getElementById('editName');
    const editEdition = document.getElementById('editEdition');
    const editPrice = document.getElementById('editPrice');
    const editStock = document.getElementById('editStock');
    const editDesc = document.getElementById('editDesc');
    const editImageInput = document.getElementById('editImage');
    const editPreviewBox = document.getElementById('editImagePreviewBox');
    const editPreviewImg = document.getElementById('editImagePreviewImg');
    const editPreviewName = document.getElementById('editImagePreviewName');

    function closeEditModal() {
      if (editModal) editModal.classList.remove('is-open');
    }

    document.querySelectorAll('[data-edit-trigger]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        if (!editModal || !editForm) return;
        editForm.action = btn.getAttribute('data-action') || '';
        editName.value = btn.getAttribute('data-name') || '';
        editEdition.value = btn.getAttribute('data-edition') || '';
        editPrice.value = btn.getAttribute('data-price') || '';
        editStock.value = btn.getAttribute('data-stock') || '';
        editDesc.value = btn.getAttribute('data-description') || '';
        if (editImageInput) editImageInput.value = '';

        const currentImg = btn.getAttribute('data-image') || '';
        if (editPreviewBox && editPreviewImg) {
          if (currentImg) {
            editPreviewImg.src = currentImg;
            if (editPreviewName) editPreviewName.textContent = '{{ hhLang("Foto katalog aktif", "Active catalog photo") }}';
            editPreviewBox.classList.add('is-visible');
          } else {
            editPreviewBox.classList.remove('is-visible');
          }
        }

        editModal.classList.add('is-open');
      });
    });

    const closeEditBtn = document.getElementById('closeEditModalBtn');
    const cancelEditBtn = document.getElementById('cancelEditModalBtn');
    if (closeEditBtn) closeEditBtn.addEventListener('click', closeEditModal);
    if (cancelEditBtn) cancelEditBtn.addEventListener('click', closeEditModal);
    if (editModal) {
      editModal.addEventListener('click', function (e) {
        if (e.target === editModal) closeEditModal();
      });
    }

    /* 5. Sidebar Active Highlight */
    const sideLinks = Array.from(document.querySelectorAll('[data-side-link]'));
    sideLinks.forEach(function (link) {
      link.addEventListener('click', function () {
        sideLinks.forEach(function (l) { l.classList.remove('is-active'); });
        link.classList.add('is-active');
      });
    });
  })();
</script>
@endpush