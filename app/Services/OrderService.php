<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\DeliveryArea;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderQualityCheck;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\ProductionSchedule;
use App\Models\ProductionTask;
use App\Models\Setting;
use App\Models\User;
use App\Notifications\CateringDatabaseNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(
        protected HppCalculationService $hppService
    ) {}

    public function calculateCartSummary(array $cartItems, ?string $areaName = null): array
    {
        $subtotal = 0.0;
        $totalBoxes = 0;
        $totalTumpeng = 0;
        $totalHpp = 0.0;
        $normalizedItems = [];

        foreach ($cartItems as $item) {
            $product = ($item['product'] ?? null) instanceof Product
                ? $item['product']
                : Product::with(['recipes.ingredient.unit', 'category'])->findOrFail($item['product_id']);

            $qty = (int) ($item['quantity'] ?? 0);
            if ($qty <= 0) {
                continue;
            }

            $price = (float) $product->price;
            $unitHpp = (float) $product->estimated_hpp;
            if ($unitHpp <= 0) {
                $product = $this->hppService->recalculateProductHpp($product);
                $unitHpp = (float) $product->estimated_hpp;
            }

            $lineSubtotal = round($price * $qty, 2);
            $lineHpp = round($unitHpp * $qty, 2);

            if ($product->counts_toward_box_capacity) {
                $totalBoxes += $qty;
            } else {
                $totalTumpeng += $qty;
            }

            $subtotal += $lineSubtotal;
            $totalHpp += $lineHpp;

            $normalizedItems[] = [
                'product' => $product,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'unit' => $product->unit,
                'counts_toward_box_capacity' => (bool) $product->counts_toward_box_capacity,
                'min_order' => (int) $product->min_order,
                'quantity' => $qty,
                'unit_price' => $price,
                'unit_hpp_snapshot' => $unitHpp,
                'subtotal' => $lineSubtotal,
                'total_hpp_snapshot' => $lineHpp,
                'item_notes' => $item['notes'] ?? null,
            ];
        }

        $shippingFee = $this->calculateShippingFee($totalBoxes, $areaName, $totalTumpeng);
        $totalAmount = round($subtotal + $shippingFee, 2);
        $dpPercentage = (float) Setting::getValue('dp_percentage', 50);
        $dpAmount = round(($dpPercentage / 100) * $totalAmount, 2);
        $remainingAmount = round($totalAmount - $dpAmount, 2);

        return [
            'items' => $normalizedItems,
            'total_boxes' => $totalBoxes,
            'total_tumpeng' => $totalTumpeng,
            'subtotal' => round($subtotal, 2),
            'shipping_fee' => $shippingFee,
            'total_amount' => $totalAmount,
            'dp_percentage' => $dpPercentage,
            'dp_amount' => $dpAmount,
            'remaining_amount' => $remainingAmount,
            'total_hpp_snapshot' => round($totalHpp, 2),
        ];
    }

    public function calculateShippingFee(int $totalBoxes, ?string $areaName = null, int $totalTumpeng = 0): float
    {
        $area = null;
        if ($areaName) {
            $area = DeliveryArea::where('name', $areaName)->where('is_active', true)->first();
        }
        if (! $area) {
            $area = DeliveryArea::where('is_active', true)->first();
        }

        $defaultFee = $area ? (float) $area->shipping_fee : (float) Setting::getValue('default_shipping_fee', 20000);
        $freeMinBoxes = $area ? (int) $area->free_shipping_min_boxes : (int) Setting::getValue('free_shipping_min_boxes', 50);

        if ($totalBoxes === 0 && $totalTumpeng === 0) {
            return 0.0;
        }

        if ($totalBoxes >= $freeMinBoxes) {
            return 0.0;
        }

        return round($defaultFee, 2);
    }

    public function validateBusinessRules(array $summary, string $deliveryDateStr, ?Carbon $now = null): void
    {
        if (empty($summary['items'])) {
            throw ValidationException::withMessages([
                'items' => 'Keranjang pesanan tidak boleh kosong.',
            ]);
        }

        foreach ($summary['items'] as $item) {
            /** @var Product $product */
            $product = $item['product'];
            if (! $product->is_active) {
                throw ValidationException::withMessages([
                    'items' => "Produk {$product->name} sedang tidak aktif.",
                ]);
            }

            if (! $product->recipe_is_active || $product->recipes->isEmpty()) {
                throw ValidationException::withMessages([
                    'items' => "Resep {$product->name} belum tersedia atau sedang nonaktif, sehingga belum dapat dipesan.",
                ]);
            }

            if ($product->counts_toward_box_capacity) {
                if ($item['quantity'] < 1) {
                    throw ValidationException::withMessages([
                        'quantity' => "Jumlah pemesanan untuk {$product->name} minimal 1 {$product->unit}.",
                    ]);
                }
            } else {
                $minOrder = max(1, (int) $product->min_order);
                if ($item['quantity'] < $minOrder) {
                    throw ValidationException::withMessages([
                        'quantity' => "Minimum pemesanan untuk {$product->name} adalah {$minOrder} {$product->unit}.",
                    ]);
                }
            }
        }

        $totalBoxes = (int) $summary['total_boxes'];
        $minBoxOrder = (int) Setting::getValue('min_box_order', 20);
        if ($totalBoxes > 0 && $totalBoxes < $minBoxOrder) {
            throw ValidationException::withMessages([
                'quantity' => "Minimum total pemesanan paket box (Paket A - C) adalah {$minBoxOrder} box (boleh dicampur). Total saat ini baru {$totalBoxes} box.",
            ]);
        }

        $maxDailyBoxes = (int) Setting::getValue('max_daily_box_capacity', 300);

        if ($totalBoxes > $maxDailyBoxes) {
            throw ValidationException::withMessages([
                'quantity' => "Jumlah pesanan ({$totalBoxes} box) melebihi kapasitas produksi maksimum {$maxDailyBoxes} box per hari.",
            ]);
        }

        $today = ($now ? $now->copy() : Carbon::now('Asia/Jakarta'))->startOfDay();
        $deliveryDate = Carbon::parse($deliveryDateStr, 'Asia/Jakarta')->startOfDay();
        $diffDays = $today->diffInDays($deliveryDate, false);

        $thresholdBoxes = (int) Setting::getValue('lead_time_large_order_threshold', 100);
        $smallOrderLeadDays = (int) Setting::getValue('lead_time_small_order_days', 3);
        $largeOrderLeadDays = (int) Setting::getValue('lead_time_large_order_days', 7);

        if ($totalBoxes >= $thresholdBoxes) {
            if ($diffDays < $largeOrderLeadDays) {
                throw ValidationException::withMessages([
                    'delivery_date' => "Pesanan dengan jumlah {$thresholdBoxes} box atau lebih wajib dilakukan minimal {$largeOrderLeadDays} hari sebelum tanggal pengiriman.",
                ]);
            }
        } else {
            if ($diffDays < $smallOrderLeadDays) {
                throw ValidationException::withMessages([
                    'delivery_date' => "Pesanan kurang dari {$thresholdBoxes} box wajib dilakukan minimal {$smallOrderLeadDays} hari sebelum tanggal pengiriman.",
                ]);
            }
        }
    }

    public function getAvailableCapacityForDate(string $deliveryDateStr): array
    {
        $date = Carbon::parse($deliveryDateStr)->toDateString();
        $maxBoxes = (int) Setting::getValue('max_daily_box_capacity', 300);
        $maxTumpeng = (int) Setting::getValue('max_daily_tumpeng_capacity', 10);

        $bookedBoxes = (int) Order::whereDate('delivery_date', $date)
            ->whereNotIn('status', ['dibatalkan', 'ditolak'])
            ->sum('total_boxes');

        $bookedTumpeng = (int) Order::whereDate('delivery_date', $date)
            ->whereNotIn('status', ['dibatalkan', 'ditolak'])
            ->sum('total_tumpeng');

        return [
            'date' => $date,
            'max_boxes' => $maxBoxes,
            'booked_boxes' => $bookedBoxes,
            'remaining_boxes' => max(0, $maxBoxes - $bookedBoxes),
            'max_tumpeng' => $maxTumpeng,
            'booked_tumpeng' => $bookedTumpeng,
            'remaining_tumpeng' => max(0, $maxTumpeng - $bookedTumpeng),
        ];
    }

    public function createOrder(array $payload, ?Carbon $now = null): Order
    {
        $summary = $this->calculateCartSummary(
            $payload['items'] ?? [],
            $payload['delivery_area_name'] ?? 'Bojonegoro'
        );

        $this->validateBusinessRules($summary, $payload['delivery_date'], $now);

        return DB::transaction(function () use ($payload, $summary) {
            $deliveryDate = Carbon::parse($payload['delivery_date'])->toDateString();
            $maxBoxes = (int) Setting::getValue('max_daily_box_capacity', 300);
            $maxTumpeng = (int) Setting::getValue('max_daily_tumpeng_capacity', 10);

            $schedule = ProductionSchedule::whereDate('production_date', $deliveryDate)
                ->lockForUpdate()
                ->first();

            if (! $schedule) {
                try {
                    $schedule = ProductionSchedule::create([
                        'production_date' => $deliveryDate,
                        'max_box_capacity' => $maxBoxes,
                        'booked_boxes' => 0,
                        'max_tumpeng_capacity' => $maxTumpeng,
                        'booked_tumpeng' => 0,
                        'status' => 'scheduled',
                    ]);
                } catch (\Throwable) {
                    // Concurrent creation handled by re-query with lock
                }

                $schedule = ProductionSchedule::whereDate('production_date', $deliveryDate)
                    ->lockForUpdate()
                    ->firstOrFail();
            }

            $activeDateOrders = Order::whereDate('delivery_date', $deliveryDate)
                ->whereNotIn('status', ['dibatalkan', 'ditolak'])
                ->lockForUpdate()
                ->get(['id', 'total_boxes', 'total_tumpeng']);

            $currentBookedBoxes = (int) $activeDateOrders->sum('total_boxes');
            $currentBookedTumpeng = (int) $activeDateOrders->sum('total_tumpeng');

            $effectiveMaxBoxes = (int) $schedule->max_box_capacity ?: $maxBoxes;
            $effectiveMaxTumpeng = (int) $schedule->max_tumpeng_capacity ?: $maxTumpeng;

            if (($currentBookedBoxes + $summary['total_boxes']) > $effectiveMaxBoxes) {
                $remaining = max(0, $effectiveMaxBoxes - $currentBookedBoxes);
                throw ValidationException::withMessages([
                    'capacity' => "Kapasitas produksi box untuk tanggal {$deliveryDate} tidak mencukupi. Tersisa {$remaining} box dari kapasitas {$effectiveMaxBoxes} box.",
                ]);
            }

            if ($summary['total_tumpeng'] > 0 && ($currentBookedTumpeng + $summary['total_tumpeng']) > $effectiveMaxTumpeng) {
                $remainingTumpeng = max(0, $effectiveMaxTumpeng - $currentBookedTumpeng);
                throw ValidationException::withMessages([
                    'capacity' => "Kapasitas produksi tumpeng untuk tanggal {$deliveryDate} tidak mencukupi. Tersisa {$remainingTumpeng} paket.",
                ]);
            }

            $schedule->update([
                'booked_boxes' => $currentBookedBoxes + $summary['total_boxes'],
                'booked_tumpeng' => $currentBookedTumpeng + $summary['total_tumpeng'],
            ]);

            $this->ensureProductionTasksExist($schedule);

            $customer = Customer::updateOrCreate(
                ['whatsapp' => $payload['customer_whatsapp']],
                [
                    'user_id' => $payload['user_id'] ?? auth()->id(),
                    'name' => $payload['customer_name'],
                    'email' => $payload['customer_email'] ?? null,
                    'address' => $payload['delivery_address'],
                    'area_name' => $payload['delivery_area_name'] ?? 'Bojonegoro',
                ]
            );

            $area = DeliveryArea::where('name', $payload['delivery_area_name'] ?? 'Bojonegoro')->first();
            $orderNumber = $this->generateUniqueOrderNumber($deliveryDate);

            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => $payload['user_id'] ?? auth()->id(),
                'customer_id' => $customer->id,
                'delivery_area_id' => $area?->id,
                'customer_name' => $payload['customer_name'],
                'customer_whatsapp' => $payload['customer_whatsapp'],
                'customer_email' => $payload['customer_email'] ?? null,
                'delivery_address' => $payload['delivery_address'],
                'delivery_area_name' => $payload['delivery_area_name'] ?? 'Bojonegoro',
                'delivery_date' => $deliveryDate,
                'delivery_time' => $payload['delivery_time'] ?? '10:00',
                'total_boxes' => $summary['total_boxes'],
                'total_tumpeng' => $summary['total_tumpeng'],
                'subtotal' => $summary['subtotal'],
                'shipping_fee' => $summary['shipping_fee'],
                'total_amount' => $summary['total_amount'],
                'dp_percentage' => $summary['dp_percentage'],
                'dp_amount' => $summary['dp_amount'],
                'paid_amount' => 0,
                'refunded_amount' => 0,
                'remaining_amount' => $summary['total_amount'],
                'total_hpp_snapshot' => $summary['total_hpp_snapshot'],
                'status' => 'menunggu_dp',
                'payment_status' => 'belum_bayar',
                'notes' => $payload['notes'] ?? null,
            ]);

            foreach ($summary['items'] as $item) {
                /** @var Product $product */
                $product = $item['product'];
                $product->loadMissing('recipes.ingredient.unit');

                $recipeSnapshot = $product->recipes->map(fn ($r) => [
                    'ingredient_id' => $r->ingredient_id,
                    'ingredient_name' => $r->ingredient?->name,
                    'ingredient_unit_id' => $r->ingredient_unit_id ?: $r->ingredient?->ingredient_unit_id,
                    'quantity' => (float) $r->quantity,
                    'unit' => $r->unit?->symbol ?? $r->ingredient?->unit?->symbol,
                    'snapshot_unit_price' => (float) $r->snapshot_unit_price,
                    'subtotal_cost' => (float) $r->subtotal_cost,
                ])->values()->all();

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $item['product_name'],
                    'unit' => $item['unit'],
                    'counts_toward_box_capacity' => $item['counts_toward_box_capacity'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'unit_hpp_snapshot' => $item['unit_hpp_snapshot'],
                    'subtotal' => $item['subtotal'],
                    'total_hpp_snapshot' => $item['total_hpp_snapshot'],
                    'recipe_snapshot' => $recipeSnapshot,
                    'item_notes' => $item['item_notes'],
                ]);
            }

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'pesanan_dibuat',
                'label' => 'Pesanan dibuat',
                'notes' => 'Pesanan dibuat oleh pelanggan.',
                'changed_by' => $order->user_id,
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'menunggu_dp',
                'label' => 'Menunggu pembayaran DP 50%',
                'notes' => 'Menunggu pelanggan mengunggah bukti pembayaran DP.',
                'changed_by' => $order->user_id,
            ]);

            AuditLog::record(
                'order.created',
                "Pesanan baru {$order->order_number} dibuat oleh {$order->customer_name} ({$order->total_boxes} box)",
                $order
            );

            $owners = User::where('role', 'owner')->get();
            if ($owners->isNotEmpty()) {
                Notification::send($owners, new CateringDatabaseNotification(
                    'Pesanan Baru Masuk',
                    "Pesanan {$order->order_number} dari {$order->customer_name} untuk tanggal {$deliveryDate}.",
                    'pesanan_baru',
                    "/owner/orders/{$order->id}"
                ));
            }
            $orderAdmins = User::where('role', 'karyawan')->where('employee_type', 'admin_pesanan')->where('is_active', true)->get();
            if ($orderAdmins->isNotEmpty()) {
                Notification::send($orderAdmins, new CateringDatabaseNotification(
                    'Pesanan Baru Perlu Diperiksa',
                    "Pesanan {$order->order_number} dari {$order->customer_name} menunggu pemeriksaan Admin Pesanan.",
                    'pesanan_masuk',
                    '/employee/admin/orders'
                ));
            }
            if ($order->user) {
                $order->user->notify(new CateringDatabaseNotification('Pesanan berhasil dibuat', "Pesanan {$order->order_number} diterima dan menunggu pemeriksaan admin.", 'pesanan_dibuat', '/my-orders'));
            }

            return $order->fresh(['items', 'statusHistories', 'payments']);
        });
    }

    public function updateOrderStatus(Order $order, string $newStatus, ?string $notes = null, ?int $actorId = null): Order
    {
        if (in_array($newStatus, ['dalam_produksi', 'packing', 'siap_dikirim', 'dalam_pengiriman', 'terkirim', 'selesai'], true)
            && (! $order->confirmed_at || (float) $order->paid_amount < (float) $order->dp_amount)) {
            throw ValidationException::withMessages(['status' => 'Produksi dan pengiriman hanya dapat dimulai setelah pesanan dikonfirmasi dan DP terverifikasi.']);
        }
        if ($newStatus === 'siap_dikirim') {
            $qc = OrderQualityCheck::where('order_id', $order->id)->first();
            if (! $qc || $qc->result !== 'passed' || ! $qc->checked_at || ! collect(OrderQualityCheck::CHECKS)->every(fn ($field) => (bool) $qc->{$field})) {
                throw ValidationException::withMessages(['qc' => 'Checklist QC harus lengkap sebelum pesanan siap dikirim.']);
            }
        }
        if ($newStatus === 'selesai' && ($order->status !== 'terkirim' || (float) $order->remaining_amount > 0)) {
            throw ValidationException::withMessages(['status' => 'Pesanan hanya dapat selesai setelah terkirim dan seluruh pembayaran terverifikasi.']);
        }
        $updated = DB::transaction(function () use ($order, $newStatus, $notes, $actorId) {
            $oldStatus = $order->status;
            $labels = Order::statusLabels();

            $updateData = ['status' => $newStatus];
            if ($newStatus === 'dikonfirmasi' && ! $order->confirmed_at) {
                $updateData['confirmed_at'] = now();
            }
            if ($notes && auth()->user()?->isOwner()) {
                $updateData['owner_notes'] = $notes;
            }

            $order->update($updateData);

            if (in_array($newStatus, ['dibatalkan', 'ditolak'], true)) {
                $this->syncScheduleBookedCount($order->delivery_date->toDateString());
            }

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => $newStatus,
                'label' => $labels[$newStatus] ?? ucfirst(str_replace('_', ' ', $newStatus)),
                'notes' => $notes,
                'changed_by' => $actorId ?? auth()->id(),
            ]);

            AuditLog::record(
                'order.status_updated',
                "Status pesanan {$order->order_number} diubah dari {$oldStatus} menjadi {$newStatus}",
                $order,
                ['status' => $oldStatus],
                ['status' => $newStatus]
            );

            return $order->fresh(['items', 'statusHistories', 'payments']);
        });
        $notice = [
            'dalam_produksi' => ['Produksi dimulai', 'Pesanan Anda mulai diproduksi.'],
            'siap_dikirim' => ['Pesanan siap dikirim', 'Pesanan Anda selesai dikemas dan siap dikirim.'],
            'dalam_pengiriman' => ['Pesanan dikirim', 'Pesanan Anda sedang dalam perjalanan.'],
            'pengiriman_bermasalah' => ['Kendala pengiriman', $notes ?: 'Admin kami sedang menindaklanjuti kendala pengiriman.'],
            'selesai' => ['Pesanan selesai', 'Pesanan telah diterima dan pembayaran telah lunas.'],
            'ditolak' => ['Pesanan ditolak', $notes ?: 'Pesanan Anda ditolak. Silakan hubungi admin untuk informasi lebih lanjut.'],
        ][$newStatus] ?? null;
        if ($notice && $updated->user) {
            $updated->user->notify(new CateringDatabaseNotification($notice[0], $notice[1], 'status_pesanan', '/my-orders'));
        }

        return $updated;
    }

    public function returnOrderForQualityRework(Order $order, string $notes, ?int $actorId = null): Order
    {
        return DB::transaction(function () use ($order, $notes, $actorId) {
            $order = Order::lockForUpdate()->findOrFail($order->id);
            if (! in_array($order->status, ['packing', 'dalam_produksi'], true)) {
                throw ValidationException::withMessages(['order' => 'Pesanan ini tidak berada pada tahap yang dapat dikembalikan untuk perbaikan.']);
            }
            $oldStatus = $order->status;
            $order->update(['status' => 'dalam_produksi']);
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'dalam_produksi',
                'label' => 'QC perlu perbaikan · dikembalikan ke dapur',
                'notes' => $notes,
                'changed_by' => $actorId ?? auth()->id(),
            ]);
            AuditLog::record(
                'order.qc_rework_requested',
                "Pesanan {$order->order_number} dikembalikan untuk perbaikan QC",
                $order,
                ['status' => $oldStatus],
                ['status' => 'dalam_produksi', 'qc_notes' => $notes]
            );

            $chefs = User::where('role', 'juru_masak')->where('is_active', true)->get();
            if ($chefs->isNotEmpty()) {
                Notification::send($chefs, new CateringDatabaseNotification(
                    'Pesanan perlu perbaikan QC',
                    "{$order->order_number}: {$notes}",
                    'qc_perlu_perbaikan',
                    '/kitchen/dashboard?date='.$order->delivery_date->toDateString()
                ));
            }

            return $order->fresh(['items', 'qualityCheck', 'statusHistories']);
        });
    }

    public function confirmOrder(Order $order, ?string $notes = null, ?int $actorId = null): Order
    {
        return DB::transaction(function () use ($order, $notes, $actorId) {
            $order = Order::lockForUpdate()->findOrFail($order->id);
            if (! in_array($order->status, ['menunggu_dp', 'dp_diverifikasi', 'dikonfirmasi'], true)) {
                throw ValidationException::withMessages(['order' => 'Pesanan ini tidak dapat dikonfirmasi pada status saat ini.']);
            }
            if ($order->confirmed_at) {
                return $order->fresh(['items', 'statusHistories', 'payments']);
            }
            $verified = (float) $order->payments()->where('verification_status', 'verified')->sum('amount');
            $status = $verified >= (float) $order->dp_amount ? 'dp_diverifikasi' : 'dikonfirmasi';
            $order->update(['confirmed_at' => now(), 'status' => $status]);
            OrderStatusHistory::create(['order_id' => $order->id, 'status' => $status,
                'label' => $status === 'dp_diverifikasi' ? 'Pesanan dikonfirmasi dan DP terverifikasi' : 'Pesanan dikonfirmasi',
                'notes' => $notes, 'changed_by' => $actorId ?? auth()->id()]);
            AuditLog::record('order.confirmed', "Pesanan {$order->order_number} dikonfirmasi", $order);
            if ($order->user) {
                $order->user->notify(new CateringDatabaseNotification('Pesanan dikonfirmasi', "Pesanan {$order->order_number} telah dikonfirmasi.", 'pesanan_dikonfirmasi', '/my-orders'));
            }

            return $order->fresh(['items', 'statusHistories', 'payments']);
        });
    }

    public function syncScheduleBookedCount(string $deliveryDate): ProductionSchedule
    {
        $cleanDate = Carbon::parse($deliveryDate)->toDateString();
        $maxBoxes = (int) Setting::getValue('max_daily_box_capacity', 300);
        $maxTumpeng = (int) Setting::getValue('max_daily_tumpeng_capacity', 10);

        $schedule = ProductionSchedule::whereDate('production_date', $cleanDate)->first();
        if (! $schedule) {
            $schedule = ProductionSchedule::create([
                'production_date' => $cleanDate,
                'max_box_capacity' => $maxBoxes,
                'booked_boxes' => 0,
                'max_tumpeng_capacity' => $maxTumpeng,
                'booked_tumpeng' => 0,
                'status' => 'scheduled',
            ]);
        }

        $bookedBoxes = (int) Order::whereDate('delivery_date', $deliveryDate)
            ->whereNotIn('status', ['dibatalkan', 'ditolak'])
            ->sum('total_boxes');

        $bookedTumpeng = (int) Order::whereDate('delivery_date', $deliveryDate)
            ->whereNotIn('status', ['dibatalkan', 'ditolak'])
            ->sum('total_tumpeng');

        $schedule->update([
            'booked_boxes' => $bookedBoxes,
            'booked_tumpeng' => $bookedTumpeng,
        ]);

        $this->ensureProductionTasksExist($schedule);

        return $schedule;
    }

    public function ensureProductionTasksExist(ProductionSchedule $schedule): void
    {
        foreach (ProductionTask::defaultStages() as $stage) {
            ProductionTask::firstOrCreate(
                [
                    'production_schedule_id' => $schedule->id,
                    'stage_code' => $stage['code'],
                ],
                [
                    'stage_name' => $stage['name'],
                    'sort_order' => $stage['order'],
                    'is_completed' => false,
                ]
            );
        }
    }

    protected function generateUniqueOrderNumber(string $deliveryDate): string
    {
        $dateSegment = Carbon::parse($deliveryDate)->format('Ymd');
        $prefix = "ORD-{$dateSegment}-";

        $latestOrder = Order::withTrashed()
            ->where('order_number', 'like', "{$prefix}%")
            ->lockForUpdate()
            ->orderByDesc('order_number')
            ->first();

        $nextSeq = 1;
        if ($latestOrder) {
            $lastPart = substr($latestOrder->order_number, strlen($prefix));
            if (is_numeric($lastPart)) {
                $nextSeq = ((int) $lastPart) + 1;
            }
        }

        do {
            $candidate = $prefix.str_pad((string) $nextSeq, 4, '0', STR_PAD_LEFT);
            $exists = Order::withTrashed()->where('order_number', $candidate)->exists();
            if ($exists) {
                $nextSeq++;
            }
        } while ($exists);

        return $candidate;
    }
}
