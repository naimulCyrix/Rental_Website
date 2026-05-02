

<?php $__env->startSection('content'); ?>
<h1>Admin Dashboard</h1>

<div class="admin-section">
    <h2>All Properties</h2>
    <table>
        <tr>
            <th>Title</th>
            <th>Owner</th>
            <th>Price</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($prop->title); ?></td>
            <td><?php echo e($prop->user->name); ?></td>
            <td>$<?php echo e($prop->price); ?></td>
            <td><span class="status status-<?php echo e($prop->status); ?>"><?php echo e(ucfirst($prop->status)); ?></span></td>
            <td>
                <?php if($prop->status == 'pending'): ?>
                <form action="/admin/properties/<?php echo e($prop->id); ?>/approve" method="POST" style="display:inline;">
                    <?php echo csrf_field(); ?>
                    <button class="btn btn-success small-btn">Approve</button>
                </form>
                <form action="/admin/properties/<?php echo e($prop->id); ?>/reject" method="POST" style="display:inline;">
                    <?php echo csrf_field(); ?>
                    <button class="btn btn-warning small-btn">Reject</button>
                </form>
                <?php endif; ?>
                <form action="/admin/properties/<?php echo e($prop->id); ?>" method="POST" style="display:inline;">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button class="btn btn-danger small-btn">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </table>
</div>

<div class="admin-section">
    <h2>All Bookings</h2>
    <table>
        <tr>
            <th>Property</th>
            <th>Requested By</th>
            <th>Message</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($booking->property->title); ?></td>
            <td><?php echo e($booking->user->name); ?></td>
            <td><?php echo e($booking->message); ?></td>
            <td><span class="status status-<?php echo e($booking->status); ?>"><?php echo e(ucfirst($booking->status)); ?></span></td>
            <td>
                <?php if($booking->status == 'pending'): ?>
                <form action="/admin/bookings/<?php echo e($booking->id); ?>/approve" method="POST" style="display:inline;">
                    <?php echo csrf_field(); ?>
                    <button class="btn btn-success small-btn">Approve</button>
                </form>
                <form action="/admin/bookings/<?php echo e($booking->id); ?>/reject" method="POST" style="display:inline;">
                    <?php echo csrf_field(); ?>
                    <button class="btn btn-danger small-btn">Reject</button>
                </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </table>
</div>

<div class="admin-section">
    <h2>All Users</h2>
    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Action</th>
        </tr>
        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($user->name); ?></td>
            <td><?php echo e($user->email); ?></td>
            <td>
                <form action="/admin/users/<?php echo e($user->id); ?>" method="POST" style="display:inline;">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button class="btn btn-danger small-btn">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </table>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\rental-website\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>