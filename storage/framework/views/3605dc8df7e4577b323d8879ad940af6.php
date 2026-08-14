

<?php $__env->startSection('content'); ?>
    <div class="container">
        <h1>Company: <?php echo e($company->name); ?></h1>
        <p class="mt-4"><strong>Email: <?php echo e($company->email); ?></strong></p>
        <p><strong>Address: <?php echo e($company->address); ?></strong></p>
        <p><strong>Industry: <?php echo e($company->industry); ?></strong></p>

        <?php $__currentLoopData = $company->jobPostings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $job): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card mb-2">
                <div class="card-header bg-primary text-white">
                    <h4><?php echo e($job->title); ?></h4>
                </div>
                <div class="card-body">
                    <p><strong>Description:</strong> <?php echo e($job->description); ?></p>
                    <p><strong>Required Skills:</strong> <?php echo e($job->required_skills); ?></p>
                    <p><strong>Salary:</strong> $<?php echo e($job->salary); ?></p>

                    <h5>Applicants</h5>
                    <?php if($job->applications->isEmpty()): ?>
                        <p>No applications for this job.</p>
                    <?php else: ?>
                       
                           
                       
                                <?php $__currentLoopData = $job->applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $application): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                       
                                    <p>  <a href="<?php echo e(route('applications.show', $application->id)); ?>">
                                            Applicants
                                            </a></p>
                                       
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                   
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout1.home1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\mysql rah\htdocs\Jobfolio\resources\views/company/company_job_applicant.blade.php ENDPATH**/ ?>