<?php if (isset($component)) { $__componentOriginal895f6ef515592ffd4805667c75b9d7a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal895f6ef515592ffd4805667c75b9d7a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard-layout','data' => ['title' => 'Detail Pesanan ' . $order->order_number,'subtitle' => 'Verifikasi pembayaran, konfirmasi produksi, dan cetak nota.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('dashboard-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Detail Pesanan ' . $order->order_number),'subtitle' => 'Verifikasi pembayaran, konfirmasi produksi, dan cetak nota.']); ?>
     <?php $__env->slot('headerActions', null, []); ?> 
        <div class="flex items-center gap-2">
            <a href="<?php echo e(route('owner.orders.index')); ?>" class="btn-neutral text-xs py-2 px-3">
                <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'arrow-left','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'arrow-left','class' => 'h-4 w-4']); ?>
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
                <span>Kembali</span>
            </a>
            <a href="<?php echo e(route('owner.orders.invoice', $order->id)); ?>" target="_blank" class="btn-forest-outline text-xs py-2 px-3">
                <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'printer','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'printer','class' => 'h-4 w-4']); ?>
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
                <span>Cetak Nota</span>
            </a>
            <a href="https://wa.me/<?php echo e(preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $order->customer_whatsapp))); ?>"
               target="_blank"
               rel="noopener noreferrer"
               class="btn-forest text-xs py-2 px-3">
                <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'phone','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'phone','class' => 'h-4 w-4']); ?>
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
                <span>WA Pelanggan</span>
            </a>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Kolom Utama sesuai Prototype Detail Pesanan -->
        <div class="lg:col-span-7 space-y-6">
            <div class="card-surface p-6">
                <div class="flex items-center justify-between border-b border-slate-200 pb-4">
                    <div class="flex items-center gap-3">
                        <h2 class="text-xl font-extrabold text-slate-900"><?php echo e($order->order_number); ?></h2>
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

                <!-- Data Pelanggan -->
                <div class="mt-5">
                    <h3 class="text-sm font-extrabold text-slate-900">Data Pelanggan</h3>
                    <dl class="mt-2.5 grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-sm">
                        <div>
                            <dt class="text-xs text-slate-500">Nama</dt>
                            <dd class="font-bold text-slate-900"><?php echo e($order->customer_name); ?></dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500">WhatsApp</dt>
                            <dd class="font-bold text-slate-900 tabular-nums"><?php echo e($order->customer_whatsapp); ?></dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-xs text-slate-500">Alamat Pengiriman (<?php echo e($order->delivery_area_name); ?>)</dt>
                            <dd class="font-semibold text-slate-800"><?php echo e($order->delivery_address); ?></dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500">Jadwal Pengiriman</dt>
                            <dd class="font-extrabold text-forest-800"><?php echo e($order->delivery_date->translatedFormat('d F Y')); ?>, <?php echo e($order->delivery_time); ?> WIB</dd>
                        </div>
                        <?php if($order->notes): ?>
                            <div>
                                <dt class="text-xs text-slate-500">Catatan Pelanggan</dt>
                                <dd class="font-medium text-slate-800"><?php echo e($order->notes); ?></dd>
                            </div>
                        <?php endif; ?>
                    </dl>
                </div>

                <!-- Rincian Pesanan -->
                <div class="mt-6 border-t border-slate-200 pt-5">
                    <h3 class="text-sm font-extrabold text-slate-900">Rincian Pesanan</h3>
                    <div class="mt-3 overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="border-b border-slate-200 text-xs font-bold text-slate-600">
                                <tr>
                                    <th class="py-2 text-left">Produk</th>
                                    <th class="py-2 text-center">Jumlah</th>
                                    <th class="py-2 text-right">Harga Satuan</th>
                                    <th class="py-2 text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td class="py-2.5 font-bold text-slate-900"><?php echo e($item->product_name); ?></td>
                                        <td class="py-2.5 text-center font-semibold tabular-nums"><?php echo e($item->quantity); ?> <?php echo e($item->unit); ?></td>
                                        <td class="py-2.5 text-right tabular-nums">Rp<?php echo e(number_format((float) $item->unit_price, 0, ',', '.')); ?></td>
                                        <td class="py-2.5 text-right font-bold tabular-nums">Rp<?php echo e(number_format((float) $item->subtotal, 0, ',', '.')); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                            <tfoot class="border-t border-slate-200 text-sm">
                                <tr>
                                    <td colspan="3" class="pt-3 font-semibold text-slate-600">Subtotal Produk</td>
                                    <td class="pt-3 text-right font-bold tabular-nums">Rp<?php echo e(number_format((float) $order->subtotal, 0, ',', '.')); ?></td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="py-1 font-semibold text-slate-600">Ongkir (<?php echo e($order->delivery_area_name); ?>)</td>
                                    <td class="py-1 text-right font-bold text-forest-800 tabular-nums">
                                        <?php echo e($order->shipping_fee > 0 ? 'Rp' . number_format((float) $order->shipping_fee, 0, ',', '.') : 'Gratis'); ?>

                                    </td>
                                </tr>
                                <tr class="text-base">
                                    <td colspan="3" class="pt-2 font-extrabold text-slate-900">Total Pesanan</td>
                                    <td class="pt-2 text-right font-extrabold text-slate-900 tabular-nums">Rp<?php echo e(number_format((float) $order->total_amount, 0, ',', '.')); ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- Ringkasan Pembayaran & Tombol Konfirmasi / Tolak / Cetak Nota sesuai Prototype Detail Pesanan -->
                <div class="mt-6 border-t border-slate-200 pt-5">
                    <h3 class="text-sm font-extrabold text-slate-900">Pembayaran</h3>
                    <div class="mt-2 grid grid-cols-3 gap-3 rounded-xl border border-slate-200 bg-cream-50 p-3.5 text-sm">
                        <div>
                            <span class="block text-xs text-slate-600">DP (<?php echo e((int) $order->dp_percentage); ?>%)</span>
                            <span class="font-extrabold text-slate-900 tabular-nums">Rp<?php echo e(number_format((float) $order->dp_amount, 0, ',', '.')); ?></span>
                        </div>
                        <div>
                            <span class="block text-xs text-slate-600">Sudah Dibayar</span>
                            <span class="font-extrabold text-forest-800 tabular-nums">Rp<?php echo e(number_format((float) $order->paid_amount, 0, ',', '.')); ?></span>
                        </div>
                        <div>
                            <span class="block text-xs text-slate-600">Sisa Pelunasan</span>
                            <span class="font-extrabold text-red-700 tabular-nums">Rp<?php echo e(number_format((float) $order->remaining_amount, 0, ',', '.')); ?></span>
                        </div>
                    </div>

                    <div class="mt-5 flex flex-wrap items-center gap-3">
                        <?php if(!in_array($order->status, ['dikonfirmasi', 'dalam_produksi', 'packing', 'siap_dikirim', 'dalam_pengiriman', 'selesai', 'dibatalkan'], true)): ?>
                            <form method="POST" action="<?php echo e(route('owner.orders.confirm', $order->id)); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn-forest">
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
                                    <span>Konfirmasi Pesanan</span>
                                </button>
                            </form>

                            <form method="POST" action="<?php echo e(route('owner.orders.reject', $order->id)); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn-danger">
                                    <span>Tolak</span>
                                </button>
                            </form>
                        <?php endif; ?>

                        <a href="<?php echo e(route('owner.orders.invoice', ['order' => $order->id, 'download' => 'pdf'])); ?>" class="btn-neutral">
                            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'download','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'download','class' => 'h-4 w-4']); ?>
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
                            <span>Unduh PDF Invoice</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Daftar Transaksi Pembayaran -->
            <div class="card-surface p-6">
                <h3 class="text-base font-extrabold text-slate-900">Riwayat Transaksi Pembayaran</h3>

                <div class="mt-4 space-y-3">
                    <?php $__empty_1 = true; $__currentLoopData = $order->payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pay): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 rounded-xl border border-slate-200 p-4">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-extrabold text-slate-900"><?php echo e($pay->payment_number); ?></span>
                                    <span class="rounded bg-slate-100 px-2 py-0.5 text-xs font-bold uppercase text-slate-800"><?php echo e($pay->transaction_type); ?></span>
                                    <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $pay->verification_status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($pay->verification_status)]); ?>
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
                                <p class="mt-1 text-sm font-extrabold text-forest-800 tabular-nums">
                                    Rp<?php echo e(number_format((float) $pay->amount, 0, ',', '.')); ?>

                                    <span class="text-xs font-medium text-slate-600">via <?php echo e(strtoupper(str_replace('_', ' ', $pay->payment_method))); ?></span>
                                </p>
                                <p class="text-xs text-slate-600"><?php echo e($pay->transaction_date->translatedFormat('d M Y H:i')); ?> <?php echo e($pay->notes ? "- {$pay->notes}" : ''); ?></p>
                                <?php if($pay->proof_path): ?>
                                    <a href="<?php echo e(asset('storage/' . $pay->proof_path)); ?>" target="_blank" class="mt-1 inline-block text-xs font-bold text-forest-800 underline">
                                        Lihat File Bukti Transfer
                                    </a>
                                <?php endif; ?>
                            </div>

                            <?php if($pay->verification_status === 'pending'): ?>
                                <div class="flex items-center gap-2">
                                    <form method="POST" action="<?php echo e(route('owner.payments.verify', $pay->id)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="action" value="approve">
                                        <button type="submit" class="btn-forest px-3 py-1.5 text-xs">Verifikasi</button>
                                    </form>
                                    <form method="POST" action="<?php echo e(route('owner.payments.verify', $pay->id)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="action" value="reject">
                                        <button type="submit" class="btn-danger px-3 py-1.5 text-xs">Tolak</button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-sm text-slate-600">Belum ada transaksi pembayaran yang tercatat.</p>
                    <?php endif; ?>
                </div>

                <!-- Form Catat Pelunasan / Pembayaran Manual -->
                <?php if($order->remaining_amount > 0 && !in_array($order->status, ['dibatalkan', 'ditolak'], true)): ?>
                    <form method="POST" action="<?php echo e(route('owner.orders.payments.store', $order->id)); ?>" class="mt-5 border-t border-slate-200 pt-4 space-y-3">
                        <?php echo csrf_field(); ?>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-600">Catat Pembayaran / Pelunasan Langsung</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label for="pay-type" class="block text-xs font-bold text-slate-700 mb-1">Jenis</label>
                                <select id="pay-type" name="transaction_type" class="input-catering">
                                    <option value="pelunasan">Pelunasan</option>
                                    <option value="dp">DP</option>
                                    <option value="tambahan">Pembayaran Tambahan</option>
                                </select>
                            </div>
                            <div>
                                <label for="pay-method" class="block text-xs font-bold text-slate-700 mb-1">Metode</label>
                                <select id="pay-method" name="payment_method" class="input-catering">
                                    <option value="transfer_bank">Transfer Bank</option>
                                    <option value="qris">QRIS</option>
                                    <option value="tunai">Tunai</option>
                                </select>
                            </div>
                            <div>
                                <label for="pay-amount" class="block text-xs font-bold text-slate-700 mb-1">Nominal (Rp)</label>
                                <input type="number" id="pay-amount" name="amount" value="<?php echo e((int) $order->remaining_amount); ?>" required class="input-catering font-bold tabular-nums">
                            </div>
                        </div>
                        <button type="submit" class="btn-forest-outline text-xs py-2">Simpan &amp; Verifikasi Pembayaran</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <!-- Kolom Kanan: Update Status, Refund/Pembatalan, & Riwayat Status -->
        <div class="lg:col-span-5 space-y-6">
            <div class="card-surface p-6">
                <h3 class="text-base font-extrabold text-slate-900">Ubah Status Pesanan &amp; Produksi</h3>
                <form method="POST" action="<?php echo e(route('owner.orders.status', $order->id)); ?>" class="mt-3 space-y-3">
                    <?php echo csrf_field(); ?>
                    <div>
                        <label for="order-status-select" class="block text-xs font-bold text-slate-700 mb-1">Status</label>
                        <select id="order-status-select" name="status" class="input-catering font-semibold">
                            <?php $__currentLoopData = \App\Models\Order::statusLabels(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($code); ?>" <?php if($order->status === $code): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div>
                        <label for="status-notes" class="block text-xs font-bold text-slate-700 mb-1">Catatan Owner / Dapur</label>
                        <input type="text" id="status-notes" name="notes" value="<?php echo e($order->owner_notes); ?>" placeholder="Tambahkan catatan status..." class="input-catering">
                    </div>
                    <button type="submit" class="btn-forest w-full">Simpan Status</button>
                </form>
            </div>

            <!-- Kebijakan Pembatalan & Refund -->
            <div class="card-surface p-6">
                <h3 class="text-base font-extrabold text-slate-900">Pembatalan &amp; Pengembalian Dana (Refund)</h3>
                <?php if($order->refund): ?>
                    <div class="mt-3 rounded-xl border border-amber-300 bg-amber-50 p-4 text-sm space-y-1.5">
                        <p class="font-extrabold text-amber-950">No. Refund: <?php echo e($order->refund->refund_number); ?></p>
                        <p class="text-xs text-amber-900">Dibatalkan H-<?php echo e($order->refund->days_before_delivery); ?> sebelum pengiriman</p>
                        <p class="font-bold text-slate-900 tabular-nums">
                            DP Dibayar: Rp<?php echo e(number_format((float) $order->refund->dp_paid_amount, 0, ',', '.')); ?> &rarr;
                            Hak Refund (<?php echo e((int) $order->refund->refund_percentage); ?>%): Rp<?php echo e(number_format((float) $order->refund->refund_amount, 0, ',', '.')); ?>

                        </p>
                        <p class="text-xs text-slate-700">Status: <strong><?php echo e(strtoupper($order->refund->status)); ?></strong></p>

                        <?php if($order->refund->status === 'pending' && $order->refund->refund_amount > 0): ?>
                            <form method="POST" action="<?php echo e(route('owner.refunds.process', $order->refund->id)); ?>" class="pt-2">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn-forest text-xs py-2 w-full">Tandai Refund Telah Ditransfer</button>
                            </form>
                        <?php endif; ?>
                    </div>
                <?php elseif($order->status !== 'dibatalkan' && $order->status !== 'selesai'): ?>
                    <p class="mt-1 text-xs text-slate-600">
                        Aturan otomatis: Pembatalan &ge; H-2 mengembalikan 50% DP. Pembatalan H-1 DP tidak dapat dikembalikan.
                    </p>
                    <form method="POST" action="<?php echo e(route('owner.orders.cancel', $order->id)); ?>" class="mt-3 space-y-3">
                        <?php echo csrf_field(); ?>
                        <div>
                            <label for="owner-cancel-reason" class="block text-xs font-bold text-slate-700 mb-1">Alasan Pembatalan</label>
                            <input type="text" id="owner-cancel-reason" name="reason" required placeholder="Masukkan alasan pembatalan..." class="input-catering">
                        </div>
                        <button type="submit" class="btn-danger w-full text-xs">Batalkan Pesanan &amp; Hitung Refund</button>
                    </form>
                <?php endif; ?>
            </div>

            <!-- Log Riwayat Status -->
            <div class="card-surface p-6">
                <h3 class="text-base font-extrabold text-slate-900">Riwayat Perubahan Status</h3>
                <ol class="mt-3 space-y-3 border-l-2 border-slate-200 pl-4 text-xs">
                    <?php $__currentLoopData = $order->statusHistories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hist): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li>
                            <p class="font-extrabold text-slate-900"><?php echo e($hist->label); ?></p>
                            <p class="text-slate-600"><?php echo e($hist->notes); ?></p>
                            <time class="text-[11px] text-slate-500 tabular-nums"><?php echo e($hist->created_at->translatedFormat('d M Y H:i')); ?></time>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ol>
            </div>
        </div>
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
<?php /**PATH C:\PROJECT\Katering\resources\views/owner/orders/show.blade.php ENDPATH**/ ?>