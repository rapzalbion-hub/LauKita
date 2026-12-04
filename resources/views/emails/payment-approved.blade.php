<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
    body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
    .wrapper { max-width: 600px; margin: 40px auto; background: #fff; }
    .header { background: #111; padding: 30px 40px; }
    .brand { color: #fff; font-size: 24px; font-weight: 900; letter-spacing: 0.3em; }
    .body { padding: 40px; }
    .icon { width: 60px; height: 60px; background: #d1fae5; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; }
    h1 { color: #111; font-size: 22px; text-align: center; margin-bottom: 12px; }
    p { color: #555; line-height: 1.6; font-size: 14px; }
    .info-box { background: #f9fafb; border: 1px solid #e5e7eb; border-left: 4px solid #10b981; padding: 16px 20px; margin: 20px 0; }
    .info-box .label { font-size: 11px; text-transform: uppercase; letter-spacing: 0.1em; color: #9ca3af; margin-bottom: 4px; }
    .info-box .value { font-size: 14px; font-weight: 600; color: #111; }
    .btn { display: block; width: fit-content; margin: 24px auto; background: #dc2626; color: #fff; padding: 14px 32px; text-decoration: none; font-weight: 700; letter-spacing: 0.05em; }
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
            <div style="width:60px;height:60px;background:#d1fae5;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;">
                <span style="font-size:28px;">✅</span>
            </div>
        </div>
        <h1>Pembayaran Disetujui!</h1>
        <p>Halo <strong>{{ $order->user->name }}</strong>,</p>
        <p>Pembayaran kamu untuk pesanan berikut telah <strong>diverifikasi dan disetujui</strong> oleh tim kami.</p>

        <div class="info-box">
            <div class="label">Invoice</div>
            <div class="value">{{ $order->invoice }}</div>
        </div>
        <div class="info-box">
            <div class="label">Status Pembayaran</div>
            <div class="value" style="color:#10b981;">✓ Disetujui</div>
        </div>
        <div class="info-box">
            <div class="label">Total Pesanan</div>
            <div class="value">{{ $order->formatted_total }}</div>
        </div>
        @if($order->payment_type === 'dp')
        <div class="info-box">
            <div class="label">Sisa Pelunasan</div>
            <div class="value" style="color:#dc2626;">{{ $order->formatted_remaining }}</div>
        </div>
        <p>Jangan lupa selesaikan pelunasan sebelum <strong>{{ $order->deadline_payment?->format('d M Y') }}</strong>.</p>
        @else
        <p>Pesananmu sekarang <strong>sedang dalam proses produksi</strong>. Kami akan memberitahu kamu ketika pesanan dikirim.</p>
        @endif

        <a href="{{ route('user.orders.show', $order) }}" class="btn">Lihat Detail Pesanan</a>
        <p style="text-align:center; font-size:12px; color:#9ca3af;">Butuh bantuan? Hubungi kami via WhatsApp.</p>
    </div>
    <div class="footer">
        <p><strong>NOVUSNINE</strong> · Premium Streetwear</p>
        <p>Email ini dikirim otomatis. Jangan balas email ini.</p>
    </div>
</div>
</body>
</html>
