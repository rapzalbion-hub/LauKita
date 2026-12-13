<?php if (isset($component)) { $__componentOriginalfcad64dfa01b029ba835611407e96dec = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfcad64dfa01b029ba835611407e96dec = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.customer-layout','data' => ['title' => 'Profil Saya']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('customer-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Profil Saya']); ?>
    <div class="mx-auto w-full max-w-3xl px-4 py-8 sm:px-6 sm:py-12">
        <div class="mb-6">
            <p class="text-sm font-semibold text-forest-800">Akun pelanggan</p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Profil Saya</h1>
            <p class="mt-2 text-sm text-slate-600">Kelola foto profil dan keamanan akun Anda.</p>
        </div>

        <div class="space-y-5">
            <section class="card-surface p-5 sm:p-7" aria-labelledby="profile-photo-heading">
                <h2 id="profile-photo-heading" class="text-lg font-extrabold text-slate-900">Foto profil</h2>
                <p class="mt-1 text-sm text-slate-600">Gunakan gambar JPG, PNG, atau WebP hingga 2 MB.</p>

                <div class="mt-5 flex flex-col gap-5 sm:flex-row sm:items-center">
                    <div class="flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-full border border-slate-200 bg-cream-100 text-2xl font-extrabold text-forest-900">
                        <?php if($user->avatar_path): ?>
                            <img src="<?php echo e(\Illuminate\Support\Facades\Storage::disk('public')->url($user->avatar_path)); ?>" alt="Foto profil <?php echo e($user->name); ?>" class="h-full w-full object-cover">
                        <?php else: ?>
                            <?php echo e(\Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 1))); ?>

                        <?php endif; ?>
                    </div>

                    <form method="POST" action="<?php echo e(route('customer.profile.photo.update')); ?>" enctype="multipart/form-data" class="min-w-0 flex-1 space-y-3">
                        <?php echo csrf_field(); ?>
                        <div>
                            <label for="photo" class="mb-1.5 block text-sm font-semibold text-slate-700">Pilih foto baru</label>
                            <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" required class="block min-h-11 w-full rounded-lg border border-slate-300 bg-white text-sm text-slate-700 file:mr-4 file:min-h-11 file:border-0 file:bg-cream-100 file:px-4 file:font-semibold file:text-slate-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest-700">
                            <?php $__errorArgs = ['photo', 'photo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm font-medium text-red-700"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <button type="submit" class="btn-forest min-h-11 justify-center">Simpan Foto</button>
                    </form>
                </div>
            </section>

            <section class="card-surface p-5 sm:p-7" aria-labelledby="password-heading">
                <h2 id="password-heading" class="text-lg font-extrabold text-slate-900">Ganti password</h2>
                <p class="mt-1 text-sm text-slate-600">Masukkan password saat ini untuk mengatur password baru.</p>

                <form method="POST" action="<?php echo e(route('customer.profile.password.update')); ?>" class="mt-5 space-y-4">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <div>
                        <label for="current_password" class="mb-1.5 block text-sm font-semibold text-slate-700">Password saat ini</label>
                        <input id="current_password" name="current_password" type="password" autocomplete="current-password" required class="min-h-11 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-forest-700 focus:outline-none focus:ring-2 focus:ring-forest-100">
                        <?php $__errorArgs = ['current_password', 'passwordUpdate'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-1 text-sm font-medium text-red-700"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-semibold text-slate-700">Password baru</label>
                        <input id="password" name="password" type="password" autocomplete="new-password" required class="min-h-11 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-forest-700 focus:outline-none focus:ring-2 focus:ring-forest-100">
                        <?php $__errorArgs = ['password', 'passwordUpdate'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-1 text-sm font-medium text-red-700"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold text-slate-700">Konfirmasi password baru</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="min-h-11 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-forest-700 focus:outline-none focus:ring-2 focus:ring-forest-100">
                    </div>
                    <button type="submit" class="btn-forest min-h-11 justify-center">Ganti Password</button>
                </form>
            </section>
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
<?php /**PATH C:\PROJECT\Katering\resources\views/customer/profile.blade.php ENDPATH**/ ?>