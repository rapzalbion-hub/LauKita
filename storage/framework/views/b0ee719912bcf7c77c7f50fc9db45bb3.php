
<?php if(auth()->guard()->check()): ?>
<?php $unread = auth()->user()->unreadNotifications()->count(); ?>

<a href="<?php echo e(route('user.notifications')); ?>"
   class="relative text-white/70 hover:text-white transition"
   title="Notifikasi">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
              d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
    </svg>
    <?php if($unread > 0): ?>
        <span class="absolute -top-1.5 -right-1.5 min-w-[18px] h-[18px] bg-red-600 text-white
                     text-[10px] font-bold rounded-full flex items-center justify-center px-1">
            <?php echo e($unread > 9 ? '9+' : $unread); ?>

        </span>
    <?php endif; ?>
</a>
<?php endif; ?>
<?php /**PATH C:\PROJECT\Katering\resources\views\components\notification-bell.blade.php ENDPATH**/ ?>