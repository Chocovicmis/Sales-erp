

<?php $__env->startSection('title', 'Roles & Access Control'); ?>

<?php $__env->startSection('content'); ?>

<style>
.role-card {
    background: #fff;
    border-radius: 18px;
    padding: 20px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05);
}

.role-badge {
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
}

.badge-admin { background: #dcfce7; color: #166534; }
.badge-sales { background: #dbeafe; color: #1e3a8a; }
.badge-ocr { background: #fef9c3; color: #854d0e; }
.badge-viewer { background: #f1f5f9; color: #334155; }

.permission-box {
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    padding: 16px;
    margin-bottom: 15px;
}

.permission-title {
    font-weight: 700;
    margin-bottom: 10px;
}

</style>

<div class="page-card">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Roles & Access Control</h4>
        <button class="btn btn-primary" disabled>+ Create Role (Phase 2)</button>
    </div>

    <!-- ROLE CARDS -->
    <div class="row g-4 mb-4">

        <!-- SUPER ADMIN -->
        <div class="col-md-4">
            <div class="role-card">
                <h5>Super Admin</h5>
                <span class="role-badge badge-admin">Full Access</span>
                <p class="mt-2 text-muted">
                    Complete system control including users, roles, settings, reports and all modules.
                </p>
            </div>
        </div>

        <!-- ADMIN -->
        <div class="col-md-4">
            <div class="role-card">
                <h5>Admin</h5>
                <span class="role-badge badge-admin">Admin Access</span>
                <p class="mt-2 text-muted">
                    Manage masters, users, and reports. Limited system-level control.
                </p>
            </div>
        </div>

        <!-- SALES MANAGER -->
        <div class="col-md-4">
            <div class="role-card">
                <h5>Sales Manager</h5>
                <span class="role-badge badge-sales">Sales Control</span>
                <p class="mt-2 text-muted">
                    Full access to Sales CRM including reports and team management.
                </p>
            </div>
        </div>

        <!-- SALES EXECUTIVE -->
        <div class="col-md-4">
            <div class="role-card">
                <h5>Sales Executive</h5>
                <span class="role-badge badge-sales">Limited Sales</span>
                <p class="mt-2 text-muted">
                    Manage own leads, follow-ups and pipeline activities.
                </p>
            </div>
        </div>

        <!-- OCR USER -->
        <div class="col-md-4">
            <div class="role-card">
                <h5>OCR User</h5>
                <span class="role-badge badge-ocr">OCR Access</span>
                <p class="mt-2 text-muted">
                    Upload and manage visiting card OCR data.
                </p>
            </div>
        </div>

        <!-- VIEWER -->
        <div class="col-md-4">
            <div class="role-card">
                <h5>Viewer</h5>
                <span class="role-badge badge-viewer">Read Only</span>
                <p class="mt-2 text-muted">
                    Can only view data. No editing or actions allowed.
                </p>
            </div>
        </div>

    </div>

    <!-- PERMISSION MATRIX -->
    <div class="role-card">
        <h5 class="mb-3">Permission Overview</h5>

        <div class="permission-box">
            <div class="permission-title">Sales CRM</div>
            <ul>
                <li>Leads Management</li>
                <li>Follow Ups</li>
                <li>Pipeline</li>
                <li>Reports</li>
            </ul>
        </div>

        <div class="permission-box">
            <div class="permission-title">Visiting Card OCR</div>
            <ul>
                <li>Upload Cards</li>
                <li>Saved Cards</li>
                <li>Card Management</li>
            </ul>
        </div>

        <div class="permission-box">
            <div class="permission-title">Administration</div>
            <ul>
                <li>Users Management</li>
                <li>Dropdown Masters</li>
                <li>Roles & Access</li>
                <li>Settings</li>
            </ul>
        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\New folder\myproject\resources\views/admin/roles/index.blade.php ENDPATH**/ ?>