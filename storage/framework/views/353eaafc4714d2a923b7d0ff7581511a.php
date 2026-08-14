

<?php $__env->startSection('content'); ?>
<div class="container mt-5">
    <div class="row">
        <?php if(Auth::user()->role == 1): ?> 
            <div class="col-md-12">
                <div class="card shadow-lg mb-4">
                    <div class="card-header bg-info text-white text-center">
                        <h3 class="mb-0"><?php echo e($seeker->name); ?>'s Profile</h3>
                    </div>

                    <div class="card-body">
                        <h4 class="text-primary">Personal Information</h4>
                        <p><strong>Email:</strong> <?php echo e($seeker->email); ?></p>
                        <p><strong>Phone:</strong> <?php echo e($seeker->phone); ?></p>
                        <p><strong>Address:</strong> <?php echo e($seeker->address); ?></p>
                        <p><strong>Education:</strong> <?php echo e($seeker->education); ?></p>

                        <h4 class="text-primary mt-4">Job Preferences</h4>
                        <p><strong>Desired Job:</strong> <?php echo e($seeker->desired_job); ?></p>
                        <p><strong>Skills:</strong> <?php echo e($seeker->skills); ?></p>
                        <p><strong>Location:</strong> <?php echo e($seeker->location); ?></p>

                        <h4 class="text-primary mt-4">Resume</h4>
                        <?php if($seeker->resume_path): ?>
                            <a href="<?php echo e(asset($seeker->resume_path)); ?>">View Resume</a>
                        <?php else: ?>
                            <p>No resume available.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php elseif(Auth::user()->role == 0 || Auth::user()->role == 2): ?> 
            <?php $__currentLoopData = $seekers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $seeker): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-12">
                <div class="card shadow-lg mb-4">
                    <div class="card-header bg-info text-white text-center">
                        <h3 class="mb-0"><?php echo e($seeker->name); ?>'s Profile</h3>
                    </div>

                    <div class="card-body">
                        <h4 class="text-primary">Personal Information</h4>
                        <p><strong>Email:</strong> <?php echo e($seeker->email); ?></p>
                        <p><strong>Phone:</strong> <?php echo e($seeker->phone); ?></p>
                        <p><strong>Address:</strong> <?php echo e($seeker->address); ?></p>
                        <p><strong>Education:</strong> <?php echo e($seeker->education); ?></p>

                        <h4 class="text-primary mt-4">Job Preferences</h4>
                        <p><strong>Desired Job:</strong> <?php echo e($seeker->desired_job); ?></p>
                        <p><strong>Skills:</strong> <?php echo e($seeker->skills); ?></p>
                        <p><strong>Location:</strong> <?php echo e($seeker->location); ?></p>

                        <h4 class="text-primary mt-4">Resume</h4>
                        <?php if($seeker->resume_path): ?>
                            <a href="<?php echo e(asset($seeker->resume_path)); ?>">View Resume</a>
                        <?php else: ?>
                            <p>No resume available.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php else: ?>
            <p>You do not have permission to view this page.</p>
        <?php endif; ?>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout1.home1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\mysql rah\htdocs\Jobfolio\resources\views/seeker/Profiles.blade.php ENDPATH**/ ?>