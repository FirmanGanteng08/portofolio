<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('page-title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card" data-icon-color="#00d4ff">
        <div class="stat-icon"><i class="fas fa-code-branch"></i></div>
        <div class="stat-data">
            <span class="stat-num"><?php echo e($stats['projects']); ?></span>
            <span class="stat-lbl">Total Projects</span>
        </div>
    </div>
    <div class="stat-card" data-icon-color="#7b2fff">
        <div class="stat-icon"><i class="fas fa-envelope"></i></div>
        <div class="stat-data">
            <span class="stat-num"><?php echo e($stats['messages']); ?></span>
            <span class="stat-lbl">Total Messages</span>
        </div>
    </div>
    <div class="stat-card" data-icon-color="#ff6b6b">
        <div class="stat-icon"><i class="fas fa-bell"></i></div>
        <div class="stat-data">
            <span class="stat-num"><?php echo e($stats['unread_messages']); ?></span>
            <span class="stat-lbl">Unread Messages</span>
        </div>
    </div>
    <div class="stat-card" data-icon-color="#43e97b">
        <div class="stat-icon"><i class="fas fa-tools"></i></div>
        <div class="stat-data">
            <span class="stat-num"><?php echo e($stats['skills']); ?></span>
            <span class="stat-lbl">Skills Listed</span>
        </div>
    </div>
</div>

<div class="admin-grid-2">
    <!-- Recent Messages -->
    <div class="admin-card">
        <div class="card-header">
            <h3><i class="fas fa-inbox"></i> Recent Messages</h3>
            <a href="<?php echo e(route('admin.messages.index')); ?>" class="card-link">View All</a>
        </div>
        <div class="messages-list">
            <?php $__empty_1 = true; $__currentLoopData = $recentMessages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $msg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <a href="<?php echo e(route('admin.messages.show', $msg)); ?>" class="message-item <?php echo e(!$msg->is_read ? 'unread' : ''); ?>">
                <div class="msg-avatar"><?php echo e(strtoupper(substr($msg->name, 0, 1))); ?></div>
                <div class="msg-info">
                    <span class="msg-name"><?php echo e($msg->name); ?></span>
                    <span class="msg-preview"><?php echo e(Str::limit($msg->message, 60)); ?></span>
                </div>
                <div class="msg-meta">
                    <span class="msg-time"><?php echo e($msg->created_at->diffForHumans()); ?></span>
                    <?php if(!$msg->is_read): ?><span class="unread-dot"></span><?php endif; ?>
                </div>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p>No messages yet</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="admin-card">
        <div class="card-header">
            <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
        </div>
        <div class="quick-actions">
            <a href="<?php echo e(route('admin.projects.create')); ?>" class="quick-action-btn">
                <i class="fas fa-plus-circle"></i>
                <span>Add New Project</span>
            </a>
            <a href="<?php echo e(route('admin.projects.index')); ?>" class="quick-action-btn">
                <i class="fas fa-list"></i>
                <span>Manage Projects</span>
            </a>
            <a href="<?php echo e(route('admin.messages.index')); ?>" class="quick-action-btn">
                <i class="fas fa-envelope-open"></i>
                <span>View Messages</span>
            </a>
            <a href="<?php echo e(route('home')); ?>" target="_blank" class="quick-action-btn">
                <i class="fas fa-external-link-alt"></i>
                <span>View Portfolio</span>
            </a>
        </div>

        <!-- Projects Overview -->
        <div class="card-header" style="margin-top:1.5rem">
            <h3><i class="fas fa-chart-bar"></i> Projects</h3>
            <a href="<?php echo e(route('admin.projects.index')); ?>" class="card-link">Manage</a>
        </div>
        <div class="projects-mini-list">
            <?php $__currentLoopData = $projects->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="mini-project">
                <span class="mini-project-name"><?php echo e($project->title); ?></span>
                <span class="mini-project-category <?php echo e($project->category); ?>"><?php echo e(ucfirst($project->category)); ?></span>
                <div class="mini-project-actions">
                    <a href="<?php echo e(route('admin.projects.edit', $project)); ?>" title="Edit"><i class="fas fa-edit"></i></a>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\XI SIJA 2\pm 2\portfolio\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>