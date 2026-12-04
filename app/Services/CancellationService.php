<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Refund;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CancellationService
{
    public function __construct(
        protected OrderService $orderService
    ) {}

    public function calculateRefundPolicy(Order $order, ?Carbon $cancelledAt = null): array
    {
        $cancelDate = ($cancelledAt ? $cancelledAt->copy() : Carbon::now('Asia/Jakarta'))->startOfDay();
        $deliveryDate = Carbon::parse($order->delivery_date, 'Asia/Jakarta')->startOfDay();
        $daysBefore = (int) $cancelDate->diffInDays($deliveryDate, false);

        $paidAmount = (float) $order->paid_amount;
        $dpBasis = min($paidAmount, (float) $order->dp_amount > 0 ? (float) $order->dp_amount : $paidAmount);
        $excessOverDp = max(0.0, $paidAmount - $dpBasis);

        $h2MinDays = (int) Setting::getValue('cancellation_refundable_min_days', 2);
        $h2RefundPercent = (float) Setting::getValue('cancellation_h2_refund_percentage', 50);

        if ($daysBefore < 0) {
            throw ValidationException::withMessages([
                'cancellation' => 'Pesanan yang telah melewati tanggal pengiriman tidak dapat dibatalkan.',
            ]);
        }

        if ($daysBefore >= $h2MinDays) {
            $refundFromDp = round(($h2RefundPercent / 100) * $dpBasis, 2);
            $refundAmount = round($refundFromDp + $excessOverDp, 2);
            $refundPercentage = $paidAmount > 0 ? round(($refundAmount / $paidAmount) * 100, 2) : $h2RefundPercent;
        } else {
            // H-1 or H-0: DP cannot be refunded
            $refundAmount = round($excessOverDp, 2);
            $refundPercentage = 0.0;
        }

        return [
            'days_before_delivery' => $daysBefore,
            'dp_paid_amount' => round($paidAmount, 2),
            'refund_percentage' => $refundPercentage,
            'refund_amount' => $refundAmount,
            'is_refundable' => $refundAmount > 0,
        ];
    }

    public function cancelOrder(Order $order, string $reason, ?int $cancelledBy = null, ?Carbon $cancelledAt = null): Refund
    {
        if ($order->status === 'dibatalkan') {
            throw ValidationException::withMessages([
                'cancellation' => 'Pesanan ini sudah dibatalkan sebelumnya.',
            ]);
        }

        if ($order->status === 'selesai') {
            throw ValidationException::withMessages([
                'cancellation' => 'Pesanan yang sudah selesai tidak dapat dibatalkan.',
            ]);
        }

        $policy = $this->calculateRefundPolicy($order, $cancelledAt);

        return DB::transaction(function () use ($order, $reason, $cancelledBy, $cancelledAt, $policy) {
            $actorId = $cancelledBy ?? auth()->id();
            $timestamp = $cancelledAt ?? now();

            $refundStatus = $policy['refund_amount'] > 0 ? 'pending' : 'non_refundable';

            $refund = Refund::create([
                'refund_number' => 'REF-' . $timestamp->format('YmdHis') . '-' . strtoupper(Str::random(4)),
                'order_id' => $order->id,
                'cancelled_at' => $timestamp,
                'reason' => $reason,
                'cancelled_by' => $actorId,
                'days_before_delivery' => $policy['days_before_delivery'],
                'dp_paid_amount' => $policy['dp_paid_amount'],
                'refund_percentage' => $policy['refund_percentage'],
                'refund_amount' => $policy['refund_amount'],
                'status' => $refundStatus,
                'notes' => $policy['refund_amount'] > 0
                    ? "Pembatalan H-{$policy['days_before_delivery']}: berhak refund {$policy['refund_percentage']}% (Rp" . number_format($policy['refund_amount'], 0, ',', '.') . ').'
                    : "Pembatalan H-{$policy['days_before_delivery']}: DP tidak dapat dikembalikan sesuai kebijakan H-1.",
            ]);

            $paymentStatus = $order->payment_status;
            if ($policy['refund_amount'] > 0) {
                $paymentStatus = $policy['refund_amount'] >= (float) $order->paid_amount
                    ? 'refund_penuh'
                    : 'refund_sebagian';
            }

            $order->update([
                'status' => 'dibatalkan',
                'payment_status' => $paymentStatus,
                'cancelled_at' => $timestamp,
                'cancelled_by' => $actorId,
                'cancellation_reason' => $reason,
            ]);

            $this->orderService->syncScheduleBookedCount($order->delivery_date->toDateString());

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'dibatalkan',
                'label' => 'Pesanan dibatalkan',
                'notes' => "{$reason} ({$refund->notes})",
                'changed_by' => $actorId,
            ]);

            AuditLog::record(
                'order.cancelled',
                "Pesanan {$order->order_number} dibatalkan (H-{$policy['days_before_delivery']}). Refund: Rp" . number_format($policy['refund_amount'], 0, ',', '.'),
                $order
            );

            return $refund->fresh('order');
        });
    }

    public function markRefundCompleted(Refund $refund, array $data = []): Refund
    {
        return DB::transaction(function () use ($refund, $data) {
            $order = $refund->order;

            $refund->update([
                'status' => 'completed',
                'refund_method' => $data['refund_method'] ?? 'transfer_bank',
                'proof_path' => $data['proof_path'] ?? $refund->proof_path,
                'processed_by' => $data['processed_by'] ?? auth()->id(),
                'processed_at' => now(),
                'notes' => $data['notes'] ?? $refund->notes,
            ]);

            if ($order) {
                $order->update([
                    'refunded_amount' => $refund->refund_amount,
                    'payment_status' => (float) $refund->refund_amount >= (float) $order->paid_amount
                        ? 'refund_penuh'
                        : 'refund_sebagian',
                ]);
            }

            AuditLog::record(
                'refund.completed',
                "Pengembalian dana {$refund->refund_number} sebesar Rp" . number_format((float) $refund->refund_amount, 0, ',', '.') . ' telah diproses.',
                $refund
            );

            return $refund->fresh('order');
        });
    }
}
