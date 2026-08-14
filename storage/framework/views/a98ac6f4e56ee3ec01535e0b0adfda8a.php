
<?php $__env->startSection('content'); ?>
<div class="container-fluid mt-5">
    <div class="row mt-5">
        <?php $__currentLoopData = $companies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-6 mb-4 ">
                <div class="card ">
                    <div class="card-header">
                        <h5><?php echo e($company->name); ?></h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Email:</strong> <?php echo e($company->email); ?></p>
                        <p><strong>Industry:</strong> <?php echo e($company->industry); ?></p>
                        <p><strong>Address:</strong> <?php echo e($company->address); ?></p>
                    </div>
                    <div class="card-footer">
                        <a href="<?php echo e(route('company.edit', $company->id)); ?>" class="btn btn-primary btn-sm">Edit</a>
                        <a href="<?php echo e(route('company.delete', $company->id)); ?>" class="btn btn-danger btn-sm">Delete</a>
                        <a href="<?php echo e(route('company.jobs', $company->id)); ?>" class="btn btn-info btn-sm">See Applications</a>
              
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

</div>


<?php echo $__env->make('layout1.home1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\mysql rah\htdocs\Jobfolio\resources\views/company/company_view.blade.php ENDPATH**/ ?>