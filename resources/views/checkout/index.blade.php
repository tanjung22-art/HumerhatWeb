@extends('layouts.app')

@section('title', 'HUMERHAT — Checkout')

@push('styles')
<style>
  .hh-checkout-page {
    padding-block: clamp(2.5rem, 5vw, 4rem);
  }

  .hh-checkout-head {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: flex-end;
    gap: 1rem;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid var(--border-subtle);
  }

  .hh-checkout-grid {
    display: grid;
    grid-template-columns: 1.35fr 0.9fr;
    gap: 1.75rem;
    align-items: start;
  }

  .hh-panel {
    background-color: var(--bg-surface);
    border: 1px solid var(--border-subtle);
    border-radius: var(--radius-sm);
    padding: 1.5rem;
  }

  .hh-panel-title {
    font-family: var(--font-serif);
    font-size: 1.45rem;
    margin-top: 0.25rem;
    margin-bottom: 1rem;
  }

  .hh-field-group {
    margin-bottom: 1rem;
  }

  .hh-field-label {
    display: block;
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--text-secondary);
    margin-bottom: 0.35rem;
  }

  .hh-input,
  .hh-textarea,
  .hh-select {
    width: 100%;
    padding: 0.68rem 0.85rem;
    font-size: 0.86rem;
    background-color: var(--bg-page);
    border: 1px solid var(--border-strong);
    border-radius: var(--radius-sm);
    font-family: inherit;
    color: var(--text-primary);
  }

  .hh-two-col {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 0.9rem;
  }

  .hh-pay-methods {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 0.75rem;
    margin-top: 0.25rem;
  }

  .hh-pay-card {
    display: flex;
    align-items: flex-start;
    gap: 0.65rem;
    padding: 0.9rem 1rem;
    border: 1px solid var(--border-strong);
    border-radius: var(--radius-sm);
    background-color: var(--bg-page);
    cursor: pointer;
    transition: border-color 0.15s ease, background-color 0.15s ease;
  }

  .hh-pay-card.is-selected {
    border-color: var(--accent-primary);
    background-color: var(--bg-surface-alt);
  }

  .hh-pay-detail {
    margin-top: 0.85rem;
    padding: 1rem;
    border: 1px solid var(--border-subtle);
    border-radius: var(--radius-sm);
    background-color: var(--bg-surface-alt);
  }

  .hh-qris-wrap {
    display: flex;
    align-items: center;
    gap: 1rem;
  }

  .hh-qris-box {
    width: 94px;
    height: 94px;
    flex-shrink: 0;
    border: 1px dashed var(--border-strong);
    border-radius: var(--radius-sm);
    background-color: #ffffff;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 0.35rem;
  }

  .hh-qris-code {
    font-size: 0.95rem;
    font-weight: 800;
    letter-spacing: 0.08em;
  }

  .hh-qris-sub {
    font-size: 0.56rem;
    font-weight: 600;
    color: var(--text-muted);
    margin-top: 0.2rem;
  }

  .hh-summary-item {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 0.75rem;
    padding-block: 0.75rem;
    border-bottom: 1px solid var(--border-subtle);
    font-size: 0.86rem;
  }

  .hh-summary-total {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    padding-top: 1rem;
    margin-top: 0.25rem;
  }

  .hh-error-box {
    background-color: #fef2f2;
    border: 1px solid #fecaca;
    color: #991b1b;
    border-radius: var(--radius-sm);
    padding: 0.85rem 1rem;
    font-size: 0.84rem;
    margin-bottom: 1.25rem;
  }

  .hh-error-box ul {
    margin: 0.35rem 0 0 1.1rem;
  }

  @media (max-width: 900px) {
    .hh-checkout-grid,
    .hh-two-col,
    .hh-pay-methods {
      grid-template-columns: 1fr;
    }

    .hh-qris-wrap {
      flex-direction: column;
      align-items: flex-start;
    }
  }
