

<?php $__env->startSection('title', 'Sales Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="row g-4">
    <div class="col-md-4">
        <div class="page-card">
            <h6>Total Leads</h6>
            <h2><?php echo e($totalLeads); ?></h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="page-card">
            <h6>New Leads</h6>
            <h2><?php echo e($newLeads); ?></h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="page-card">
            <h6>Today Follow Ups</h6>
            <h2><?php echo e($todayFollowups); ?></h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="page-card">
            <h6>Overdue Leads</h6>
            <h2><?php echo e($overdueLeads); ?></h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="page-card">
            <h6>Closed Won</h6>
            <h2><?php echo e($wonLeads); ?></h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="page-card">
            <h6>Closed Lost</h6>
            <h2><?php echo e($lostLeads); ?></h2>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\New folder\myproject\resources\views/sales/dashboard.blade.php ENDPATH**/ ?>