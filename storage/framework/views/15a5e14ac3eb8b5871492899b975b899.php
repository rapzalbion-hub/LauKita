<?php if (isset($component)) { $__componentOriginalfcad64dfa01b029ba835611407e96dec = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfcad64dfa01b029ba835611407e96dec = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.customer-layout','data' => ['title' => 'Hidangan Lezat, Acara Lebih Berkesan']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('customer-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Hidangan Lezat, Acara Lebih Berkesan']); ?>
    <div data-home-animations>
        <section class="mx-auto max-w-6xl px-4 pt-5 sm:px-6 sm:pt-7">
            <div data-gsap-hero-box class="relative isolate min-h-[520px] overflow-hidden rounded-2xl border border-slate-200 bg-dark-brown sm:min-h-[560px]">
                <img src="<?php echo e(asset('images/halamanutama.webp')); ?>"
                     alt="Ayam bakar dengan nasi dan sayur untuk hidangan acara"
                     width="1680" height="945" fetchpriority="high"
                     class="absolute inset-0 -z-20 h-full w-full object-cover object-[66%_center]">
                <div aria-hidden="true" class="absolute inset-0 -z-10 bg-gradient-to-r from-dark-brown/85 via-dark-brown/60 to-dark-brown/10"></div>

                <div class="flex min-h-[520px] max-w-2xl flex-col justify-center px-6 py-14 sm:min-h-[560px] sm:px-10 sm:py-16 lg:px-12">
                    <h1 data-gsap-hero class="max-w-xl text-3xl font-extrabold leading-tight tracking-tight text-white sm:text-4xl lg:text-[2.75rem]">
                        Hidangan rumahan untuk acara yang berarti.
                    </h1>
                    <p data-gsap-hero class="mt-4 max-w-prose text-sm leading-7 text-white sm:text-base">
                        Pilih nasi kotak, ayam bakar utuh, atau tumpeng untuk acara Anda di Bojonegoro. Tentukan jadwal pengiriman dan pantau pesanan langsung dari website.
                    </p>
                    <div data-gsap-hero class="mt-6 flex flex-col gap-2 sm:flex-row sm:flex-wrap">
                        <a href="<?php echo e(route('menu.index')); ?>" class="btn-forest px-6">Lihat Menu <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'arrow-right','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'arrow-right','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></a>
                        <a href="<?php echo e(route('checkout.index')); ?>" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg border border-white/80 bg-white px-5 py-2.5 text-sm font-semibold text-dark-brown transition-colors hover:bg-cream-100">Mulai Pesan</a>
                    </div>
                </div>
                <p class="absolute bottom-4 right-4 rounded-lg bg-cream-100/95 px-3 py-2 text-xs font-semibold text-dark-brown sm:bottom-6 sm:right-6 sm:text-sm">
                    Sajian ayam bakar untuk meja acara keluarga
                </p>
            </div>
        </section>

        <section class="mx-auto max-w-6xl px-4 pt-8 sm:px-6 sm:pt-10" aria-labelledby="proses-laukita-title">
            <div class="mb-4">
                <h2 id="proses-laukita-title" class="text-xl font-extrabold text-slate-900 sm:text-2xl">Dari dapur sampai ke acara</h2>
                <p class="mt-1 text-sm text-slate-600">Pesanan disiapkan mengikuti jadwal produksi dan pengiriman.</p>
            </div>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 sm:gap-5">
                <figure class="overflow-hidden rounded-xl border border-slate-200 bg-white">
                    <img src="<?php echo e(asset('images/bahanSegar.webp')); ?>" alt="Sayuran segar yang disiapkan untuk memasak" width="500" height="333" loading="lazy" class="h-40 w-full object-cover sm:h-44">
                    <figcaption class="px-4 py-3 text-sm font-semibold text-slate-800">Bahan disiapkan untuk pesanan</figcaption>
                </figure>
                <figure class="overflow-hidden rounded-xl border border-slate-200 bg-white">
                    <img src="<?php echo e(asset('images/prosesMemasak.webp')); ?>" alt="Juru masak menyiapkan hidangan di dapur" width="500" height="333" loading="lazy" class="h-40 w-full object-cover sm:h-44">
                    <figcaption class="px-4 py-3 text-sm font-semibold text-slate-800">Hidangan dimasak di dapur</figcaption>
                </figure>
                <figure class="overflow-hidden rounded-xl border border-slate-200 bg-white">
                    <img src="<?php echo e(asset('images/packingPesanan.webp')); ?>" alt="Pesanan katering sedang dikemas" width="500" height="333" loading="lazy" class="h-40 w-full object-cover sm:h-44">
                    <figcaption class="px-4 py-3 text-sm font-semibold text-slate-800">Pesanan dikemas sebelum dikirim</figcaption>
                </figure>
            </div>
        </section>

        <!-- Menu Favorit Section sesuai Prototype -->
        <section class="mx-auto max-w-6xl px-4 pt-8 sm:px-6 sm:pt-10">
            <div data-gsap-immediate class="flex flex-col items-start gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">Menu Favorit</h2>
                    <p class="text-sm text-slate-600">Pilihan paket nasi kotak dan tumpeng yang paling sering dipesan</p>
                </div>
                <a href="<?php echo e(route('menu.index')); ?>" class="inline-flex min-h-11 items-center gap-1.5 rounded-lg px-2 text-sm font-bold text-forest-800 hover:text-forest-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest-700">
                    <span>Lihat Semua</span>
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'arrow-right','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'arrow-right','class' => 'h-4 w-4']); ?>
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
                </a>
            </div>

            <div data-gsap-stagger-group class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <?php $__empty_1 = true; $__currentLoopData = $featuredProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <article data-gsap-stagger-item class="group card-surface flex flex-col overflow-hidden transition-colors hover:border-terracotta">
                        <a href="<?php echo e(route('menu.show', $product->slug)); ?>" class="block overflow-hidden">
                            <?php if (isset($component)) { $__componentOriginalf4497eb02c7fde9c7eeb08c992ad970e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf4497eb02c7fde9c7eeb08c992ad970e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.food-illustration','data' => ['code' => $product->code,'name' => $product->name,'photoPath' => $product->photo_path,'class' => 'h-44 w-full']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('food-illustration'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['code' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product->code),'name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product->name),'photoPath' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product->photo_path),'class' => 'h-44 w-full']); ?>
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

                        <div class="flex flex-1 flex-col p-4">
                            <div class="flex items-start justify-between gap-2">
                                <h3 class="text-base font-extrabold text-slate-900">
                                    <a href="<?php echo e(route('menu.show', $product->slug)); ?>" class="hover:text-forest-800"><?php echo e($product->name); ?></a>
                                </h3>
                                <span class="rounded-md bg-forest-50 px-2 py-0.5 text-xs font-bold text-forest-800 border border-forest-200">
                                    <?php echo e($product->category?->name ?? 'Menu'); ?>

                                </span>
                            </div>

                            <p class="mt-1.5 text-xs text-slate-600 line-clamp-2">
                                <?php if(!empty($product->contents_list)): ?>
                                    <?php echo e(implode(', ', $product->contents_list)); ?>

                                <?php else: ?>
                                    <?php echo e($product->description); ?>

                                <?php endif; ?>
                            </p>

                            <?php if(!$product->uses_rice): ?>
                                    <p class="mt-2 inline-flex w-fit rounded-md border border-amber-300 bg-amber-100 px-2.5 py-1 text-xs font-bold text-amber-900">Tanpa Nasi &middot; 1 Ekor Ayam Bakar Utuh</p>
                            <?php endif; ?>

                            <div class="mt-auto pt-4 flex items-center justify-between border-t border-slate-100">
                                <div>
                                    <span class="block text-base font-extrabold text-forest-800 tabular-nums">
                                        Rp<?php echo e(number_format((float) $product->price, 0, ',', '.')); ?>

                                    </span>
                                    <span class="block text-[11px] font-medium text-slate-600">
                                        <?php if($product->counts_toward_box_capacity): ?>
                                            Min. total 20 box (bisa campur)
                                        <?php else: ?>
                                            Untuk <?php echo e($product->capacity_people ?? 10); ?> orang
                                        <?php endif; ?>
                                    </span>
                                </div>

                                <form method="POST" action="<?php echo e(route('cart.add')); ?>">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
                                    <input type="hidden" name="quantity" value="<?php echo e($product->min_order); ?>">
                                    <input type="hidden" name="redirect_to" value="checkout">
                                    <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-forest-700 px-3.5 py-2 text-xs font-bold text-white hover:bg-forest-800 min-h-[44px]">
                                        Pilih
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-span-full card-surface p-8 text-center">
                        <p class="text-base font-bold text-slate-800">Belum ada menu yang ditampilkan.</p>
                        <p class="mt-1 text-sm text-slate-600">Owner dapat menambahkan produk dari dashboard manajemen produk.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- Informasi Operasional & Keunggulan Faktual -->
        <section id="tentang-kami" class="mx-auto max-w-6xl px-4 pt-12 sm:px-6">
            <div class="card-surface p-6 sm:p-8">
                <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
                    <div data-gsap-reveal>
                        <h2 class="text-xl font-extrabold text-slate-900">Standar Layanan <?php echo e(\App\Models\Setting::getValue('business_name', 'LauKita Catering')); ?></h2>
                        <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                            Setiap pesanan diproduksi berdasarkan jadwal tanggal pengiriman yang terkunci di kalender dapur kami, memastikan bahan baku segar dan pengiriman tepat waktu.
                        </p>
                        <img src="<?php echo e(asset('images/cateringAcara.webp')); ?>" alt="Area penyajian katering untuk acara" width="500" height="333" loading="lazy" class="mt-4 h-40 w-full rounded-xl object-cover">
                    </div>

                    <div data-gsap-stagger-group class="lg:col-span-2 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div data-gsap-stagger-item class="rounded-xl border border-slate-200 bg-cream-50 p-4">
                            <div class="flex items-center gap-2.5">
                                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-forest-800 text-white">
                                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'box','class' => 'h-5 w-5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'box','class' => 'h-5 w-5']); ?>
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
                                <h3 class="text-sm font-extrabold text-slate-900">Kapasitas Terkontrol 300 Box / Hari</h3>
                            </div>
                            <p class="mt-2 text-xs text-slate-600 leading-relaxed">
                                Sistem memvalidasi sisa kuota harian secara otomatis saat Anda memilih tanggal pengiriman agar kualitas masakan terjaga.
                            </p>
                        </div>

                        <div data-gsap-stagger-item class="rounded-xl border border-slate-200 bg-cream-50 p-4">
                            <div class="flex items-center gap-2.5">
                                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-forest-800 text-white">
                                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'truck','class' => 'h-5 w-5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'truck','class' => 'h-5 w-5']); ?>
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
                                <h3 class="text-sm font-extrabold text-slate-900">Gratis Ongkir Area Bojonegoro</h3>
                            </div>
                            <p class="mt-2 text-xs text-slate-600 leading-relaxed">
                                Bebas biaya pengiriman untuk pemesanan minimal 50 box di area Bojonegoro. Untuk pesanan di bawah 50 box, tarif pengiriman Rp20.000.
                            </p>
                        </div>

                        <div data-gsap-stagger-item class="rounded-xl border border-slate-200 bg-cream-50 p-4">
                            <div class="flex items-center gap-2.5">
                                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-forest-800 text-white">
                                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'wallet','class' => 'h-5 w-5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'wallet','class' => 'h-5 w-5']); ?>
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
                                <h3 class="text-sm font-extrabold text-slate-900">Pembayaran DP 50% Transparan</h3>
                            </div>
                            <p class="mt-2 text-xs text-slate-600 leading-relaxed">
                                Konfirmasi pesanan cukup dengan DP 50% via Transfer Bank atau QRIS. Unggah bukti bayar dan pantau verifikasi langsung dari halaman tracking.
                            </p>
                        </div>

                        <div data-gsap-stagger-item class="rounded-xl border border-slate-200 bg-cream-50 p-4">
                            <div class="flex items-center gap-2.5">
                                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-forest-800 text-white">
                                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'clock','class' => 'h-5 w-5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'clock','class' => 'h-5 w-5']); ?>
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
                                <h3 class="text-sm font-extrabold text-slate-900">Jadwal Pemesanan Terjamin</h3>
                            </div>
                            <p class="mt-2 text-xs text-slate-600 leading-relaxed">
                                Pemesanan 20-99 box dilayani minimal H-3, sedangkan pesanan besar 100-300 box dilayani minimal H-7 sebelum acara.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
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
<?php /**PATH C:\PROJECT\Katering\resources\views\customer\home.blade.php ENDPATH**/ ?>