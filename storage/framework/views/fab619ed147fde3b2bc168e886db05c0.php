<?php if (isset($component)) { $__componentOriginalfcad64dfa01b029ba835611407e96dec = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfcad64dfa01b029ba835611407e96dec = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.customer-layout','data' => ['title' => 'Daftar Akun Pelanggan']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('customer-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Daftar Akun Pelanggan']); ?>
    <div class="mx-auto max-w-md px-4 py-12 sm:px-6">
        <div class="card-surface p-6 sm:p-8">
            <h1 class="text-xl font-extrabold text-slate-900">Buat Akun Pelanggan</h1>
            <p class="mt-1 text-sm text-slate-600">Anda tetap dapat memesan tanpa akun, atau buat akun untuk menyimpan riwayat pesanan.</p>

            <form method="POST" action="<?php echo e(route('register.submit')); ?>" class="mt-6 space-y-4">
                <?php echo csrf_field(); ?>
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-800 mb-1">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="<?php echo e(old('name')); ?>" required placeholder="Masukkan nama lengkap" class="input-catering">
                </div>

                <div>
                    <label for="phone" class="block text-sm font-semibold text-slate-800 mb-1">Nomor WhatsApp</label>
                    <input type="text" id="phone" name="phone" value="<?php echo e(old('phone')); ?>" required placeholder="0812xxxxxxxx" class="input-catering">
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-800 mb-1">Alamat Email</label>
                    <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>" required placeholder="email@contoh.com" class="input-catering">
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-800 mb-1">Kata Sandi</label>
                    <input type="password" id="password" name="password" required placeholder="Minimal 6 karakter" class="input-catering">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-slate-800 mb-1">Konfirmasi Kata Sandi</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Ulangi kata sandi" class="input-catering">
                </div>

                <button type="submit" class="btn-forest w-full">
                    <span>Daftar Akun</span>
                </button>
            </form>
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
<?php /**PATH C:\PROJECT\Katering\resources\views/auth/register.blade.php ENDPATH**/ ?>