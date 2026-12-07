<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', currentLang()) }}">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ hhLang('Terminal Pembayaran', 'Payment Gateway') }} — {{ $order->order_code }} | HUMERHAT</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <style>
    :root {
      --bg: #e9e3d7;
      --surface: #fbfaf7;
      --surface-soft: #f2ece0;
      --ink: #1c1917;
      --muted: #57534e;
      --gold: #9c7a44;
      --border: rgba(28, 25, 23, 0.12);
      --border-strong: rgba(28, 25, 23, 0.24);
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      padding: 2rem 1rem 3rem;
      background: radial-gradient(circle at top right, rgba(176, 141, 87, 0.15), transparent 45%), var(--bg);
      color: var(--ink);
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      line-height: 1.5;
    }

    .gw-wrap {
      max-width: 960px;
      margin: 0 auto;
    }

    .gw-topbar {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 0.75rem;
      margin-bottom: 1.25rem;
    }

    .gw-brand {
      font-family: 'Cormorant Garamond', Georgia, serif;
      font-size: 1.6rem;
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      text-decoration: none;
      color: var(--ink);
    }

    .gw-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 0.55rem;
    }

    .gw-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.4rem;
      padding: 0.55rem 1rem;
      border-radius: 4px;
      font-size: 0.74rem;
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      text-decoration: none;
      cursor: pointer;
      border: 1px solid var(--ink);
      font-family: inherit;
    }

    .gw-btn-primary {
      background-color: var(--ink);
      color: #ffffff;
    }

    .gw-btn-outline {
      background-color: var(--surface);
      color: var(--ink);
      border-color: var(--border-strong);
    }

    .gw-btn-sm {
      padding: 0.34rem 0.65rem;
      font-size: 0.68rem;
    }

    .gw-alert {
      background-color: var(--surface);
      border: 1px solid var(--gold);
      border-left: 4px solid var(--gold);
      border-radius: 4px;
      padding: 0.85rem 1.1rem;
      margin-bottom: 1.25rem;
      font-size: 0.85rem;
    }

    .gw-error {
      background-color: #fef2f2;
      border: 1px solid #fecaca;
      border-left: 4px solid #991b1b;
      color: #991b1b;
      border-radius: 4px;
      padding: 0.85rem 1.1rem;
      margin-bottom: 1.25rem;
      font-size: 0.84rem;
    }

    .gw-grid {
      display: grid;
      grid-template-columns: 1.35fr 0.9fr;
      gap: 1.5rem;
      align-items: start;
    }

    .gw-card {
      background-color: var(--surface);
      border: 1px solid var(--border);
      border-radius: 6px;
      padding: 1.5rem;
      box-shadow: 0 12px 30px rgba(28, 25, 23, 0.05);
    }

    .gw-eyebrow {
      font-size: 0.68rem;
      font-weight: 700;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      color: var(--gold);
    }

    .gw-title {
      font-family: 'Cormorant Garamond', Georgia, serif;
      font-size: 1.65rem;
      margin: 0.2rem 0 0;
    }

    .gw-status-row {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 0.75rem;
      padding: 0.9rem 1rem;
      margin-top: 1rem;
      border-radius: 4px;
      background-color: var(--surface-soft);
      border: 1px solid var(--border);
    }

    .gw-badge {
      display: inline-block;
      padding: 0.25rem 0.65rem;
      border-radius: 999px;
      font-size: 0.7rem;
      font-weight: 700;
      letter-spacing: 0.07em;
      text-transform: uppercase;
      background-color: #f6e8d0;
      color: #7c470b;
    }

    .gw-badge.is-paid {
      background-color: #dcfce7;
      color: #166534;
    }

    .gw-channel-box {
      margin-top: 1.15rem;
      padding: 1.1rem;
      border-radius: 4px;
      border: 1px solid var(--border-strong);
      background-color: var(--surface-soft);
    }

    .gw-copy-line {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 0.65rem;
      margin-top: 0.5rem;
      padding: 0.65rem 0.85rem;
      background-color: #ffffff;
      border: 1px solid var(--border);
      border-radius: 4px;
      font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
      font-size: 0.88rem;
      font-weight: 700;
    }

    .gw-qr-layout {
      display: flex;
      align-items: center;
      gap: 1.25rem;
      margin-top: 0.75rem;
    }

    .gw-qr-frame {
      width: 128px;
      height: 128px;
      flex-shrink: 0;
      background-color: #ffffff;
      border: 1px solid var(--border-strong);
      border-radius: 4px;
      padding: 0.5rem;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .gw-steps {
      margin: 0.75rem 0 0;
      padding-left: 1.1rem;
      font-size: 0.82rem;
      color: var(--muted);
    }

    .gw-steps li {
      margin-bottom: 0.3rem;
    }

    .gw-field {
      margin-top: 0.9rem;
    }

    .gw-label {
      display: block;
      font-size: 0.7rem;
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--muted);
      margin-bottom: 0.32rem;
    }

    .gw-input,
    .gw-select {
      width: 100%;
      padding: 0.62rem 0.82rem;
      font-size: 0.85rem;
      background-color: #ffffff;
      border: 1px solid var(--border-strong);
      border-radius: 4px;
      font-family: inherit;
      color: var(--ink);
    }

    .gw-item {
      display: flex;
      justify-content: space-between;
      gap: 0.75rem;
      padding-block: 0.7rem;
      border-bottom: 1px solid var(--border);
      font-size: 0.85rem;
    }

    .gw-total-box {
      margin-top: 1rem;
      padding-top: 0.9rem;
      border-top: 1.5px solid var(--ink);
      display: flex;
      justify-content: space-between;
      align-items: baseline;
    }

    .gw-muted {
      font-size: 0.78rem;
      color: var(--muted);
    }

    @media (max-width: 820px) {
      .gw-grid, .gw-qr-layout {
        grid-template-columns: 1fr;
        flex-direction: column;
        align-items: flex-start;
      }
    }
  </style>
