<?php $__env->startSection('title', 'Projects'); ?>
<?php $__env->startSection('page-title', 'Manage Projects'); ?>

<?php $__env->startSection('content'); ?>
<div class="admin-card">
    <div class="card-header">
        <h3><i class="fas fa-code-branch"></i> All Projects</h3>
        <a href="<?php echo e(route('admin.projects.create')); ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Add Project
        </a>
    </div>

    <div class="table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Project</th>
                    <th>Category</th>
                    <th>Featured</th>
                    <th>Tech Stack</th>
                    <th>Links</th>
                    <th>Order</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($project->id); ?></td>
                    <td>
                        <div class="table-project">
                            <span class="table-project-title"><?php echo e($project->title); ?></span>
                            <span class="table-project-desc"><?php echo e(Str::limit($project->description, 50)); ?></span>
                        </div>
                    </td>
                    <td><span class="badge-cat <?php echo e($project->category); ?>"><?php echo e(ucfirst($project->category)); ?></span></td>
                    <td>
                        <?php if($project->is_featured): ?>
                            <span class="badge-yes"><i class="fas fa-star"></i> Yes</span>
                        <?php else: ?>
                            <span class="badge-no">No</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="tech-tags-mini">
                            <?php $__currentLoopData = array_slice($project->tech_stack ?? [], 0, 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tech): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span><?php echo e($tech); ?></span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </td>
                    <td>
                        <div class="link-icons">
                            <?php if($project->demo_url): ?>
                                <a href="<?php echo e($project->demo_url); ?>" target="_blank" title="Demo"><i class="fas fa-external-link-alt"></i></a>
                            <?php endif; ?>
                            <?php if($project->github_url): ?>
                                <a href="<?php echo e($project->github_url); ?>" target="_blank" title="GitHub"><i class="fab fa-github"></i></a>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td><?php echo e($project->sort_order); ?></td>
                    <td>
                        <div class="action-btns">
                            <a href="<?php echo e(route('admin.projects.edit', $project)); ?>" class="btn-icon btn-edit" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="<?php echo e(route('admin.projects.destroy', $project)); ?>" method="POST"
                                  onsubmit="return confirm('Hapus project ini?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn-icon btn-delete" title="Delete">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <i class="fas fa-code-branch"></i>
                            <p>No projects yet. <a href="<?php echo e(route('admin.projects.create')); ?>">Add one now!</a></p>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\XI SIJA 2\pm 2\portfolio\resources\views/admin/projects/index.blade.php ENDPATH**/ ?>