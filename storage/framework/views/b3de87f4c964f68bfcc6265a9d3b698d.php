

<?php $__env->startSection('title', 'Sales Pipeline'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .pipeline-wrapper {
        overflow-x: auto;
        padding-bottom: 10px;
    }

    .pipeline-board {
        display: flex;
        gap: 18px;
        min-width: 1600px;
        align-items: flex-start;
    }

    .pipeline-column {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        width: 320px;
        min-width: 320px;
        padding: 14px;
    }

    .pipeline-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 14px;
        padding-bottom: 10px;
        border-bottom: 1px solid #e2e8f0;
    }

    .pipeline-title {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
    }

    .pipeline-count {
        background: #e2e8f0;
        color: #0f172a;
        font-size: 12px;
        font-weight: 700;
        padding: 5px 10px;
        border-radius: 999px;
    }

    .lead-pipeline-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 14px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        margin-bottom: 12px;
    }

    .lead-card-name {
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 3px;
    }

    .lead-card-company {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 10px;
    }

    .lead-card-meta {
        font-size: 12px;
        color: #475569;
        margin-bottom: 6px;
    }

    .lead-card-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        margin-top: 6px;
    }

    .badge-overdue {
        background: #fee2e2;
        color: #dc2626;
    }

    .badge-normal {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .pipeline-empty {
        text-align: center;
        color: #94a3b8;
        font-size: 13px;
        padding: 20px 10px;
    }

    .stage-New { border-top: 4px solid #3b82f6; }
    .stage-Qualified { border-top: 4px solid #6366f1; }
    .stage-Meeting-Scheduled { border-top: 4px solid #a855f7; }
    .stage-Follow-Up { border-top: 4px solid #f97316; }
    .stage-Proposal { border-top: 4px solid #06b6d4; }
    .stage-Negotiation { border-top: 4px solid #eab308; }
    .stage-Closed-Won { border-top: 4px solid #22c55e; }
    .stage-Closed-Lost { border-top: 4px solid #ef4444; }
</style>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Pipeline Board</h5>
    <a href="<?php echo e(route('sales.leads.create')); ?>" class="btn btn-primary">+ Add Lead</a>
</div>

<div class="pipeline-wrapper">
    <div class="pipeline-board">
        <?php $__currentLoopData = $stages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="pipeline-column">
                <div class="pipeline-header">
                    <div class="pipeline-title"><?php echo e($stage); ?></div>
                    <div class="pipeline-count"><?php echo e($pipelineData[$stage]->count()); ?></div>
                </div>

                <?php $__empty_1 = true; $__currentLoopData = $pipelineData[$stage]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lead): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="lead-pipeline-card stage-<?php echo e(str_replace(' ', '-', $stage)); ?>">
                        <div class="lead-card-name">
                            <?php echo e($lead->client_name ?: 'No Client Name'); ?>

                        </div>

                        <div class="lead-card-company">
                            <?php echo e($lead->company_name ?: 'No Company Name'); ?>

                        </div>

                        <div class="lead-card-meta">
                            <strong>Enquiry:</strong> <?php echo e($lead->enquiry_number); ?>

                        </div>

                        <div class="lead-card-meta">
                            <strong>Source:</strong> <?php echo e($lead->source_of_inquiry ?: '-'); ?>

                        </div>

                        <div class="lead-card-meta">
                            <strong>Sales:</strong> <?php echo e($lead->sales_person ?: '-'); ?>

                        </div>

                        <div class="lead-card-meta">
                            <strong>Next Follow Up:</strong> <?php echo e($lead->next_followup_date ?: '-'); ?>

                        </div>

                        <div class="lead-card-meta">
                            <strong>Budget:</strong> <?php echo e($lead->budget ?: '-'); ?>

                        </div>

                        <?php if($lead->is_overdue): ?>
                            <span class="lead-card-badge badge-overdue">Overdue</span>
                        <?php else: ?>
                            <span class="lead-card-badge badge-normal"><?php echo e($lead->lead_status); ?></span>
                        <?php endif; ?>

                        <div class="mt-3">
                            <a href="<?php echo e(route('sales.leads.show', $lead->id)); ?>" class="btn btn-sm btn-dark w-100">
                                View Details
                            </a>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="pipeline-empty">
                        No leads in this stage
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\New folder\myproject\resources\views/sales/pipeline.blade.php ENDPATH**/ ?>