<?php if (isset($component)) { $__componentOriginalfcad64dfa01b029ba835611407e96dec = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfcad64dfa01b029ba835611407e96dec = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.customer-layout','data' => ['title' => 'Masuk Akun']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('customer-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Masuk Akun']); ?>
    <div class="mx-auto max-w-md px-4 py-12 sm:px-6">
        <div class="card-surface p-6 sm:p-8">
            <div class="text-center">
                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-forest-800 text-white shadow-sm">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'chef','class' => 'h-6 w-6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'chef','class' => 'h-6 w-6']); ?>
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
                <h1 class="mt-4 text-xl font-extrabold text-slate-900">Masuk ke <?php echo e(\App\Models\Setting::getValue('business_name', 'AyamQu Catering')); ?></h1>
                <p class="mt-1 text-sm text-slate-600">Masuk untuk mengelola operasional atau melihat riwayat pesanan Anda.</p>
            </div>

            <form method="POST" action="<?php echo e(route('login.submit')); ?>" class="mt-6 space-y-4">
                <?php echo csrf_field(); ?>
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-800 mb-1">Alamat Email</label>
                    <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus placeholder="nama@ayamqu.id" class="input-catering">
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-800 mb-1">Kata Sandi</label>
                    <input type="password" id="password" name="password" required placeholder="Masukkan kata sandi" class="input-catering">
                </div>

                <div class="flex items-center justify-between">
                    <label for="remember" class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                        <input type="checkbox" id="remember" name="remember" class="rounded border-slate-300 text-forest-700 focus:ring-forest-700">
                        <span>Ingat perangkat ini</span>
                    </label>
                    <a href="<?php echo e(route('register')); ?>" class="text-sm font-semibold text-forest-800 hover:underline">Daftar Akun Pelanggan</a>
                </div>

                <button type="submit" class="btn-forest w-full">
                    <span>Masuk Sekarang</span>
                </button>
            </form>

            <!-- Akun Demo Development untuk Kemudahan Pengujian Role -->
            <div class="mt-6 border-t border-slate-200 pt-5" x-data>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Akses Cepat Akun Demo (Development)</p>
                <div class="mt-2.5 grid grid-cols-2 gap-2 text-xs">
                    <button type="button"
                            @click="document.getElementById('email').value='owner@ayamqu.id'; document.getElementById('password').value='password123';"
                            class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-left font-semibold text-slate-800 hover:bg-forest-50 hover:border-forest-700">
                        <span class="block font-bold text-forest-900">Owner</span>
                        <span class="text-[11px] text-slate-600">owner@ayamqu.id</span>
                    </button>
                    <button type="button"
                            @click="document.getElementById('email').value='dapur@ayamqu.id'; document.getElementById('password').value='password123';"
                            class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-left font-semibold text-slate-800 hover:bg-forest-50 hover:border-forest-700">
                        <span class="block font-bold text-forest-900">Juru Masak</span>
                        <span class="text-[11px] text-slate-600">dapur@ayamqu.id</span>
                    </button>
                    <button type="button"
                            @click="document.getElementById('email').value='karyawan1@ayamqu.id'; document.getElementById('password').value='password123';"
                            class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-left font-semibold text-slate-800 hover:bg-forest-50 hover:border-forest-700">
                        <span class="block font-bold text-forest-900">Karyawan 1 (Belanja)</span>
                        <span class="text-[11px] text-slate-600">karyawan1@ayamqu.id</span>
                    </button>
                    <button type="button"
                            @click="document.getElementById('email').value='pelanggan@ayamqu.id'; document.getElementById('password').value='password123';"
                            class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-left font-semibold text-slate-800 hover:bg-forest-50 hover:border-forest-700">
                        <span class="block font-bold text-forest-900">Pelanggan</span>
                        <span class="text-[11px] text-slate-600">pelanggan@ayamqu.id</span>
                    </button>
                </div>
            </div>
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
<?php /**PATH C:\PROJECT\Katering\resources\views/auth/login.blade.php ENDPATH**/ ?>