<?php $__env->startSection('title', 'Add Project'); ?>
<?php $__env->startSection('page-title', 'Add New Project'); ?>

<?php $__env->startSection('content'); ?>
<div class="admin-card">
    <div class="card-header">
        <h3><i class="fas fa-plus-circle"></i> New Project</h3>
        <a href="<?php echo e(route('admin.projects.index')); ?>" class="btn btn-ghost btn-sm">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>

    <form action="<?php echo e(route('admin.projects.store')); ?>" method="POST" enctype="multipart/form-data" class="admin-form">
        <?php echo csrf_field(); ?>

        <div class="form-grid-2">
            <div class="form-group">
                <label class="form-label">Project Title <span class="required">*</span></label>
                <input type="text" name="title" class="form-control" value="<?php echo e(old('title')); ?>" required placeholder="e.g. E-Commerce Platform">
            </div>
            <div class="form-group">
                <label class="form-label">Category <span class="required">*</span></label>
                <select name="category" class="form-control" required>
                    <option value="web"     <?php echo e(old('category') == 'web'     ? 'selected' : ''); ?>>Web App</option>
                    <option value="mobile"  <?php echo e(old('category') == 'mobile'  ? 'selected' : ''); ?>>Mobile</option>
                    <option value="desktop" <?php echo e(old('category') == 'desktop' ? 'selected' : ''); ?>>Desktop</option>
                    <option value="other"   <?php echo e(old('category') == 'other'   ? 'selected' : ''); ?>>Other</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Short Description <span class="required">*</span></label>
            <textarea name="description" class="form-control" rows="3" required
                      placeholder="Brief description (max 500 chars)..."><?php echo e(old('description')); ?></textarea>
        </div>

        <div class="form-group">
            <label class="form-label">Full Description</label>
            <textarea name="long_description" class="form-control" rows="5"
                      placeholder="Detailed description for modal popup..."><?php echo e(old('long_description')); ?></textarea>
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label class="form-label">Demo URL</label>
                <input type="url" name="demo_url" class="form-control" value="<?php echo e(old('demo_url')); ?>"
                       placeholder="https://demo.example.com">
            </div>
            <div class="form-group">
                <label class="form-label">GitHub URL</label>
                <input type="url" name="github_url" class="form-control" value="<?php echo e(old('github_url')); ?>"
                       placeholder="https://github.com/...">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Tech Stack <span class="form-hint">(comma separated)</span></label>
            <input type="text" name="tech_stack" class="form-control" value="<?php echo e(old('tech_stack')); ?>"
                   placeholder="Laravel, MySQL, Vue.js, JavaScript">
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label class="form-label">Project Image</label>
                <div class="file-upload-wrapper">
                    <input type="file" name="image" id="imageUpload" accept="image/*" class="file-input"
                           onchange="previewImage(this)">
                    <label for="imageUpload" class="file-upload-label">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <span>Click to upload or drag & drop</span>
                        <small>JPG, PNG, WebP — max 4MB</small>
                    </label>
                    <img id="imagePreview" src="" alt="Preview" style="display:none; margin-top:1rem; border-radius:8px; max-height:150px;">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Sort Order</label>
                <input type="number" name="sort_order" class="form-control" value="<?php echo e(old('sort_order', 0)); ?>" min="0">
                <div class="form-group" style="margin-top:1rem">
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_featured" value="1" <?php echo e(old('is_featured') ? 'checked' : ''); ?>>
                        <span class="checkbox-custom"></span>
                        Mark as Featured Project
                    </label>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Save Project
            </button>
            <a href="<?php echo e(route('admin.projects.index')); ?>" class="btn btn-ghost">Cancel</a>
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

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\XI SIJA 2\pm 2\portfolio\resources\views/admin/projects/create.blade.php ENDPATH**/ ?>