<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
    .wrapper { max-width: 600px; margin: 40px auto; background: #fff; }
    .header { background: #111; padding: 30px 40px; }
    .brand { color: #fff; font-size: 24px; font-weight: 900; letter-spacing: 0.3em; }
    .body { padding: 40px; }
    h1 { color: #111; font-size: 22px; text-align: center; margin-bottom: 12px; }
    p { color: #555; line-height: 1.6; font-size: 14px; }
    .info-box { background: #f9fafb; border: 1px solid #e5e7eb; border-left: 4px solid #3b82f6; padding: 16px 20px; margin: 12px 0; }
    .label { font-size: 11px; text-transform: uppercase; color: #9ca3af; margin-bottom: 4px; }
    .value { font-size: 14px; font-weight: 600; color: #111; }
    .resi { font-size: 20px; font-weight: 900; color: #111; font-family: monospace; letter-spacing: 0.1em; }
    .btn { display: block; width: fit-content; margin: 24px auto; background: #dc2626; color: #fff; padding: 14px 32px; text-decoration: none; font-weight: 700; }
    .footer { background: #f9fafb; padding: 20px 40px; text-align: center; font-size: 12px; color: #9ca3af; border-top: 1px solid #e5e7eb; }
</style>
</head>
<body>
<div class="wrapper">
    <div class="header">
        <div class="brand">NOVUSNINE</div>
    </div>
    <div class="body">
        <div style="text-align:center; margin-bottom:24px;">
            <span style="font-size:50px;">🚚</span>
        </div>
        <h1>Pesananmu Dikirim!</h1>
        <p>Halo <strong>{{ $order->user->name }}</strong>,</p>
        <p>Kabar baik! Pesananmu <strong>{{ $order->invoice }}</strong> sudah dalam perjalanan menuju alamatmu.</p>

        <div class="info-box">
            <div class="label">Nomor Resi</div>
            <div class="resi">{{ $order->tracking_number ?? '-' }}</div>
        </div>
        <div class="info-box">
            <div class="label">Kurir Pengiriman</div>
            <div class="value">{{ strtoupper($order->courier ?? '-') }}</div>
        </div>
        <div class="info-box">
            <div class="label">Alamat Tujuan</div>
            <div class="value">
                {{ $order->shipping_address['address'] ?? '' }},
                {{ $order->shipping_address['city'] ?? '' }},
                {{ $order->shipping_address['province'] ?? '' }}
            </div>
        </div>

        <p style="text-align:center; color:#9ca3af; font-size:13px; margin-top:16px;">
            Estimasi tiba: <strong>2–5 hari kerja</strong>
        </p>

        <a href="{{ route('user.orders.show', $order) }}" class="btn">Cek Status Pesanan</a>
    </div>
    <div class="footer">
        <p><strong>NOVUSNINE</strong> · Premium Streetwear</p>
        <p>Email ini dikirim otomatis. Jangan balas email ini.</p>
    </div>
</div>
</body>
</html>
