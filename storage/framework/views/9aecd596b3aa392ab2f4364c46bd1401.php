

<?php $__env->startSection('title', 'All Follow Ups'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">All Follow Ups</h5>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Lead</th>
                    <th>Company</th>
                    <th>Topic</th>
                    <th>Next Date</th>
                    <th>Status</th>
                    <th>Sales Person</th>
                    <th>View Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $followups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $followup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
    <?php
        $status = $followup->current_view_status ?: 'Unattended';

        $badgeClass = match($status) {
            'Order Received' => 'bg-success',
            'Order Lost' => 'bg-danger',
            'Retail Purchase' => 'bg-info text-dark',
            'Double Punched' => 'bg-dark',
            'Over Due' => 'bg-warning text-dark',
            'Today' => 'bg-primary',
            'Up-Coming' => 'bg-secondary',
            default => 'bg-light text-dark',
        };
    ?>

    <span class="badge <?php echo e($badgeClass); ?>"><?php echo e($status); ?></span>
</td>
                        <td><?php echo e($followup->lead->client_name ?? ''); ?></td>
                        <td><?php echo e($followup->lead->company_name ?? ''); ?></td>
                        <td><?php echo e($followup->followup_topic); ?></td>
                        <td><?php echo e($followup->next_followup_date); ?></td>
                        <td><?php echo e($followup->status); ?></td>
                        <td><?php echo e($followup->sales_person); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center">No follow-ups found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        <?php echo e($followups->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\New folder\myproject\resources\views/sales/followups/index.blade.php ENDPATH**/ ?>