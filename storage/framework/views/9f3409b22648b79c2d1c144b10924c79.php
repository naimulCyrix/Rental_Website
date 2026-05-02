

<?php $__env->startSection('content'); ?>
<div class="auth-box">
    <h1>Login</h1>

    <form action="/login" method="POST" onsubmit="return validateLogin()">
        <?php echo csrf_field(); ?>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" id="email">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" id="password">
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;">Login</button>
        <p>New user? <a href="/register">Register here</a></p>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\rental-website\resources\views/login.blade.php ENDPATH**/ ?>