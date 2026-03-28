

<?php $__env->startSection('title', 'Create Sales Lead'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .crm-section-card {
        background: #ffffff;
        border-radius: 18px;
        padding: 22px;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06);
        border: 1px solid #e5e7eb;
        margin-bottom: 22px;
    }

    .crm-section-title {
        font-size: 18px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 18px;
        padding-bottom: 10px;
        border-bottom: 1px solid #e5e7eb;
    }

    .crm-label {
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
        display: block;
    }

    .crm-input, .crm-select, .crm-textarea {
        width: 100%;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        padding: 10px 12px;
        background: #fff;
    }

    .crm-textarea {
        min-height: 110px;
    }

    .crm-save-btn {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #fff;
        border: 0;
        padding: 12px 22px;
        border-radius: 12px;
        font-weight: 700;
    }

    .hidden-block {
        display: none;
    }
</style>

<?php if($errors->any()): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" action="<?php echo e(route('sales.leads.store')); ?>">
    <?php echo csrf_field(); ?>

    <div class="crm-section-card">
        <div class="crm-section-title">Basic Lead Information</div>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="crm-label">Client Name</label>
                <input type="text" name="client_name" class="crm-input" value="<?php echo e(old('client_name')); ?>">
            </div>

            <div class="col-md-4">
                <label class="crm-label">Company Name</label>
                <input type="text" name="company_name" class="crm-input" value="<?php echo e(old('company_name')); ?>">
            </div>

            <div class="col-md-4">
                <label class="crm-label">Contact Number</label>
                <input type="text" name="contact_number" class="crm-input" value="<?php echo e(old('contact_number')); ?>">
            </div>

            <div class="col-md-4">
                <label class="crm-label">Contact Email</label>
                <input type="email" name="contact_email" class="crm-input" value="<?php echo e(old('contact_email')); ?>">
            </div>

            <div class="col-md-4">
                <label class="crm-label">Client Type</label>
                <select name="client_type" class="crm-select">
                    <option value="">Select Client Type</option>
                    <?php $__currentLoopData = $clientTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($item); ?>" <?php echo e(old('client_type') == $item ? 'selected' : ''); ?>>
                            <?php echo e($item); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="col-md-4">
                <label class="crm-label">City</label>
                <input type="text" name="city" class="crm-input" value="<?php echo e(old('city')); ?>">
            </div>
        </div>
    </div>

    <div class="crm-section-card">
        <div class="crm-section-title">Source & Requirement</div>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="crm-label">Source of Inquiry</label>
                <select name="source_of_inquiry" id="source_of_inquiry" class="crm-select">
                    <option value="">Select Source</option>
                    <?php $__currentLoopData = $sources; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($item); ?>" <?php echo e(old('source_of_inquiry') == $item ? 'selected' : ''); ?>>
                            <?php echo e($item); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="col-md-4">
                <label class="crm-label">Lead Nature</label>
                <input type="text" name="lead_nature" id="lead_nature" class="crm-input" value="<?php echo e(old('lead_nature')); ?>" readonly>
            </div>

            <div class="col-md-4">
                <label class="crm-label">Event</label>
                <select name="event_name" class="crm-select">
                    <option value="">Select Event</option>
                    <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($item); ?>" <?php echo e(old('event_name') == $item ? 'selected' : ''); ?>>
                            <?php echo e($item); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="col-md-4">
                <label class="crm-label">Requirement Type</label>
                <select name="requirement_type" class="crm-select">
                    <option value="">Select Requirement Type</option>
                    <?php $__currentLoopData = $requirementTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($item); ?>" <?php echo e(old('requirement_type') == $item ? 'selected' : ''); ?>>
                            <?php echo e($item); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="col-md-4">
                <label class="crm-label">Quantity</label>
                <input type="number" name="quantity" class="crm-input" value="<?php echo e(old('quantity')); ?>">
            </div>

            <div class="col-md-4">
                <label class="crm-label">Date of Event</label>
                <input type="date" name="date_of_event" class="crm-input" value="<?php echo e(old('date_of_event')); ?>">
            </div>

            <div class="col-md-4">
                <label class="crm-label">Budget Range</label>
                <select name="budget_range" id="budget_range" class="crm-select">
                    <option value="">Select Budget Range</option>
                    <?php $__currentLoopData = $budgetRanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($item); ?>" <?php echo e(old('budget_range') == $item ? 'selected' : ''); ?>>
                            <?php echo e($item); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="col-md-4 hidden-block" id="budget_custom_wrap">
                <label class="crm-label">Custom Budget</label>
                <input type="number" step="0.01" name="budget_custom" class="crm-input" value="<?php echo e(old('budget_custom')); ?>">
            </div>

            <div class="col-md-12">
                <label class="crm-label">Details / Remarks</label>
                <textarea name="details_remarks" class="crm-textarea"><?php echo e(old('details_remarks')); ?></textarea>
            </div>
        </div>
    </div>

    <div class="crm-section-card">
        <div class="crm-section-title">Assignment & Lead Status</div>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="crm-label">Sales Person Name</label>
                <select name="sales_person" class="crm-select">
                    <option value="">Select Sales Person</option>
                    <?php $__currentLoopData = $salesPersons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($item); ?>" <?php echo e(old('sales_person') == $item ? 'selected' : ''); ?>>
                            <?php echo e($item); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="col-md-4">
                <label class="crm-label">Sales Coordinator Name</label>
                <select name="sales_coordinator" class="crm-select">
                    <option value="">Select Sales Coordinator</option>
                    <?php $__currentLoopData = $salesCoordinators; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($item); ?>" <?php echo e(old('sales_coordinator') == $item ? 'selected' : ''); ?>>
                            <?php echo e($item); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="col-md-4">
                <label class="crm-label">Lead Status</label>
                <select name="lead_status" id="lead_status" class="crm-select">
                    <option value="">Select Lead Status</option>
                    <?php $__currentLoopData = $leadStatuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($item); ?>" <?php echo e(old('lead_status') == $item ? 'selected' : ''); ?>>
                            <?php echo e($item); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="col-md-4 hidden-block" id="order_number_wrap">
                <label class="crm-label">Order Number</label>
                <input type="text" name="order_number" class="crm-input" value="<?php echo e(old('order_number')); ?>">
            </div>

            <div class="col-md-4 hidden-block" id="order_value_wrap">
                <label class="crm-label">Order Value</label>
                <input type="number" step="0.01" name="order_value" class="crm-input" value="<?php echo e(old('order_value')); ?>">
            </div>

            <div class="col-md-4 hidden-block" id="next_followup_wrap">
                <label class="crm-label">Next Followup Date</label>
                <input type="date" name="next_followup_date" class="crm-input" value="<?php echo e(old('next_followup_date')); ?>">
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end">
        <button type="submit" class="crm-save-btn">Save Lead</button>
    </div>
