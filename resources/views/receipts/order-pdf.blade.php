<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $order->order_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; background: #fff; }

        .header { background-color: #145a32; color: white; padding: 24px 32px; }
        .header-inner { display: flex; justify-content: space-between; align-items: flex-start; }
        .logo { font-size: 22px; font-weight: bold; }
        .logo-sub { font-size: 11px; color: #a7f3d0; margin-top: 2px; }
        .invoice-label { font-size: 10px; text-transform: uppercase; letter-spacing: 2px; color: #a7f3d0; }
        .invoice-number { font-size: 18px; font-weight: bold; margin-top: 2px; }
        .invoice-date { font-size: 11px; color: #a7f3d0; margin-top: 2px; }

        .status-bar { background: #f9fafb; border-bottom: 1px solid #e5e7eb; padding: 12px 32px; }
        .status-label { font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: #6b7280; margin-bottom: 8px; }
        .steps { display: flex; align-items: center; }
        .step { flex: 1; text-align: center; }
        .step-circle { width: 28px; height: 28px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 11px; font-weight: bold; }
        .step-active { background: #145a32; color: white; }
        .step-done { background: #2ecc71; color: white; }
        .step-inactive { background: #e5e7eb; color: #9ca3af; }
        .step-name { font-size: 10px; margin-top: 4px; }
        .step-name-active { color: #145a32; font-weight: bold; }
        .step-name-inactive { color: #9ca3af; }
        .step-line { flex: 1; height: 2px; }
        .step-line-done { background: #2ecc71; }
        .step-line-inactive { background: #e5e7eb; }

        .body { padding: 24px 32px; }

        .info-grid { display: flex; gap: 24px; margin-bottom: 24px; padding-bottom: 20px; border-bottom: 1px solid #e5e7eb; }
        .info-col { flex: 1; }
        .info-title { font-size: 9px; text-transform: uppercase; letter-spacing: 1.5px; color: #6b7280; font-weight: bold; margin-bottom: 8px; }
        .info-name { font-weight: bold; font-size: 13px; color: #111; }
        .info-line { font-size: 11px; color: #555; margin-top: 2px; }

        .section-title { font-size: 9px; text-transform: uppercase; letter-spacing: 1.5px; color: #6b7280; font-weight: bold; margin-bottom: 10px; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        thead tr { background: #f3f4f6; }
        th { padding: 8px 10px; text-align: left; font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; color: #6b7280; }
        th.right { text-align: right; }
        th.center { text-align: center; }
        td { padding: 10px; border-bottom: 1px solid #f3f4f6; font-size: 11px; vertical-align: middle; }
        td.right { text-align: right; }
        td.center { text-align: center; }
        .product-name { font-weight: bold; color: #111; }
        .product-cat { font-size: 10px; color: #9ca3af; }

        .totals { display: flex; justify-content: flex-end; margin-bottom: 20px; }
        .totals-box { width: 260px; }
        .total-row { display: flex; justify-content: space-between; padding: 6px 0; border-bottom: 1px solid #f3f4f6; font-size: 11px; color: #555; }
        .total-final { display: flex; justify-content: space-between; padding: 10px 14px; background: #145a32; color: white; border-radius: 8px; margin-top: 6px; font-weight: bold; font-size: 13px; }

        .bank-box { background: #fffbeb; border: 1px solid #fde68a; border-radius: 8px; padding: 14px; margin-bottom: 16px; }
        .bank-title { font-weight: bold; color: #92400e; font-size: 11px; margin-bottom: 8px; }
        .bank-row { display: flex; gap: 8px; font-size: 11px; margin-bottom: 3px; }
        .bank-key { color: #6b7280; width: 110px; flex-shrink: 0; }
        .bank-val { font-weight: bold; color: #111; }
        .bank-note { font-size: 10px; color: #92400e; margin-top: 8px; font-style: italic; }

        .footer { background: #f9fafb; border-top: 1px solid #e5e7eb; padding: 16px 32px; text-align: center; }
        .footer p { font-size: 11px; color: #6b7280; }
        .footer strong { color: #145a32; }
    </style>
</head>
<body>
@php
    $paymentMethod = 'bank_transfer';

    $statusSteps = ['pending' => 'Menunggu', 'processing' => 'Diproses', 'shipped' => 'Dikirim', 'delivered' => 'Diterima'];
    $stepKeys = array_keys($statusSteps);
    $currentIdx = array_search($order->status, $stepKeys);
    $isCancelled = $order->status === 'cancelled';
@endphp

{{-- Header --}}
<div class="header">
    <div class="header-inner">
        <div>
            <div class="logo">🌿 GreenLife</div>
            <div class="logo-sub">Toko Tanaman & Layanan Instalasi</div>
            <div class="logo-sub" style="margin-top:4px;">rayan050205@gmail.com | +62 812-3456-7890</div>
        </div>
        <div style="text-align:right;">
            <div class="invoice-label">Invoice</div>
            <div class="invoice-number">{{ $order->order_number }}</div>
            <div class="invoice-date">{{ $order->created_at->translatedFormat('d F Y') }}</div>
        </div>
    </div>
</div>

{{-- Status Bar --}}
@if(!$isCancelled)
<div class="status-bar">
    <div class="status-label">Status Pesanan</div>
    <div class="steps">
        @foreach($statusSteps as $key => $label)
            @php $idx = array_search($key, $stepKeys); @endphp
            @if(!$loop->first)
                <div class="step-line {{ $idx <= $currentIdx ? 'step-line-done' : 'step-line-inactive' }}"></div>
            @endif
            <div class="step">
                <div class="step-circle {{ $idx < $currentIdx ? 'step-done' : ($idx == $currentIdx ? 'step-active' : 'step-inactive') }}">
                    {{ $idx < $currentIdx ? '✓' : ($idx + 1) }}
                </div>
                <div class="step-name {{ $idx <= $currentIdx ? 'step-name-active' : 'step-name-inactive' }}">{{ $label }}</div>
            </div>
        @endforeach
    </div>
</div>
@else
<div style="background:#fef2f2;border-bottom:1px solid #fecaca;padding:10px 32px;color:#b91c1c;font-weight:bold;font-size:12px;">
    ✕ Pesanan ini telah dibatalkan
</div>
@endif

<div class="body">
    {{-- Info Grid --}}
    <div class="info-grid">
        <div class="info-col">
            <div class="info-title">Tagihan Kepada</div>
            <div class="info-name">{{ $order->customer_name }}</div>
            <div class="info-line">{{ $order->customer_email }}</div>
            <div class="info-line">{{ $order->customer_phone }}</div>
        </div>
        <div class="info-col">
            <div class="info-title">Kirim Ke</div>
            <div class="info-line" style="line-height:1.6;">{{ $order->shipping_address }}</div>
        </div>
        <div class="info-col">
            <div class="info-title">Detail Pembayaran</div>
            <div class="info-line">Transfer Bank (BCA)</div>
            <div class="info-line">{{ $order->created_at->translatedFormat('d F Y, H:i') }}</div>
            <div style="margin-top:6px;">
                <span style="padding:3px 10px;border-radius:12px;font-size:10px;font-weight:bold;
                    @if($order->status=='pending') background:#fef3c7;color:#92400e;
                    @elseif($order->status=='processing') background:#dbeafe;color:#1e40af;
                    @elseif($order->status=='shipped') background:#ede9fe;color:#5b21b6;
                    @elseif($order->status=='delivered') background:#d1fae5;color:#065f46;
                    @else background:#fee2e2;color:#991b1b; @endif">
                    @switch($order->status)
                        @case('pending') Menunggu Pembayaran @break
                        @case('processing') Sedang Diproses @break
                        @case('shipped') Dalam Pengiriman @break
                        @case('delivered') Sudah Diterima @break
                        @case('cancelled') Dibatalkan @break
                    @endswitch
                </span>
            </div>
        </div>
    </div>

    {{-- Items Table --}}
    <div class="section-title">Rincian Produk</div>
    <table>
        <thead>
            <tr>
                <th style="width:30px;">No</th>
                <th>Produk</th>
                <th>Tipe Tanaman</th>
                <th class="center" style="width:50px;">Qty</th>
                <th class="right">Harga Satuan</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $index => $item)
            <tr>
                <td style="color:#9ca3af;">{{ $index + 1 }}</td>
                <td>
                    <div class="product-name">{{ $item->product->name }}</div>
                </td>
                <td><span class="product-cat">{{ $item->product->category->name ?? '-' }}</span></td>
                <td class="center">{{ $item->quantity }}</td>
                <td class="right">@rupiah($item->price)</td>
                <td class="right" style="font-weight:bold;">@rupiah($item->subtotal)</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Totals --}}
    <div class="totals">
        <div class="totals-box">
            <div class="total-row">
                <span>Subtotal ({{ $order->items->count() }} item)</span>
                <span>@rupiah($order->subtotal)</span>
            </div>
            <div class="total-row">
                <span>PPN (8%)</span>
                <span>@rupiah($order->tax)</span>
            </div>
            <div class="total-final">
                <span>Total Pembayaran</span>
                <span>@rupiah($order->total)</span>
            </div>
        </div>
    </div>

    {{-- Bank Transfer --}}
    @if($paymentMethod === 'bank_transfer' && in_array($order->status, ['pending', 'processing']))
    <div class="bank-box">
        <div class="bank-title">🏦 Instruksi Transfer Bank</div>
        <div class="bank-row"><span class="bank-key">Bank</span><span class="bank-val">BCA (Bank Central Asia)</span></div>
        <div class="bank-row"><span class="bank-key">Nama Rekening</span><span class="bank-val">GreenLife Plant Shop</span></div>
        <div class="bank-row"><span class="bank-key">Nomor Rekening</span><span class="bank-val">1234-5678-9012</span></div>
        <div class="bank-row"><span class="bank-key">Jumlah Transfer</span><span class="bank-val" style="color:#2ecc71;">@rupiah($order->total)</span></div>
        <div class="bank-row"><span class="bank-key">Berita Transfer</span><span class="bank-val">{{ $order->order_number }}</span></div>
        <div class="bank-note">⚠️ Sertakan nomor pesanan pada berita transfer. Pesanan diproses setelah pembayaran dikonfirmasi (1–2 hari kerja).</div>
    </div>
    @endif
</div>

{{-- Footer --}}
<div class="footer">
    <p>Terima kasih telah berbelanja di <strong>GreenLife</strong>! 🌿</p>
    <p style="margin-top:4px;">Pertanyaan? Hubungi kami di rayan050205@gmail.com atau +62 812-3456-7890</p>
    <p style="margin-top:4px;font-size:10px;color:#9ca3af;">Dokumen ini digenerate secara otomatis pada {{ now()->translatedFormat('d F Y, H:i') }}</p>
</div>
</body>
</html>
