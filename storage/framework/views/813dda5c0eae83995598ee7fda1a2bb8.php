<?php if (isset($component)) { $__componentOriginal895f6ef515592ffd4805667c75b9d7a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal895f6ef515592ffd4805667c75b9d7a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard-layout','data' => ['title' => 'Administrasi Pesanan dan Pembayaran','role' => 'karyawan']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('dashboard-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Administrasi Pesanan dan Pembayaran','role' => 'karyawan']); ?>
    <div class="space-y-6 p-4 sm:p-6">
        <header><p class="text-sm font-semibold text-terracotta-700">Admin Pesanan dan Pembayaran</p><h1 class="text-2xl font-extrabold">Pesanan & Pembayaran</h1></header>
        <?php if(session('success')): ?><div class="rounded-lg bg-emerald-50 p-3 text-emerald-800"><?php echo e(session('success')); ?></div><?php endif; ?>
        <section class="card-surface p-4"><h2 class="mb-3 text-lg font-bold">Bukti pembayaran menunggu verifikasi</h2>
            <div class="space-y-3">
                <?php $__empty_1 = true; $__currentLoopData = $pendingPayments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <article class="rounded-xl border border-slate-200 p-4"><div class="flex flex-wrap justify-between gap-3"><div><a class="font-bold text-terracotta-800" href="<?php echo e(route('employee.admin.orders.show', $payment->order)); ?>"><?php echo e($payment->order->order_number); ?></a><p><?php echo e($payment->order->customer_name); ?> · <?php echo e(ucfirst($payment->transaction_type)); ?> · Rp<?php echo e(number_format($payment->amount,0,',','.')); ?></p></div>
                    <?php if($payment->proof_path): ?><a class="btn-forest-outline" target="_blank" rel="noopener" href="<?php echo e(asset('storage/'.$payment->proof_path)); ?>">Lihat bukti</a><?php endif; ?></div>
                    <div class="mt-3 flex flex-wrap gap-2"><form method="POST" action="<?php echo e(route('employee.admin.payments.verify',$payment)); ?>"><?php echo csrf_field(); ?><input type="hidden" name="action" value="approve"><button class="btn-forest">Verifikasi pembayaran</button></form>
                    <form method="POST" action="<?php echo e(route('employee.admin.payments.verify',$payment)); ?>" class="flex flex-wrap gap-2"><?php echo csrf_field(); ?><input type="hidden" name="action" value="reject"><input name="notes" required minlength="5" maxlength="500" class="input-catering" placeholder="Alasan penolakan"><button class="btn-forest-outline">Tolak bukti</button></form></div></article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><p class="text-slate-600">Tidak ada bukti pembayaran yang menunggu verifikasi.</p><?php endif; ?>
            </div>
        </section>
        <section class="card-surface p-4"><h2 class="mb-3 text-lg font-bold">Daftar pesanan</h2>
            <form method="GET" class="mb-4 flex flex-wrap gap-2"><input name="q" value="<?php echo e(request('q')); ?>" class="input-catering" placeholder="Cari nomor, nama, WhatsApp"><select name="status" class="input-catering"><option value="">Semua status</option><?php $__currentLoopData = $statusLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($key); ?>" <?php if(request('status')===$key): echo 'selected'; endif; ?>><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select><button class="btn-forest-outline">Filter</button></form>
            <div class="overflow-x-auto"><table class="w-full min-w-[780px] text-left text-sm"><thead><tr class="border-b text-slate-600"><th class="p-3">Pesanan</th><th class="p-3">Pelanggan</th><th class="p-3">Pengiriman</th><th class="p-3">Total</th><th class="p-3">Status</th><th class="p-3"></th></tr></thead><tbody>
            <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr class="border-b border-slate-100"><td class="p-3 font-bold"><?php echo e($order->order_number); ?></td><td class="p-3"><?php echo e($order->customer_name); ?><br><?php echo e($order->customer_whatsapp); ?></td><td class="p-3"><?php echo e($order->delivery_date->format('d M Y')); ?><br><?php echo e($order->total_boxes); ?> box</td><td class="p-3">Rp<?php echo e(number_format($order->total_amount,0,',','.')); ?><br><span class="text-xs text-slate-500">Sisa Rp<?php echo e(number_format($order->remaining_amount,0,',','.')); ?></span></td><td class="p-3"><?php echo e($order->status_label); ?><br><?php echo e($order->payment_status_label); ?></td><td class="p-3"><a class="btn-forest-outline" href="<?php echo e(route('employee.admin.orders.show',$order)); ?>">Detail</a></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody></table></div><?php echo e($orders->links()); ?>

        </section>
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
<?php /**PATH C:\PROJECT\Katering\resources\views\employee\orders\index.blade.php ENDPATH**/ ?>