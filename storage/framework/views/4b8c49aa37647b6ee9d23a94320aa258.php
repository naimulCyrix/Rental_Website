<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Website</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
</head>
<body>
    <nav class="navbar">
        <div>
            <a href="/">Home</a>
            <?php if(session('user_id')): ?>
                <a href="/dashboard">Dashboard</a>
                <a href="/properties/create">Post Property</a>
            <?php endif; ?>
        </div>
        <div>
            <?php if(session('user_id')): ?>
                <span style="color:white; margin-right:15px;">Welcome</span>
                <form action="/logout" method="POST" style="display:inline;">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-danger" style="padding:5px 15px;">Logout</button>
                </form>
            <?php else: ?>
                <a href="/login">Login</a>
                <a href="/register">Register</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="container">
        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </div>

    <script src="<?php echo e(asset('js/validation.js')); ?>"></script>
</body>
</html><?php /**PATH C:\xampp\htdocs\rental-website\resources\views/layout.blade.php ENDPATH**/ ?>