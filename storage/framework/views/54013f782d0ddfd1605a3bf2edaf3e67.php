<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background: linear-gradient(135deg,#0f172a,#1e293b);">

<div class="container d-flex align-items-center justify-content-center" style="height:100vh;">

    <div class="card p-4" style="width:400px; border-radius:20px;">

        <h3 class="text-center mb-3">Login</h3>

        <form method="POST" action="<?php echo e(route('login')); ?>">
            <?php echo csrf_field(); ?>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button class="btn btn-dark w-100">Login</button>

            <p class="text-center mt-3">
                Don't have account? <a href="/register">Register</a>
            </p>

        </form>

    </div>

</div>

</body>
</html><?php /**PATH D:\New folder\myproject\resources\views/auth/login.blade.php ENDPATH**/ ?>