<?php if (isset($component)) { $__componentOriginal895f6ef515592ffd4805667c75b9d7a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal895f6ef515592ffd4805667c75b9d7a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard-layout','data' => ['title' => 'Manajemen Produk & Harga','subtitle' => 'Atur daftar paket katering, harga jual, minimum order, dan estimasi HPP.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('dashboard-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Manajemen Produk & Harga','subtitle' => 'Atur daftar paket katering, harga jual, minimum order, dan estimasi HPP.']); ?>
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Daftar Produk -->
        <div class="lg:col-span-8 space-y-4">
            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="card-surface p-5" x-data="{ editing: false }">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-start gap-4">
                            <div class="h-20 w-24 shrink-0 overflow-hidden rounded-xl border border-slate-200">
                                <?php if (isset($component)) { $__componentOriginalf4497eb02c7fde9c7eeb08c992ad970e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf4497eb02c7fde9c7eeb08c992ad970e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.food-illustration','data' => ['code' => $product->code,'name' => $product->name,'class' => 'h-20 w-24']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('food-illustration'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['code' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product->code),'name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product->name),'class' => 'h-20 w-24']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf4497eb02c7fde9c7eeb08c992ad970e)): ?>
<?php $attributes = $__attributesOriginalf4497eb02c7fde9c7eeb08c992ad970e; ?>
<?php unset($__attributesOriginalf4497eb02c7fde9c7eeb08c992ad970e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf4497eb02c7fde9c7eeb08c992ad970e)): ?>
<?php $component = $__componentOriginalf4497eb02c7fde9c7eeb08c992ad970e; ?>
<?php unset($__componentOriginalf4497eb02c7fde9c7eeb08c992ad970e); ?>
<?php endif; ?>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="rounded bg-forest-50 px-2 py-0.5 text-xs font-bold text-forest-800 border border-forest-200">
                                        <?php echo e($product->code); ?> &bull; <?php echo e($product->category?->name); ?>

                                    </span>
                                    <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $product->is_active ? 'tersedia' : 'dibatalkan','label' => $product->is_active ? 'Aktif' : 'Nonaktif']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product->is_active ? 'tersedia' : 'dibatalkan'),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product->is_active ? 'Aktif' : 'Nonaktif')]); ?>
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
                                    <?php if(!$product->uses_rice): ?>
                                        <span class="badge-amber">Tanpa Nasi</span>
                                    <?php endif; ?>
                                </div>
                                <h2 class="mt-1 text-lg font-extrabold text-slate-900"><?php echo e($product->name); ?></h2>
                                <p class="text-xs text-slate-600">
                                    Isi: <?php echo e(!empty($product->contents_list) ? implode(', ', $product->contents_list) : $product->description); ?>

                                </p>
                                <div class="mt-2 flex flex-wrap items-center gap-4 text-xs font-semibold text-slate-700 tabular-nums">
                                    <span>Harga Jual: <strong class="text-forest-800">Rp<?php echo e(number_format((float) $product->price, 0, ',', '.')); ?></strong> / <?php echo e($product->unit); ?></span>
                                    <span>HPP: <strong>Rp<?php echo e(number_format((float) $product->estimated_hpp, 0, ',', '.')); ?></strong></span>
                                    <span>Laba/unit: <strong class="text-emerald-800">Rp<?php echo e(number_format((float) $product->estimated_profit, 0, ',', '.')); ?> (<?php echo e($product->margin_percentage); ?>%)</strong></span>
                                    <span>Min. Order: <strong><?php echo e($product->min_order); ?> <?php echo e($product->unit); ?></strong></span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <a href="<?php echo e(route('owner.recipes.index', ['product_id' => $product->id])); ?>" class="btn-forest-outline px-3 py-1.5 text-xs">
                                Atur Resep &amp; HPP
                            </a>
                            <button type="button" @click="editing = !editing" class="btn-neutral px-3 py-1.5 text-xs">
                                Edit Harga
                            </button>
                        </div>
                    </div>

                    <!-- Form Edit Produk -->
                    <form x-show="editing"
                          style="display: none;"
                          method="POST"
                          action="<?php echo e(route('owner.products.update', $product->id)); ?>"
                          enctype="multipart/form-data"
                          class="mt-4 border-t border-slate-200 pt-4 grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        <input type="hidden" name="product_category_id" value="<?php echo e($product->product_category_id); ?>">
                        <input type="hidden" name="code" value="<?php echo e($product->code); ?>">

                        <div>
                            <label for="edit-name-<?php echo e($product->id); ?>" class="block text-xs font-bold text-slate-700 mb-1">Nama Produk</label>
                            <input type="text" id="edit-name-<?php echo e($product->id); ?>" name="name" value="<?php echo e($product->name); ?>" required class="input-catering">
                        </div>
                        <div>
                            <label for="edit-price-<?php echo e($product->id); ?>" class="block text-xs font-bold text-slate-700 mb-1">Harga Jual (Rp)</label>
                            <input type="number" id="edit-price-<?php echo e($product->id); ?>" name="price" value="<?php echo e((int) $product->price); ?>" required class="input-catering font-bold tabular-nums">
                        </div>
                        <div>
                            <label for="edit-min-<?php echo e($product->id); ?>" class="block text-xs font-bold text-slate-700 mb-1">Minimum Order (<?php echo e($product->unit); ?>)</label>
                            <input type="number" id="edit-min-<?php echo e($product->id); ?>" name="min_order" value="<?php echo e($product->min_order); ?>" required class="input-catering tabular-nums">
                            <input type="hidden" name="unit" value="<?php echo e($product->unit); ?>">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="edit-contents-<?php echo e($product->id); ?>" class="block text-xs font-bold text-slate-700 mb-1">Isi Menu (Pisahkan koma)</label>
                            <input type="text" id="edit-contents-<?php echo e($product->id); ?>" name="contents_text" value="<?php echo e(implode(', ', $product->contents_list ?? [])); ?>" class="input-catering">
                        </div>
                        <div class="flex items-end gap-3">
                            <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-800">
                                <input type="checkbox" name="is_active" value="1" <?php if($product->is_active): echo 'checked'; endif; ?> class="rounded border-slate-300 text-forest-700">
                                <span>Aktif</span>
                            </label>
                            <button type="submit" class="btn-forest text-xs py-2 px-4">Simpan</button>
                        </div>
                    </form>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <!-- Form Tambah Produk Baru -->
        <div class="lg:col-span-4">
            <div class="card-surface p-6">
                <h2 class="text-base font-extrabold text-slate-900">Tambah Produk Baru</h2>
                <form method="POST" action="<?php echo e(route('owner.products.store')); ?>" enctype="multipart/form-data" class="mt-4 space-y-3.5">
                    <?php echo csrf_field(); ?>
                    <div>
                        <label for="new-cat" class="block text-xs font-bold text-slate-700 mb-1">Kategori</label>
                        <select id="new-cat" name="product_category_id" class="input-catering">
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($cat->id); ?>"><?php echo e($cat->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="new-code" class="block text-xs font-bold text-slate-700 mb-1">Kode Produk</label>
                            <input type="text" id="new-code" name="code" placeholder="PKT-D" required class="input-catering">
                        </div>
                        <div>
                            <label for="new-unit" class="block text-xs font-bold text-slate-700 mb-1">Satuan</label>
                            <input type="text" id="new-unit" name="unit" value="box" required class="input-catering">
                        </div>
                    </div>
                    <div>
                        <label for="new-name" class="block text-xs font-bold text-slate-700 mb-1">Nama Produk</label>
                        <input type="text" id="new-name" name="name" placeholder="Paket Spesial D" required class="input-catering">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="new-price" class="block text-xs font-bold text-slate-700 mb-1">Harga Jual (Rp)</label>
                            <input type="number" id="new-price" name="price" value="28000" required class="input-catering tabular-nums">
                        </div>
                        <div>
                            <label for="new-min" class="block text-xs font-bold text-slate-700 mb-1">Minimum Order</label>
                            <input type="number" id="new-min" name="min_order" value="20" required class="input-catering tabular-nums">
                        </div>
                    </div>
                    <div>
                        <label for="new-contents" class="block text-xs font-bold text-slate-700 mb-1">Isi Paket (Pisahkan dengan koma)</label>
                        <input type="text" id="new-contents" name="contents_text" placeholder="Nasi, Ayam, Sayur, Kerupuk" class="input-catering">
                    </div>
                    <div>
                        <label for="new-desc" class="block text-xs font-bold text-slate-700 mb-1">Deskripsi</label>
                        <textarea id="new-desc" name="description" rows="2" placeholder="Deskripsi lengkap menu..." class="input-catering"></textarea>
                    </div>
                    <div class="space-y-2 pt-1">
                        <label class="flex items-center gap-2 text-xs font-bold text-slate-800">
                            <input type="checkbox" name="counts_toward_box_capacity" value="1" checked class="rounded border-slate-300 text-forest-700">
                            <span>Termasuk kuota kapasitas 300 box harian</span>
                        </label>
                        <label class="flex items-center gap-2 text-xs font-bold text-slate-800">
                            <input type="checkbox" name="uses_rice" value="1" checked class="rounded border-slate-300 text-forest-700">
                            <span>Menggunakan komponen Nasi/Beras</span>
                        </label>
                    </div>
                    <button type="submit" class="btn-forest w-full">Simpan Produk Baru</button>
                </form>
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
<?php /**PATH C:\PROJECT\Katering\resources\views\owner\products\index.blade.php ENDPATH**/ ?>