</head>
<body>
  @php
    $rate = 16200;
    $subtotalIdr = (int) $order->subtotal_idr;
    $subtotalUsd = $order->subtotal_usd > 0 ? (float) $order->subtotal_usd : round($subtotalIdr / $rate, 2);
    $st = $order->status ?: 'pending_payment';
    $isPaidOrDone = in_array($st, ['paid', 'processing', 'shipped', 'completed'], true);

    $method = old('payment_method', $order->payment_method ?: 'bank_transfer');
    $channel = old('payment_channel', $order->payment_channel ?: ($method === 'qris' ? 'QRIS' : 'BCA'));
    $account = $order->payment_account ?: ($method === 'qris' ? 'QRIS-HH-' . $order->order_code : '128 049 2210 (HUMERHAT STUDIO)');
  @endphp

  <div class="gw-wrap">
    <div class="gw-topbar">
      <a href="{{ url('/') }}" class="gw-brand">HUMERHAT</a>
      <div class="gw-actions">
        <a href="{{ url('/?order_search=' . urlencode($order->order_code) . '#orders') }}" class="gw-btn gw-btn-outline">
          ← {{ hhLang('Cek Pesanan', 'Order Lookup') }}
        </a>
        <a href="{{ route('order.receipt', $order->order_code) }}" target="_blank" class="gw-btn gw-btn-primary">
          {{ hhLang('Cetak Struk', 'Print Receipt') }}
        </a>
      </div>
    </div>

    @if(session('status'))
      <div class="gw-alert">{{ session('status') }}</div>
    @endif

    @if($errors->any())
      <div class="gw-error">
        <strong>{{ hhLang('Periksa data konfirmasi pembayaran:', 'Please check payment details:') }}</strong>
        <ul style="margin: 0.3rem 0 0 1.1rem;">
          @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="gw-grid">
      <div class="gw-card">
        <span class="gw-eyebrow">{{ hhLang('Gateway Penyelesaian', 'Settlement Gateway') }}</span>
        <h1 class="gw-title">{{ hhLang('Pembayaran Pesanan', 'Order Payment') }} {{ $order->order_code }}</h1>

        <div class="gw-status-row">
          <div>
            <span class="gw-badge {{ $isPaidOrDone ? 'is-paid' : '' }}">
              {{ $statusLabels[$st] ?? $st }}
            </span>
            @if($order->paid_at && $isPaidOrDone)
              <div class="gw-muted" style="margin-top: 0.25rem;">
                {{ hhLang('Dikonfirmasi:', 'Confirmed:') }} {{ $order->paid_at->format('d M Y, H:i') }}
              </div>
            @elseif($order->payment_expires_at && $st === 'pending_payment')
              <div class="gw-muted" style="margin-top: 0.25rem;">
                {{ hhLang('Batas bayar:', 'Pay before:') }} {{ $order->payment_expires_at->format('d M Y, H:i') }}
              </div>
            @endif
          </div>
          <div style="text-align: right;">
            <div style="font-weight: 800; font-size: 1.05rem;">Rp {{ number_format($subtotalIdr, 0, ',', '.') }}</div>
            <div class="gw-muted">~ ${{ number_format($subtotalUsd, 2, '.', ',') }} USD</div>
          </div>
        </div>

        <form method="post" action="{{ route('order.pay', $order->order_code) }}">
          @csrf

          <div class="gw-field">
            <label class="gw-label" for="gw_method">{{ hhLang('Metode Pembayaran', 'Payment Method') }}</label>
            <select id="gw_method" name="payment_method" class="gw-select">
              <option value="bank_transfer" {{ $method === 'bank_transfer' ? 'selected' : '' }}>
                {{ hhLang('Transfer Bank / Kartu Debit', 'Bank Transfer / Debit Card') }}
              </option>
              <option value="qris" {{ $method === 'qris' ? 'selected' : '' }}>
                QR Code (QRIS)
              </option>
            </select>
          </div>

          <div id="gwBankBox" class="gw-channel-box" style="{{ $method === 'qris' ? 'display: none;' : '' }}">
            <label class="gw-label" for="gw_channel">{{ hhLang('Pilih Bank / Jaringan Debit', 'Select Bank / Debit Network') }}</label>
            <select id="gw_channel" name="payment_channel" class="gw-select">
              <option value="BCA" {{ $channel === 'BCA' ? 'selected' : '' }}>BCA — 128 049 2210 (HUMERHAT STUDIO)</option>
              <option value="Mandiri" {{ $channel === 'Mandiri' ? 'selected' : '' }}>Mandiri — 137 002 8891 402 (HUMERHAT STUDIO)</option>
              <option value="BNI" {{ $channel === 'BNI' ? 'selected' : '' }}>BNI — 089 112 7745 (HUMERHAT STUDIO)</option>
            </select>

            <div class="gw-copy-line">
              <span id="gwAccountText">{{ $account }}</span>
              <button type="button" class="gw-btn gw-btn-outline gw-btn-sm" onclick="copyGatewayText('{{ $account }}', this)">
                {{ hhLang('Salin', 'Copy') }}
              </button>
            </div>

            <ol class="gw-steps">
              <li>{{ hhLang('Transfer atau bayar debit dengan nominal tepat sesuai total pesanan.', 'Transfer or pay via debit for the exact order amount.') }}</li>
              <li>{{ hhLang('Catat nomor referensi atau 4 digit terakhir transaksi/kartu Anda.', 'Note your transaction reference or last 4 digits.') }}</li>
              <li>{{ hhLang('Isi detail konfirmasi di bawah lalu kirim agar otomatis berstatus Sudah Dibayar.', 'Fill in the confirmation form below and submit to automatically mark as Paid.') }}</li>
            </ol>
          </div>

          <div id="gwQrisBox" class="gw-channel-box" style="{{ $method === 'qris' ? '' : 'display: none;' }}">
            <span class="gw-eyebrow">QRIS · HUMERHAT STUDIO</span>
            <div class="gw-qr-layout">
              <div class="gw-qr-frame" aria-label="QRIS Code">
                <svg viewBox="0 0 100 100" width="108" height="108" xmlns="http://www.w3.org/2000/svg">
                  <rect width="100" height="100" fill="#ffffff"/>
                  <rect x="6" y="6" width="24" height="24" fill="none" stroke="#1c1917" stroke-width="5"/>
                  <rect x="13" y="13" width="10" height="10" fill="#1c1917"/>
                  <rect x="70" y="6" width="24" height="24" fill="none" stroke="#1c1917" stroke-width="5"/>
                  <rect x="77" y="13" width="10" height="10" fill="#1c1917"/>
                  <rect x="6" y="70" width="24" height="24" fill="none" stroke="#1c1917" stroke-width="5"/>
                  <rect x="13" y="77" width="10" height="10" fill="#1c1917"/>
                  <rect x="38" y="10" width="6" height="6" fill="#1c1917"/>
                  <rect x="48" y="10" width="6" height="12" fill="#1c1917"/>
                  <rect x="58" y="16" width="6" height="6" fill="#1c1917"/>
                  <rect x="38" y="24" width="12" height="6" fill="#1c1917"/>
                  <rect x="10" y="38" width="12" height="6" fill="#1c1917"/>
                  <rect x="28" y="38" width="8" height="8" fill="#1c1917"/>
                  <rect x="42" y="38" width="14" height="6" fill="#1c1917"/>
                  <rect x="62" y="38" width="8" height="12" fill="#1c1917"/>
                  <rect x="76" y="42" width="14" height="6" fill="#1c1917"/>
                  <rect x="38" y="52" width="8" height="14" fill="#1c1917"/>
                  <rect x="52" y="54" width="14" height="6" fill="#1c1917"/>
                  <rect x="72" y="56" width="18" height="8" fill="#1c1917"/>
                  <rect x="38" y="72" width="12" height="6" fill="#1c1917"/>
                  <rect x="56" y="70" width="8" height="14" fill="#1c1917"/>
                  <rect x="70" y="72" width="10" height="10" fill="#1c1917"/>
                  <rect x="84" y="76" width="10" height="14" fill="#1c1917"/>
                  <rect x="38" y="84" width="14" height="6" fill="#1c1917"/>
                </svg>
              </div>
              <div>
                <div class="gw-muted">{{ hhLang('Kode Tagihan QRIS', 'QRIS Billing Code') }}</div>
                <div class="gw-copy-line" style="margin-top: 0.3rem;">
                  <span>QRIS-HH-{{ $order->order_code }}</span>
                  <button type="button" class="gw-btn gw-btn-outline gw-btn-sm" onclick="copyGatewayText('QRIS-HH-{{ $order->order_code }}', this)">
                    {{ hhLang('Salin', 'Copy') }}
                  </button>
                </div>
                <ol class="gw-steps">
                  <li>{{ hhLang('Pindai kode QRIS menggunakan aplikasi E-Wallet atau Mobile Banking.', 'Scan the QRIS code with your E-Wallet or Mobile Banking app.') }}</li>
                  <li>{{ hhLang('Pastikan nama merchant HUMERHAT STUDIO & nominal sesuai.', 'Verify merchant name HUMERHAT STUDIO and exact amount.') }}</li>
                  <li>{{ hhLang('Masukkan referensi/pengirim lalu klik Konfirmasi Pembayaran.', 'Enter your reference/sender and click Confirm Payment.') }}</li>
                </ol>
              </div>
            </div>
          </div>

          <div class="gw-field">
            <label class="gw-label" for="gw_sender">{{ hhLang('Nama Pengirim / Pemilik Akun', 'Sender / Account Holder Name') }}</label>
            <input id="gw_sender" type="text" name="sender_name" class="gw-input"
                   value="{{ old('sender_name', $order->sender_name ?: $order->customer_name) }}"
                   placeholder="{{ hhLang('Nama sesuai rekening atau e-wallet', 'Name on bank account or e-wallet') }}"
                   required />
          </div>

          <div class="gw-field">
            <label class="gw-label" for="gw_ref">{{ hhLang('Nomor Referensi / 4 Digit Terakhir / Catatan Bayar', 'Reference No. / Last 4 Digits / Payment Note') }}</label>
            <input id="gw_ref" type="text" name="payment_reference" class="gw-input"
                   value="{{ old('payment_reference', $order->payment_reference) }}"
                   placeholder="{{ hhLang('Contoh: REF-8821 atau 4 digit terakhir kartu', 'Example: REF-8821 or last 4 digits') }}"
                   required />
          </div>

          @if($st !== 'cancelled')
            <div class="gw-field" style="margin-top: 1.25rem; display: flex; flex-direction: column; gap: 0.6rem;">
              <button type="submit" class="gw-btn gw-btn-primary" style="width: 100%; padding: 0.78rem 1.1rem;">
                {{ $isPaidOrDone
                    ? hhLang('Perbarui Data Pembayaran (Terkonfirmasi)', 'Update Payment Record (Confirmed)')
                    : hhLang('Konfirmasi Pembayaran Sekarang', 'Confirm Payment Now') }}
              </button>

              @if($isPaidOrDone)
                <a href="{{ route('order.receipt', $order->order_code) }}" target="_blank" class="gw-btn gw-btn-outline" style="width: 100%; padding: 0.72rem 1.1rem;">
                  {{ hhLang('Buka & Cetak Struk Resmi', 'Open & Print Official Receipt') }}
                </a>
              @endif
            </div>
          @endif
        </form>
      </div>

      <aside class="gw-card">
        <span class="gw-eyebrow">{{ hhLang('Ringkasan Tagihan', 'Invoice Summary') }}</span>
        <h2 class="gw-title">{{ $order->order_code }}</h2>
        <div class="gw-muted" style="margin-top: 0.25rem;">
          <strong>{{ $order->customer_name }}</strong> · {{ $order->customer_email }}<br />
          {{ $order->shipping_address }}
        </div>

        <div style="margin-top: 0.85rem;">
          @if(is_array($order->items))
            @foreach($order->items as $item)
              @php
                $qty = max(1, (int) ($item['qty'] ?? 1));
                $unitIdr = (int) ($item['price_idr'] ?? 0);
              @endphp
              <div class="gw-item">
                <div>
                  <strong>{{ $qty }}× {{ $item['name'] ?? hhLang('Produk', 'Piece') }}</strong>
                  @if(!empty($item['edition']))
                    <div class="gw-muted">{{ $item['edition'] }}</div>
                  @endif
                </div>
                <strong>Rp {{ number_format($unitIdr * $qty, 0, ',', '.') }}</strong>
              </div>
            @endforeach
          @endif
        </div>

        <div class="gw-total-box">
          <span class="gw-label" style="margin: 0;">{{ hhLang('Total Tagihan', 'Amount Due') }}</span>
          <div style="text-align: right;">
            <div style="font-size: 1.25rem; font-weight: 800;">Rp {{ number_format($subtotalIdr, 0, ',', '.') }}</div>
            <div class="gw-muted">${{ number_format($subtotalUsd, 2, '.', ',') }} USD</div>
          </div>
        </div>
      </aside>
    </div>
  </div>

  <script>
    (function () {
      const methodSel = document.getElementById('gw_method');
      const channelSel = document.getElementById('gw_channel');
      const bankBox = document.getElementById('gwBankBox');
      const qrisBox = document.getElementById('gwQrisBox');
      const accText = document.getElementById('gwAccountText');

      const bankAccounts = {
        'BCA': '128 049 2210 (HUMERHAT STUDIO)',
        'Mandiri': '137 002 8891 402 (HUMERHAT STUDIO)',
        'BNI': '089 112 7745 (HUMERHAT STUDIO)'
      };

      function syncGateway() {
        const isQris = methodSel && methodSel.value === 'qris';
        if (bankBox) bankBox.style.display = isQris ? 'none' : 'block';
        if (qrisBox) qrisBox.style.display = isQris ? 'block' : 'none';
        if (accText && channelSel) {
          accText.textContent = bankAccounts[channelSel.value] || bankAccounts['BCA'];
        }
      }

      if (methodSel) methodSel.addEventListener('change', syncGateway);
      if (channelSel) channelSel.addEventListener('change', syncGateway);
      syncGateway();
    })();

    function copyGatewayText(text, btn) {
      if (!navigator.clipboard) return;
      navigator.clipboard.writeText(text).then(function () {
        const orig = btn.textContent;
        btn.textContent = '✓';
        setTimeout(function () {
          btn.textContent = orig;
        }, 1200);
      });
    }
  </script>
</body>
</html>