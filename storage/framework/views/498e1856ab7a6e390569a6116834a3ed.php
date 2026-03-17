<?php $__env->startSection('title', 'Edit Project'); ?>
<?php $__env->startSection('page-title', 'Edit Project'); ?>

<?php $__env->startSection('content'); ?>
<div class="admin-card">
    <div class="card-header">
        <h3><i class="fas fa-edit"></i> Edit: <?php echo e($project->title); ?></h3>
        <a href="<?php echo e(route('admin.projects.index')); ?>" class="btn btn-ghost btn-sm">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>

    <form action="<?php echo e(route('admin.projects.update', $project)); ?>" method="POST" enctype="multipart/form-data" class="admin-form">
        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>

        <div class="form-grid-2">
            <div class="form-group">
                <label class="form-label">Project Title <span class="required">*</span></label>
                <input type="text" name="title" class="form-control" value="<?php echo e(old('title', $project->title)); ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Category <span class="required">*</span></label>
                <select name="category" class="form-control" required>
                    <?php $__currentLoopData = ['web','mobile','desktop','other']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($cat); ?>" <?php echo e(old('category', $project->category) == $cat ? 'selected' : ''); ?>>
                            <?php echo e(ucfirst($cat)); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Short Description <span class="required">*</span></label>
            <textarea name="description" class="form-control" rows="3" required><?php echo e(old('description', $project->description)); ?></textarea>
        </div>

        <div class="form-group">
            <label class="form-label">Full Description</label>
            <textarea name="long_description" class="form-control" rows="5"><?php echo e(old('long_description', $project->long_description)); ?></textarea>
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label class="form-label">Demo URL</label>
                <input type="url" name="demo_url" class="form-control" value="<?php echo e(old('demo_url', $project->demo_url)); ?>">
            </div>
            <div class="form-group">
                <label class="form-label">GitHub URL</label>
                <input type="url" name="github_url" class="form-control" value="<?php echo e(old('github_url', $project->github_url)); ?>">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Tech Stack <span class="form-hint">(comma separated)</span></label>
            <input type="text" name="tech_stack" class="form-control"
                   value="<?php echo e(old('tech_stack', implode(', ', $project->tech_stack ?? []))); ?>">
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label class="form-label">Project Image</label>
                <?php if($project->image): ?>
                    <div class="current-image">
                        <img src="<?php echo e(asset('storage/' . $project->image)); ?>" alt="Current" style="max-height:120px; border-radius:8px; margin-bottom:0.5rem">
                        <small class="text-muted">Upload new image to replace</small>
                    </div>
                <?php endif; ?>
                <div class="file-upload-wrapper">
                    <input type="file" name="image" id="imageUpload" accept="image/*" class="file-input"
                           onchange="previewImage(this)">
                    <label for="imageUpload" class="file-upload-label">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <span><?php echo e($project->image ? 'Replace image' : 'Upload image'); ?></span>
                        <small>JPG, PNG, WebP — max 4MB</small>
                    </label>
                    <img id="imagePreview" src="" alt="Preview" style="display:none; margin-top:1rem; border-radius:8px; max-height:150px;">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Sort Order</label>
                <input type="number" name="sort_order" class="form-control" value="<?php echo e(old('sort_order', $project->sort_order)); ?>" min="0">
                <div class="form-group" style="margin-top:1rem">
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_featured" value="1" <?php echo e(old('is_featured', $project->is_featured) ? 'checked' : ''); ?>>
                        <span class="checkbox-custom"></span>
                        Mark as Featured Project
                    </label>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update Project
            </button>
            <a href="<?php echo e(route('admin.projects.index')); ?>" class="btn btn-ghost">Cancel</a>
            <form action="<?php echo e(route('admin.projects.destroy', $project)); ?>" method="POST" style="display:inline"
                  onsubmit="return confirm('Hapus project ini secara permanen?')">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                <button type="submit" class="btn btn-danger btn-sm">
                    <i class="fas fa-trash-alt"></i> Delete
                </button>
            </form>
        </div>
    </form>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            const preview = document.getElementById('imagePreview');
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\XI SIJA 2\pm 2\portfolio\resources\views/admin/projects/edit.blade.php ENDPATH**/ ?>