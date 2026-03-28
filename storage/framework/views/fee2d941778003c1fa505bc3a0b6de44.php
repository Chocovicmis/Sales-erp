

<?php $__env->startSection('title', 'Dropdown Masters'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .master-card {
        background: #fff;
        border-radius: 18px;
        padding: 20px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        margin-bottom: 20px;
    }

    .master-chip {
        display: inline-block;
        padding: 8px 14px;
        border-radius: 999px;
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        color: #0f172a;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        margin: 0 8px 10px 0;
    }

    .master-chip.active {
        background: #2563eb;
        color: #fff;
        border-color: #2563eb;
    }
</style>

<?php if(session('success')): ?>
    <div class="alert alert-success"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<div class="master-card">
    <h5 class="mb-3">Master Categories</h5>

    <?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('admin.masters.index', ['type' => $type])); ?>"
           class="master-chip <?php echo e($selectedType === $type ? 'active' : ''); ?>">
            <?php echo e(ucwords(str_replace('_', ' ', $type))); ?>

        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="master-card">
            <h5 class="mb-3">Add New Value</h5>

            <form method="POST" action="<?php echo e(route('admin.masters.store')); ?>">
                <?php echo csrf_field(); ?>

                <div class="mb-3">
                    <label class="form-label">Type</label>
                    <select name="type" class="form-select">
                        <?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($type); ?>" <?php echo e($selectedType === $type ? 'selected' : ''); ?>>
                                <?php echo e(ucwords(str_replace('_', ' ', $type))); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Value</label>
                    <input type="text" name="value" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="0">
                </div>

                <button class="btn btn-primary w-100">Add Value</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="master-card">
            <h5 class="mb-3">
                <?php echo e(ucwords(str_replace('_', ' ', $selectedType))); ?> List
            </h5>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Value</th>
                            <th>Sort Order</th>
                            <th>Status</th>
                            <th width="120">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $masters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $master): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($master->id); ?></td>
                                <td><?php echo e($master->value); ?></td>
                                <td><?php echo e($master->sort_order); ?></td>
                                <td><?php echo e($master->is_active ? 'Active' : 'Inactive'); ?></td>
                                <td>
                                    <form method="POST" action="<?php echo e(route('admin.masters.destroy', $master->id)); ?>" onsubmit="return confirm('Delete this value?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="text-center">No values found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\New folder\myproject\resources\views/admin/masters/index.blade.php ENDPATH**/ ?>