

<?php $__env->startSection('content'); ?>
<div class="card property-detail">
    <img src="<?php echo e(asset($property->image)); ?>" alt="<?php echo e($property->title); ?>">
    <div class="card-body">
        <h1><?php echo e($property->title); ?></h1>
        <div class="price">$<?php echo e($property->price); ?>/month</div>
        <p><strong>Location:</strong> <?php echo e($property->location); ?></p>
        <p><strong>Description:</strong> <?php echo e($property->description); ?></p>
        <p>
            <strong>Status:</strong>
            <span class="status status-<?php echo e($property->status); ?>"><?php echo e(ucfirst($property->status)); ?></span>
        </p>

        <?php if(session('user_id') && $property->status == 'approved'): ?>
        <div class="mt-30">
            <h3>Send Booking Request</h3>
            <form action="/bookings" method="POST" onsubmit="return validateBooking()">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="property_id" value="<?php echo e($property->id); ?>">
                <div class="form-group">
                    <label>Message to Owner</label>
                    <textarea name="message" id="booking_message" rows="3" placeholder="I am interested in this property..."></textarea>
                </div>
                <button type="submit" class="btn btn-success">Send Request</button>
            </form>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\rental-website\resources\views/properties/show.blade.php ENDPATH**/ ?>