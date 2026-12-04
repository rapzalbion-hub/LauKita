<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Akun'); ?> - LauKita Catering</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="min-h-screen bg-cream-100 text-slate-900">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex min-h-[72px] max-w-5xl items-center px-4 sm:px-6">
            <a href="<?php echo e(route('home')); ?>" class="inline-flex min-h-11 items-center rounded-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest-700" aria-label="LauKita Catering, beranda">
                <img src="<?php echo e(asset('images/logo.webp')); ?>" alt="LauKita Catering Lezat, Untuk Kita" width="380" height="254" class="h-16 w-auto max-w-[112px] object-contain">
            </a>
        </div>
    </header>
    <?php if(isset($header)): ?>
        <div class="border-b border-slate-200 bg-white px-4 py-4 sm:px-6">
            <div class="mx-auto max-w-5xl"><?php echo e($header); ?></div>
        </div>
    <?php endif; ?>
    <main class="mx-auto w-full max-w-5xl px-4 py-6 sm:px-6 sm:py-8">
        <?php echo e($slot ?? ''); ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>
</body>
</html>
<?php /**PATH C:\PROJECT\Katering\resources\views\layouts\app.blade.php ENDPATH**/ ?>