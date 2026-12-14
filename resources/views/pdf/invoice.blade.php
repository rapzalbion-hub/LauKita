<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Nota Pesanan {{ $order->order_number }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; color: #402719; font-size: 12px; margin: 24px; }
        .header { border-bottom: 2px solid #8A5032; padding-bottom: 12px; margin-bottom: 16px; }
        .title { font-size: 18px; font-weight: bold; color: #8A5032; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #EADCCB; padding: 8px; text-align: left; }
        th { background: #FFF7EC; color: #402719; font-weight: bold; }
        .right { text-align: right; }
        .summary { margin-top: 16px; width: 320px; margin-left: auto; }
        .cancel-box { margin-top: 14px; padding: 10px 12px; border: 1px solid #FCA5A5; background: #FEF2F2; color: #7F1D1D; }
        .cancel-title { font-weight: bold; font-size: 13px; margin-bottom: 4px; color: #991B1B; }
    </style>
</head>
<body>
    @php
        $isCancelledOrRejected = in_array($order->status, ['dibatalkan', 'ditolak'], true)
            || filled($order->cancellation_reason)
            || $order->refund !== null;
        $cancelReason = $order->cancellation_reason ?: ($order->refund?->reason ?: null);
        $cancelledAt = $order->cancelled_at ?: $order->refund?->cancelled_at;
        $refundStatusLabel = match ($order->refund?->status) {
            'completed', 'processed' => 'Dana Sudah Dikembalikan',
            'pending', 'pending_refund' => 'Menunggu Pengembalian Dana',
            'no_refund', 'not_applicable' => 'Tidak Ada Pengembalian Dana (Non-Refundable)',
            default => $order->refund?->status ? ucfirst(str_replace('_', ' ', (string) $order->refund->status)) : null,
        };
    @endphp

    <div class="header">
        <div class="title">{{ \App\Models\Setting::getValue('business_name', 'LauKita Catering') }}</div>
        <div>{{ \App\Models\Setting::getValue('business_address', 'Bojonegoro') }} | WA: {{ \App\Models\Setting::getValue('business_whatsapp', '081234567801') }}</div>
        <h2 style="margin: 8px 0 0 0;">INVOICE / NOTA PESANAN: {{ $order->order_number }}</h2>
    </div>

    <p>
        <strong>Pelanggan:</strong> {{ $order->customer_name }} ({{ $order->customer_whatsapp }})<br>
        <strong>Alamat Pengiriman:</strong> {{ $order->delivery_address }} ({{ $order->delivery_area_name }})<br>
        <strong>Tanggal &amp; Jam Pengiriman:</strong> {{ $order->delivery_date->format('d/m/Y') }}, {{ $order->delivery_time }} WIB<br>
        <strong>Status Pesanan:</strong> {{ $order->status_label }} ({{ $order->payment_status_label }})
    </p>

    @if($isCancelledOrRejected)
        <div class="cancel-box">
            <div class="cancel-title">{{ $order->status === 'ditolak' ? 'PESANAN DITOLAK' : 'PESANAN DIBATALKAN' }}</div>
            @if($cancelledAt)
                <div><strong>Waktu:</strong> {{ $cancelledAt->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</div>
            @endif
            <div><strong>Alasan {{ $order->status === 'ditolak' ? 'Penolakan' : 'Pembatalan' }}:</strong> {{ $cancelReason ?: 'Tidak ada keterangan.' }}</div>
            @if($order->refund)
                <div style="margin-top: 4px;">
                    <strong>Status Refund:</strong> {{ $refundStatusLabel }}
                    @if($order->refund->refund_number)
                        ({{ $order->refund->refund_number }})
                    @endif
                </div>
                @if((float) $order->refund->refund_amount > 0)
                    <div>
                        <strong>Nominal Refund:</strong> Rp{{ number_format((float) $order->refund->refund_amount, 0, ',', '.') }} ({{ (int) $order->refund->refund_percentage }}%)
                        @if($order->refund->refund_method)
                            &middot; Metode: {{ strtoupper(str_replace('_', ' ', (string) $order->refund->refund_method)) }}
                        @endif
                        @if($order->refund->processed_at)
                            &middot; Diproses: {{ $order->refund->processed_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
                        @endif
                    </div>
                @endif
                @if($order->refund->notes)
                    <div><strong>Catatan Refund:</strong> {{ $order->refund->notes }}</div>
                @endif
            @endif
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th class="right">Jumlah</th>
                <th class="right">Harga Satuan</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td class="right">{{ $item->quantity }} {{ $item->unit }}</td>
                    <td class="right">Rp{{ number_format((float) $item->unit_price, 0, ',', '.') }}</td>
                    <td class="right">Rp{{ number_format((float) $item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="summary">
        <tr>
            <td>Subtotal</td>
            <td class="right">Rp{{ number_format((float) $order->subtotal, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Ongkos Kirim</td>
            <td class="right">{{ $order->shipping_fee > 0 ? 'Rp' . number_format((float) $order->shipping_fee, 0, ',', '.') : 'Gratis' }}</td>
        </tr>
        <tr>
            <td><strong>Total Pesanan</strong></td>
            <td class="right"><strong>Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}</strong></td>
        </tr>
        <tr>
            <td>DP ({{ (int) $order->dp_percentage }}%)</td>
            <td class="right">Rp{{ number_format((float) $order->dp_amount, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Sudah Dibayar</td>
            <td class="right">Rp{{ number_format((float) $order->paid_amount, 0, ',', '.') }}</td>
        </tr>
        @if((float) $order->refunded_amount > 0 || (float) ($order->refund?->refund_amount ?? 0) > 0)
            <tr>
                <td>Dana Refund ({{ $order->refund?->status === 'completed' ? 'Selesai' : 'Terjadwal' }})</td>
                <td class="right">Rp{{ number_format((float) ($order->refunded_amount > 0 ? $order->refunded_amount : $order->refund->refund_amount), 0, ',', '.') }}</td>
            </tr>
        @endif
        <tr>
            <td><strong>Sisa Pelunasan</strong></td>
            <td class="right"><strong>Rp{{ number_format((float) $order->remaining_amount, 0, ',', '.') }}</strong></td>
        </tr>
    </table>
</body>
</html>
