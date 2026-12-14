<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\User;
use App\Notifications\CateringDatabaseNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

class PaymentService
{
    public function submitPayment(Order $order, array $data): Payment
    {
        return DB::transaction(function () use ($order, $data) {
            $autoVerify = (bool) ($data['auto_verify'] ?? false);
            if (! $autoVerify && in_array($order->status, ['dibatalkan', 'ditolak', 'selesai'], true)) {
                throw \Illuminate\Validation\ValidationException::withMessages(['payment' => 'Pesanan ini tidak menerima pembayaran baru.']);
            }
            $hasRejectedPayment = $order->payments()->where('verification_status', 'rejected')->exists();
            if (! $autoVerify && ! $order->confirmed_at && ! $hasRejectedPayment) {
                throw \Illuminate\Validation\ValidationException::withMessages(['payment' => 'Pembayaran dapat dilakukan setelah Admin Pesanan mengonfirmasi pesanan.']);
            }
            if (! $autoVerify && $order->payments()->where('verification_status', 'pending')->exists()) {
                throw \Illuminate\Validation\ValidationException::withMessages(['payment' => 'Bukti pembayaran sebelumnya masih menunggu verifikasi.']);
            }
            $type = $autoVerify
                ? ($data['transaction_type'] ?? 'pelunasan')
                : ((float) $order->paid_amount < (float) $order->dp_amount ? 'dp' : 'pelunasan');
            // Customer uploads cannot change the required DP or settlement amount from the browser.
            $amount = $autoVerify && isset($data['amount'])
                ? round((float) $data['amount'], 2)
                : round($type === 'dp'
                    ? max(0, (float) $order->dp_amount - (float) $order->paid_amount)
                    : (float) $order->remaining_amount, 2);
            if ($amount <= 0) {
                throw \Illuminate\Validation\ValidationException::withMessages(['payment' => 'Tidak ada tagihan yang perlu dibayar.']);
            }
            if (! $autoVerify && blank($data['proof_path'] ?? null)) {
                throw \Illuminate\Validation\ValidationException::withMessages(['proof_file' => 'Bukti pembayaran wajib diunggah.']);
            }

            $payment = Payment::create([
                'payment_number' => 'PAY-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4)),
                'order_id' => $order->id,
                'transaction_date' => $data['transaction_date'] ?? now(),
                'amount' => $amount,
                'transaction_type' => $type,
                'payment_method' => $data['payment_method'] ?? 'transfer_bank',
                'sender_bank' => $data['sender_bank'] ?? null,
                'proof_path' => $data['proof_path'] ?? null,
                'verification_status' => $autoVerify ? 'verified' : 'pending',
                'verified_by' => $autoVerify ? ($data['verified_by'] ?? auth()->id()) : null,
                'verified_at' => $autoVerify ? now() : null,
                'notes' => $data['notes'] ?? null,
            ]);

            if ($autoVerify) {
                $this->recalculateOrderPaymentTotals($order, $payment);
            } else {
                if ($order->payment_status === 'belum_bayar') {
                    $order->update([
                        'payment_status' => 'dp_menunggu_verifikasi',
                    ]);
                }

                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'status' => $order->status,
                    'label' => 'Bukti pembayaran diunggah',
                    'notes' => "Bukti pembayaran {$type} sebesar Rp" . number_format($amount, 0, ',', '.') . ' menunggu verifikasi Owner.',
                    'changed_by' => auth()->id(),
                ]);

                $owners = User::where('role', 'owner')->get();
                if ($owners->isNotEmpty()) {
                    Notification::send($owners, new CateringDatabaseNotification(
                        'Pembayaran Masuk Menunggu Verifikasi',
                        "Pembayaran {$payment->payment_number} untuk pesanan {$order->order_number} menunggu verifikasi.",
                        'pembayaran_masuk',
                        "/owner/orders/{$order->id}"
                    ));
                }
                $orderAdmins = User::where('role', 'karyawan')->where('employee_type', 'admin_pesanan')->where('is_active', true)->get();
                if ($orderAdmins->isNotEmpty()) {
                    Notification::send($orderAdmins, new CateringDatabaseNotification(
                        'Bukti Pembayaran Menunggu Verifikasi',
                        "Pembayaran {$payment->payment_number} untuk pesanan {$order->order_number} perlu diperiksa.",
                        'pembayaran_masuk',
                        "/employee/admin/orders/{$order->id}"
                    ));
                }
            }

            AuditLog::record(
                'payment.submitted',
                "Transaksi pembayaran {$payment->payment_number} ({$type}) dicatat untuk pesanan {$order->order_number}",
                $payment
            );

            return $payment->fresh('order');
        });
    }

    public function verifyPayment(Payment $payment, bool $approved = true, ?string $notes = null, ?int $verifierId = null): Payment
    {
        if (! $approved && blank($notes)) {
            throw \Illuminate\Validation\ValidationException::withMessages(['notes' => 'Alasan penolakan wajib diisi.']);
        }
        return DB::transaction(function () use ($payment, $approved, $notes, $verifierId) {
            $order = Order::lockForUpdate()->findOrFail($payment->order_id);
            if (in_array($order->status, ['dibatalkan', 'ditolak'], true)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'payment' => 'Pembayaran tidak dapat diverifikasi karena pesanan ini sudah dibatalkan atau ditolak.',
                ]);
            }
            if ($payment->verification_status !== 'pending') {
                throw \Illuminate\Validation\ValidationException::withMessages(['payment' => 'Pembayaran ini sudah diverifikasi sebelumnya.']);
            }

            $payment->update([
                'verification_status' => $approved ? 'verified' : 'rejected',
                'verified_by' => $verifierId ?? auth()->id(),
                'verified_at' => now(),
                'notes' => $notes ?: $payment->notes,
            ]);

            if ($approved) {
                $this->recalculateOrderPaymentTotals($order, $payment);
            } else {
                $verifiedTotal = (float) $order->payments()->where('verification_status', 'verified')->sum('amount');
                if ($verifiedTotal <= 0) {
                    $order->update(['payment_status' => 'belum_bayar']);
                }

                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'status' => $order->status,
                    'label' => 'Bukti pembayaran ditolak',
                    'notes' => $notes ?: 'Bukti pembayaran tidak valid, silakan unggah ulang.',
                    'changed_by' => $verifierId ?? auth()->id(),
                ]);
            }

            AuditLog::record(
                $approved ? 'payment.verified' : 'payment.rejected',
                ($approved ? 'Verifikasi' : 'Penolakan') . " pembayaran {$payment->payment_number} pada pesanan {$order->order_number}",
                $payment
            );

            if ($order->user) {
                $title = $approved ? 'Pembayaran diterima' : 'Pembayaran ditolak';
                $message = $approved
                    ? "Pembayaran {$payment->payment_number} untuk pesanan {$order->order_number} berhasil diverifikasi."
                    : "Pembayaran {$payment->payment_number} ditolak. Alasan: {$notes}";
                $order->user->notify(new CateringDatabaseNotification($title, $message, $approved ? 'pembayaran_diterima' : 'pembayaran_ditolak', '/my-orders'));
            }

            return $payment->fresh('order');
        });
    }

    public function recalculateOrderPaymentTotals(Order $order, ?Payment $latestPayment = null): Order
    {
        $verifiedPaid = (float) $order->payments()
            ->where('verification_status', 'verified')
            ->whereIn('transaction_type', ['dp', 'tambahan', 'pelunasan'])
            ->sum('amount');

        $totalAmount = (float) $order->total_amount;
        $dpAmount = (float) $order->dp_amount;
        $remaining = max(0.0, round($totalAmount - $verifiedPaid, 2));

        $paymentStatus = 'belum_bayar';
        if ($verifiedPaid >= $totalAmount && $totalAmount > 0) {
            $paymentStatus = 'lunas';
        } elseif ($verifiedPaid >= $dpAmount && $dpAmount > 0) {
            $paymentStatus = $verifiedPaid > $dpAmount ? 'sebagian_dibayar' : 'dp_terverifikasi';
        } elseif ($verifiedPaid > 0) {
            $paymentStatus = 'sebagian_dibayar';
        }

        $newOrderStatus = $order->status;
        $confirmedAt = $order->confirmed_at;
        $autoConfirmed = false;
        if (in_array($order->status, ['pesanan_dibuat', 'menunggu_dp', 'dikonfirmasi'], true) && $verifiedPaid >= $dpAmount && $dpAmount > 0) {
            $newOrderStatus = 'dp_diverifikasi';
            if (! $confirmedAt) {
                $confirmedAt = now();
                $autoConfirmed = true;
            }
        }
        if ($order->status === 'terkirim' && $remaining <= 0) {
            $newOrderStatus = 'selesai';
        }

        $previousStatus = $order->status;
        $order->update([
            'paid_amount' => round($verifiedPaid, 2),
            'remaining_amount' => $remaining,
            'payment_status' => $paymentStatus,
            'status' => $newOrderStatus,
            'confirmed_at' => $confirmedAt,
        ]);

        if ($latestPayment) {
            $historyLabel = $paymentStatus === 'lunas'
                ? ($autoConfirmed ? 'Pelunasan Terverifikasi & Masuk Dapur' : 'Pembayaran Lunas Terverifikasi')
                : ($autoConfirmed ? 'DP Terverifikasi & Masuk Dapur' : 'DP Terverifikasi');

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => $newOrderStatus,
                'label' => $historyLabel,
                'notes' => "Pembayaran {$latestPayment->payment_number} sebesar Rp" . number_format((float) $latestPayment->amount, 0, ',', '.') . ($autoConfirmed ? ' telah diverifikasi; pesanan otomatis dikonfirmasi dan diteruskan ke dapur.' : ' telah diverifikasi.'),
                'changed_by' => $latestPayment->verified_by ?? auth()->id(),
            ]);
        }

        if ($autoConfirmed) {
            AuditLog::record(
                'order.confirmed',
                "Pesanan {$order->order_number} otomatis dikonfirmasi ke dapur saat verifikasi DP",
                $order
            );

            $chefs = User::where('role', 'juru_masak')->where('is_active', true)->get();
            if ($chefs->isNotEmpty()) {
                Notification::send($chefs, new CateringDatabaseNotification(
                    'Pesanan baru siap dimasak',
                    "Pesanan {$order->order_number} ({$order->total_boxes} box) sudah terverifikasi DP dan masuk jadwal produksi.",
                    'pesanan_dikonfirmasi',
                    '/kitchen'
                ));
            }
        }

        if ($previousStatus !== 'selesai' && $newOrderStatus === 'selesai' && $order->user) {
            $order->user->notify(new CateringDatabaseNotification('Pesanan selesai', "Pesanan {$order->order_number} telah diterima dan seluruh pembayaran telah lunas.", 'pesanan_selesai', '/my-orders'));
        }

        return $order->fresh();
    }
}
