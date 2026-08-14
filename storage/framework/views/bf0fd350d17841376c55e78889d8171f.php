

<?php $__env->startSection('content'); ?>
    <h1>Application Details</h1>

    <p><strong>Name:</strong> <?php echo e($application->name); ?></p>
    <p><strong>Email:</strong> <?php echo e($application->email); ?></p>
    <p><strong>Cover Letter:</strong> <?php echo e($application->cover_letter); ?></p>

    <!-- Show application status -->
    <p><strong>Status:</strong> 
        <?php if($application->status): ?>
            <?php echo e(ucfirst($application->status)); ?>

        <?php else: ?>
            Pending
        <?php endif; ?>
    </p>

    <!-- Accept Button (Show only if not accepted) -->
    <?php if($application->status !== 'accepted'): ?>
        <form action="<?php echo e(route('applications.accept', $application->id)); ?>" method="POST" style="display:inline-block;">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn btn-success">Accept</button>
        </form>
    <?php endif; ?>

    <!-- Reject Button (Show only if not rejected) -->
    <?php if($application->status !== 'rejected'): ?>
        <form action="<?php echo e(route('applications.reject', $application->id)); ?>" method="POST" style="display:inline-block;">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn btn-danger">Reject</button>
        </form>
    <?php endif; ?>

    <!-- Show the Interview Details Form only after the application is accepted -->
    <?php if($application->status === 'accepted' && !$application->interview): ?>
        <hr>
        <h3>Enter Interview Details</h3>
        <form action="<?php echo e(route('applications.accept', $application->id)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <!-- Hidden field for interview submission -->
            <input type="hidden" name="status" value="accepted">
            
            <div class="form-group">
                <label for="interview">Enter Interview Time and Details:</label>
                <textarea name="interview" class="form-control" required></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Submit Interview Details</button>
        </form>
    <?php elseif($application->interview): ?>
        <!-- If interview details have already been provided, display them -->
        <hr>
        <h3>Interview Details</h3>
        <p><?php echo e($application->interview); ?></p>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout1.home1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\mysql rah\htdocs\Jobfolio\resources\views/applications/company_applicants.blade.php ENDPATH**/ ?>