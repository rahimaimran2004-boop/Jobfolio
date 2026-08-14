

<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg mb-2">
                <div class="card-header bg-success text-white">
                    <h2 class="mb-0">Apply for <?php echo e($jobs->title); ?></h2> <!-- Dynamically show job title -->
                </div>
                <div class="card-body">
                    <form action="<?php echo e(route('applications.store', $jobs->id)); ?>" method="POST"> <!-- Store application for this job -->
                        <?php echo csrf_field(); ?>

                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="cover_letter" class="form-label">Cover Letter</label>
                            <textarea name="cover_letter" class="form-control" rows="4" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-success">Submit Application</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout1.home1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\mysql rah\htdocs\Jobfolio\resources\views/applications/application_form.blade.php ENDPATH**/ ?>