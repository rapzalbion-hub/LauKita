<?php $__env->startSection('title', 'Atur Ulang Kata Sandi'); ?>

<?php $__env->startSection('content'); ?>
    <h1 class="text-2xl font-extrabold text-slate-900">Atur ulang kata sandi</h1>
    <p class="mt-2 text-sm leading-relaxed text-slate-600">Buat kata sandi baru untuk akunmu.</p>

    <form method="POST" action="<?php echo e(route('password.store')); ?>" class="mt-6 space-y-5">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="token" value="<?php echo e($request->route('token')); ?>">

        <div>
            <label for="email" class="mb-1 block text-sm font-semibold text-slate-800">Alamat email</label>
            <input id="email" type="email" name="email" value="<?php echo e(old('email', $request->email)); ?>" required autofocus autocomplete="email"
                   class="input-catering <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-600 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm font-medium text-red-800"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <div>
            <label for="password" class="mb-1 block text-sm font-semibold text-slate-800">Kata sandi baru</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   class="input-catering <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-600 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm font-medium text-red-800"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <div>
            <label for="password_confirmation" class="mb-1 block text-sm font-semibold text-slate-800">Ulangi kata sandi baru</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="input-catering">
        </div>
        <button type="submit" class="btn-forest min-h-11 w-full">Simpan kata sandi baru</button>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\PROJECT\Katering\resources\views\auth\reset-password.blade.php ENDPATH**/ ?>