

<?php $__env->startSection('content'); ?>
<div class="container mt-5">
    <h1 class="text-center mb-4">Post a Job</h1>

    <form action="<?php echo e(route('jobs.store')); ?>" method="POST" class="p-4 shadow-sm rounded bg-light">
        <?php echo csrf_field(); ?>

        <!-- Company Selection -->
        <div class="form-group mb-3">
            <label for="company_id" class="form-label">Select Company</label>
            <select name="company_id" id="company_id" class="form-control" required>
                    <option value="<?php echo e($company->id); ?>"><?php echo e($company->name); ?></option>
            </select>
        </div>

        <!-- Job Title -->
        <div class="form-group mb-3">
            <label for="title" class="form-label">Job Title</label>
            <input type="text" id="title" name="title" class="form-control" required>
        </div>

        <!-- Job Description -->
        <div class="form-group mb-3">
            <label for="description" class="form-label">Job Description</label>
            <textarea id="description" name="description" class="form-control" rows="4" required></textarea>
        </div>

        <!-- Required Skills -->
        <div class="form-group mb-3">
            <label for="required_skills" class="form-label">Required Skills</label>
            <textarea id="required_skills" name="required_skills" class="form-control" rows="4"  required></textarea>
        </div>

        <!-- Salary -->
        <div class="form-group mb-3">
            <label for="salary" class="form-label">Salary</label>
            <input type="number" id="salary" name="salary" class="form-control"  required>
        </div>

        <!-- Submit Button -->
        <div class="d-grid">
            <button type="submit" class="btn btn-primary btn-block">Post Job</button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout1.home1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\mysql rah\htdocs\Jobfolio\resources\views/poster/jobposting_form.blade.php ENDPATH**/ ?>