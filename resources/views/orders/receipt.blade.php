<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', currentLang()) }}">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ hhLang('Struk Pesanan', 'Order Receipt') }} — {{ $order->order_code }} | HUMERHAT</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <style>
    :root {
      --bg: #ece7dc;
      --paper: #ffffff;
      --ink: #1c1917;
      --muted: #57534e;
      --gold: #9c7a44;
      --border: #e5dfd3;
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      padding: 2rem 1rem;
      background-color: var(--bg);
      color: var(--ink);
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      line-height: 1.5;
    }

    .receipt-actions {
      max-width: 780px;
      margin: 0 auto 1.15rem;
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 0.75rem;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      padding: 0.58rem 1.05rem;
      border-radius: 4px;
      font-size: 0.78rem;
      font-weight: 700;
      letter-spacing: 0.06em;
      text-transform: uppercase;
      text-decoration: none;
      cursor: pointer;
      border: 1px solid var(--ink);
    }

    .btn-primary {
      background-color: var(--ink);
      color: #ffffff;
    }

    .btn-secondary {
      background-color: #ffffff;
      color: var(--ink);
      border-color: #c8c0b0;
    }

    .receipt-sheet {
      max-width: 780px;
      margin: 0 auto;
      background-color: var(--paper);
      border: 1px solid var(--border);
      border-top: 5px solid var(--ink);
      padding: 2.5rem;
      box-shadow: 0 18px 45px rgba(28, 25, 23, 0.08);
    }

    .receipt-top {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 1.5rem;
      padding-bottom: 1.5rem;
      border-bottom: 1px solid var(--border);
    }

    .brand-name {
      font-family: 'Cormorant Garamond', Georgia, serif;
      font-size: 2rem;
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      margin: 0;
    }

    .brand-sub {
      font-size: 0.74rem;
      color: var(--muted);
      letter-spacing: 0.1em;
      text-transform: uppercase;
      margin-top: 0.2rem;
    }

    .doc-meta {
      text-align: right;
    }

    .doc-title {
      font-size: 0.72rem;
      font-weight: 800;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      color: var(--gold);
    }

    .doc-code {
      font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
      font-size: 1.25rem;
      font-weight: 700;
      margin-top: 0.2rem;
    }

    .status-pill {
      display: inline-block;
      margin-top: 0.45rem;
      padding: 0.24rem 0.65rem;
      border-radius: 999px;
      font-size: 0.7rem;
      font-weight: 700;
      letter-spacing: 0.07em;
      text-transform: uppercase;
      background-color: #f5efe3;
      color: #6d4f1d;
      border: 1px solid #dec9a3;
    }

    .status-pill.is-paid {
      background-color: #e4f3ea;
      color: #165b33;
      border-color: #b7dfc7;
    }

    .info-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 1.5rem;
      padding-block: 1.5rem;
      border-bottom: 1px solid var(--border);
    }

    .info-label {
      font-size: 0.68rem;
      font-weight: 700;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--muted);
      margin-bottom: 0.35rem;
    }

    .info-val {
      font-size: 0.88rem;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 1.25rem;
      font-size: 0.88rem;
    }

    th {
      text-align: left;
      font-size: 0.68rem;
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--muted);
      padding: 0.65rem 0.5rem;
      border-bottom: 1.5px solid var(--ink);
    }

    td {
      padding: 0.8rem 0.5rem;
      border-bottom: 1px solid var(--border);
      vertical-align: top;
    }

    .text-right { text-align: right; }

    .totals-box {
      margin-top: 1.25rem;
      margin-left: auto;
      max-width: 340px;
    }

    .total-row {
      display: flex;
      justify-content: space-between;
      padding: 0.4rem 0;
      font-size: 0.88rem;
    }

    .total-row.grand {
      border-top: 1.5px solid var(--ink);
      margin-top: 0.45rem;
      padding-top: 0.75rem;
      font-size: 1.05rem;
      font-weight: 800;
    }

    .receipt-footer {
      margin-top: 2.25rem;
      padding-top: 1.15rem;
      border-top: 1px dashed #d6cfc2;
      display: flex;
      justify-content: space-between;
      gap: 1rem;
      font-size: 0.76rem;
      color: var(--muted);
    }

    @media (max-width: 640px) {
      .receipt-sheet { padding: 1.35rem; }
      .receipt-top, .info-grid, .receipt-footer { flex-direction: column; grid-template-columns: 1fr; }
      .doc-meta { text-align: left; }
    }

    @media print {
      body { background: #ffffff; padding: 0; }
      .receipt-actions { display: none !important; }
      .receipt-sheet { border: none; box-shadow: none; max-width: 100%; padding: 0.5rem; }
    }
  </style>
</head>
<body>
  @php
    $rate = 16200;
    $subtotalIdr = (int) $order->subtotal_idr;
    $subtotalUsd = $order->subtotal_usd > 0 ? (float) $order->subtotal_usd : round($subtotalIdr / $rate, 2);
    $st = $order->status ?: 'pending_payment';
    $isPaid = in_array($st, ['paid', 'processing', 'shipped', 'completed'], true);
    $method = $order->payment_method ?: 'bank_transfer';
    $channel = $order->payment_channel ?: ($method === 'qris' ? 'QRIS' : 'BCA');
  @endphp

  <div class="receipt-actions">
    <a href="{{ url('/?order_search=' . urlencode($order->order_code) . '#orders') }}" class="btn btn-secondary">
      ← {{ hhLang('Kembali ke Cek Pesanan', 'Back to Order Lookup') }}
    </a>
    <button type="button" onclick="window.print()" class="btn btn-primary">
      {{ hhLang('Cetak Struk / Simpan PDF', 'Print Receipt / Save PDF') }}
    </button>
  </div>

  <article class="receipt-sheet">
    <div class="receipt-top">
      <div>
        <h1 class="brand-name">HUMERHAT</h1>
        <div class="brand-sub">{{ hhLang('Bukti Transaksi & Struk Resmi', 'Official Transaction Receipt') }}</div>
      </div>
      <div class="doc-meta">
        <div class="doc-title">{{ hhLang('Nomor Pesanan', 'Order Reference') }}</div>
        <div class="doc-code">{{ $order->order_code }}</div>
        <span class="status-pill {{ $isPaid ? 'is-paid' : '' }}">
          {{ $statusLabels[$st] ?? $st }}
        </span>
      </div>
    </div>

    <div class="info-grid">
      <div>
        <div class="info-label">{{ hhLang('Informasi Pelanggan', 'Customer Details') }}</div>
        <div class="info-val">
          <strong>{{ $order->customer_name }}</strong><br />
          <span>{{ $order->customer_email }}</span><br />
          <span style="color: var(--muted);">{{ $order->shipping_address }}</span>
        </div>
      </div>

      <div>
        <div class="info-label">{{ hhLang('Rincian Pembayaran', 'Payment Breakdown') }}</div>
        <div class="info-val">
          <strong>
            {{ $method === 'qris' ? 'QR Code (QRIS)' : hhLang('Transfer Bank / Kartu Debit', 'Bank Transfer / Debit Card') }}
          </strong><br />
          <span>{{ hhLang('Kanal', 'Channel') }}: <strong>{{ $channel }}</strong></span><br />
          @if(!empty($order->payment_account))
            <span>{{ hhLang('Tujuan / VA', 'Destination / VA') }}: <code>{{ $order->payment_account }}</code></span><br />
          @endif
          @if(!empty($order->sender_name))
            <span>{{ hhLang('Pengirim', 'Sender') }}: <strong>{{ $order->sender_name }}</strong></span><br />
          @endif
          @if(!empty($order->payment_reference))
            <span>{{ hhLang('Referensi', 'Reference') }}: <strong>{{ $order->payment_reference }}</strong></span><br />
          @endif
          <span style="color: var(--muted);">
            {{ hhLang('Tanggal', 'Issued') }}: {{ $order->created_at?->format('d M Y, H:i') }}
          </span>
        </div>
      </div>
    </div>

    <table>
      <thead>
        <tr>
          <th>{{ hhLang('Produk Headwear', 'Headwear Piece') }}</th>
          <th class="text-right">{{ hhLang('Qty', 'Qty') }}</th>
          <th class="text-right">{{ hhLang('Harga Satuan', 'Unit Price') }}</th>
          <th class="text-right">{{ hhLang('Subtotal', 'Line Total') }}</th>
        </tr>
      </thead>
      <tbody>
        @if(is_array($order->items))
          @foreach($order->items as $item)
            @php
              $qty = max(1, (int) ($item['qty'] ?? 1));
              $unitIdr = (int) ($item['price_idr'] ?? 0);
              $lineIdr = $unitIdr * $qty;
            @endphp
            <tr>
              <td>
                <strong>{{ $item['name'] ?? hhLang('Produk', 'Piece') }}</strong>
                @if(!empty($item['edition']))
                  <div style="font-size: 0.78rem; color: var(--muted);">{{ $item['edition'] }}</div>
                @endif
              </td>
              <td class="text-right">{{ $qty }}</td>
              <td class="text-right">Rp {{ number_format($unitIdr, 0, ',', '.') }}</td>
              <td class="text-right"><strong>Rp {{ number_format($lineIdr, 0, ',', '.') }}</strong></td>
            </tr>
          @endforeach
        @endif
      </tbody>
    </table>

    <div class="totals-box">
      <div class="total-row">
        <span>{{ hhLang('Subtotal (IDR)', 'Subtotal (IDR)') }}</span>
        <strong>Rp {{ number_format($subtotalIdr, 0, ',', '.') }}</strong>
      </div>
      <div class="total-row">
        <span>{{ hhLang('Perkiraan USD (1 = Rp 16.200)', 'Est. USD (1 = Rp 16,200)') }}</span>
        <span>${{ number_format($subtotalUsd, 2, '.', ',') }}</span>
      </div>
      <div class="total-row grand">
        <span>{{ hhLang('Total Tagihan', 'Total Amount') }}</span>
        <span>Rp {{ number_format($subtotalIdr, 0, ',', '.') }}</span>
      </div>
    </div>

    <div class="receipt-footer">
      <span>HUMERHAT Studio · {{ hhLang('Simpan struk ini untuk pelacakan pesanan.', 'Keep this receipt for order tracking.') }}</span>
      <span>{{ hhLang('Status', 'Status') }}: {{ $statusLabels[$st] ?? $st }}</span>
    </div>
  </article>
</body>
</html>