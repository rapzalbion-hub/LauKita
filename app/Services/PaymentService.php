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
            $type = $data['transaction_type'] ?? ($order->paid_amount <= 0 ? 'dp' : 'pelunasan');
            $amount = isset($data['amount']) && (float) $data['amount'] > 0
                ? round((float) $data['amount'], 2)
                : ($type === 'dp' ? (float) $order->dp_amount : (float) $order->remaining_amount);

            $autoVerify = (bool) ($data['auto_verify'] ?? false);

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
        return DB::transaction(function () use ($payment, $approved, $notes, $verifierId) {
            $order = Order::lockForUpdate()->findOrFail($payment->order_id);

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
        if (in_array($order->status, ['pesanan_dibuat', 'menunggu_dp'], true) && $verifiedPaid >= $dpAmount) {
            $newOrderStatus = 'dp_diverifikasi';
        }

        $order->update([
            'paid_amount' => round($verifiedPaid, 2),
            'remaining_amount' => $remaining,
            'payment_status' => $paymentStatus,
            'status' => $newOrderStatus,
        ]);

        if ($latestPayment) {
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => $newOrderStatus,
                'label' => $paymentStatus === 'lunas' ? 'Pembayaran Lunas Terverifikasi' : 'DP Terverifikasi',
                'notes' => "Pembayaran {$latestPayment->payment_number} sebesar Rp" . number_format((float) $latestPayment->amount, 0, ',', '.') . ' telah diverifikasi.',
                'changed_by' => $latestPayment->verified_by ?? auth()->id(),
            ]);
        }

        return $order->fresh();
    }
}
