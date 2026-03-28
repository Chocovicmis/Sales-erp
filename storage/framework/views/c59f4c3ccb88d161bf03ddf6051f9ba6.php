

<?php $__env->startSection('title', 'Verify Visiting Card Details'); ?>

<?php $__env->startSection('content'); ?>
    <div class="row">
        <div class="col-md-4 mb-4">
            <h5 class="mb-3">Uploaded Card</h5>
            <img src="/storage/<?php echo e($image); ?>" class="img-fluid card-preview">
        </div>

        <div class="col-md-8">
            <form method="POST" action="/save-card">
                <?php echo csrf_field(); ?>

                <input type="hidden" name="card_image" value="<?php echo e($image); ?>">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Company Name</label>
                        <input type="text" name="company_name" class="form-control" value="<?php echo e($company_name); ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Person Name</label>
                        <input type="text" name="person_name" class="form-control" value="<?php echo e($person_name); ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Contact 1</label>
                        <input type="text" name="contact1" class="form-control" value="<?php echo e($contact1); ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Contact 2</label>
                        <input type="text" name="contact2" class="form-control" value="<?php echo e($contact2); ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="text" name="email" class="form-control" value="<?php echo e($email); ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Website</label>
                        <input type="text" name="website" class="form-control" value="<?php echo e($website); ?>">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="3"><?php echo e($address); ?></textarea>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label d-block">Category</label>
                        <label class="me-3"><input type="checkbox" name="category[]" value="New Factory"> New Factory</label>
                        <label class="me-3"><input type="checkbox" name="category[]" value="New Product"> New Product</label>
                        <label class="me-3"><input type="checkbox" name="category[]" value="New Vendor"> New Vendor</label>
                        <label class="me-3"><input type="checkbox" name="category[]" value="R&D"> R&D</label>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Exhibition Name</label>
                        <input type="text" name="exhibition_name" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Filled By</label>
                        <input type="text" name="filled_by" class="form-control">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Other Info</label>
                        <textarea name="other_info" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="col-md-12">
                        <button class="btn btn-success">Save Card</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\New folder\myproject\resources\views/card-form.blade.php ENDPATH**/ ?>