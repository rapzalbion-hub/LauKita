<?php $__env->startSection('title', 'Lupa Kata Sandi'); ?>

<?php $__env->startSection('content'); ?>
    <h1 class="text-2xl font-extrabold text-slate-900">Lupa kata sandi?</h1>
    <p class="mt-2 text-sm leading-relaxed text-slate-600">Masukkan alamat email akunmu. Kami akan mengirimkan tautan untuk mengatur ulang kata sandi.</p>

    <?php if(session('status')): ?>
        <div class="mt-5 rounded-lg border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900" role="status">
            <?php echo e(session('status')); ?>

        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('password.email')); ?>" class="mt-6 space-y-5">
        <?php echo csrf_field(); ?>
        <div>
            <label for="email" class="mb-1 block text-sm font-semibold text-slate-800">Alamat email</label>
            <input id="email" type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus autocomplete="email" placeholder="email@contoh.com"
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
        <button type="submit" class="btn-forest min-h-11 w-full">Kirim tautan reset</button>
    </form>

    <p class="mt-6 text-center text-sm">
        <a href="<?php echo e(route('login')); ?>" class="font-semibold text-forest-800 underline decoration-forest-300 underline-offset-2 hover:text-forest-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest-700">Kembali ke halaman masuk</a>
    </p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\PROJECT\Katering\resources\views\auth\forgot-password.blade.php ENDPATH**/ ?>