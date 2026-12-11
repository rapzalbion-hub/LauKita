<?php if (isset($component)) { $__componentOriginal895f6ef515592ffd4805667c75b9d7a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal895f6ef515592ffd4805667c75b9d7a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard-layout','data' => ['title' => 'Detail Pesanan','role' => 'karyawan']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('dashboard-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Detail Pesanan','role' => 'karyawan']); ?>
    <div class="space-y-5 p-4 sm:p-6">
        <a class="text-sm font-semibold text-terracotta-800" href="<?php echo e(route('employee.admin.orders.index')); ?>">← Pesanan & Pembayaran</a>
        <?php if(session('success')): ?><div class="rounded-lg bg-emerald-50 p-3 text-emerald-800"><?php echo e(session('success')); ?></div><?php endif; ?>
        <section class="card-surface p-5"><div class="flex flex-wrap justify-between gap-3"><div><p class="text-sm text-slate-500"><?php echo e($order->order_number); ?></p><h1 class="text-2xl font-extrabold"><?php echo e($order->customer_name); ?></h1><p><?php echo e($order->customer_whatsapp); ?> · <?php echo e($order->delivery_date->format('d M Y')); ?> <?php echo e($order->delivery_time); ?></p><p class="mt-2"><?php echo e($order->delivery_address); ?></p></div><div><p><?php echo e($order->status_label); ?></p><p><?php echo e($order->payment_status_label); ?></p><a class="btn-forest-outline mt-2 inline-block" href="<?php echo e(route('employee.admin.orders.invoice',$order)); ?>">Unduh invoice</a></div></div>
        <?php if(in_array($order->status,['menunggu_dp','dp_diverifikasi','dikonfirmasi'],true) && !$order->confirmed_at): ?><form method="POST" action="<?php echo e(route('employee.admin.orders.confirm',$order)); ?>" class="mt-4"><?php echo csrf_field(); ?><textarea name="notes" class="input-catering w-full" rows="2" placeholder="Catatan pemeriksaan opsional"></textarea><button class="btn-forest mt-2">Konfirmasi pesanan</button></form><?php endif; ?>
        <?php if(in_array($order->status,['menunggu_dp','dikonfirmasi'],true)): ?><form method="POST" action="<?php echo e(route('employee.admin.orders.reject',$order)); ?>" class="mt-3 flex flex-wrap gap-2"><?php echo csrf_field(); ?><input name="reason" minlength="5" maxlength="500" required class="input-catering min-w-64 flex-1" placeholder="Alasan penolakan pesanan"><button class="btn-forest-outline">Tolak pesanan</button></form><?php endif; ?>
        <?php if($errors->any()): ?><div class="mt-3 rounded bg-red-50 p-3 text-red-700"><?php echo e($errors->first()); ?></div><?php endif; ?>
        </section>
        <section class="card-surface p-5"><h2 class="mb-3 text-lg font-bold">Rincian produk</h2><?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="flex justify-between border-b py-2"><span><?php echo e($item->product_name); ?> × <?php echo e($item->quantity); ?> <?php echo e($item->unit); ?></span><span>Rp<?php echo e(number_format($item->subtotal,0,',','.')); ?></span></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <div class="mt-4 space-y-1 text-sm"><p>Subtotal Rp<?php echo e(number_format($order->subtotal,0,',','.')); ?></p><p>Ongkir Rp<?php echo e(number_format($order->shipping_fee,0,',','.')); ?></p><p class="font-bold">Total Rp<?php echo e(number_format($order->total_amount,0,',','.')); ?></p><p>DP 50% Rp<?php echo e(number_format($order->dp_amount,0,',','.')); ?></p><p>Dibayar Rp<?php echo e(number_format($order->paid_amount,0,',','.')); ?> · Sisa Rp<?php echo e(number_format($order->remaining_amount,0,',','.')); ?></p></div>
        </section>
        <section class="card-surface p-5"><h2 class="mb-3 text-lg font-bold">Riwayat pembayaran</h2><?php $__empty_1 = true; $__currentLoopData = $order->payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><article class="border-b py-3"><div class="flex flex-wrap justify-between gap-2"><div><strong><?php echo e(ucfirst($payment->transaction_type)); ?> · Rp<?php echo e(number_format($payment->amount,0,',','.')); ?></strong><p class="text-sm"><?php echo e($payment->verification_status); ?> · <?php echo e($payment->transaction_date->format('d M Y H:i')); ?></p><?php if($payment->notes): ?><p class="text-sm text-red-700"><?php echo e($payment->notes); ?></p><?php endif; ?></div><?php if($payment->proof_path): ?><a target="_blank" rel="noopener" href="<?php echo e(asset('storage/'.$payment->proof_path)); ?>">Buka bukti</a><?php endif; ?></div></article><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><p>Belum ada transaksi pembayaran.</p><?php endif; ?></section>
        <section class="card-surface p-5"><h2 class="mb-3 text-lg font-bold">Timeline status</h2><?php $__currentLoopData = $order->statusHistories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="border-l-2 border-terracotta-300 py-2 pl-4"><strong><?php echo e($history->label); ?></strong><p class="text-sm text-slate-600"><?php echo e($history->created_at->format('d M Y H:i')); ?> · <?php echo e($history->notes); ?></p></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></section>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal895f6ef515592ffd4805667c75b9d7a7)): ?>
<?php $attributes = $__attributesOriginal895f6ef515592ffd4805667c75b9d7a7; ?>
<?php unset($__attributesOriginal895f6ef515592ffd4805667c75b9d7a7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal895f6ef515592ffd4805667c75b9d7a7)): ?>
<?php $component = $__componentOriginal895f6ef515592ffd4805667c75b9d7a7; ?>
<?php unset($__componentOriginal895f6ef515592ffd4805667c75b9d7a7); ?>
<?php endif; ?>
<?php /**PATH C:\PROJECT\Katering\resources\views\employee\orders\show.blade.php ENDPATH**/ ?>