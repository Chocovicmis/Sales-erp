

<?php $__env->startSection('title', 'Sales Leads'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">All Leads</h5>
        <a href="<?php echo e(route('sales.leads.create')); ?>" class="btn btn-primary">+ Add Lead</a>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Client</th>
                    <th>Source</th>
                    <th>City</th>
                    <th>Sales Person</th>
                    <th>Lead Status</th>
                    <th>Current Status</th>
                    <th>Next Followup</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $leads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lead): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($lead->id); ?></td>
                        <td><?php echo e($lead->client_name ?: '-'); ?></td>
                        <td><?php echo e($lead->source_of_inquiry ?: '-'); ?></td>
                        <td><?php echo e($lead->city ?: '-'); ?></td>
                        <td><?php echo e($lead->sales_person ?: '-'); ?></td>
                        <td><?php echo e($lead->lead_status ?: '-'); ?></td>

                        <td>
                            <?php
                                $status = $lead->current_status;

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

                        <td><?php echo e($lead->latestFollowup->next_followup_date ?? '-'); ?></td>

                        <td>
                            <a href="<?php echo e(route('sales.leads.show', $lead->id)); ?>" class="btn btn-sm btn-dark">Open</a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="9" class="text-center">No leads found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        <?php echo e($leads->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\New folder\myproject\resources\views/sales/leads/index.blade.php ENDPATH**/ ?>