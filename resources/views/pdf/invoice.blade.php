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
    </style>
</head>
<body>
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
        <tr>
            <td><strong>Sisa Pelunasan</strong></td>
            <td class="right"><strong>Rp{{ number_format((float) $order->remaining_amount, 0, ',', '.') }}</strong></td>
        </tr>
    </table>
</body>
</html>
