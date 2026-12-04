<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Akun'); ?> - LauKita Catering</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="auth-canvas min-h-screen px-4 py-8 text-slate-900 antialiased sm:px-6 sm:py-12">
    <main class="mx-auto flex min-h-[calc(100vh-4rem)] w-full max-w-md flex-col justify-center">
        <a href="<?php echo e(route('home')); ?>" class="mx-auto mb-6 inline-flex min-h-11 items-center rounded-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest-700" aria-label="LauKita Catering, beranda">
            <img src="<?php echo e(asset('images/logo.webp')); ?>" alt="LauKita Catering Lezat, Untuk Kita" width="380" height="254" class="h-24 w-auto max-w-[144px] object-contain">
        </a>
        <div class="card-surface p-6 sm:p-8">
            <?php echo $__env->yieldContent('content'); ?><?php echo e($slot ?? ''); ?>

        </div>
    </main>
</body>
</html>
<?php /**PATH C:\PROJECT\Katering\resources\views\layouts\guest.blade.php ENDPATH**/ ?>