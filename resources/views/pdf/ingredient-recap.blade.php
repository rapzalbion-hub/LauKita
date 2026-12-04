<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Kebutuhan Bahan {{ $recap['production_date'] }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; color: #0f172a; font-size: 12px; margin: 24px; }
        .header { border-bottom: 2px solid #14532d; padding-bottom: 10px; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; }
        th { background: #f1f5f9; }
        .right { text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h2 style="margin:0;color:#14532d;">REKAP KEBUTUHAN BAHAN PRODUKSI</h2>
        <div>Tanggal Produksi: {{ $recap['production_date'] }} | Total Produksi: {{ $recap['total_boxes'] }} Kotak ({{ $recap['total_orders'] }} Pesanan)</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>SKU</th>
                <th>Nama Bahan</th>
                <th class="right">Total Kebutuhan</th>
                <th class="right">Stok Tersedia</th>
                <th class="right">Kekurangan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recap['ingredients'] as $ing)
                <tr>
                    <td>{{ $ing['sku'] }}</td>
                    <td>{{ $ing['name'] }}</td>
                    <td class="right">{{ $ing['required_quantity'] }} {{ $ing['unit'] }}</td>
                    <td class="right">{{ $ing['available_stock'] }} {{ $ing['unit'] }}</td>
                    <td class="right">{{ $ing['shortage_quantity'] }} {{ $ing['unit'] }}</td>
                    <td>{{ $ing['status_label'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
