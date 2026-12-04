<?php if (isset($component)) { $__componentOriginalfcad64dfa01b029ba835611407e96dec = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfcad64dfa01b029ba835611407e96dec = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.customer-layout','data' => ['title' => 'Tracking Status Pesanan']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('customer-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Tracking Status Pesanan']); ?>
    <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6">
        <!-- Form Pencarian Nomor Pesanan & WhatsApp -->
        <div class="card-surface p-5 sm:p-6">
            <h1 class="text-xl font-extrabold text-slate-900">Lacak Status Pesanan</h1>
            <p class="mt-1 text-sm text-slate-600">Masukkan nomor pesanan dan nomor WhatsApp untuk melihat progres produksi dapur.</p>

            <form method="GET" action="<?php echo e(route('tracking.index')); ?>" class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-12">
                <div class="sm:col-span-5">
                    <label for="order_number" class="block text-xs font-bold text-slate-700 mb-1">Nomor Pesanan</label>
                    <input type="text" id="order_number" name="order_number" value="<?php echo e($orderNumber); ?>" placeholder="ORD-20261130-0001" required class="input-catering font-bold">
                </div>
                <div class="sm:col-span-5">
                    <label for="whatsapp" class="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp</label>
                    <input type="text" id="whatsapp" name="whatsapp" value="<?php echo e($whatsapp); ?>" placeholder="0812xxxxxxxx" class="input-catering tabular-nums">
                </div>
                <div class="sm:col-span-2 flex items-end">
                    <button type="submit" class="btn-forest min-h-11 w-full justify-center">Lacak</button>
                </div>
            </form>
        </div>

        <?php if($lookupError): ?>
            <div class="mt-6 card-surface border-red-300 bg-red-50 p-6 text-center" role="alert">
                <p class="text-base font-bold text-red-900"><?php echo e($lookupError); ?></p>
                <p class="mt-1 text-xs text-red-800">Pastikan nomor pesanan (contoh: ORD-20261130-0001) dan nomor WhatsApp sudah benar.</p>
            </div>
        <?php endif; ?>

        <?php if($order): ?>
            <?php
                $timelineStages = [
                    'pesanan_dibuat' => 'Pesanan dibuat',
                    'menunggu_dp' => 'Menunggu DP',
                    'dp_diverifikasi' => 'DP diterima & diverifikasi',
                    'dikonfirmasi' => 'Pesanan dikonfirmasi',
                    'dalam_produksi' => 'Dalam produksi',
                    'packing' => 'Packing',
                    'siap_dikirim' => 'Siap dikirim',
                    'dalam_pengiriman' => 'Dalam pengiriman',
                    'selesai' => 'Selesai',
                ];

                $stageKeys = array_keys($timelineStages);
                $currentIndex = array_search($order->status, $stageKeys, true);
                if ($currentIndex === false) {
                    $currentIndex = -1;
                }
                $historiesByStatus = $order->statusHistories->keyBy('status');
            ?>

            <!-- Card Status Pesanan sesuai Prototype Tracking Pesanan -->
            <div class="mt-6 card-surface p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-200 pb-5">
                    <div class="min-w-0">
                        <span class="text-xs font-bold uppercase tracking-wider text-forest-800">Status Pesanan</span>
                        <h2 class="break-all text-xl font-extrabold text-slate-900">No. Pesanan: <?php echo e($order->order_number); ?></h2>
                        <p class="text-xs text-slate-600">
                            Pemesan: <strong><?php echo e($order->customer_name); ?></strong> | Jadwal Kirim: <strong><?php echo e($order->delivery_date->translatedFormat('d M Y')); ?>, <?php echo e($order->delivery_time); ?> WIB</strong>
                        </p>
                    </div>
                    <div class="flex flex-col items-stretch gap-2 sm:flex-row sm:items-center">
                        <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $order->status,'label' => $order->status_label]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($order->status),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($order->status_label)]); ?>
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
                        <?php if($order->remaining_amount > 0 && !in_array($order->status, ['dibatalkan', 'ditolak'], true)): ?>
                            <a href="<?php echo e(route('payment.show', $order->order_number)); ?>" class="btn-forest min-h-11 justify-center px-3.5 py-2 text-xs">
                                Bayar / Upload Bukti
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if($order->status === 'dibatalkan'): ?>
                    <div class="mt-5 rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-950">
                        <p class="font-extrabold">Pesanan Dibatalkan</p>
                        <p class="mt-1">Alasan: <?php echo e($order->cancellation_reason); ?></p>
                        <?php if($order->refund): ?>
                            <p class="mt-1 font-semibold">
                                Status Refund: Rp<?php echo e(number_format((float) $order->refund->refund_amount, 0, ',', '.')); ?>

                                (<?php echo e($order->refund->status === 'completed' ? 'Telah Dikembalikan' : ($order->refund->refund_amount > 0 ? 'Sedang Diproses Owner' : 'Non-Refundable sesuai aturan H-1')); ?>)
                            </p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <!-- Vertical Timeline sesuai Prototype -->
                <div class="mt-6 relative pl-4">
                    <ol class="relative border-l-2 border-slate-200 space-y-6">
                        <?php $__currentLoopData = $timelineStages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stageCode => $stageLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $idx = array_search($stageCode, $stageKeys, true);
                                $isDone = $currentIndex > $idx || ($order->status === 'selesai' && $currentIndex === $idx);
                                $isCurrent = $currentIndex === $idx && $order->status !== 'selesai';
                                $historyEntry = $historiesByStatus->get($stageCode);
                            ?>
                            <li class="ml-6">
                                <span class="absolute -left-3.5 flex h-7 w-7 items-center justify-center rounded-full ring-4 ring-white <?php echo e($isDone ? 'bg-forest-700 text-white' : ($isCurrent ? 'bg-amber-500 text-white' : 'bg-slate-200 text-slate-600')); ?>">
                                    <?php if($isDone): ?>
                                        <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'check-circle','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'check-circle','class' => 'h-4 w-4']); ?>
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
                                    <?php elseif($isCurrent): ?>
                                        <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'clock','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'clock','class' => 'h-4 w-4']); ?>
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
                                    <?php else: ?>
                                        <span class="h-2 w-2 rounded-full bg-slate-500"></span>
                                    <?php endif; ?>
                                </span>

                                <div class="flex flex-col sm:flex-row sm:items-center justify-between">
                                    <h3 class="text-sm font-extrabold <?php echo e($isCurrent ? 'text-amber-800' : ($isDone ? 'text-slate-900' : 'text-slate-500')); ?>">
                                        <?php echo e($stageLabel); ?>

                                    </h3>
                                    <?php if($historyEntry): ?>
                                        <time class="text-xs font-medium text-slate-600 tabular-nums">
                                            <?php echo e($historyEntry->created_at->translatedFormat('d M Y, H:i')); ?>

                                        </time>
                                    <?php endif; ?>
                                </div>
                                <?php if($historyEntry && $historyEntry->notes): ?>
                                    <p class="mt-0.5 text-xs text-slate-600"><?php echo e($historyEntry->notes); ?></p>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ol>
                </div>

                <!-- Highlight Box Dapur sesuai Prototype -->
                <div class="mt-7 flex items-start gap-3.5 rounded-xl border border-emerald-300 bg-emerald-50 p-4">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-forest-800 text-white">
                        <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'chef','class' => 'h-5 w-5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'chef','class' => 'h-5 w-5']); ?>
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
                    </span>
                    <div class="min-w-0 text-sm">
                        <p class="font-extrabold text-forest-950">
                            <?php if($order->status === 'selesai'): ?>
                                Pesanan Anda telah selesai dikirim. Terima kasih telah memesan di <?php echo e(\App\Models\Setting::getValue('business_name', 'LauKita Catering')); ?>.
                            <?php elseif(in_array($order->status, ['dalam_produksi', 'packing'], true)): ?>
                                Pesanan Anda sedang diproses di dapur kami.
                            <?php else: ?>
                                Jadwal pengiriman pesanan Anda tercatat untuk <?php echo e($order->delivery_date->translatedFormat('l, d F Y')); ?>.
                            <?php endif; ?>
                        </p>
                        <p class="text-xs text-emerald-900">
                            Total: <?php echo e($order->total_boxes); ?> box <?php echo e($order->total_tumpeng > 0 ? "+ {$order->total_tumpeng} paket tumpeng" : ''); ?> | Nilai Pesanan: Rp<?php echo e(number_format((float) $order->total_amount, 0, ',', '.')); ?>

                        </p>
                    </div>
                </div>

                <!-- Opsi Pembatalan Sesuai Kebijakan (H-2 Refund 50% DP, H-1 Non-Refundable) -->
                <?php if(!in_array($order->status, ['dibatalkan', 'ditolak', 'selesai', 'dalam_pengiriman'], true)): ?>
                    <div class="mt-6 border-t border-slate-200 pt-5" x-data="{ showCancelForm: false }">
                        <div class="flex flex-col items-stretch gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <p class="min-w-0 text-xs text-slate-600">
                                Kebijakan pembatalan: Pembatalan &ge; H-2 mendapatkan refund 50% dari DP. Pembatalan H-1 DP tidak dapat dikembalikan.
                            </p>
                            <button type="button" @click="showCancelForm = !showCancelForm" class="btn-danger min-h-11 justify-center px-3 py-1.5 text-xs">
                                Ajukan Pembatalan
                            </button>
                        </div>

                        <form x-show="showCancelForm"
                              style="display: none;"
                              method="POST"
                              action="<?php echo e(route('customer.orders.cancel', $order->id)); ?>"
                              class="mt-3 rounded-xl border border-red-200 bg-red-50/60 p-4 space-y-3">
                            <?php echo csrf_field(); ?>
                            <div>
                                <label for="cancel_reason" class="block text-xs font-bold text-red-900 mb-1">Alasan Pembatalan Pesanan</label>
                                <input type="text" id="cancel_reason" name="reason" required placeholder="Contoh: Acara ditunda ke bulan depan" class="input-catering">
                            </div>
                            <button type="submit" class="btn-danger min-h-11 w-full justify-center text-xs">Konfirmasi Batalkan Pesanan</button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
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
<?php /**PATH C:\PROJECT\Katering\resources\views\customer\tracking.blade.php ENDPATH**/ ?>