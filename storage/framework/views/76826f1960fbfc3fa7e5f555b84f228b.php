<?php if (isset($component)) { $__componentOriginalfcad64dfa01b029ba835611407e96dec = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfcad64dfa01b029ba835611407e96dec = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.customer-layout','data' => ['title' => 'Menu Katering']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('customer-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Menu Katering']); ?>
    <div data-home-animations class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
        <div data-gsap-hero-box class="mb-6 grid overflow-hidden rounded-2xl border border-slate-200 bg-cream-100 md:grid-cols-12">
            <div class="p-5 sm:p-8 md:col-span-7">
                <h1 data-gsap-hero class="text-2xl sm:text-3xl font-extrabold text-slate-900">Menu Katering</h1>
                <p data-gsap-hero class="mt-1 text-sm leading-6 text-slate-700">Pilih hidangan sesuai acara dan kebutuhan jumlah tamu.</p>

                <!-- Category Tabs (Semua | Nasi Box | Tumpeng) sesuai Prototype -->
                <div data-gsap-hero class="mt-5 flex flex-wrap items-center gap-2.5" role="tablist" aria-label="Filter Kategori Menu">
                    <a href="<?php echo e(route('menu.index', ['category' => 'semua'])); ?>"
                       class="inline-flex items-center rounded-full px-5 py-2 text-sm font-bold transition-colors min-h-[44px] <?php echo e($activeCategory === 'semua' ? 'bg-forest-700 text-white shadow-sm' : 'bg-white text-slate-800 border border-slate-300 hover:bg-forest-50'); ?>">
                        Semua
                    </a>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('menu.index', ['category' => $cat->slug])); ?>"
                           class="inline-flex items-center rounded-full px-5 py-2 text-sm font-bold transition-colors min-h-[44px] <?php echo e($activeCategory === $cat->slug ? 'bg-forest-700 text-white shadow-sm' : 'bg-white text-slate-800 border border-slate-300 hover:bg-forest-50'); ?>">
                            <?php echo e($cat->name); ?>

                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <img src="<?php echo e(asset('images/anekaNasiBox.webp')); ?>" alt="Aneka pilihan nasi kotak LauKita" width="500" height="333" fetchpriority="high" class="hidden h-full min-h-56 w-full object-cover md:col-span-5 md:block">
        </div>

        <!-- Form Pencarian -->
        <div data-gsap-reveal class="flex justify-end mb-5">
            <form method="GET" action="<?php echo e(route('menu.index')); ?>" class="flex w-full min-w-0 items-center gap-2 sm:w-auto">
                <input type="hidden" name="category" value="<?php echo e($activeCategory); ?>">
                <label for="menu-search" class="sr-only">Cari menu</label>
                <input type="search" id="menu-search" name="q" value="<?php echo e($search); ?>" placeholder="Cari paket atau menu..." class="input-catering min-w-0 flex-1 sm:w-72 sm:flex-none">
                <button type="submit" class="btn-forest min-h-11 shrink-0 px-4">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'search','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'search','class' => 'h-4 w-4']); ?>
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
                    <span>Cari</span>
                </button>
            </form>
        </div>

        <!-- Product Grid -->
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <article data-gsap-batch-item class="group card-surface flex flex-col overflow-hidden transition-colors hover:border-terracotta">
                    <a href="<?php echo e(route('menu.show', $product->slug)); ?>" class="block overflow-hidden">
                        <?php if (isset($component)) { $__componentOriginalf4497eb02c7fde9c7eeb08c992ad970e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf4497eb02c7fde9c7eeb08c992ad970e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.food-illustration','data' => ['code' => $product->code,'name' => $product->name,'photoPath' => $product->photo_path,'class' => 'h-52 w-full']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('food-illustration'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['code' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product->code),'name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product->name),'photoPath' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product->photo_path),'class' => 'h-52 w-full']); ?>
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
                    </a>

                    <div class="flex flex-1 flex-col p-5">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <span class="text-xs font-bold uppercase tracking-wider text-forest-800"><?php echo e($product->category?->name); ?></span>
                                <h2 class="text-lg font-extrabold text-slate-900">
                                    <a href="<?php echo e(route('menu.show', $product->slug)); ?>" class="hover:text-forest-800"><?php echo e($product->name); ?></a>
                                </h2>
                            </div>
                            <span class="text-lg font-extrabold text-forest-800 tabular-nums">
                                Rp<?php echo e(number_format((float) $product->price, 0, ',', '.')); ?>

                            </span>
                        </div>

                        <p class="mt-2 text-sm text-slate-600">
                            <?php if(!empty($product->contents_list)): ?>
                                <?php echo e(implode(', ', $product->contents_list)); ?>

                            <?php else: ?>
                                <?php echo e($product->description); ?>

                            <?php endif; ?>
                        </p>

                        <?php if(!$product->uses_rice): ?>
                            <div class="mt-2 w-fit rounded-md border border-amber-300 bg-amber-100 px-3 py-1.5 text-xs font-bold text-amber-900">
                                Tanpa nasi · ayam bakar utuh
                            </div>
                        <?php endif; ?>

                        <div class="mt-auto flex flex-col items-stretch gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
                            <span class="min-w-0 text-xs font-semibold text-slate-600">
                                <?php if($product->counts_toward_box_capacity): ?>
                                    Min. total 20 box (bisa campur)
                                <?php else: ?>
                                    Untuk <?php echo e($product->capacity_people ?? 10); ?> orang (<?php echo e($product->unit); ?>)
                                <?php endif; ?>
                            </span>

                            <div class="flex gap-2 sm:shrink-0">
                                <a href="<?php echo e(route('menu.show', $product->slug)); ?>" class="btn-neutral min-h-11 flex-1 justify-center px-3 py-2 text-xs sm:flex-none">
                                    Detail
                                </a>
                                <form method="POST" action="<?php echo e(route('cart.add')); ?>">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
                                    <input type="hidden" name="quantity" value="<?php echo e($product->min_order); ?>">
                                    <input type="hidden" name="redirect_to" value="checkout">
                                    <button type="submit" class="btn-forest min-h-11 flex-1 justify-center px-4 py-2 text-xs sm:flex-none">
                                        Pilih
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-span-full card-surface p-10 text-center">
                    <p class="text-base font-bold text-slate-900">Tidak ada menu yang cocok dengan filter pencarian.</p>
                    <p class="mt-1 text-sm text-slate-600">Silakan pilih kategori Semua atau ubah kata kunci pencarian Anda.</p>
                    <a href="<?php echo e(route('menu.index')); ?>" class="mt-4 btn-forest-outline">Tampilkan Semua Menu</a>
                </div>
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
<?php /**PATH C:\PROJECT\Katering\resources\views\customer\menu.blade.php ENDPATH**/ ?>