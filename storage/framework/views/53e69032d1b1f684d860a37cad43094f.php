

<?php $__env->startSection('content'); ?>

            
<div class="container">
    <?php if($jobs->isEmpty()): ?>
        <p>No job postings available at the moment.</p>
    <?php else: ?>
        <?php $__currentLoopData = $jobs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $job): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <!-- Each card wrapped in its own row -->
        <div class="row justify-content-center">
            <!-- <div class="col-md-8"> -->
                <div class="card shadow-lg mb-4">
                    <div class="card-header bg-primary text-white">

                        <h2 class="mb-0"><?php echo e($job->title); ?></h2>
                        
                    </div>
                    <div class="card-body">
                    <?php if($job->company): ?> 
                       <p class="card-text"><strong>Company:</strong><?php echo e($job->company->name); ?></p>
                    <?php else: ?>
                    <p>Unknown Company</p>
                    <?php endif; ?>
                        <p class="card-text"><strong>Description:</strong></p>
                        <p><?php echo e($job->description); ?></p>

                        <hr>

                        <p class="card-text"><strong>Required Skills:</strong></p>
                        <ul>
                            <?php $__currentLoopData = explode(',', $job->required_skills); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e(trim($skill)); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>

                        <hr>

                        <p class="card-text"><strong>Salary:</strong> $<?php echo e($job->salary); ?></p>

                        <!-- Apply Now button -->
                        <a href="<?php echo e(route('jobs.apply', $job->id)); ?>" class="btn btn-success">Apply Now</a>
                    </div>
                </div>
            <!-- </div> -->
        <!-- </div> -->
   
 
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout1.home1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\mysql rah\htdocs\Jobfolio\resources\views/poster/ApplyNow.blade.php ENDPATH**/ ?>