</form>

<script>
    const sourceNatureMap = <?php echo json_encode($sourceNatureMap, 15, 512) ?>;

    const sourceEl = document.getElementById('source_of_inquiry');
    const leadNatureEl = document.getElementById('lead_nature');
    const budgetRangeEl = document.getElementById('budget_range');
    const budgetCustomWrap = document.getElementById('budget_custom_wrap');

    const leadStatusEl = document.getElementById('lead_status');
    const orderNumberWrap = document.getElementById('order_number_wrap');
    const orderValueWrap = document.getElementById('order_value_wrap');
    const nextFollowupWrap = document.getElementById('next_followup_wrap');

    function updateLeadNature() {
        const selectedSource = sourceEl.value;
        leadNatureEl.value = sourceNatureMap[selectedSource] || '';
    }

    function updateBudgetField() {
        if (budgetRangeEl.value === 'Other') {
            budgetCustomWrap.style.display = 'block';
        } else {
            budgetCustomWrap.style.display = 'none';
        }
    }

    function updateLeadStatusFields() {
        const value = leadStatusEl.value;

        orderNumberWrap.style.display = 'none';
        orderValueWrap.style.display = 'none';
        nextFollowupWrap.style.display = 'none';

        if (value === 'Order Received') {
            orderNumberWrap.style.display = 'block';
            orderValueWrap.style.display = 'block';
        }

        if (value === 'Followup Required') {
            nextFollowupWrap.style.display = 'block';
        }
    }

    sourceEl.addEventListener('change', updateLeadNature);
    budgetRangeEl.addEventListener('change', updateBudgetField);
    leadStatusEl.addEventListener('change', updateLeadStatusFields);

    updateLeadNature();
    updateBudgetField();
    updateLeadStatusFields();
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\New folder\myproject\resources\views/sales/leads/create.blade.php ENDPATH**/ ?>