@extends('layouts.app')

@section('title', 'HUMERHAT — ' . hhLang('Sejarah Kami & Katalog Headwear', 'Our History & Headwear Catalog'))

@push('styles')
<style>
  /* 1. Editorial Hero Banner */
  .hh-hero-editorial {
    position: relative;
    min-height: 56vh;
    display: flex;
    align-items: flex-end;
    color: #ffffff;
    overflow: hidden;
    background-color: #141311;
    background-image:
      linear-gradient(100deg, rgba(14, 14, 13, 0.9) 0%, rgba(14, 14, 13, 0.58) 55%, rgba(14, 14, 13, 0.34) 100%),
      url('{{ file_exists(public_path('images/hero-history.jpg')) ? asset('images/hero-history.jpg') : (file_exists(public_path('images/linen-field-cap.jpg')) ? asset('images/linen-field-cap.jpg') : '') }}');
    background-size: cover;
    background-position: center 28%;
  }

  .hh-hero-editorial::before {
    content: '';
    position: absolute;
    inset: 0;
    backdrop-filter: grayscale(100%) contrast(1.08);
    pointer-events: none;
  }

  .hh-hero-inner {
    position: relative;
    z-index: 2;
    width: 100%;
    padding-block: clamp(2.75rem, 6vw, 4.5rem);
  }

  .hh-hero-kicker {
    display: inline-flex;
    align-items: center;
    gap: 0.55rem;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: #dfc292;
    margin-bottom: 0.75rem;
  }

  .hh-hero-headline {
    font-family: var(--font-serif);
    font-size: clamp(2.15rem, 4.4vw, 3.65rem);
    font-weight: 600;
    line-height: 1.06;
    letter-spacing: -0.01em;
    max-width: 720px;
    margin: 0;
    color: #f6f3ec;
  }

  .hh-hero-subcopy {
    margin-top: 0.9rem;
    max-width: 580px;
    font-size: 0.94rem;
    line-height: 1.65;
    color: rgba(246, 243, 236, 0.84);
  }

  .hh-hero-cta {
    margin-top: 1.65rem;
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
  }

  .hh-btn-gold {
    background-color: #c5a065;
    color: #141311;
    border: 1px solid #c5a065;
  }

  .hh-btn-gold:hover {
    background-color: #dfc292;
    border-color: #dfc292;
  }

  .hh-btn-ghost-light {
    background-color: rgba(24, 24, 23, 0.55);
    color: #f6f3ec;
    border: 1px solid rgba(246, 243, 236, 0.35);
  }

  .hh-btn-ghost-light:hover {
    background-color: rgba(255, 255, 255, 0.12);
    border-color: #f6f3ec;
  }

  /* 2. Strip Kategori Visual Interaktif */
  .hh-cat-strip-wrap {
    background-color: var(--bg-surface-alt);
    border-bottom: 1px solid var(--border-subtle);
    padding-block: 1.4rem 1.55rem;
  }

  .hh-cat-strip {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(112px, 1fr));
    gap: 0.65rem;
  }

  .hh-cat-card-btn {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    gap: 0.45rem;
    padding: 0.75rem 0.5rem;
    background-color: transparent;
    border: 1px solid transparent;
    border-radius: var(--radius-sm);
    cursor: pointer;
    font-family: inherit;
    color: var(--text-primary);
    transition:
      background-color 0.2s ease,
      border-color 0.2s ease,
      transform 0.2s ease,
      box-shadow 0.2s ease;
  }

  .hh-cat-card-btn:hover,
  .hh-cat-card-btn.is-active {
    background-color: var(--bg-surface);
    border-color: var(--espresso-gold);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(24, 24, 23, 0.06);
  }

  .hh-cat-card-btn.is-active .hh-cat-name {
    color: #8f6b32;
  }

  .hh-cat-name {
    font-size: 0.74rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    line-height: 1.25;
  }

  .hh-strip-toolbar {
    margin-top: 1.15rem;
    padding-top: 1rem;
    border-top: 1px solid var(--border-subtle);
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
  }

  .hh-strip-actions-left {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 1.25rem;
  }

  .hh-shop-all-trigger {
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    background: none;
    border: none;
    padding: 0;
    font-family: inherit;
    font-size: 0.82rem;
    font-weight: 800;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--text-primary);
    cursor: pointer;
    transition: color 0.2s ease, gap 0.2s ease;
  }

  .hh-shop-all-trigger:hover {
    color: #8f6b32;
    gap: 1rem;
  }

  .hh-wishlist-pill-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.35rem 0.75rem;
    border-radius: 999px;
    border: 1px solid var(--border-strong);
    background-color: var(--bg-surface);
    font-family: inherit;
    font-size: 0.73rem;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--text-primary);
    cursor: pointer;
    transition: all 0.2s ease;
  }

  .hh-wishlist-pill-btn.is-active {
    background-color: #181817;
    color: #dfc292;
    border-color: #181817;
  }

  /* 3. Katalog & Kontrol Profesional */
  .hh-section {
    padding-block: clamp(2.75rem, 5.5vw, 4.5rem);
    border-bottom: 1px solid var(--border-subtle);
  }

  .hh-section-header {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: flex-end;
    gap: 1rem;
    margin-bottom: 1.5rem;
  }

  .hh-section-title {
    font-size: clamp(1.8rem, 3.2vw, 2.55rem);
    margin-top: 0.35rem;
  }

  .hh-catalog-controls {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid var(--border-subtle);
  }

  .hh-controls-left,
  .hh-search-stack {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.65rem;
  }

  .hh-live-counter {
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--text-secondary);
  }

  .hh-stock-toggle {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    font-size: 0.76rem;
    font-weight: 600;
    color: var(--text-secondary);
    background-color: var(--bg-surface);
    border: 1px solid var(--border-strong);
    border-radius: var(--radius-sm);
    padding: 0.42rem 0.75rem;
    cursor: pointer;
    user-select: none;
  }

  .hh-stock-toggle input {
    accent-color: #181817;
    margin: 0;
  }

  .hh-currency-switch {
    display: inline-flex;
    align-items: center;
    gap: 0.2rem;
    background-color: var(--bg-surface);
    border: 1px solid var(--border-strong);
    border-radius: var(--radius-sm);
    padding: 0.26rem 0.45rem;
    font-size: 0.72rem;
    font-weight: 700;
  }

  .hh-currency-switch a {
    padding: 0.18rem 0.42rem;
    border-radius: 3px;
    color: var(--text-secondary);
  }

  .hh-currency-switch a.is-active {
    background-color: var(--accent-primary);
    color: var(--text-inverse);
  }

  .hh-sort-select {
    padding: 0.48rem 0.75rem;
    font-size: 0.78rem;
    font-weight: 600;
    background-color: var(--bg-surface);
    border: 1px solid var(--border-strong);
    border-radius: var(--radius-sm);
    font-family: inherit;
    color: var(--text-primary);
    cursor: pointer;
  }

  .hh-search-form {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
  }

  .hh-grid-3 {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 1.5rem;
  }

  .hh-card {
    background-color: var(--bg-surface);
    border: 1px solid var(--border-subtle);
    border-radius: var(--radius-sm);
    padding: 1.35rem;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 1rem;
    transition:
      border-color 0.2s ease,
      box-shadow 0.2s ease,
      transform 0.2s ease;
  }

  .hh-product-item:hover {
    border-color: var(--espresso-gold);
    box-shadow: 0 12px 28px rgba(24, 24, 23, 0.08);
    transform: translateY(-3px);
  }

  .hh-card-media-wrap {
    position: relative;
    overflow: hidden;
    border-radius: var(--radius-sm);
    margin-bottom: 1rem;
    border: 1px solid var(--border-subtle);
    background-color: var(--bg-surface-alt);
  }

  .hh-card-badges {
    position: absolute;
    top: 0.65rem;
    left: 0.65rem;
    right: 0.65rem;
    z-index: 2;
    display: flex;
    justify-content: space-between;
    align-items: center;
    pointer-events: none;
  }

  .hh-badge-tag {
    padding: 0.22rem 0.55rem;
    border-radius: 3px;
    font-size: 0.65rem;
    font-weight: 800;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    background-color: rgba(24, 24, 23, 0.88);
    color: #f6f3ec;
  }

  .hh-badge-tag.is-low {
    background-color: #8f3228;
    color: #ffffff;
  }

  .hh-badge-tag.is-soldout {
    background-color: #52504a;
    color: #ffffff;
  }

  .hh-wish-btn {
    pointer-events: auto;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    border: 1px solid rgba(24, 24, 23, 0.16);
    background-color: rgba(255, 255, 255, 0.92);
    color: #52504a;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.95rem;
    cursor: pointer;
    transition: transform 0.18s ease, color 0.18s ease, background-color 0.18s ease;
  }

  .hh-wish-btn:hover {
    transform: scale(1.08);
  }

  .hh-wish-btn.is-saved {
    color: #c8332b;
    background-color: #ffffff;
    border-color: #c8332b;
  }

  .hh-card-img {
    display: block;
    width: 100%;
    aspect-ratio: 4 / 3;
    object-fit: cover;
    transition: transform 0.35s ease;
  }

  .hh-product-item:hover .hh-card-img {
    transform: scale(1.03);
  }

  .hh-card-box {
    aspect-ratio: 4 / 3;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 0.55rem;
    padding: 1.5rem;
    text-align: center;
    font-family: var(--font-serif);
    font-size: 1.25rem;
    color: var(--text-secondary);
  }

  .hh-card-title {
    font-family: var(--font-serif);
    font-size: 1.38rem;
    margin: 0.25rem 0;
  }

  .hh-card-desc {
    font-size: 0.85rem;
    color: var(--text-secondary);
    margin: 0;
  }

  .hh-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 0.5rem;
    padding-top: 0.85rem;
    border-top: 1px solid var(--border-subtle);
    font-size: 0.9rem;
    font-weight: 700;
  }

  .hh-card-actions {
    display: flex;
    align-items: center;
    gap: 0.45rem;
  }

  /* 4. Banner Sejarah & Kolaborasi */
  .hh-banner-origin {
    position: relative;
    min-height: 62vh;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: #ffffff;
    overflow: hidden;
    background-color: #181715;
    background-image:
      linear-gradient(rgba(16, 16, 15, 0.76), rgba(16, 16, 15, 0.82)),
      url('{{ file_exists(public_path('images/hero-history.jpg')) ? asset('images/hero-history.jpg') : (file_exists(public_path('images/linen-field-cap.jpg')) ? asset('images/linen-field-cap.jpg') : '') }}');
    background-size: cover;
    background-position: center;
    filter: grayscale(100%);
  }

  .hh-overlay-inner {
    position: relative;
    z-index: 2;
    max-width: 820px;
    padding-block: 4rem;
  }

  .hh-story-line {
    font-size: clamp(1.1rem, 2.2vw, 1.75rem);
    line-height: 1.4;
    font-weight: 500;
    letter-spacing: -0.01em;
    margin: 0 0 0.4rem;
  }

  .hh-story-year {
    color: #ef3b2d;
    font-weight: 700;
  }

  .hh-story-brand {
    font-family: var(--font-sans);
    font-weight: 800;
    letter-spacing: 0.04em;
    text-transform: uppercase;
  }

  .hh-banner-collab {
    position: relative;
    min-height: 52vh;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: #ffffff;
    overflow: hidden;
    background-color: #141518;
    background-image:
      linear-gradient(rgba(15, 17, 22, 0.6), rgba(15, 17, 22, 0.7)),
      url('{{ file_exists(public_path('images/hero-collab.jpg')) ? asset('images/hero-collab.jpg') : (file_exists(public_path('images/brushed-felt-bucket.jpg')) ? asset('images/brushed-felt-bucket.jpg') : '') }}');
    background-size: cover;
    background-position: center;
  }

  .hh-collab-title {
    font-family: var(--font-sans);
    font-size: clamp(1.9rem, 4.2vw, 3.4rem);
    font-weight: 800;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    line-height: 1.12;
    margin: 0;
  }

  .hh-collab-sub {
    margin-top: 0.65rem;
    font-size: clamp(0.85rem, 1.4vw, 1.1rem);
    font-weight: 600;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: rgba(255, 255, 255, 0.9);
  }

  /* 5. Timeline Arsip 2017 - 2026 */
  .hh-archive-block {
    background-color: #262523;
    color: #f6f3ec;
    padding-block: clamp(3rem, 6vw, 4.5rem);
  }

  .hh-archive-top {
    display: grid;
    grid-template-columns: 1fr 1.15fr;
    gap: 2rem;
    align-items: center;
    margin-bottom: 2.5rem;
  }

  .hh-archive-emblem {
    background-color: #1c1b19;
    border: 1px solid rgba(197, 160, 101, 0.35);
    border-radius: var(--radius-sm);
    padding: 2.15rem 1.5rem;
    text-align: center;
    font-family: var(--font-serif);
    font-size: clamp(1.55rem, 3vw, 2.3rem);
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: #dfc292;
  }

  .hh-archive-heading {
    font-family: var(--font-sans);
    font-size: clamp(2rem, 4vw, 3.1rem);
    font-weight: 800;
    line-height: 1.05;
    text-transform: uppercase;
    text-align: right;
    margin: 0;
  }

  .hh-archive-sub {
    margin-top: 0.45rem;
    font-size: 0.85rem;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    text-align: right;
    color: #c5a065;
  }

  .hh-timeline-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 2rem;
    align-items: start;
  }

  .hh-timeline-card {
    display: grid;
    grid-template-columns: 185px 1fr;
    gap: 1.15rem;
    align-items: start;
  }

  .hh-timeline-year {
    font-family: var(--font-sans);
    font-size: clamp(1.9rem, 3.4vw, 2.8rem);
    font-weight: 800;
    line-height: 1;
    margin-bottom: 0.7rem;
    color: #ffffff;
  }

  .hh-timeline-year span {
    font-size: 0.82rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    vertical-align: middle;
    margin-left: 0.25rem;
    color: #c5a065;
  }

  .hh-timeline-photo {
    width: 100%;
    aspect-ratio: 4 / 3;
    object-fit: cover;
    border-radius: var(--radius-sm);
    background-color: #1c1b19;
    border: 1px solid rgba(255, 255, 255, 0.16);
  }

  .hh-timeline-box {
    width: 100%;
    aspect-ratio: 4 / 3;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 1rem;
    font-family: var(--font-serif);
    font-size: 1.05rem;
    background-color: #1c1b19;
    border: 1px solid rgba(197, 160, 101, 0.25);
    border-radius: var(--radius-sm);
    color: rgba(246, 243, 236, 0.9);
  }

  .hh-timeline-copy {
    font-size: 0.86rem;
    line-height: 1.6;
    color: rgba(246, 243, 236, 0.86);
    margin-top: 2.25rem;
  }

  .hh-series-banner {
    margin-top: 2rem;
    padding-top: 1.25rem;
    border-top: 1px solid rgba(255, 255, 255, 0.14);
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: baseline;
    gap: 1rem;
  }

  /* 6. Bag, Checkout & Fulfillment Tracker */
  .hh-bag-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 1rem;
    font-size: 0.88rem;
  }

  .hh-bag-table th,
  .hh-bag-table td {
    text-align: left;
    padding: 0.75rem 0.5rem;
    border-bottom: 1px solid var(--border-subtle);
    vertical-align: middle;
  }

  .hh-bag-table th {
    font-size: 0.72rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--text-muted);
  }

  .hh-qty-controls {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
  }

  .hh-qty-btn {
    border: 1px solid var(--border-strong);
    background-color: var(--bg-surface);
    border-radius: var(--radius-sm);
    width: 28px;
    height: 28px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.85rem;
    cursor: pointer;
  }

  .hh-qty-btn:hover {
    background-color: var(--bg-surface-alt);
  }

  .hh-bag-summary {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    margin-top: 1.25rem;
    padding-top: 1rem;
  }

  .hh-checkout-box {
    margin-top: 1.5rem;
    padding-top: 1.5rem;
    border-top: 1px solid var(--border-subtle);
  }

  .hh-form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0.9rem;
    margin-top: 0.85rem;
  }

  .hh-form-full {
    grid-column: 1 / -1;
  }

  .hh-input,
  .hh-select,
  .hh-textarea {
    width: 100%;
    padding: 0.65rem 0.85rem;
    font-size: 0.85rem;
    background-color: var(--bg-page);
    border: 1px solid var(--border-strong);
    border-radius: var(--radius-sm);
    font-family: inherit;
    color: var(--text-primary);
  }

  .hh-pay-methods {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0.75rem;
  }

  .hh-pay-option {
    display: flex;
    align-items: flex-start;
    gap: 0.65rem;
    padding: 0.85rem 1rem;
    border: 1px solid var(--border-strong);
    border-radius: var(--radius-sm);
    background-color: var(--bg-page);
    cursor: pointer;
  }

  .hh-pay-panel {
    border: 1px solid var(--border-subtle);
    background-color: var(--bg-surface-alt);
    border-radius: var(--radius-sm);
    padding: 1rem;
  }

  .hh-qris-box {
    display: flex;
    align-items: center;
    gap: 1rem;
  }

  .hh-qris-badge {
    width: 84px;
    height: 84px;
    flex-shrink: 0;
    border: 1px dashed var(--border-strong);
    border-radius: var(--radius-sm);
    background-color: #ffffff;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    font-weight: 800;
    font-size: 0.88rem;
  }

  .hh-qris-badge small {
    font-size: 0.56rem;
    font-weight: 600;
    color: var(--text-muted);
    margin-top: 0.2rem;
  }

  .hh-status-pill {
    display: inline-block;
    padding: 0.24rem 0.6rem;
    border-radius: 999px;
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    background-color: var(--bg-surface-alt);
    border: 1px solid var(--border-subtle);
  }

  /* Fulfillment Progress Steps */
  .hh-tracker-steps {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 0.75rem;
    margin-block: 1.15rem 1.4rem;
    padding: 1rem;
    background-color: var(--bg-page);
    border: 1px solid var(--border-subtle);
    border-radius: var(--radius-sm);
  }

  .hh-tracker-step {
    display: flex;
    align-items: center;
    gap: 0.55rem;
    font-size: 0.76rem;
    color: var(--text-muted);
  }

  .hh-tracker-step.is-done {
    color: var(--text-primary);
    font-weight: 700;
  }

  .hh-tracker-dot {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.68rem;
    font-weight: 800;
    border: 1px solid var(--border-strong);
    background-color: var(--bg-surface);
  }

  .hh-tracker-step.is-done .hh-tracker-dot {
    background-color: #181817;
    color: #dfc292;
    border-color: #181817;
  }

  /* 7. Modals & Slide-Over Bag Drawer */
  .hh-modal-backdrop {
    position: fixed;
    inset: 0;
    z-index: 60;
    background-color: rgba(24, 24, 23, 0.62);
    backdrop-filter: blur(3px);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 1.25rem;
  }

  .hh-modal-backdrop.is-open {
    display: flex;
  }

  .hh-modal-card {
    width: 100%;
    max-width: 560px;
    background-color: var(--bg-surface);
    border: 1px solid var(--border-strong);
    border-radius: var(--radius-sm);
    padding: 1.75rem;
    max-height: 90vh;
    overflow-y: auto;
  }

  .hh-modal-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
  }

  .hh-size-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-top: 0.5rem;
  }

  .hh-size-pill {
    padding: 0.42rem 0.8rem;
    border: 1px solid var(--border-strong);
    border-radius: var(--radius-sm);
    background-color: var(--bg-page);
    font-family: inherit;
    font-size: 0.76rem;
    font-weight: 700;
    cursor: pointer;
  }

  .hh-size-pill.is-selected {
    background-color: #181817;
    color: #dfc292;
    border-color: #181817;
  }

  .hh-size-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.82rem;
    margin-top: 1rem;
  }

  .hh-size-table th,
  .hh-size-table td {
    padding: 0.55rem 0.65rem;
    border: 1px solid var(--border-subtle);
    text-align: left;
  }

  .hh-size-table th {
    background-color: var(--bg-surface-alt);
    font-size: 0.72rem;
    text-transform: uppercase;
    letter-spacing: 0.06em;
  }

  /* Slide-Over Drawer */
  .hh-drawer-backdrop {
    position: fixed;
    inset: 0;
    z-index: 70;
    background-color: rgba(17, 23, 26, 0.58);
    backdrop-filter: blur(3px);
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.25s ease;
  }

  .hh-drawer-backdrop.is-open {
    opacity: 1;
    pointer-events: auto;
  }

  .hh-drawer-panel {
    position: fixed;
    top: 0;
    right: 0;
    bottom: 0;
    z-index: 75;
    width: min(440px, 100vw);
    background-color: var(--bg-surface);
    border-left: 1px solid var(--border-strong);
    display: flex;
    flex-direction: column;
    transform: translateX(100%);
    transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1);
  }

  .hh-drawer-panel.is-open {
    transform: translateX(0);
  }

  .hh-drawer-head {
    padding: 1.25rem 1.4rem;
    border-bottom: 1px solid var(--border-subtle);
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .hh-shipping-meter {
    padding: 0.85rem 1.4rem;
    background-color: var(--bg-surface-alt);
    border-bottom: 1px solid var(--border-subtle);
    font-size: 0.78rem;
  }

  .hh-shipping-bar {
    height: 6px;
    border-radius: 999px;
    background-color: rgba(24, 24, 23, 0.14);
    overflow: hidden;
    margin-top: 0.45rem;
  }

  .hh-shipping-fill {
    height: 100%;
    background-color: #c5a065;
    transition: width 0.3s ease;
  }

  .hh-drawer-body {
    flex: 1;
    overflow-y: auto;
    padding: 1.25rem 1.4rem;
  }

  .hh-drawer-item {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 0.85rem;
    padding-bottom: 1rem;
    margin-bottom: 1rem;
    border-bottom: 1px solid var(--border-subtle);
  }

  .hh-drawer-foot {
    padding: 1.25rem 1.4rem;
    border-top: 1px solid var(--border-subtle);
    background-color: var(--bg-page);
  }

  .hh-floating-bag {
    position: fixed;
    right: 1.35rem;
    bottom: 1.35rem;
    z-index: 45;
    display: inline-flex;
    align-items: center;
    gap: 0.6rem;
    padding: 0.72rem 1.1rem;
    border-radius: 999px;
    border: 1px solid #c5a065;
    background-color: #11171a;
    color: #f6f3ec;
    font-family: inherit;
    font-size: 0.76rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    cursor: pointer;
    box-shadow: 0 12px 28px rgba(17, 23, 26, 0.28);
    transition: transform 0.2s ease;
  }

  .hh-floating-bag:hover {
    transform: translateY(-2px);
  }

  @media (max-width: 900px) {
    .hh-archive-top,
    .hh-timeline-grid,
    .hh-grid-3,
    .hh-form-grid,
    .hh-pay-methods,
    .hh-tracker-steps {
      grid-template-columns: 1fr;
    }

    .hh-archive-heading,
    .hh-archive-sub {
      text-align: left;
    }

    .hh-timeline-card {
      grid-template-columns: 1fr;
    }

    .hh-timeline-copy {
      margin-top: 0.25rem;
    }

    .hh-bag-table {
      display: block;
      overflow-x: auto;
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

    $subtotalIdr = 0;
    $totalQty = 0;
    foreach ($cart as $item) {
        $subtotalIdr += (int) $item['price_idr'] * (int) $item['qty'];
        $totalQty += (int) $item['qty'];
    }

    $freeShipTargetIdr = 1000000;
    $shipRemainingIdr = max(0, $freeShipTargetIdr - $subtotalIdr);
    $shipPercent = min(100, (int) round(($subtotalIdr / $freeShipTargetIdr) * 100));

    $statusLabelsHome = [
        'pending_payment' => hhLang('Menunggu Pembayaran', 'Pending Payment'),
        'payment_review'  => hhLang('Verifikasi Pembayaran', 'Payment Review'),
        'paid'            => hhLang('Sudah Dibayar', 'Paid'),
        'processing'      => hhLang('Diproses Studio', 'Processing'),
        'shipped'         => hhLang('Dikirim', 'Shipped'),
        'completed'       => hhLang('Selesai', 'Completed'),
        'cancelled'       => hhLang('Dibatalkan', 'Cancelled'),
    ];
  @endphp

  {{-- 1. Editorial Hero Banner --}}
  <section class="hh-hero-editorial" aria-label="HUMERHAT Editorial">
    <div class="hh-container hh-hero-inner">
      <div class="hh-hero-kicker">
        <span>HUMERHAT®</span>
        <span>·</span>
        <span>EST. 2017 INDONESIA</span>
      </div>
      <h1 class="hh-hero-headline">
        {{ hhLang('Arsip Headwear Terbatas dengan Proporsi Klasik.', 'Limited Archival Headwear with Timeless Proportions.') }}
      </h1>
      <p class="hh-hero-subcopy">
        {{ hhLang(
          'Dikerjakan dalam jumlah batch kecil dengan konstruksi terstruktur, material pilihan, dan detail presisi untuk tampilan yang tenang dan berkelas.',
          'Crafted in disciplined small batches with structured crowns, tactile fabrics, and refined proportions built for quiet longevity.'
        ) }}
      </p>
      <div class="hh-hero-cta">
        <a href="#catalog" class="hh-btn hh-btn-gold">{{ hhLang('Jelajahi Koleksi', 'Explore Collection') }}</a>
        <button type="button" id="hhOpenSizeGuideHero" class="hh-btn hh-btn-ghost-light">
          {{ hhLang('Panduan Ukuran & Fit', 'Size & Fit Guide') }}
        </button>
      </div>
    </div>
  </section>

  {{-- 2. Strip Kategori Visual Interaktif --}}
  <div class="hh-cat-strip-wrap">
    <div class="hh-container">
      <div class="hh-cat-strip" role="group" aria-label="{{ hhLang('Filter Kategori Headwear', 'Headwear Category Filter') }}">
        @foreach($categories as $cat)
          @php
            $isAll = strcasecmp($cat, 'All') === 0;
            $catLabel = $isAll ? hhLang('Semua', 'All') : $cat;
            $isActive = strcasecmp($selectedCategory, $cat) === 0;
          @endphp
          <button type="button"
                  class="hh-cat-card-btn {{ $isActive ? 'is-active' : '' }}"
                  data-hh-cat="{{ $isAll ? 'all' : strtolower(trim($cat)) }}"
                  data-hh-cat-label="{{ $catLabel }}">
            <svg width="52" height="38" viewBox="0 0 72 52" fill="none" aria-hidden="true">
              <path d="M18 30 C19 14, 29 9, 40 9 C51 9, 58 15, 59 30 Z" fill="#181817" />
              <path d="M18 30 L62 32 L54 37 L18 33 Z" fill="#181817" />
              <circle cx="52" cy="25" r="2.3" fill="#c5a065" />
            </svg>
            <span class="hh-cat-name">{{ $catLabel }}</span>
          </button>
        @endforeach
      </div>

      <div class="hh-strip-toolbar">
        <div class="hh-strip-actions-left">
          <button type="button" id="hhShopAllBtn" class="hh-shop-all-trigger">
            <span>{{ hhLang('SHOP ALL · SEMUA KOLEKSI', 'SHOP ALL') }}</span>
            <span aria-hidden="true">→</span>
          </button>

          <button type="button" id="hhWishlistFilterBtn" class="hh-wishlist-pill-btn">
            <span>♥</span>
            <span>{{ hhLang('Favorit Saya', 'Saved Wishlist') }} (<span id="hhWishlistCount">0</span>)</span>
          </button>
        </div>

        <span id="hhLiveFilterStatus" class="hh-live-counter">
          {{ hhLang('Menampilkan', 'Showing') }} {{ $catalog->count() }} {{ hhLang('artikel batch kecil', 'small-batch pieces') }}
        </span>
      </div>
    </div>
  </div>

  {{-- 3. Katalog Produk Interaktif --}}
  <section id="catalog" class="hh-section">
    <div class="hh-container">
      <div class="hh-section-header">
        <div>
          <span class="hh-eyebrow">{{ hhLang('Headwear Terkurasi', 'Curated Headwear') }}</span>
          <h2 class="hh-heading-serif hh-section-title">{{ hhLang('Pilihan Batch Kecil Saat Ini', 'Current Small-Batch Selection') }}</h2>
        </div>
        <div style="display: flex; align-items: center; gap: 0.75rem;">
          <button type="button" id="hhOpenSizeGuideCatalog" class="hh-btn hh-btn-outline" style="padding: 0.42rem 0.8rem;">
            {{ hhLang('Kalkulator Ukuran', 'Size Calculator') }}
          </button>
          <span class="hh-eyebrow">{{ $currency }} (1 USD = Rp 16.200)</span>
        </div>
      </div>

      <div class="hh-catalog-controls">
        <div class="hh-controls-left">
          <div class="hh-currency-switch" role="group" aria-label="{{ hhLang('Pilihan Mata Uang', 'Currency Selector') }}">
            <a href="{{ request()->fullUrlWithQuery(['currency' => 'IDR']) }}#catalog"
               class="{{ $currency === 'IDR' ? 'is-active' : '' }}">IDR</a>
            <span>/</span>
            <a href="{{ request()->fullUrlWithQuery(['currency' => 'USD']) }}#catalog"
               class="{{ $currency === 'USD' ? 'is-active' : '' }}">USD</a>
          </div>

          <select id="hhSortSelect" class="hh-sort-select" aria-label="{{ hhLang('Urutkan Katalog', 'Sort Catalog') }}">
            <option value="featured">{{ hhLang('Urutkan: Kurasi Studio', 'Sort: Studio Curated') }}</option>
            <option value="price-asc">{{ hhLang('Harga: Terendah ke Tertinggi', 'Price: Low to High') }}</option>
            <option value="price-desc">{{ hhLang('Harga: Tertinggi ke Terendah', 'Price: High to Low') }}</option>
            <option value="stock-low">{{ hhLang('Stok Paling Terbatas', 'Most Limited Stock') }}</option>
          </select>

          <label class="hh-stock-toggle">
            <input type="checkbox" id="hhInStockOnly" />
            <span>{{ hhLang('Stok Tersedia Saja', 'In Stock Only') }}</span>
          </label>
        </div>

        <div class="hh-search-stack">
          <form method="get" action="{{ url('/') }}#catalog" class="hh-search-form">
            <input type="hidden" name="category" value="{{ $selectedCategory }}" />
            <input type="text"
                   id="hhLiveSearchInput"
                   name="q"
                   class="hh-input"
                   style="width: 230px;"
                   placeholder="{{ hhLang('Cari produk atau edisi...', 'Search piece or edition...') }}"
                   value="{{ $searchQuery }}" />
            <button type="submit" class="hh-btn hh-btn-outline" style="padding: 0.55rem 0.95rem;">
              {{ hhLang('Cari', 'Search') }}
            </button>
          </form>
        </div>
      </div>

      @if($catalog->isEmpty())
        <div class="hh-card">
          <div>
            <h3 class="hh-card-title">{{ hhLang('Produk headwear tidak ditemukan', 'No matching headwear found') }}</h3>
            <p class="hh-card-desc">
              {{ hhLang('Coba kata kunci lain atau reset filter kategori untuk melihat semua produk.', 'Try another keyword or reset the category filter to view all pieces.') }}
            </p>
          </div>
          <div>
            <a href="{{ url('/') }}#catalog" class="hh-btn hh-btn-outline" style="padding: 0.5rem 0.9rem;">
              {{ hhLang('Reset Filter', 'Reset Filter') }}
            </a>
          </div>
        </div>
      @else
        <div id="hhCatalogGrid" class="hh-grid-3">
          @foreach($catalog as $idx => $hat)
            @php
              $imgFile = 'images/' . $hat->slug . '.jpg';
              $hasImg = file_exists(public_path($imgFile));
              $imgSrc = $hasImg ? asset($imgFile) : '';
            @endphp
            <article class="hh-card hh-product-item"
                     data-product-id="{{ $hat->id }}"
                     data-product-order="{{ $idx }}"
                     data-product-price="{{ (int) $hat->price_idr }}"
                     data-product-stock="{{ (int) $hat->stock }}"
                     data-product-cat="{{ strtolower(trim((string) $hat->category_label)) }}"
                     data-product-search="{{ strtolower(trim($hat->name . ' ' . $hat->category_label . ' ' . $hat->edition . ' ' . $hat->description)) }}">
              <div>
                <div class="hh-card-media-wrap">
                  <div class="hh-card-badges">
                    @if((int) $hat->stock < 1)
                      <span class="hh-badge-tag is-soldout">{{ hhLang('Habis', 'Sold Out') }}</span>
                    @elseif((int) $hat->stock <= 5)
                      <span class="hh-badge-tag is-low">{{ hhLang('Sisa', 'Only') }} {{ $hat->stock }}</span>
                    @else
                      <span class="hh-badge-tag">{{ $hat->edition }}</span>
                    @endif

                    <button type="button"
                            class="hh-wish-btn"
                            data-wish-toggle="{{ $hat->id }}"
                            title="{{ hhLang('Simpan ke Favorit', 'Save to Wishlist') }}"
                            aria-label="{{ hhLang('Simpan ke Favorit', 'Save to Wishlist') }}">
                      ♥
                    </button>
                  </div>

                  @if($hasImg)
                    <img src="{{ $imgSrc }}" alt="{{ $hat->name }}" class="hh-card-img" loading="lazy" />
                  @else
                    <div class="hh-card-box">
                      <svg width="76" height="54" viewBox="0 0 130 90" fill="none" aria-hidden="true">
                        <ellipse cx="65" cy="74" rx="44" ry="6" fill="rgba(24,24,23,0.12)" />
                        <path d="M28 54 C30 22, 46 13, 65 13 C84 13, 100 22, 102 54 Z" fill="#181817" />
                        <path d="M28 46 Q65 52 102 46 L102 54 Q65 60 28 54 Z" fill="#c5a065" />
                        <path d="M12 58 C38 46, 92 46, 118 58 C98 70, 32 70, 12 58 Z" fill="#181817" />
                      </svg>
                      <span>{{ $hat->name }}</span>
                    </div>
                  @endif
                </div>

                <span class="hh-eyebrow">{{ $hat->category_label }} · {{ hhLang('Stok', 'Stock') }}: {{ $hat->stock }}</span>
                <h3 class="hh-card-title">{{ $hat->name }}</h3>
                <p class="hh-card-desc">{{ $hat->description }}</p>
              </div>

              <div class="hh-card-footer">
                <span>{{ $formatHarga((int) $hat->price_idr) }}</span>
                <div class="hh-card-actions">
                  <button type="button"
                          class="hh-btn hh-btn-outline"
                          style="padding: 0.5rem 0.75rem;"
                          data-quick-view
                          data-id="{{ $hat->id }}"
                          data-name="{{ $hat->name }}"
                          data-category="{{ $hat->category_label }}"
                          data-edition="{{ $hat->edition }}"
                          data-stock="{{ $hat->stock }}"
                          data-price="{{ $formatHarga((int) $hat->price_idr) }}"
                          data-image="{{ $imgSrc }}"
                          data-description="{{ $hat->description }}">
                    {{ hhLang('Lihat Cepat', 'Quick View') }}
                  </button>
                  <form method="post" action="{{ route('bag.add') }}">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $hat->id }}" />
                    <button type="submit" class="hh-btn hh-btn-primary" style="padding: 0.5rem 0.85rem;" {{ $hat->stock < 1 ? 'disabled' : '' }}>
                      {{ $hat->stock < 1 ? hhLang('Habis', 'Sold Out') : hhLang('Tambah', 'Add') }}
                    </button>
                  </form>
                </div>
              </div>
            </article>
          @endforeach
        </div>
      @endif
    </div>
  </section>

  {{-- 4. Sejarah Studio & Campaign --}}
  <section id="history" class="hh-banner-origin">
    <div class="hh-container hh-overlay-inner">
      <p class="hh-story-line">
        {{ hhLang('Pada awal', 'In the early') }} <span class="hh-story-year">2017</span>, <span class="hh-story-brand">HUMERHAT®</span> {{ hhLang('lahir', 'was born') }}
      </p>
      <p class="hh-story-line">
        {{ hhLang('di sebuah ruang studio kecil untuk mahasiswa di Indonesia.', 'in a small studio room for students in Indonesia.') }}
      </p>
      <p class="hh-story-line" style="margin-top: 0.75rem;">
        {{ hhLang('Tahun itu juga menjadi awal kami memperkenalkan diri lewat rilisan perdana kami;', 'It was also the year when we introduced ourselves through our first drop;') }}
      </p>
      <p class="hh-story-line" style="margin-top: 0.75rem;">
        {{ hhLang('koleksi headwear terbatas berinspirasikan arsip yang hanya tersedia dalam jumlah terbatas dan dikerjakan penuh ketelitian.', 'a limited archival-inspired headwear collection available only in limited quantities crafted with care.') }}
      </p>
    </div>
  </section>

  <section class="hh-banner-collab">
    <div class="hh-container hh-overlay-inner">
      <h2 class="hh-collab-title">SIBOLGA x BANDUNG</h2>
      <p class="hh-collab-sub">{{ hhLang('KETIKA BENTUK MENJADI TAK LEKANG WAKTU', 'WHEN FORM IS GOING TO BE TIMELESS') }}</p>
    </div>
  </section>

  {{-- 5. Blok Timeline Arsip 2017 - 2026 --}}
  <section class="hh-archive-block">
    <div class="hh-container">
      <div class="hh-archive-top">
        <div class="hh-archive-emblem">
          HUMERHAT<br />
          <span style="font-size: 0.82rem; letter-spacing: 0.22em;">STUDIO ARCHIVE</span>
        </div>
        <div>
          <h2 class="hh-archive-heading">HUMERHAT<br />STUDIO</h2>
          <p class="hh-archive-sub">{{ hhLang('DARI 2017 - 2026', 'FROM 2017 - 2026') }}</p>
        </div>
      </div>

      <div class="hh-timeline-grid">
        <div class="hh-timeline-card">
          <div>
            <div class="hh-timeline-year">2017 <span>{{ hhLang('MULAI', 'START') }}</span></div>
            @if(file_exists(public_path('images/archive-2017.jpg')))
              <img src="{{ asset('images/archive-2017.jpg') }}" alt="2017 Start" class="hh-timeline-photo" loading="lazy" />
            @else
              <div class="hh-timeline-box">{{ hhLang('Rilisan Terbatas Perdana · 2017', 'First Small-Batch Drop · 2017') }}</div>
            @endif
          </div>
          <p class="hh-timeline-copy">
            {{ hhLang(
              'Studi headwear terstruktur yang dirilis dalam jumlah terbatas untuk tiap artikel. Debut di pameran awal studio kami dengan proporsi jahitan presisi dan disiplin batch kecil.',
              'A structured headwear study released in limited pieces for each article. Debuted in our early studio showcase with careful seam proportions and small-batch discipline.'
            ) }}
          </p>
        </div>

        <div class="hh-timeline-card">
          <div>
            <div class="hh-timeline-year">2018</div>
            @if(file_exists(public_path('images/archive-2018.jpg')))
              <img src="{{ asset('images/archive-2018.jpg') }}" alt="2018 Archive" class="hh-timeline-photo" loading="lazy" />
            @else
              <div class="hh-timeline-box">{{ hhLang('Studi Lapangan & Bucket · 2018', 'Field & Bucket Study · 2018') }}</div>
            @endif
          </div>
          <p class="hh-timeline-copy">
            {{ hhLang(
              'Berkembang ke lini topi harian dan bucket berbahan brushed yang dirancang untuk pemakaian sehari-hari, tetap fokus pada ketahanan, garis bersih, dan kuantitas terukur.',
              'Expanded into everyday caps and brushed buckets crafted for daily wear, keeping every release focused on durability, clean lines, and measured quantities.'
            ) }}
          </p>
        </div>
      </div>

      <div class="hh-series-banner">
        <span style="font-size: 0.8rem; letter-spacing: 0.14em; text-transform: uppercase; color: #c5a065;">{{ hhLang('Edisi Arsip', 'Archive Edition') }}</span>
        <span style="font-family: var(--font-sans); font-size: clamp(1.5rem, 3vw, 2.3rem); font-weight: 800; letter-spacing: 0.04em; text-transform: uppercase;">LEGENDARY SERIES</span>
      </div>
    </div>
  </section>

  {{-- 6. Shopping Bag & Checkout --}}
  <section id="bag" class="hh-section">
    <div class="hh-container">
      <div class="hh-card">
        <div>
          <span class="hh-eyebrow">{{ hhLang('Tas Belanja', 'Shopping Bag') }}</span>
          <h2 class="hh-heading-serif" style="font-size: 1.7rem; margin-top: 0.3rem;">{{ hhLang('Tas Anda', 'Your Bag') }}</h2>

          @if(empty($cart))
            <p class="hh-card-desc" style="margin-top: 0.35rem;">
              {{ hhLang('Tas belanja Anda masih kosong. Pilih produk batch kecil di atas untuk memulai.', 'Your bag is currently empty. Select any small-batch piece above to begin.') }}
            </p>
          @else
            <table class="hh-bag-table">
              <thead>
                <tr>
                  <th>{{ hhLang('Produk', 'Piece') }}</th>
                  <th>{{ hhLang('Harga', 'Price') }}</th>
                  <th>{{ hhLang('Jumlah', 'Quantity') }}</th>
                  <th>{{ hhLang('Total Baris', 'Line Total') }}</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                @foreach($cart as $item)
                  @php
                    $lineTotalIdr = (int) $item['price_idr'] * (int) $item['qty'];
                  @endphp
                  <tr>
                    <td>
                      <strong>{{ $item['name'] }}</strong><br />
                      <span class="hh-card-desc">{{ $item['edition'] }}</span>
                    </td>
                    <td>{{ $formatHarga((int) $item['price_idr']) }}</td>
                    <td>
                      <div class="hh-qty-controls">
                        <form method="post" action="{{ route('bag.update') }}">
                          @csrf
                          <input type="hidden" name="product_id" value="{{ $item['id'] }}" />
                          <input type="hidden" name="action" value="dec" />
                          <button type="submit" class="hh-qty-btn" title="{{ hhLang('Kurangi', 'Decrease') }}">−</button>
                        </form>
                        <span>{{ $item['qty'] }}</span>
                        <form method="post" action="{{ route('bag.update') }}">
                          @csrf
                          <input type="hidden" name="product_id" value="{{ $item['id'] }}" />
                          <input type="hidden" name="action" value="inc" />
                          <button type="submit" class="hh-qty-btn" title="{{ hhLang('Tambah', 'Increase') }}">+</button>
                        </form>
                      </div>
                    </td>
                    <td><strong>{{ $formatHarga($lineTotalIdr) }}</strong></td>
                    <td>
                      <form method="post" action="{{ route('bag.update') }}">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $item['id'] }}" />
                        <input type="hidden" name="action" value="remove" />
                        <button type="submit" class="hh-card-desc" style="background: none; border: none; padding: 0; cursor: pointer; text-decoration: underline;">
                          {{ hhLang('Hapus', 'Remove') }}
                        </button>
                      </form>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>

            <div class="hh-bag-summary">
              <div>
                <span class="hh-eyebrow">{{ hhLang('Perkiraan Subtotal', 'Estimated Subtotal') }}</span>
                <div class="hh-heading-serif" style="font-size: 1.55rem;">
                  {{ $formatHarga($subtotalIdr) }}
                </div>
                @if($currency === 'USD')
                  <p class="hh-card-desc">
                    {{ hhLang('Setara penyelesaian:', 'Settlement equivalent:') }} <strong>Rp {{ number_format($subtotalIdr, 0, ',', '.') }}</strong> ({{ hhLang('kurs Rp 16.200 / USD', 'at Rp 16.200 / USD') }})
                  </p>
                @endif
              </div>

              <div>
                <form method="post" action="{{ route('bag.clear') }}">
                  @csrf
                  <button type="submit" class="hh-btn hh-btn-outline">{{ hhLang('Kosongkan Tas', 'Clear Bag') }}</button>
                </form>
              </div>
            </div>

            <div class="hh-checkout-box">
              <span class="hh-eyebrow">{{ hhLang('Detail Pesanan & Pembayaran', 'Order & Payment Details') }}</span>
              <h3 class="hh-heading-serif" style="font-size: 1.4rem; margin-top: 0.25rem;">Checkout</h3>

              <form method="post" action="{{ route('checkout.store') }}" class="hh-form-grid">
                @csrf
                <div>
                  <input type="text"
                         name="customer_name"
                         class="hh-input"
                         placeholder="{{ hhLang('Nama Lengkap', 'Full Name') }}"
                         value="{{ old('customer_name') }}"
                         required />
                </div>
                <div>
                  <input type="email"
                         name="customer_email"
                         class="hh-input"
                         placeholder="{{ hhLang('Alamat Email', 'Email Address') }}"
                         value="{{ old('customer_email') }}"
                         required />
                </div>
                <div class="hh-form-full">
                  <textarea name="shipping_address"
                            rows="3"
                            class="hh-textarea"
                            placeholder="{{ hhLang('Alamat Pengiriman (Jalan, Kota, Kode Pos, Negara)', 'Shipping Address (Street, City, Postal Code, Country)') }}"
                            required>{{ old('shipping_address') }}</textarea>
                </div>

                <div class="hh-form-full">
                  <span class="hh-eyebrow" style="display: block; margin-bottom: 0.45rem;">
                    {{ hhLang('Metode Pembayaran', 'Payment Method') }}
                  </span>
                  <div class="hh-pay-methods">
                    <label class="hh-pay-option">
                      <input type="radio" name="payment_method" value="bank_transfer"
                             {{ old('payment_method', 'bank_transfer') === 'bank_transfer' ? 'checked' : '' }} required />
                      <div>
                        <strong>{{ hhLang('Transfer Bank / Kartu Debit', 'Bank Transfer / Debit Card') }}</strong>
                        <div class="hh-card-desc">{{ hhLang('BCA, Mandiri, BNI atau Debit Online', 'BCA, Mandiri, BNI or Online Debit') }}</div>
                      </div>
                    </label>
                    <label class="hh-pay-option">
                      <input type="radio" name="payment_method" value="qris"
                             {{ old('payment_method') === 'qris' ? 'checked' : '' }} required />
                      <div>
                        <strong>{{ hhLang('QR Code (QRIS)', 'QR Code (QRIS)') }}</strong>
                        <div class="hh-card-desc">{{ hhLang('Scan instan via E-Wallet / Mobile Banking', 'Instant scan via E-Wallet / Mobile Banking') }}</div>
                      </div>
                    </label>
                  </div>
                </div>

                <div id="hhHomeBankPanel" class="hh-form-full hh-pay-panel">
                  <div class="hh-form-grid" style="margin-top: 0;">
                    <div>
                      <label class="hh-eyebrow">{{ hhLang('Bank / Jaringan Debit', 'Bank / Debit Network') }}</label>
                      <select name="payment_channel" class="hh-select" style="margin-top: 0.3rem;">
                        <option value="BCA" {{ old('payment_channel') === 'BCA' ? 'selected' : '' }}>BCA — 128 049 2210 (HUMERHAT STUDIO)</option>
                        <option value="Mandiri" {{ old('payment_channel') === 'Mandiri' ? 'selected' : '' }}>Mandiri — 137 002 8891 402 (HUMERHAT STUDIO)</option>
                        <option value="BNI" {{ old('payment_channel') === 'BNI' ? 'selected' : '' }}>BNI — 084 991 3304 (HUMERHAT STUDIO)</option>
                        <option value="Debit Online" {{ old('payment_channel') === 'Debit Online' ? 'selected' : '' }}>Visa / Mastercard Debit Online</option>
                      </select>
                    </div>
                    <div>
                      <label class="hh-eyebrow">{{ hhLang('Referensi Transfer / 4 Digit Terakhir', 'Transfer Ref / Last 4 Digits') }}</label>
                      <input type="text"
                             name="payment_reference"
                             class="hh-input"
                             style="margin-top: 0.3rem;"
                             placeholder="{{ hhLang('Opsional (mis. 4821 atau nama pengirim)', 'Optional (e.g. 4821 or sender name)') }}"
                             value="{{ old('payment_reference') }}" />
                    </div>
                  </div>
                </div>

                <div id="hhHomeQrisPanel" class="hh-form-full hh-pay-panel" style="display: none;">
                  <div class="hh-qris-box">
                    <div class="hh-qris-badge">
                      QRIS
                      <small>HUMERHAT</small>
                    </div>
                    <div>
                      <strong>{{ hhLang('Pembayaran QRIS Studio', 'Studio QRIS Payment') }}</strong>
                      <p class="hh-card-desc" style="margin-top: 0.25rem;">
                        {{ hhLang(
                          'Kode QRIS dinamis akan dibuat otomatis setelah pesanan dikirim. Mendukung GoPay, OVO, DANA, ShopeePay, dan semua m-Banking.',
                          'A dynamic QRIS code will be generated upon order submission. Supports GoPay, OVO, DANA, ShopeePay, and all mobile banking apps.'
                        ) }}
                      </p>
                    </div>
                  </div>
                </div>

                <div class="hh-form-full">
                  <button type="submit" class="hh-btn hh-btn-primary">
                    {{ hhLang('Buat Pesanan Sekarang', 'Place Order Now') }}
                  </button>
                </div>
              </form>
            </div>
          @endif
        </div>
      </div>
    </div>
  </section>

  {{-- 7. Cek Status Pesanan & Visual Tracker --}}
  <section id="orders" class="hh-section" style="border-bottom: none;">
    <div class="hh-container">
      <div class="hh-card">
        <div class="hh-section-header" style="margin-bottom: 0.75rem;">
          <div>
            <span class="hh-eyebrow">{{ hhLang('Pelacakan Studio', 'Studio Tracking') }}</span>
            <h2 class="hh-heading-serif" style="font-size: 1.65rem; margin-top: 0.25rem;">
              {{ hhLang('Cek Status Pesanan', 'Check Order Status') }}
            </h2>
          </div>
          <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; align-items: center;">
            @if(isset($orders) && $orders->isNotEmpty())
              <input type="text"
                     id="hhOrderFilterInput"
                     class="hh-input"
                     style="width: 210px;"
                     placeholder="{{ hhLang('Cari kode atau nama...', 'Filter order code or name...') }}" />
            @endif
            <a href="{{ url('/dashboard') }}" class="hh-btn hh-btn-outline" style="padding: 0.5rem 0.9rem;">
              {{ hhLang('Panel Admin', 'Admin Panel') }}
            </a>
          </div>
        </div>

        @if(isset($orders) && $orders->isNotEmpty())
          @php
            $latestOrder = $orders->first();
            $latestStatus = $latestOrder->status ?? 'pending_payment';
            $stepLevel = match($latestStatus) {
              'payment_review' => 2,
              'paid', 'processing' => 3,
              'shipped', 'completed' => 4,
              default => 1,
            };
          @endphp

          <div class="hh-tracker-steps" aria-label="{{ hhLang('Tahapan Pesanan Terakhir', 'Latest Order Fulfillment Progress') }}">
            <div class="hh-tracker-step {{ $stepLevel >= 1 ? 'is-done' : '' }}">
              <span class="hh-tracker-dot">1</span>
              <span>{{ hhLang('Pesanan Dibuat', 'Order Placed') }}</span>
            </div>
            <div class="hh-tracker-step {{ $stepLevel >= 2 ? 'is-done' : '' }}">
              <span class="hh-tracker-dot">2</span>
              <span>{{ hhLang('Verifikasi Bayar', 'Payment Verified') }}</span>
            </div>
            <div class="hh-tracker-step {{ $stepLevel >= 3 ? 'is-done' : '' }}">
              <span class="hh-tracker-dot">3</span>
              <span>{{ hhLang('Kurasi Studio', 'Studio Curation') }}</span>
            </div>
            <div class="hh-tracker-step {{ $stepLevel >= 4 ? 'is-done' : '' }}">
              <span class="hh-tracker-dot">4</span>
              <span>{{ hhLang('Dikirim / Selesai', 'Shipped / Done') }}</span>
            </div>
          </div>

          <table class="hh-bag-table">
            <thead>
              <tr>
                <th>{{ hhLang('Kode Pesanan', 'Order Code') }}</th>
                <th>{{ hhLang('Pemesan', 'Customer') }}</th>
                <th>{{ hhLang('Total', 'Total') }}</th>
                <th>{{ hhLang('Status', 'Status') }}</th>
              </tr>
            </thead>
            <tbody id="hhOrdersTableBody">
              @foreach($orders as $ord)
                <tr data-order-row="{{ strtolower(($ord->order_code ?? ('#' . $ord->id)) . ' ' . $ord->customer_name) }}">
                  <td><strong>{{ $ord->order_code ?? ('#' . $ord->id) }}</strong></td>
                  <td>{{ $ord->customer_name }}</td>
                  <td>{{ $formatHarga((int) ($ord->total_idr ?? 0)) }}</td>
                  <td>
                    <span class="hh-status-pill">
                      {{ $statusLabelsHome[$ord->status ?? 'pending_payment'] ?? ($ord->status ?? 'Pending') }}
                    </span>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        @else
          <p class="hh-card-desc">
            {{ hhLang(
              'Belum ada pesanan terbaru di sesi ini. Setelah melakukan checkout di atas, ringkasan status pesanan Anda akan tercatat di studio.',
              'No recent orders in this session yet. Once you place an order above, your studio status summary will appear here.'
            ) }}
          </p>
        @endif
      </div>
    </div>
  </section>

  {{-- Quick View Modal --}}
  <div id="hhQuickViewModal" class="hh-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="hhModalTitle">
    <div class="hh-modal-card">
      <div class="hh-modal-top">
        <span id="hhModalEyebrow" class="hh-eyebrow">HUMERHAT</span>
        <button type="button" id="hhModalCloseBtn" class="hh-qty-btn" aria-label="{{ hhLang('Tutup', 'Close') }}">×</button>
      </div>

      <div id="hhModalImgWrap" class="hh-card-media-wrap" style="display: none;">
        <img id="hhModalImg" src="" alt="" class="hh-card-img" style="max-height: 240px;" />
      </div>

      <h3 id="hhModalTitle" class="hh-heading-serif" style="font-size: 1.65rem;"></h3>
      <p id="hhModalDesc" class="hh-card-desc" style="margin-top: 0.65rem; line-height: 1.6;"></p>

      <div style="margin-top: 1rem;">
        <span class="hh-eyebrow">{{ hhLang('Pilih Fit / Ukuran Kepala', 'Select Crown Fit / Size') }}</span>
        <div class="hh-size-pills" id="hhModalSizePills">
          <button type="button" class="hh-size-pill is-selected" data-size-val="S/M (55–57 cm)">S/M (55–57 cm)</button>
          <button type="button" class="hh-size-pill" data-size-val="L/XL (58–60 cm)">L/XL (58–60 cm)</button>
          <button type="button" class="hh-size-pill" data-size-val="Adjustable (54–61 cm)">Adjustable (54–61 cm)</button>
        </div>
      </div>

      <div class="hh-card-footer" style="margin-top: 1.25rem;">
        <strong id="hhModalPrice" style="font-size: 1.05rem;"></strong>
        <form method="post" action="{{ route('bag.add') }}">
          @csrf
          <input type="hidden" id="hhModalProductId" name="product_id" value="" />
          <input type="hidden" id="hhModalSelectedSize" name="selected_size" value="S/M (55–57 cm)" />
          <button type="submit" id="hhModalAddBtn" class="hh-btn hh-btn-primary">
            {{ hhLang('Tambah ke Tas', 'Add to Bag') }}
          </button>
        </form>
      </div>
    </div>
  </div>

  {{-- Size & Fit Calculator Modal --}}
  <div id="hhSizeGuideModal" class="hh-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="hhSizeGuideTitle">
    <div class="hh-modal-card">
      <div class="hh-modal-top">
        <span class="hh-eyebrow">{{ hhLang('Standar Atelier HUMERHAT', 'HUMERHAT Atelier Standards') }}</span>
        <button type="button" id="hhSizeGuideCloseBtn" class="hh-qty-btn" aria-label="{{ hhLang('Tutup', 'Close') }}">×</button>
      </div>

      <h3 id="hhSizeGuideTitle" class="hh-heading-serif" style="font-size: 1.65rem;">
        {{ hhLang('Panduan Ukuran & Kalkulator Fit', 'Headwear Sizing & Fit Calculator') }}
      </h3>
      <p class="hh-card-desc" style="margin-top: 0.45rem;">
        {{ hhLang(
          'Lingkarkan pita ukur tepat 1 cm di atas alis dan telinga, lalu masukkan hasilnya di bawah ini untuk rekomendasi ukuran.',
          'Wrap a soft tape measure 1 cm above your eyebrows and ears, then enter your measurement below for an instant fit recommendation.'
        ) }}
      </p>

      <div style="display: flex; gap: 0.6rem; align-items: center; margin-top: 1rem;">
        <input type="number"
               id="hhHeadCmInput"
               min="50"
               max="65"
               step="0.5"
               class="hh-input"
               style="max-width: 180px;"
               placeholder="{{ hhLang('Contoh: 57.5', 'e.g. 57.5') }}" />
        <button type="button" id="hhCalcSizeBtn" class="hh-btn hh-btn-primary">
          {{ hhLang('Cek Ukuran', 'Find My Size') }}
        </button>
      </div>

      <div id="hhSizeCalcResult"
           style="margin-top: 0.75rem; padding: 0.75rem 0.9rem; background-color: var(--bg-surface-alt); border-radius: var(--radius-sm); font-size: 0.84rem; font-weight: 600; display: none;">
      </div>

      <table class="hh-size-table">
        <thead>
          <tr>
            <th>{{ hhLang('Ukuran', 'Size') }}</th>
            <th>{{ hhLang('Lingkar Kepala', 'Circumference') }}</th>
            <th>{{ hhLang('Karakter Fit', 'Fit Profile') }}</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><strong>S / M</strong></td>
            <td>55.0 – 57.5 cm</td>
            <td>{{ hhLang('Presisi klasik untuk siluet terstruktur', 'Tailored snug fit for structured crowns') }}</td>
          </tr>
          <tr>
            <td><strong>L / XL</strong></td>
            <td>58.0 – 60.5 cm</td>
            <td>{{ hhLang('Ruang lega nyaman untuk pemakaian harian', 'Relaxed crown volume for all-day wear') }}</td>
          </tr>
          <tr>
            <td><strong>Adjustable</strong></td>
            <td>54.0 – 61.0 cm</td>
            <td>{{ hhLang('Strap kulit / gesper kuningan fleksibel', 'Leather strap / brass buckle micro-adjustment') }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  {{-- Slide-Over Bag Drawer --}}
  <div id="hhBagDrawerBackdrop" class="hh-drawer-backdrop"></div>
  <aside id="hhBagDrawer" class="hh-drawer-panel" aria-label="{{ hhLang('Laci Tas Belanja', 'Shopping Bag Drawer') }}">
    <div class="hh-drawer-head">
      <div>
        <span class="hh-eyebrow">{{ hhLang('Ringkasan Cepat', 'Quick Summary') }}</span>
        <h3 class="hh-heading-serif" style="font-size: 1.45rem;">{{ hhLang('Tas Belanja', 'Shopping Bag') }} ({{ $totalQty }})</h3>
      </div>
      <button type="button" id="hhCloseDrawerBtn" class="hh-qty-btn" aria-label="{{ hhLang('Tutup', 'Close') }}">×</button>
    </div>

    <div class="hh-shipping-meter">
      @if($shipRemainingIdr === 0)
        <strong style="color: #6e4f22;">{{ hhLang('Selamat! Pesanan Anda mendapat Gratis Pengiriman Ekspres Studio.', 'Unlocked! Your order qualifies for Free Studio Express Shipping.') }}</strong>
      @else
        <span>
          {{ hhLang('Tambah', 'Add') }} <strong>{{ $formatHarga($shipRemainingIdr) }}</strong> {{ hhLang('lagi untuk Gratis Ongkir Ekspres.', 'more for Free Express Shipping.') }}
        </span>
      @endif
      <div class="hh-shipping-bar">
        <div class="hh-shipping-fill" style="width: {{ $shipPercent }}%;"></div>
      </div>
    </div>

    <div class="hh-drawer-body">
      @if(empty($cart))
        <p class="hh-card-desc">
          {{ hhLang('Tas belanja Anda belum terisi. Jelajahi koleksi headwear batch kecil di katalog untuk menambahkan produk.', 'Your shopping bag is empty. Browse our small-batch headwear catalog to add a piece.') }}
        </p>
      @else
        @foreach($cart as $item)
          <div class="hh-drawer-item">
            <div>
              <strong style="font-size: 0.9rem;">{{ $item['name'] }}</strong>
              <div class="hh-card-desc">{{ $item['edition'] }}</div>
              <div style="margin-top: 0.35rem; font-size: 0.82rem; font-weight: 700;">
                {{ $formatHarga((int) $item['price_idr'] * (int) $item['qty']) }}
              </div>
            </div>
            <div class="hh-qty-controls">
              <form method="post" action="{{ route('bag.update') }}">
                @csrf
                <input type="hidden" name="product_id" value="{{ $item['id'] }}" />
                <input type="hidden" name="action" value="dec" />
                <button type="submit" class="hh-qty-btn">−</button>
              </form>
              <span style="font-size: 0.84rem; font-weight: 700;">{{ $item['qty'] }}</span>
              <form method="post" action="{{ route('bag.update') }}">
                @csrf
                <input type="hidden" name="product_id" value="{{ $item['id'] }}" />
                <input type="hidden" name="action" value="inc" />
                <button type="submit" class="hh-qty-btn">+</button>
              </form>
            </div>
          </div>
        @endforeach
      @endif
    </div>

    <div class="hh-drawer-foot">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.85rem;">
        <span class="hh-eyebrow">{{ hhLang('Subtotal', 'Subtotal') }}</span>
        <strong style="font-size: 1.05rem;">{{ $formatHarga($subtotalIdr) }}</strong>
      </div>
      <button type="button" id="hhProceedCheckoutBtn" class="hh-btn hh-btn-primary" style="width: 100%;">
        {{ hhLang('Lanjut ke Checkout', 'Proceed to Checkout') }} →
      </button>
    </div>
  </aside>

  {{-- Floating Quick Bag Trigger --}}
  <button type="button" id="hhFloatingBagBtn" class="hh-floating-bag" aria-label="{{ hhLang('Buka Tas Belanja', 'Open Shopping Bag') }}">
    <span>{{ hhLang('Tas', 'Bag') }}</span>
    <span style="background-color: #c5a065; color: #11171a; padding: 0.12rem 0.48rem; border-radius: 999px;">{{ $totalQty }}</span>
  </button>
@endsection

@push('scripts')
<script>
  (function () {
    /* 1. Kategori, Sorting, Stok & Wishlist Filter */
    const catButtons = Array.from(document.querySelectorAll('[data-hh-cat]'));
    const catalogGrid = document.getElementById('hhCatalogGrid');
    const productItems = Array.from(document.querySelectorAll('[data-product-cat]'));
    const shopAllBtn = document.getElementById('hhShopAllBtn');
    const wishlistFilterBtn = document.getElementById('hhWishlistFilterBtn');
    const wishlistCountEl = document.getElementById('hhWishlistCount');
    const sortSelect = document.getElementById('hhSortSelect');
    const inStockOnlyCheckbox = document.getElementById('hhInStockOnly');
    const liveStatus = document.getElementById('hhLiveFilterStatus');
    const liveSearchInput = document.getElementById('hhLiveSearchInput');

    let activeCategory = 'all';
    let wishlistOnly = false;
    let savedWishlist = [];

    try {
      savedWishlist = JSON.parse(localStorage.getItem('hh_wishlist') || '[]');
      if (!Array.isArray(savedWishlist)) savedWishlist = [];
    } catch (e) {
      savedWishlist = [];
    }

    function syncWishlistUI() {
      if (wishlistCountEl) {
        wishlistCountEl.textContent = String(savedWishlist.length);
      }
      if (wishlistFilterBtn) {
        wishlistFilterBtn.classList.toggle('is-active', wishlistOnly);
      }
      document.querySelectorAll('[data-wish-toggle]').forEach(function (btn) {
        const pid = String(btn.getAttribute('data-wish-toggle'));
        btn.classList.toggle('is-saved', savedWishlist.indexOf(pid) !== -1);
      });
    }

    document.querySelectorAll('[data-wish-toggle]').forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        e.stopPropagation();
        const pid = String(btn.getAttribute('data-wish-toggle'));
        const idx = savedWishlist.indexOf(pid);
        if (idx === -1) {
          savedWishlist.push(pid);
        } else {
          savedWishlist.splice(idx, 1);
        }
        try {
          localStorage.setItem('hh_wishlist', JSON.stringify(savedWishlist));
        } catch (err) {}
        syncWishlistUI();
        updateCatalogVisibility(false);
      });
    });

    function sortCatalogCards() {
      if (!catalogGrid || !sortSelect) return;
      const mode = sortSelect.value;
      const sorted = productItems.slice().sort(function (a, b) {
        const orderA = parseInt(a.getAttribute('data-product-order') || '0', 10);
        const orderB = parseInt(b.getAttribute('data-product-order') || '0', 10);
        const priceA = parseInt(a.getAttribute('data-product-price') || '0', 10);
        const priceB = parseInt(b.getAttribute('data-product-price') || '0', 10);
        const stockA = parseInt(a.getAttribute('data-product-stock') || '0', 10);
        const stockB = parseInt(b.getAttribute('data-product-stock') || '0', 10);

        if (mode === 'price-asc') return priceA - priceB;
        if (mode === 'price-desc') return priceB - priceA;
        if (mode === 'stock-low') return stockA - stockB;
        return orderA - orderB;
      });
      sorted.forEach(function (card) {
        catalogGrid.appendChild(card);
      });
    }

    function updateCatalogVisibility(shouldScroll) {
      const keyword = liveSearchInput ? liveSearchInput.value.trim().toLowerCase() : '';
      const requireStock = inStockOnlyCheckbox ? inStockOnlyCheckbox.checked : false;
      let visibleCount = 0;

      catButtons.forEach(function (btn) {
        btn.classList.toggle('is-active', !wishlistOnly && btn.getAttribute('data-hh-cat') === activeCategory);
      });

      productItems.forEach(function (card) {
        const pid = String(card.getAttribute('data-product-id') || '');
        const itemCat = card.getAttribute('data-product-cat') || '';
        const itemText = card.getAttribute('data-product-search') || '';
        const itemStock = parseInt(card.getAttribute('data-product-stock') || '0', 10);

        const matchCat = activeCategory === 'all' || itemCat === activeCategory;
        const matchQuery = !keyword || itemText.indexOf(keyword) !== -1;
        const matchStock = !requireStock || itemStock > 0;
        const matchWish = !wishlistOnly || savedWishlist.indexOf(pid) !== -1;

        const show = matchCat && matchQuery && matchStock && matchWish;
        card.style.display = show ? '' : 'none';
        if (show) visibleCount++;
      });

      if (liveStatus) {
        liveStatus.textContent = '{{ hhLang("Menampilkan", "Showing") }} ' + visibleCount + ' {{ hhLang("artikel batch kecil", "small-batch pieces") }}';
      }

      if (shouldScroll) {
        const catalogSection = document.getElementById('catalog');
        if (catalogSection) {
          catalogSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      }
    }

    catButtons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        wishlistOnly = false;
        activeCategory = btn.getAttribute('data-hh-cat') || 'all';
        syncWishlistUI();
        updateCatalogVisibility(true);
      });
    });

    if (shopAllBtn) {
      shopAllBtn.addEventListener('click', function () {
        wishlistOnly = false;
        activeCategory = 'all';
        if (liveSearchInput) liveSearchInput.value = '';
        if (inStockOnlyCheckbox) inStockOnlyCheckbox.checked = false;
        if (sortSelect) {
          sortSelect.value = 'featured';
          sortCatalogCards();
        }
        syncWishlistUI();
        updateCatalogVisibility(true);
      });
    }

    if (wishlistFilterBtn) {
      wishlistFilterBtn.addEventListener('click', function () {
        wishlistOnly = !wishlistOnly;
        syncWishlistUI();
        updateCatalogVisibility(true);
      });
    }

    if (sortSelect) {
      sortSelect.addEventListener('change', sortCatalogCards);
    }

    if (inStockOnlyCheckbox) {
      inStockOnlyCheckbox.addEventListener('change', function () {
        updateCatalogVisibility(false);
      });
    }

    if (liveSearchInput) {
      liveSearchInput.addEventListener('input', function () {
        updateCatalogVisibility(false);
      });
    }

    syncWishlistUI();

    /* 2. Quick View Modal & Size Selector */
    const modal = document.getElementById('hhQuickViewModal');
    const closeBtn = document.getElementById('hhModalCloseBtn');
    const modalEyebrow = document.getElementById('hhModalEyebrow');
    const modalTitle = document.getElementById('hhModalTitle');
    const modalDesc = document.getElementById('hhModalDesc');
    const modalPrice = document.getElementById('hhModalPrice');
    const modalImgWrap = document.getElementById('hhModalImgWrap');
    const modalImg = document.getElementById('hhModalImg');
    const modalProductId = document.getElementById('hhModalProductId');
    const modalSelectedSize = document.getElementById('hhModalSelectedSize');
    const modalAddBtn = document.getElementById('hhModalAddBtn');

    document.querySelectorAll('#hhModalSizePills [data-size-val]').forEach(function (pill) {
      pill.addEventListener('click', function () {
        document.querySelectorAll('#hhModalSizePills [data-size-val]').forEach(function (p) {
          p.classList.remove('is-selected');
        });
        pill.classList.add('is-selected');
        if (modalSelectedSize) {
          modalSelectedSize.value = pill.getAttribute('data-size-val') || 'S/M (55–57 cm)';
        }
      });
    });

    document.querySelectorAll('[data-quick-view]').forEach(function (trigger) {
      trigger.addEventListener('click', function () {
        if (!modal) return;
        const stock = parseInt(trigger.getAttribute('data-stock') || '0', 10);
        const imgSrc = trigger.getAttribute('data-image') || '';
        modalEyebrow.textContent =
          (trigger.getAttribute('data-category') || '') + ' · ' +
          (trigger.getAttribute('data-edition') || '') + ' · {{ hhLang("Stok", "Stock") }}: ' + stock;
        modalTitle.textContent = trigger.getAttribute('data-name') || '';
        modalDesc.textContent = trigger.getAttribute('data-description') || '';
        modalPrice.textContent = trigger.getAttribute('data-price') || '';
        modalProductId.value = trigger.getAttribute('data-id') || '';

        if (modalImgWrap && modalImg) {
          if (imgSrc) {
            modalImg.src = imgSrc;
            modalImg.alt = trigger.getAttribute('data-name') || '';
            modalImgWrap.style.display = '';
          } else {
            modalImgWrap.style.display = 'none';
          }
        }

        if (modalAddBtn) {
          modalAddBtn.disabled = stock < 1;
        }
        modal.classList.add('is-open');
      });
    });

    if (closeBtn && modal) {
      closeBtn.addEventListener('click', function () {
        modal.classList.remove('is-open');
      });
      modal.addEventListener('click', function (e) {
        if (e.target === modal) modal.classList.remove('is-open');
      });
    }

    /* 3. Size Guide & Head Circumference Calculator */
    const sizeModal = document.getElementById('hhSizeGuideModal');
    const sizeCloseBtn = document.getElementById('hhSizeGuideCloseBtn');
    const headCmInput = document.getElementById('hhHeadCmInput');
    const calcSizeBtn = document.getElementById('hhCalcSizeBtn');
    const sizeCalcResult = document.getElementById('hhSizeCalcResult');

    [document.getElementById('hhOpenSizeGuideHero'), document.getElementById('hhOpenSizeGuideCatalog')].forEach(function (btn) {
      if (btn && sizeModal) {
        btn.addEventListener('click', function () {
          sizeModal.classList.add('is-open');
        });
      }
    });

    if (sizeCloseBtn && sizeModal) {
      sizeCloseBtn.addEventListener('click', function () {
        sizeModal.classList.remove('is-open');
      });
      sizeModal.addEventListener('click', function (e) {
        if (e.target === sizeModal) sizeModal.classList.remove('is-open');
      });
    }

    if (calcSizeBtn && headCmInput && sizeCalcResult) {
      calcSizeBtn.addEventListener('click', function () {
        const cm = parseFloat(headCmInput.value);
        sizeCalcResult.style.display = 'block';
        if (isNaN(cm) || cm < 50 || cm > 65) {
          sizeCalcResult.textContent = '{{ hhLang("Masukkan ukuran lingkar kepala antara 50 hingga 65 cm.", "Please enter a head circumference between 50 and 65 cm.") }}';
          return;
        }
        if (cm <= 57.5) {
          sizeCalcResult.textContent = '{{ hhLang("Rekomendasi Fit: S / M (55.0 – 57.5 cm) atau Adjustable Strap.", "Recommended Fit: S / M (55.0 – 57.5 cm) or Adjustable Strap.") }}';
        } else if (cm <= 60.5) {
          sizeCalcResult.textContent = '{{ hhLang("Rekomendasi Fit: L / XL (58.0 – 60.5 cm) atau Adjustable Strap.", "Recommended Fit: L / XL (58.0 – 60.5 cm) or Adjustable Strap.") }}';
        } else {
          sizeCalcResult.textContent = '{{ hhLang("Rekomendasi Fit: Adjustable Strap (hingga 61+ cm) untuk kenyamanan optimal.", "Recommended Fit: Adjustable Strap (up to 61+ cm) for optimal comfort.") }}';
        }
      });
    }

    /* 4. Slide-Over Bag Drawer */
    const drawer = document.getElementById('hhBagDrawer');
    const drawerBackdrop = document.getElementById('hhBagDrawerBackdrop');
    const closeDrawerBtn = document.getElementById('hhCloseDrawerBtn');
    const floatingBagBtn = document.getElementById('hhFloatingBagBtn');
    const proceedCheckoutBtn = document.getElementById('hhProceedCheckoutBtn');

    function openBagDrawer() {
      if (drawer) drawer.classList.add('is-open');
      if (drawerBackdrop) drawerBackdrop.classList.add('is-open');
    }

    function closeBagDrawer() {
      if (drawer) drawer.classList.remove('is-open');
      if (drawerBackdrop) drawerBackdrop.classList.remove('is-open');
    }

    if (floatingBagBtn) floatingBagBtn.addEventListener('click', openBagDrawer);
    if (closeDrawerBtn) closeDrawerBtn.addEventListener('click', closeBagDrawer);
    if (drawerBackdrop) drawerBackdrop.addEventListener('click', closeBagDrawer);

    document.querySelectorAll('a[href$="#bag"]').forEach(function (link) {
      link.addEventListener('click', function (e) {
        e.preventDefault();
        openBagDrawer();
      });
    });

    if (proceedCheckoutBtn) {
      proceedCheckoutBtn.addEventListener('click', function () {
        closeBagDrawer();
        const bagSection = document.getElementById('bag');
        if (bagSection) {
          bagSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      });
    }

    /* 5. Toggle Metode Pembayaran & Filter Pesanan */
    const bankPanel = document.getElementById('hhHomeBankPanel');
    const qrisPanel = document.getElementById('hhHomeQrisPanel');
    const payRadios = Array.from(document.querySelectorAll('input[name="payment_method"]'));

    function syncPaymentPanels() {
      const checked = payRadios.find(function (r) { return r.checked; });
      const method = checked ? checked.value : 'bank_transfer';
      if (bankPanel) bankPanel.style.display = method === 'bank_transfer' ? '' : 'none';
      if (qrisPanel) qrisPanel.style.display = method === 'qris' ? '' : 'none';
    }

    payRadios.forEach(function (radio) {
      radio.addEventListener('change', syncPaymentPanels);
    });
    syncPaymentPanels();

    const orderFilterInput = document.getElementById('hhOrderFilterInput');
    if (orderFilterInput) {
      orderFilterInput.addEventListener('input', function () {
        const q = orderFilterInput.value.trim().toLowerCase();
        document.querySelectorAll('[data-order-row]').forEach(function (row) {
          const hay = row.getAttribute('data-order-row') || '';
          row.style.display = !q || hay.indexOf(q) !== -1 ? '' : 'none';
        });
      });
    }
  })();
</script>
@endpush