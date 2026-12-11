<?php if (isset($component)) { $__componentOriginalfcad64dfa01b029ba835611407e96dec = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfcad64dfa01b029ba835611407e96dec = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.customer-layout','data' => ['title' => 'Pembayaran DP - ' . $order->order_number]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('customer-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Pembayaran DP - ' . $order->order_number)]); ?>
    <div class="mx-auto max-w-2xl px-4 py-8 sm:px-6">
        <!-- Card Pembayaran Pesanan sesuai Prototype Pembayaran DP -->
        <div class="card-surface p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-200 pb-4">
                <div>
                    <h1 class="text-xl font-extrabold text-slate-900">Pembayaran Pesanan</h1>
                    <p class="mt-0.5 break-all text-sm font-semibold text-slate-600">No. Pesanan: <strong class="text-slate-900"><?php echo e($order->order_number); ?></strong></p>
                </div>
                <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $order->payment_status,'label' => $order->payment_status_label]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($order->payment_status),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($order->payment_status_label)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $attributes = $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $component = $__componentOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
            </div>

            <!-- Status Banner -->
            <div class="mt-4 flex items-start gap-2.5 rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm font-bold text-amber-950">
                <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'clock','class' => 'h-5 w-5 text-amber-800 shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'clock','class' => 'h-5 w-5 text-amber-800 shrink-0']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
                <span class="min-w-0 break-words">
                    <?php if($order->payment_status === 'lunas'): ?>
                        Pembayaran telah lunas dan diverifikasi
                    <?php elseif($order->payment_status === 'dp_terverifikasi'): ?>
                        DP 50% telah diterima &amp; diverifikasi. Silakan lunasi sisa Rp<?php echo e(number_format((float) $order->remaining_amount, 0, ',', '.')); ?>

                    <?php elseif($order->payment_status === 'dp_menunggu_verifikasi'): ?>
                        Bukti pembayaran sedang menunggu verifikasi Admin Pesanan
                    <?php else: ?>
                        Menunggu Pembayaran DP (<?php echo e((int) $order->dp_percentage); ?>%)
                    <?php endif; ?>
                </span>
            </div>

            <!-- Nominal Total & DP sesuai Prototype -->
            <div class="mt-5 grid grid-cols-1 gap-4 rounded-xl border border-slate-200 bg-cream-50 p-4 sm:grid-cols-2">
                <div>
                    <span class="block text-xs font-bold uppercase tracking-wider text-slate-600">Total Pesanan</span>
                    <span class="mt-1 block break-words text-2xl font-extrabold text-slate-900 tabular-nums">
                        Rp<?php echo e(number_format((float) $order->total_amount, 0, ',', '.')); ?>

                    </span>
                    <span class="mt-0.5 block text-xs text-slate-600">
                        Subtotal Rp<?php echo e(number_format((float) $order->subtotal, 0, ',', '.')); ?> + Ongkir <?php echo e($order->shipping_fee > 0 ? 'Rp' . number_format((float) $order->shipping_fee, 0, ',', '.') : 'Gratis'); ?>

                    </span>
                </div>

                <div>
                    <span class="block text-xs font-bold uppercase tracking-wider text-forest-800">DP (<?php echo e((int) $order->dp_percentage); ?>%)</span>
                    <span class="mt-1 block break-words text-2xl font-extrabold text-forest-700 tabular-nums">
                        Rp<?php echo e(number_format((float) $order->dp_amount, 0, ',', '.')); ?>

                    </span>
                    <span class="mt-0.5 block text-xs text-slate-600">
                        Sisa Pelunasan: Rp<?php echo e(number_format((float) $order->remaining_amount, 0, ',', '.')); ?>

                    </span>
                </div>
            </div>

            <!-- Informasi Rekening & QRIS -->
            <div class="mt-5 rounded-xl border border-slate-200 bg-white p-4 text-sm">
                <p class="font-bold text-slate-900">Informasi Rekening &amp; QRIS Resmi:</p>
                <p class="mt-1 break-words text-slate-700"><?php echo e(\App\Models\Setting::getValue('bank_accounts', 'BCA 4120987654 a.n. LauKita Catering')); ?></p>
                <p class="mt-0.5 text-xs text-slate-600">QRIS: <?php echo e(\App\Models\Setting::getValue('qris_merchant_name', 'LAUKITA CATERING BOJONEGORO')); ?></p>
            </div>

            <!-- Form Upload Bukti Pembayaran -->
            <?php if(!$order->confirmed_at): ?>
                <div class="mt-6 rounded-xl border border-sky-200 bg-sky-50 p-4 text-sm text-sky-950">Pembayaran dibuka setelah Admin Pesanan memeriksa dan mengonfirmasi pesanan Anda.</div>
            <?php elseif($order->payments->contains(fn($payment) => $payment->verification_status === 'pending')): ?>
                <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-950">Bukti pembayaran sedang diperiksa. Tunggu hasil verifikasi sebelum mengirim bukti baru.</div>
            <?php elseif((float) $order->remaining_amount <= 0): ?>
                <div class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-950">Tidak ada tagihan tersisa untuk pesanan ini.</div>
            <?php else: ?>
            <form method="POST" action="<?php echo e(route('payment.submit', $order->order_number)); ?>" enctype="multipart/form-data" class="mt-6 space-y-5">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="transaction_type" value="<?php echo e($order->paid_amount >= $order->dp_amount ? 'pelunasan' : 'dp'); ?>">

                <fieldset>
                    <legend class="text-sm font-extrabold text-slate-900 mb-2.5">Metode Pembayaran</legend>
                    <div class="space-y-2.5">
                        <label class="flex min-h-11 items-center gap-3 rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-semibold text-slate-900 hover:border-forest-700">
                            <input type="radio" name="payment_method" value="transfer_bank" checked class="h-4 w-4 text-forest-700 focus:ring-forest-700">
                            <span>Transfer Bank (BCA, BNI, BRI)</span>
                        </label>
                        <label class="flex min-h-11 items-center gap-3 rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-semibold text-slate-900 hover:border-forest-700">
                            <input type="radio" name="payment_method" value="qris" class="h-4 w-4 text-forest-700 focus:ring-forest-700">
                            <span>QRIS</span>
                        </label>
                        <label class="flex min-h-11 items-center gap-3 rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-semibold text-slate-900 hover:border-forest-700">
                            <input type="radio" name="payment_method" value="tunai" class="h-4 w-4 text-forest-700 focus:ring-forest-700">
                            <span>Tunai di Dapur Katering</span>
                        </label>
                    </div>
                </fieldset>

                <div>
                    <label for="proof_file" class="block text-sm font-extrabold text-slate-900 mb-2">Upload Bukti Pembayaran</label>
                    <label for="proof_file" class="flex flex-col items-center justify-center rounded-xl border-2 border-dashed border-slate-300 bg-cream-50 px-6 py-6 text-center hover:border-forest-700 transition-colors">
                        <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'upload','class' => 'h-7 w-7 text-forest-800']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'upload','class' => 'h-7 w-7 text-forest-800']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
                        <span class="mt-2 text-sm font-bold text-slate-900">Pilih File Bukti Pembayaran</span>
                        <span class="mt-0.5 text-xs text-slate-600">(Format JPG, PNG, PDF maks. 2MB)</span>
                        <input type="file" id="proof_file" name="proof_file" accept=".jpg,.jpeg,.png,.pdf" class="mt-3 text-xs text-slate-700">
                    </label>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="amount" class="block text-sm font-bold text-slate-800 mb-1">Nominal Transfer (Rp)</label>
                        <input type="number"
                               id="amount"
                               name="amount"
                               value="<?php echo e(old('amount', $order->paid_amount >= $order->dp_amount ? (int) $order->remaining_amount : (int) $order->dp_amount)); ?>"
                               readonly
                               class="input-catering font-bold tabular-nums">
                    </div>

                    <div>
                        <label for="transaction_date" class="block text-sm font-bold text-slate-800 mb-1">Tanggal Transfer</label>
                        <input type="date"
                               id="transaction_date"
                               name="transaction_date"
                               value="<?php echo e(old('transaction_date', now()->toDateString())); ?>"
                               class="input-catering font-semibold">
                    </div>
                </div>

                <div>
                    <label for="notes" class="block text-sm font-bold text-slate-800 mb-1">Catatan Pembayaran (Opsional)</label>
                    <input type="text" id="notes" name="notes" placeholder="Contoh: Transfer dari BCA a.n. Andi Wijaya" class="input-catering">
                </div>

                <div class="pt-2 flex flex-col sm:flex-row gap-3">
                    <button type="submit" class="btn-forest min-h-11 flex-1 justify-center py-3">
                        <span>Kirim Bukti Pembayaran</span>
                    </button>
                    <a href="<?php echo e(route('tracking.index', ['order_number' => $order->order_number, 'whatsapp' => $order->customer_whatsapp])); ?>" class="btn-forest-outline min-h-11 justify-center">
                        <span>Lacak Status Pesanan</span>
                    </a>
                </div>
            </form>
            <?php endif; ?>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfcad64dfa01b029ba835611407e96dec)): ?>
<?php $attributes = $__attributesOriginalfcad64dfa01b029ba835611407e96dec; ?>
<?php unset($__attributesOriginalfcad64dfa01b029ba835611407e96dec); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfcad64dfa01b029ba835611407e96dec)): ?>
<?php $component = $__componentOriginalfcad64dfa01b029ba835611407e96dec; ?>
<?php unset($__componentOriginalfcad64dfa01b029ba835611407e96dec); ?>
<?php endif; ?>
<?php /**PATH C:\PROJECT\Katering\resources\views\customer\payment.blade.php ENDPATH**/ ?>