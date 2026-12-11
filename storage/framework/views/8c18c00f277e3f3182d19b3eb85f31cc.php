<?php $__env->startSection('content'); ?>
<main class="container py-5" style="max-width: 920px">
    <h1 class="h3 mb-4">Notifikasi</h1>
    <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <article class="card mb-3 <?php echo e($notification->read_at ? '' : 'border-warning'); ?>">
            <div class="card-body d-flex justify-content-between gap-3">
                <div>
                    <h2 class="h6 mb-1"><?php echo e($notification->data['title'] ?? 'Informasi LauKita'); ?></h2>
                    <p class="mb-1"><?php echo e($notification->data['message'] ?? ''); ?></p>
                    <small class="text-muted"><?php echo e($notification->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i')); ?></small>
                </div>
                <?php if(!$notification->read_at): ?>
                    <form method="POST" action="<?php echo e(route('user.notifications.read', $notification->id)); ?>"><?php echo csrf_field(); ?><button class="btn btn-sm btn-outline-secondary">Tandai dibaca</button></form>
                <?php endif; ?>
                <?php if(!empty($notification->data['action_url'])): ?><a class="btn btn-sm btn-outline-primary align-self-start" href="<?php echo e($notification->data['action_url']); ?>">Buka</a><?php endif; ?>
            </div>
        </article>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="card"><div class="card-body text-muted">Belum ada notifikasi.</div></div>
    <?php endif; ?>
    <?php echo e($notifications->links()); ?>

</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\PROJECT\Katering\resources\views\notifications\index.blade.php ENDPATH**/ ?>