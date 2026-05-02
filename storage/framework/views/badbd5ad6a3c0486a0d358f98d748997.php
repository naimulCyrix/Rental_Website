

<?php $__env->startSection('content'); ?>
<h1>Available Properties</h1>

<div class="grid">
    <?php $__empty_1 = true; $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="card">
        <img src="<?php echo e(asset($property->image)); ?>" alt="<?php echo e($property->title); ?>">
        <div class="card-body">
            <div class="card-title"><?php echo e($property->title); ?></div>
            <div class="price">$<?php echo e($property->price); ?>/month</div>
            <div class="card-text"><?php echo e($property->location); ?></div>
            <div class="card-text"><?php echo e(Str::limit($property->description, 100)); ?></div>
            <a href="/properties/<?php echo e($property->id); ?>" class="btn btn-primary">View Details</a>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <p class="text-center mt-30">No properties available yet.</p>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\rental-website\resources\views/home.blade.php ENDPATH**/ ?>