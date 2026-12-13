<?php if (isset($component)) { $__componentOriginal895f6ef515592ffd4805667c75b9d7a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal895f6ef515592ffd4805667c75b9d7a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard-layout','data' => ['title' => 'Packing dan Quality Control','subtitle' => 'Pemeriksaan pesanan sebelum diserahkan ke pengiriman.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('dashboard-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Packing dan Quality Control','subtitle' => 'Pemeriksaan pesanan sebelum diserahkan ke pengiriman.']); ?>
    <div class="mx-auto min-w-0 max-w-7xl space-y-6 p-4 sm:p-6 lg:p-8">
        <header class="flex min-w-0 flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div class="min-w-0">
                <p class="text-sm font-bold uppercase tracking-[0.12em] text-forest-700">Area Kerja Karyawan 4</p>
                <h1 class="mt-1 break-words text-2xl font-extrabold text-dark-brown sm:text-3xl">Packing & Quality Control</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">Cocokkan isi pesanan, pastikan kemasan layak, lalu catat hasil pemeriksaan sebelum kurir mengambil pesanan.</p>
            </div>
            <span class="inline-flex w-fit items-center rounded-full border border-forest-200 bg-cream-50 px-3 py-1.5 text-xs font-bold text-forest-800"><?php echo e(now()->timezone('Asia/Jakarta')->translatedFormat('l, d F Y')); ?></span>
        </header>

        <?php if(session('success')): ?>
            <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-900"><?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if($errors->any()): ?>
            <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">
                <p class="font-bold">Pemeriksaan belum tersimpan.</p>
                <ul class="mt-1 list-inside list-disc"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
            </div>
        <?php endif; ?>

        <section aria-label="Ringkasan pemeriksaan" class="grid min-w-0 grid-cols-2 gap-3 xl:grid-cols-4">
            <article class="min-w-0 rounded-2xl border border-forest-100 bg-white p-4 shadow-sm sm:p-5">
                <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Perlu Diproses</p>
                <p class="mt-2 text-3xl font-extrabold tabular-nums text-dark-brown"><?php echo e(number_format($stats['total'])); ?></p>
                <p class="mt-1 text-xs text-slate-600">Antrean QC dan perbaikan</p>
            </article>
            <article class="min-w-0 rounded-2xl border border-amber-200 bg-amber-50 p-4 shadow-sm sm:p-5">
                <p class="text-xs font-bold uppercase tracking-wide text-amber-800">Menunggu QC</p>
                <p class="mt-2 text-3xl font-extrabold tabular-nums text-amber-950"><?php echo e(number_format($stats['waiting'])); ?></p>
                <p class="mt-1 text-xs text-amber-900">Belum ada hasil pemeriksaan</p>
            </article>
            <article class="min-w-0 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 shadow-sm sm:p-5">
                <p class="text-xs font-bold uppercase tracking-wide text-emerald-800">Lolos QC</p>
                <p class="mt-2 text-3xl font-extrabold tabular-nums text-emerald-950"><?php echo e(number_format($stats['passed'])); ?></p>
                <p class="mt-1 text-xs text-emerald-900">Siap atau sudah diserahkan ke kurir</p>
            </article>
            <article class="min-w-0 rounded-2xl border border-red-200 bg-red-50 p-4 shadow-sm sm:p-5">
                <p class="text-xs font-bold uppercase tracking-wide text-red-800">Perlu Perbaikan</p>
                <p class="mt-2 text-3xl font-extrabold tabular-nums text-red-950"><?php echo e(number_format($stats['rework'])); ?></p>
                <p class="mt-1 text-xs text-red-900">Dikembalikan ke dapur dengan catatan</p>
            </article>
        </section>

        <section class="min-w-0 space-y-4" aria-labelledby="qc-orders-heading">
            <div class="flex flex-wrap items-end justify-between gap-2">
                <div>
                    <h2 id="qc-orders-heading" class="text-xl font-extrabold text-dark-brown">Daftar Pesanan</h2>
                    <p class="mt-1 text-sm text-slate-600">Pesanan selesai dimasak dan pemeriksaan QC sebelumnya.</p>
                </div>
                <span class="text-xs font-semibold text-slate-500"><?php echo e($orders->total()); ?> pesanan</span>
            </div>

            <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $qc = $order->qualityCheck;
                    $qcState = $qc?->result ?? 'pending';
                    $isQueue = $order->status === 'packing' || $qcState === 'needs_rework';
                    $stateLabel = match($qcState) {
                        'passed' => 'Lolos QC',
                        'needs_rework' => 'Perlu Perbaikan',
                        default => 'Menunggu QC',
                    };
                    $stateClass = match($qcState) {
                        'passed' => 'border-emerald-200 bg-emerald-50 text-emerald-900',
                        'needs_rework' => 'border-red-200 bg-red-50 text-red-900',
                        default => 'border-amber-200 bg-amber-50 text-amber-950',
                    };
                    $checkLabels = [
                        'quantity_matches' => 'Jumlah pesanan sesuai',
                        'package_matches' => 'Jenis paket sesuai',
                        'food_complete' => 'Kelengkapan makanan sesuai',
                        'packaging_clean' => 'Kemasan bersih dan tertutup',
                        'no_damaged_or_missing_food' => 'Tidak ada makanan tertinggal atau rusak',
                    ];
                ?>

                <article class="min-w-0 overflow-hidden rounded-2xl border border-forest-100 bg-white shadow-sm">
                    <div class="flex min-w-0 flex-col gap-4 border-b border-cream-200 p-4 sm:p-5 lg:flex-row lg:items-start lg:justify-between">
                        <div class="min-w-0 flex-1">
                            <div class="flex min-w-0 flex-wrap items-center gap-2">
                                <h3 class="break-all text-lg font-extrabold text-dark-brown"><?php echo e($order->order_number); ?></h3>
                                <span class="inline-flex items-center rounded-full border px-2.5 py-1 text-xs font-bold <?php echo e($stateClass); ?>"><?php echo e($stateLabel); ?></span>
                                <?php if($qcState === 'needs_rework'): ?><span class="text-xs font-semibold text-slate-500">Status pesanan: <?php echo e($order->status_label); ?></span><?php endif; ?>
                            </div>
                            <p class="mt-1 break-words text-sm font-semibold text-slate-800"><?php echo e($order->customer_name); ?></p>
                            <div class="mt-3 flex min-w-0 flex-wrap gap-x-4 gap-y-1 text-xs text-slate-600">
                                <span>Pengiriman: <strong class="text-slate-800"><?php echo e($order->delivery_date->translatedFormat('d M Y')); ?> Â· <?php echo e(\Illuminate\Support\Str::of($order->delivery_time)->substr(0, 5)); ?> WIB</strong></span>
                                <span><strong class="text-slate-800"><?php echo e(number_format($order->total_boxes)); ?> kotak</strong></span>
                                <?php if($order->total_tumpeng > 0): ?><span><strong class="text-slate-800"><?php echo e(number_format($order->total_tumpeng)); ?> tumpeng</strong></span><?php endif; ?>
                            </div>
                        </div>
                        <?php if($isQueue): ?>
                            <a href="#qc-form-<?php echo e($order->id); ?>" class="inline-flex min-h-11 w-full shrink-0 items-center justify-center rounded-xl bg-terracotta px-4 py-2.5 text-sm font-bold text-white transition hover:bg-terracotta-strong focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracotta sm:w-auto">
                                <?php echo e($qcState === 'needs_rework' ? 'Periksa Ulang' : ($qc ? 'Lanjutkan Pemeriksaan' : 'Lakukan Pemeriksaan')); ?>

                            </a>
                        <?php else: ?>
                            <a href="#qc-result-<?php echo e($order->id); ?>" class="inline-flex min-h-11 w-full shrink-0 items-center justify-center rounded-xl border border-forest-300 px-4 py-2.5 text-sm font-bold text-forest-800 hover:bg-cream-50 sm:w-auto">Lihat Hasil QC</a>
                        <?php endif; ?>
                    </div>

                    <div class="grid min-w-0 gap-5 p-4 sm:p-5 lg:grid-cols-[minmax(0,1.25fr)_minmax(16rem,.75fr)]">
                        <div class="min-w-0">
                            <h4 class="text-sm font-extrabold text-dark-brown">Rincian Paket</h4>
                            <div class="mt-3 space-y-3">
                                <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="min-w-0 rounded-xl border border-cream-200 bg-cream-50/70 p-3">
                                        <div class="flex min-w-0 flex-wrap items-baseline justify-between gap-2">
                                            <p class="break-words text-sm font-bold text-slate-900"><?php echo e($item->product?->name ?? $item->product_name); ?></p>
                                            <p class="shrink-0 text-xs font-bold text-forest-800"><?php echo e(number_format($item->quantity)); ?> <?php echo e($item->unit); ?></p>
                                        </div>
                                        <div class="mt-2 flex flex-wrap gap-1.5">
                                            <?php $__empty_2 = true; $__currentLoopData = ($item->product?->contents_list ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $content): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                                <span class="max-w-full break-words rounded-full border border-forest-100 bg-white px-2.5 py-1 text-[11px] font-medium text-slate-700"><?php echo e($content); ?></span>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                                <span class="text-xs italic text-slate-500">Komposisi belum diisi pada data produk.</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>

                        <?php if($isQueue): ?>
                            <div class="min-w-0 self-start rounded-xl border border-cream-200 bg-[#FFFCF7] p-4" id="qc-form-<?php echo e($order->id); ?>">
                                <details class="group" <?php if($qcState === 'needs_rework' || ($qc && $qcState === 'pending')): ?> open <?php endif; ?>>
                                    <summary class="flex min-h-11 list-none items-center justify-between gap-3 text-sm font-extrabold text-dark-brown [&::-webkit-details-marker]:hidden">
                                        <span><?php echo e($qcState === 'needs_rework' ? 'Perbaikan yang diminta' : ($qc ? 'Lanjutkan pemeriksaan' : 'Form pemeriksaan QC')); ?></span>
                                        <span class="text-forest-700 transition group-open:rotate-180" aria-hidden="true">âŒ„</span>
                                    </summary>
                                    <?php if($qcState === 'needs_rework' && $qc?->notes): ?>
                                        <div class="my-3 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-900"><strong>Catatan sebelumnya:</strong> <?php echo e($qc->notes); ?></div>
                                    <?php endif; ?>
                                    <form method="POST" action="<?php echo e(route('employee.quality-control.store', $order)); ?>" enctype="multipart/form-data" class="mt-3 min-w-0 space-y-4">
                                        <?php echo csrf_field(); ?>
                                        <fieldset class="space-y-2.5">
                                            <legend class="mb-2 text-xs font-bold uppercase tracking-wide text-slate-500">Checklist pemeriksaan</legend>
                                            <?php $__currentLoopData = $checkLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <label class="flex min-h-12 min-w-0 items-start gap-3 rounded-xl border border-cream-200 bg-white p-3 text-sm leading-5 text-slate-800 hover:border-forest-300">
                                                    <input type="checkbox" name="<?php echo e($key); ?>" value="1" <?php if(old($key, $qc?->{$key} ?? false)): echo 'checked'; endif; ?> class="mt-0.5 h-4 w-4 shrink-0 rounded border-slate-300 text-forest-700 focus:ring-forest-600">
                                                    <span class="min-w-0 break-words"><?php echo e($label); ?></span>
                                                </label>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </fieldset>

                                        <div>
                                            <label for="qc-notes-<?php echo e($order->id); ?>" class="mb-1.5 block text-xs font-bold text-slate-700">Catatan QC <span class="font-normal text-slate-500">(wajib jika perlu perbaikan)</span></label>
                                            <textarea id="qc-notes-<?php echo e($order->id); ?>" name="notes" rows="3" maxlength="1000" class="min-h-24 w-full min-w-0 rounded-xl border border-cream-300 bg-white px-3 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-forest-600 focus:outline-none focus:ring-2 focus:ring-forest-100" placeholder="Catat komponen yang kurang atau kondisi yang perlu diperbaiki..."><?php echo e(old('notes', $qc?->notes)); ?></textarea>
                                        </div>

                                        <div x-data="{ preview: null }" class="min-w-0">
                                            <label for="qc-photo-<?php echo e($order->id); ?>" class="mb-1.5 block text-xs font-bold text-slate-700">Foto hasil packing <span class="font-normal text-slate-500">(opsional, JPG/PNG/WebP maks. 5 MB)</span></label>
                                            <input id="qc-photo-<?php echo e($order->id); ?>" name="photo" type="file" accept="image/jpeg,image/png,image/webp" @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null" class="block w-full min-w-0 rounded-xl border border-cream-300 bg-white p-2 text-xs text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-cream-100 file:px-3 file:py-2 file:text-xs file:font-bold file:text-dark-brown">
                                            <template x-if="preview"><img :src="preview" alt="Pratinjau foto QC" class="mt-3 max-h-56 w-full rounded-xl border border-cream-300 object-cover"></template>
                                            <?php if($qc?->photo_path): ?>
                                                <a x-show="!preview" href="<?php echo e(asset('storage/'.$qc->photo_path)); ?>" target="_blank" rel="noopener" class="mt-2 inline-flex min-h-10 items-center text-xs font-bold text-forest-800 underline">Lihat foto pemeriksaan tersimpan</a>
                                            <?php endif; ?>
                                        </div>

                                        <div class="grid min-w-0 gap-2 sm:grid-cols-2">
                                            <button type="submit" name="decision" value="save" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-forest-300 bg-white px-3 py-2 text-sm font-bold text-forest-800 hover:bg-cream-50">Simpan Pemeriksaan</button>
                                            <button type="submit" name="decision" value="pass" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-emerald-700 px-3 py-2 text-sm font-bold text-white hover:bg-emerald-800">Lolos QC</button>
                                            <button type="submit" name="decision" value="rework" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-red-300 bg-red-50 px-3 py-2 text-sm font-bold text-red-800 hover:bg-red-100 sm:col-span-2">Perlu Perbaikan</button>
                                        </div>
                                    </form>
                                </details>
                            </div>
                        <?php else: ?>
                            <div class="min-w-0 rounded-xl border border-emerald-200 bg-emerald-50/70 p-4" id="qc-result-<?php echo e($order->id); ?>">
                                <h4 class="text-sm font-extrabold text-emerald-950">Hasil pemeriksaan Â· <?php echo e($qc?->result === 'passed' ? 'Lolos QC' : $stateLabel); ?></h4>
                                <p class="mt-1 break-words text-xs text-emerald-900">Diperiksa oleh <?php echo e($qc?->checkedBy?->name ?? 'Karyawan QC'); ?><?php echo e($qc?->checked_at ? ' Â· '.$qc->checked_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i').' WIB' : ''); ?></p>
                                <ul class="mt-3 space-y-2 text-xs text-emerald-950">
                                    <?php $__currentLoopData = $checkLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li class="flex min-w-0 gap-2"><span class="shrink-0 font-extrabold"><?php echo e($qc?->{$key} ? 'âœ“' : 'â€”'); ?></span><span class="break-words"><?php echo e($label); ?></span></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                                <?php if($qc?->notes): ?><p class="mt-3 break-words border-t border-emerald-200 pt-3 text-sm text-emerald-950"><strong>Catatan:</strong> <?php echo e($qc->notes); ?></p><?php endif; ?>
                                <?php if($qc?->photo_path): ?><a class="mt-3 inline-flex min-h-10 items-center text-xs font-bold text-emerald-900 underline" href="<?php echo e(asset('storage/'.$qc->photo_path)); ?>" target="_blank" rel="noopener">Lihat foto QC</a><?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="rounded-2xl border border-dashed border-forest-200 bg-white px-5 py-12 text-center">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-cream-100 text-2xl" aria-hidden="true">âœ“</span>
                    <h3 class="mt-3 text-base font-extrabold text-dark-brown">Antrean QC kosong</h3>
                    <p class="mx-auto mt-1 max-w-md text-sm text-slate-600">Pesanan akan muncul di sini setelah juru masak mengubah tahapnya ke Packing.</p>
                </div>
            <?php endif; ?>

            <div class="min-w-0"><?php echo e($orders->onEachSide(1)->links()); ?></div>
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

<?php /**PATH C:\PROJECT\Katering\resources\views/employee/quality-control.blade.php ENDPATH**/ ?>