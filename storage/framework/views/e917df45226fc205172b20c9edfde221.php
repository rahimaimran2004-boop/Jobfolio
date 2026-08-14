
<?php $__env->startSection('content'); ?>
<div class="container">
    <?php $__currentLoopData = $jobs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $job): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <!-- Each card wrapped in its own row -->
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg mb-2">
                <div class="card-header bg-primary text-white">
              
                    <h2 class="mb-0"><?php echo e($job->title); ?></h2>
                </div>
                <div class="card-body">
                <?php if($job->company): ?> <!-- Check if company exists -->
                       <p class="card-text"><strong>Company:</strong><?php echo e($job->company->name); ?></p>
                    <?php else: ?>
                    <p>Unknown Company</p> <!-- Fallback if no company -->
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
                </div>
            </div>
        </div>
    </div>

    <!-- Edit/Delete/See Applications buttons -->
    <div class="row justify-content-center">
        <div class="col-md-8 text-end mt-1h mb-5">
            <a href="<?php echo e(route('jobs.edit', $job->id)); ?>" class="btn btn-warning">Edit</a>
            <a href="<?php echo e(route('jobs.applications', $job->id)); ?>" class="btn btn-info">See Applications</a>


            <!-- Delete Form -->
            <form action="<?php echo e(route('jobs.destroy', $job->id)); ?>" method="POST" class="d-inline-block">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout1.home1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\mysql rah\htdocs\Jobfolio\resources\views/poster/jobposting_function.blade.php ENDPATH**/ ?>