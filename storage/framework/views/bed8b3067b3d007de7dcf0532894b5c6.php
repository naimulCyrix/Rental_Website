

<?php $__env->startSection('content'); ?>
<h1>Welcome, <?php echo e($user->name); ?></h1>

<div class="admin-section">
    <h2>My Properties</h2>
    <table>
        <tr>
            <th>Title</th>
            <th>Price</th>
            <th>Status</th>
            <th>Posted On</th>
        </tr>
        <?php $__empty_1 = true; $__currentLoopData = $myProperties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e($prop->title); ?></td>
            <td>$<?php echo e($prop->price); ?></td>
            <td><span class="status status-<?php echo e($prop->status); ?>"><?php echo e(ucfirst($prop->status)); ?></span></td>
            <td><?php echo e($prop->created_at->format('Y-m-d')); ?></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="4" class="text-center">No properties posted yet.</td></tr>
        <?php endif; ?>
    </table>
</div>

<div class="admin-section">
    <h2>My Booking Requests</h2>
    <table>
        <tr>
            <th>Property</th>
            <th>Message</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
        <?php $__empty_1 = true; $__currentLoopData = $myBookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e($booking->property->title); ?></td>
            <td><?php echo e($booking->message); ?></td>
            <td><span class="status status-<?php echo e($booking->status); ?>"><?php echo e(ucfirst($booking->status)); ?></span></td>
            <td><?php echo e($booking->created_at->format('Y-m-d')); ?></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="4" class="text-center">No booking requests yet.</td></tr>
        <?php endif; ?>
    </table>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\rental-website\resources\views/dashboard.blade.php ENDPATH**/ ?>