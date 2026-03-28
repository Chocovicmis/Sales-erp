<?php $__env->startSection('title', 'Main Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-card">
    <h2>Dashboard Working</h2>
    <p>Ab content render ho raha hai.</p>
</div>

<style>
    .module-card {
        background: #fff;
        border-radius: 22px;
        padding: 24px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.06);
        height: 100%;
    }

    .module-icon {
        font-size: 34px;
        margin-bottom: 12px;
    }

    .module-title {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 8px;
    }

    .module-text {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 18px;
    }

    .module-links a {
        display: inline-block;
        margin-right: 10px;
        margin-bottom: 10px;
        text-decoration: none;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #0f172a;
        padding: 9px 14px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 14px;
    }

    .quick-card {
        background: linear-gradient(135deg, #0f172a, #334155);
        color: #fff;
        border-radius: 24px;
        padding: 28px;
        margin-bottom: 24px;
    }

    .quick-title {
        font-size: 28px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .quick-text {
        color: #cbd5e1;
        font-size: 14px;
    }
</style>

<div class="quick-card">
    <div class="quick-title">Welcome to Business Workspace</div>
    <div class="quick-text">
        Manage your Visiting Card OCR and Sales CRM modules from one professional dashboard.
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="module-card">
            <div class="module-icon">📇</div>
            <div class="module-title">Visiting Card OCR</div>
            <div class="module-text">
                Upload visiting cards, extract details, verify data, and store contact information in one place.
            </div>

            <div class="module-links">
                <a href="/dashboard">Dashboard</a>
                <a href="/ocr-form">Upload Card</a>
                <a href="/cards">Saved Cards</a>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="module-card">
            <div class="module-icon">📊</div>
            <div class="module-title">Sales CRM</div>
            <div class="module-text">
                Track leads, manage follow ups, monitor pipeline stages, and build a strong sales workflow.
            </div>

            <div class="module-links">
                <a href="/sales/dashboard">Dashboard</a>
                <a href="/sales/leads">Leads</a>
                <a href="/sales/followups">Follow Ups</a>
                <a href="/sales/pipeline">Pipeline</a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\New folder\myproject\resources\views/dashboard.blade.php ENDPATH**/ ?>