</style>
@endpush

@section('content')
  @php
    $cart = session('cart', []);
    $cart = is_array($cart) ? $cart : [];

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
    foreach ($cart as $item) {
        $subtotalIdr += (int) ($item['price_idr'] ?? 0) * (int) ($item['qty'] ?? 1);
    }

    $selectedMethod = old('payment_method', 'bank_transfer');
  @endphp

  <section class="hh-checkout-page">
    <div class="hh-container">
      <div class="hh-checkout-head">
        <div>
          <span class="hh-eyebrow">{{ hhLang('Penyelesaian Pesanan', 'Order Settlement') }}</span>
          <h1 class="hh-heading-serif" style="font-size: clamp(1.85rem, 3.2vw, 2.5rem); margin-top: 0.25rem;">
            Checkout
          </h1>
        </div>
        <a href="{{ url('/') }}#bag" class="hh-btn hh-btn-outline" style="padding: 0.5rem 0.9rem;">
          {{ hhLang('Kembali ke Tas', 'Back to Bag') }}
        </a>
      </div>

      @if($errors->any())
        <div class="hh-error-box">
          <strong>{{ hhLang('Periksa kembali data pesanan Anda:', 'Please review your order details:') }}</strong>
          <ul>
            @foreach($errors->all() as $err)
              <li>{{ $err }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      @if(empty($cart))
        <div class="hh-panel">
          <h2 class="hh-panel-title">{{ hhLang('Tas belanja Anda kosong', 'Your bag is empty') }}</h2>
          <p class="hh-card-desc" style="margin-bottom: 1.15rem;">
            {{ hhLang('Tambahkan produk headwear dari katalog sebelum melakukan checkout.', 'Add headwear pieces from the catalog before checking out.') }}
          </p>
          <a href="{{ url('/') }}#catalog" class="hh-btn hh-btn-primary">
            {{ hhLang('Jelajahi Katalog', 'Browse Catalog') }}
          </a>
        </div>
      @else
        <div class="hh-checkout-grid">
          {{-- Kolom Kiri: Form Pengiriman & Metode Pembayaran --}}
          <form method="post" action="{{ route('checkout.store') }}" class="hh-panel">
            @csrf

            <span class="hh-eyebrow">{{ hhLang('Langkah 1', 'Step 1') }}</span>
            <h2 class="hh-panel-title">{{ hhLang('Informasi Pengiriman', 'Shipping Information') }}</h2>

            <div class="hh-two-col">
              <div class="hh-field-group">
                <label class="hh-field-label" for="customer_name">
                  {{ hhLang('Nama Lengkap', 'Full Name') }}
                </label>
                <input id="customer_name"
                       type="text"
                       name="customer_name"
                       class="hh-input"
                       value="{{ old('customer_name') }}"
                       placeholder="{{ hhLang('Nama penerima', 'Recipient name') }}"
                       required />
              </div>

              <div class="hh-field-group">
                <label class="hh-field-label" for="customer_email">
                  {{ hhLang('Alamat Email', 'Email Address') }}
                </label>
                <input id="customer_email"
                       type="email"
                       name="customer_email"
                       class="hh-input"
                       value="{{ old('customer_email') }}"
                       placeholder="nama@email.com"
                       required />
              </div>
            </div>

            <div class="hh-field-group">
              <label class="hh-field-label" for="shipping_address">
                {{ hhLang('Alamat Pengiriman Lengkap', 'Full Shipping Address') }}
              </label>
              <textarea id="shipping_address"
                        name="shipping_address"
                        rows="3"
                        class="hh-textarea"
                        placeholder="{{ hhLang('Jalan, nomor rumah, kecamatan/kota, kode pos, negara', 'Street, unit, city, postal code, country') }}"
                        required>{{ old('shipping_address') }}</textarea>
            </div>

            <div style="margin-top: 1.5rem; padding-top: 1.25rem; border-top: 1px solid var(--border-subtle);">
              <span class="hh-eyebrow">{{ hhLang('Langkah 2', 'Step 2') }}</span>
              <h2 class="hh-panel-title">{{ hhLang('Metode Pembayaran', 'Payment Method') }}</h2>

              <div class="hh-pay-methods">
                <label id="cardBankTransfer" class="hh-pay-card {{ $selectedMethod === 'bank_transfer' ? 'is-selected' : '' }}">
                  <input type="radio"
                         name="payment_method"
                         value="bank_transfer"
                         {{ $selectedMethod === 'bank_transfer' ? 'checked' : '' }}
                         required />
                  <div>
                    <strong>{{ hhLang('Transfer Bank / Kartu Debit', 'Bank Transfer / Debit Card') }}</strong>
                    <div class="hh-card-desc">
                      {{ hhLang('BCA, Mandiri, BNI atau Debit Online', 'BCA, Mandiri, BNI or Online Debit') }}
                    </div>
                  </div>
                </label>

                <label id="cardQris" class="hh-pay-card {{ $selectedMethod === 'qris' ? 'is-selected' : '' }}">
                  <input type="radio"
                         name="payment_method"
                         value="qris"
                         {{ $selectedMethod === 'qris' ? 'checked' : '' }}
                         required />
                  <div>
                    <strong>{{ hhLang('QR Code (QRIS)', 'QR Code (QRIS)') }}</strong>
                    <div class="hh-card-desc">
                      {{ hhLang('Scan instan lewat E-Wallet / M-Banking', 'Instant scan via E-Wallet / M-Banking') }}
                    </div>
                  </div>
                </label>
              </div>

              {{-- Detail Transfer Bank / Debit --}}
              <div id="panelBankTransfer" class="hh-pay-detail" style="{{ $selectedMethod === 'qris' ? 'display: none;' : '' }}">
                <div class="hh-two-col" style="gap: 0.75rem;">
                  <div>
                    <label class="hh-field-label" for="payment_channel">
                      {{ hhLang('Bank / Jaringan Debit', 'Bank / Debit Network') }}
                    </label>
                    <select id="payment_channel" name="payment_channel" class="hh-select">
                      <option value="BCA" {{ old('payment_channel') === 'BCA' ? 'selected' : '' }}>
                        BCA — 128 049 2210 (HUMERHAT STUDIO)
                      </option>
                      <option value="Mandiri" {{ old('payment_channel') === 'Mandiri' ? 'selected' : '' }}>
                        Mandiri — 137 002 8891 402 (HUMERHAT STUDIO)
                      </option>
                      <option value="BNI" {{ old('payment_channel') === 'BNI' ? 'selected' : '' }}>
                        BNI — 089 112 7745 (HUMERHAT STUDIO)
                      </option>
                    </select>
                  </div>

                  <div>
                    <label class="hh-field-label" for="payment_reference">
                      {{ hhLang('No. Referensi / 4 Digit Terakhir (Opsional)', 'Reference No. / Last 4 Digits (Optional)') }}
                    </label>
                    <input id="payment_reference"
                           type="text"
                           name="payment_reference"
                           maxlength="100"
                           class="hh-input"
                           value="{{ old('payment_reference') }}"
                           placeholder="{{ hhLang('Contoh: 4821 atau kode transfer', 'Example: 4821 or transfer ref') }}" />
                  </div>
                </div>
                <p class="hh-card-desc" style="margin-top: 0.75rem;">
                  {{ hhLang(
                    'Pastikan nominal transfer sesuai dengan subtotal pesanan sebelum konfirmasi.',
                    'Please match the exact order subtotal when transferring or paying via debit.'
                  ) }}
                </p>
              </div>

              {{-- Detail QR Code (QRIS) --}}
              <div id="panelQris" class="hh-pay-detail" style="{{ $selectedMethod === 'qris' ? '' : 'display: none;' }}">
                <div class="hh-qris-wrap">
                  <div class="hh-qris-box">
                    <span class="hh-qris-code">QRIS</span>
                    <span class="hh-qris-sub">HUMERHAT<br />STUDIO</span>
                  </div>
                  <div>
                    <strong>{{ hhLang('Pembayaran Instan QR Code (QRIS)', 'Instant QR Code Payment (QRIS)') }}</strong>
                    <p class="hh-card-desc" style="margin-top: 0.3rem;">
                      {{ hhLang(
                        'Buka aplikasi mobile banking atau e-wallet Anda, pilih pindai QRIS, lalu selesaikan pembayaran sesuai total pesanan.',
                        'Open your banking or e-wallet app, scan the QRIS code, and complete payment for the order total.'
                      ) }}
                    </p>
                  </div>
                </div>
              </div>
            </div>

            <div style="margin-top: 1.5rem;">
              <button type="submit" class="hh-btn hh-btn-primary" style="width: 100%; padding: 0.8rem 1.2rem;">
                {{ hhLang('Buat Pesanan Sekarang', 'Place Order Now') }}
              </button>
            </div>
          </form>

          {{-- Kolom Kanan: Ringkasan Pesanan --}}
          <aside class="hh-panel">
            <span class="hh-eyebrow">{{ hhLang('Ringkasan Tas', 'Bag Summary') }}</span>
            <h2 class="hh-panel-title">{{ hhLang('Item Pesanan', 'Order Items') }}</h2>

            @foreach($cart as $item)
              @php
                $qty = max(1, (int) ($item['qty'] ?? 1));
                $priceIdr = (int) ($item['price_idr'] ?? 0);
                $lineIdr = $priceIdr * $qty;
              @endphp
              <div class="hh-summary-item">
                <div>
                  <strong>{{ $qty }}x {{ $item['name'] ?? hhLang('Produk', 'Piece') }}</strong>
                  @if(!empty($item['edition']))
                    <div class="hh-card-desc">{{ $item['edition'] }}</div>
                  @endif
                </div>
                <strong>{{ $formatHarga($lineIdr) }}</strong>
              </div>
            @endforeach

            <div class="hh-summary-total">
              <span class="hh-eyebrow">{{ hhLang('Subtotal', 'Subtotal') }}</span>
              <span class="hh-heading-serif" style="font-size: 1.5rem; font-weight: 700;">
                {{ $formatHarga($subtotalIdr) }}
              </span>
            </div>

            @if($currency === 'USD')
              <p class="hh-card-desc" style="margin-top: 0.35rem;">
                {{ hhLang('Setara tagihan IDR:', 'IDR billing equivalent:') }}
                <strong>Rp {{ number_format($subtotalIdr, 0, ',', '.') }}</strong>
              </p>
            @endif
          </aside>
        </div>
      @endif
    </div>
  </section>
@endsection

@push('scripts')
<script>
  (function () {
    const radios = document.querySelectorAll('input[name="payment_method"]');
    const bankPanel = document.getElementById('panelBankTransfer');
    const qrisPanel = document.getElementById('panelQris');
    const bankCard = document.getElementById('cardBankTransfer');
    const qrisCard = document.getElementById('cardQris');

    function syncPaymentUI() {
      const checked = document.querySelector('input[name="payment_method"]:checked');
      const val = checked ? checked.value : 'bank_transfer';
      const isQris = val === 'qris';

      if (bankPanel) bankPanel.style.display = isQris ? 'none' : 'block';
      if (qrisPanel) qrisPanel.style.display = isQris ? 'block' : 'none';
      if (bankCard) bankCard.classList.toggle('is-selected', !isQris);
      if (qrisCard) qrisCard.classList.toggle('is-selected', isQris);
    }

    radios.forEach(function (radio) {
      radio.addEventListener('change', syncPaymentUI);
    });

    syncPaymentUI();
  })();
</script>
@endpush