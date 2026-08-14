

<?php $__env->startSection('content'); ?>
<div class="container">
    <h2>Job: <?php echo e($jobs->title); ?></h2>
    <p>Total Applications: <?php echo e($applicationsCount); ?></p>
    <hr>

    <?php if($applications->isEmpty()): ?>
        <p>No applications yet for this job.</p>
    <?php else: ?>
        <h3>Applicants:</h3>
        <ul class="list-group">
            <?php $__currentLoopData = $applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $application): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="list-group-item">
                    <p><strong>Name:</strong> <?php echo e($application->name); ?></p>
                    <p><strong>Email:</strong> <?php echo e($application->email); ?></p>
                    <p><strong>Cover Letter:</strong></p>
                    <p><?php echo e($application->cover_letter); ?></p>
                   <!-- Check if the seeker exists -->
                   <?php if($application->seeker): ?>
                        <p><a href="<?php echo e(route('seekers.show', $application->seeker->id)); ?>">View Seeker's Profile</a></p>
                    <?php else: ?>
                        <p><strong>Seeker information is not available for this applicant.</strong></p>
                    <?php endif; ?>
                    
                    <p><strong>Status:</strong> 
                        <?php if($application->status): ?>
                            <?php echo e(ucfirst($application->status)); ?>

                        <?php else: ?>
                            Pending
                        <?php endif; ?>
                    </p>

                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout1.home1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\mysql rah\htdocs\Jobfolio\resources\views/applications/job_applications.blade.php ENDPATH**/ ?>