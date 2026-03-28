<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Business Workspace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            background: #f1f5f9;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 290px;
            min-height: 100vh;
            background: linear-gradient(180deg, #0f172a, #1e293b);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 20px 16px;
            overflow-y: auto;
        }

        .brand-box {
            background: rgba(255,255,255,0.08);
            border-radius: 18px;
            padding: 16px;
            margin-bottom: 22px;
        }

        .brand-title {
            font-size: 22px;
            font-weight: 800;
            margin: 0;
        }

        .brand-subtitle {
            font-size: 13px;
            color: #cbd5e1;
            margin-top: 4px;
        }

        .menu-section {
            margin-bottom: 20px;
        }

        .menu-title {
            color: #94a3b8;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin: 14px 8px 8px;
            font-weight: 700;
        }

        .menu-group-label {
            color: #e2e8f0;
            font-size: 14px;
            font-weight: 700;
            margin: 10px 8px 8px;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 10px 14px;
            border-radius: 12px;
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255,255,255,0.12);
            color: #fff;
        }

        .submenu {
            margin-left: 10px;
            border-left: 1px solid rgba(255,255,255,0.12);
            padding-left: 10px;
        }

        .logout-btn {
            width: 100%;
            margin-top: 12px;
            border: none;
            background: #ef4444;
            color: white;
            padding: 11px 14px;
            border-radius: 12px;
            font-weight: 700;
        }

        .main-content {
            margin-left: 290px;
            padding: 22px;
        }

        .topbar {
            background: #fff;
            border-radius: 18px;
            padding: 16px 22px;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.06);
            margin-bottom: 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .topbar-title {
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
            margin: 0;
        }

        .topbar-subtitle {
            font-size: 13px;
            color: #64748b;
            margin-top: 2px;
        }

        .topbar-user {
            font-size: 14px;
            font-weight: 600;
            color: #334155;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 10px 14px;
            border-radius: 12px;
        }

        .page-card {
            background: #fff;
            border-radius: 22px;
            padding: 22px;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.06);
        }

        .welcome-box {
            background: linear-gradient(135deg, #0f172a, #334155);
            color: #fff;
            border-radius: 24px;
            padding: 28px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: white;
            border-radius: 18px;
            padding: 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
            height: 100%;
        }

        .stat-icon {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .stat-label {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 6px;
        }

        .stat-number {
            font-size: 28px;
            font-weight: 800;
            color: #0f172a;
        }

        @media (max-width: 991px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .main-content {
                margin-left: 0;
                padding: 14px;
            }

            .topbar {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="brand-box">
        <p class="brand-title">Business Hub</p>
        <div class="brand-subtitle">Welcome, <?php echo e(auth()->user()->name ?? 'User'); ?></div>
    </div>

    <div class="menu-section">
        <div class="menu-title">Main</div>
        <a href="/dashboard" class="<?php echo e(request()->is('dashboard') ? 'active' : ''); ?>">Main Dashboard</a>
    </div>

    <div class="menu-section">
        <div class="menu-title">Modules</div>

        <?php if(auth()->user()->isOcrUser()): ?>
    <div class="menu-group-label">Visiting Card OCR</div>
    <div class="submenu">
        <a href="/dashboard" class="<?php echo e(request()->is('dashboard') ? 'active' : ''); ?>">Dashboard</a>
        <a href="/ocr-form" class="<?php echo e(request()->is('ocr-form') ? 'active' : ''); ?>">Upload Card</a>
        <a href="/cards" class="<?php echo e(request()->is('cards') ? 'active' : ''); ?>">Saved Cards</a>
    </div>
<?php endif; ?>

        <?php if(auth()->user()->isSalesUser()): ?>
    <div class="menu-group-label mt-3">Sales CRM</div>
    <div class="submenu">
        <a href="/sales/dashboard" class="<?php echo e(request()->is('sales/dashboard') ? 'active' : ''); ?>">Dashboard</a>
        <a href="/sales/leads" class="<?php echo e(request()->is('sales/leads*') ? 'active' : ''); ?>">Leads</a>
        <a href="/sales/followups" class="<?php echo e(request()->is('sales/followups') ? 'active' : ''); ?>">Follow Ups</a>
        <a href="/sales/pipeline" class="<?php echo e(request()->is('sales/pipeline') ? 'active' : ''); ?>">Pipeline</a>
        <a href="#" onclick="return false;">Reports</a>
    </div>
<?php endif; ?>
    </div>

    <div class="menu-section">
    <div class="menu-title">Administration</div>

    <?php if(auth()->user()->isAdmin()): ?>
        <a href="/admin/users" class="<?php echo e(request()->is('admin/users*') ? 'active' : ''); ?>">Users</a>
        <a href="/admin/roles" class="<?php echo e(request()->is('admin/roles*') ? 'active' : ''); ?>">Roles / Access</a>
        <a href="/admin/masters" class="<?php echo e(request()->is('admin/masters*') ? 'active' : ''); ?>">Dropdown Masters</a>
        <a href="#" onclick="return false;">Status Masters</a>
        <a href="#" onclick="return false;">Settings</a>
    <?php endif; ?>
</div>

    <div class="menu-section">
        <div class="menu-title">Account</div>
        <a href="/profile" class="<?php echo e(request()->is('profile') ? 'active' : ''); ?>">Profile</a>

        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>
</div>

<div class="main-content">
    <div class="topbar">
    <div>
        <div class="topbar-title"><?php echo $__env->yieldContent('title'); ?></div>
        <div class="topbar-subtitle">Professional business workspace</div>
    </div>

    <div style="display:flex; align-items:center; gap:10px;">
        <div class="topbar-user">
            Logged in as <?php echo e(auth()->user()->name ?? 'User'); ?>

        </div>

        <form method="POST" action="<?php echo e(route('logout')); ?>" style="margin:0;">
            <?php echo csrf_field(); ?>
            <button type="submit" style="
                background:#ef4444;
                color:white;
                border:none;
                padding:10px 16px;
                border-radius:12px;
                font-weight:700;
                cursor:pointer;
            ">
                Logout
            </button>
        </form>
    </div>
</div>

    <?php echo $__env->yieldContent('content'); ?>
</div>

</body>
</html><?php /**PATH D:\New folder\myproject\resources\views/layouts/app.blade.php ENDPATH**/ ?>