

<?php $__env->startSection('title', 'Saved Visiting Cards'); ?>

<?php $__env->startSection('content'); ?>
<?php if(session('success')): ?>
    <div class="alert alert-success"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<div class="page-card">
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Company</th>
                    <th>Person</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>Website</th>
                    <th>Category</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><img src="/storage/<?php echo e($card->card_image); ?>" width="90" class="rounded border"></td>
                        <td><?php echo e($card->company_name); ?></td>
                        <td><?php echo e($card->person_name); ?></td>
                        <td><?php echo e($card->contact1); ?><br><?php echo e($card->contact2); ?></td>
                        <td><?php echo e($card->email); ?></td>
                        <td><?php echo e($card->website); ?></td>
                        <td>
                            <?php if($card->category): ?>
                                <?php $__currentLoopData = explode(',', $card->category); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span class="badge-custom"><?php echo e($cat); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center">No cards found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\New folder\myproject\resources\views/cards.blade.php ENDPATH**/ ?>