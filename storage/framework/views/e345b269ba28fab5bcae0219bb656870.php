
<?php $__env->startSection('content'); ?>
<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-info text-white text-center">
            <h3 class="mb-0">Summary Report</h3>
        </div>
        <div class="card-body">
            <p><strong>Total Job Postings:</strong> <?php echo e($jobPostingsCount); ?></p>
            <p><strong>Total Applicants:</strong> <?php echo e($applicationsCount); ?></p>
        </div>
        <div class="card-footer text-center">
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layout1.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\mysql rah\htdocs\Jobfolio\resources\views/company/summary.blade.php ENDPATH**/ ?>