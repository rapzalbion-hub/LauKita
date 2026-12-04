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
    .reason-box { background: #fef2f2; border: 1px solid #fecaca; border-left: 4px solid #dc2626; padding: 16px 20px; margin: 20px 0; }
    .reason-box .label { font-size: 11px; text-transform: uppercase; color: #9ca3af; margin-bottom: 4px; }
    .reason-box .value { font-size: 14px; font-weight: 600; color: #dc2626; }
    .btn { display: block; width: fit-content; margin: 24px auto; background: #dc2626; color: #fff; padding: 14px 32px; text-decoration: none; font-weight: 700; }
    .footer { background: #f9fafb; padding: 20px 40px; text-align: center; font-size: 12px; color: #9ca3af; border-top: 1px solid #e5e7eb; }
    .steps { background: #f9fafb; padding: 16px 20px; margin: 20px 0; }
    .step { display: flex; align-items: flex-start; gap: 10px; margin-bottom: 8px; font-size: 13px; color: #555; }
    .step-num { background: #dc2626; color: #fff; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700; flex-shrink: 0; }
</style>
</head>
<body>
<div class="wrapper">
    <div class="header">
        <div class="brand">NOVUSNINE</div>
    </div>
    <div class="body">
        <div style="text-align:center; margin-bottom:24px;">
            <span style="font-size:50px;">❌</span>
        </div>
        <h1>Pembayaran Ditolak</h1>
        <p>Halo <strong>{{ $order->user->name }}</strong>,</p>
        <p>Maaf, pembayaran untuk pesanan <strong>{{ $order->invoice }}</strong> tidak dapat kami verifikasi.</p>

        <div class="reason-box">
            <div class="label">Alasan Penolakan</div>
            <div class="value">{{ $payment->rejection_reason ?? 'Bukti pembayaran tidak valid' }}</div>
        </div>

        <p><strong>Langkah selanjutnya:</strong></p>
        <div class="steps">
            <div class="step"><div class="step-num">1</div><div>Login ke akun NOVUSNINE kamu</div></div>
            <div class="step"><div class="step-num">2</div><div>Buka halaman detail pesanan <strong>{{ $order->invoice }}</strong></div></div>
            <div class="step"><div class="step-num">3</div><div>Upload ulang bukti pembayaran yang valid (foto jelas, nominal sesuai)</div></div>
        </div>

        <a href="{{ route('user.orders.show', $order) }}" class="btn">Upload Ulang Bukti Bayar</a>
        <p style="font-size:12px; color:#9ca3af; text-align:center;">Butuh bantuan? Hubungi admin via WhatsApp.</p>
    </div>
    <div class="footer">
        <p><strong>NOVUSNINE</strong> · Premium Streetwear</p>
        <p>Email ini dikirim otomatis. Jangan balas email ini.</p>
    </div>
</div>
</body>
</html>
