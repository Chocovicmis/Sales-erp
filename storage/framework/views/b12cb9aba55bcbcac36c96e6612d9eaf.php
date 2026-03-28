

<?php $__env->startSection('title', 'Upload Visiting Card'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-card">
    <h5 class="mb-3">Upload Visiting Card Image</h5>
    <p class="text-muted">Upload a clear image of the visiting card to extract details automatically.</p>

    <form action="/upload" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <div class="mb-3">
            <label class="form-label">Select Card Image</label>
            <input type="file" name="card_image" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Upload & Extract</button>
    </form>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger mt-3">
            <?php echo e($errors->first()); ?>

        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\New folder\myproject\resources\views/upload.blade.php ENDPATH**/ ?>