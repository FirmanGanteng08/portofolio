<?php $__env->startSection('title', 'Messages'); ?>
<?php $__env->startSection('page-title', 'Messages'); ?>

<?php $__env->startSection('content'); ?>
<div class="admin-card">
    <div class="card-header">
        <h3><i class="fas fa-inbox"></i> Inbox</h3>
        <span class="inbox-count"><?php echo e($messages->total()); ?> total</span>
    </div>

    <div class="messages-inbox">
        <?php $__empty_1 = true; $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <a href="<?php echo e(route('admin.messages.show', $message)); ?>" class="inbox-item <?php echo e(!$message->is_read ? 'unread' : ''); ?>">
            <div class="inbox-avatar"><?php echo e(strtoupper(substr($message->name, 0, 1))); ?></div>
            <div class="inbox-content">
                <div class="inbox-header">
                    <span class="inbox-name"><?php echo e($message->name); ?></span>
                    <span class="inbox-time"><?php echo e($message->created_at->diffForHumans()); ?></span>
                </div>
                <div class="inbox-email"><?php echo e($message->email); ?></div>
                <?php if($message->subject): ?>
                    <div class="inbox-subject"><?php echo e($message->subject); ?></div>
                <?php endif; ?>
                <div class="inbox-preview"><?php echo e(Str::limit($message->message, 100)); ?></div>
            </div>
            <?php if(!$message->is_read): ?><span class="unread-indicator"></span><?php endif; ?>
        </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <p>No messages yet. They'll appear here once someone contacts you.</p>
        </div>
        <?php endif; ?>
    </div>

    <div class="pagination-wrapper">
        <?php echo e($messages->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\XI SIJA 2\pm 2\portfolio\resources\views/admin/messages/index.blade.php ENDPATH**/ ?>