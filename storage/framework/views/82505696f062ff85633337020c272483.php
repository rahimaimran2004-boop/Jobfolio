

<?php $__env->startSection('content'); ?>


        <h3>Applicants:</h3>
        <form action="<?php echo e(route('search.applications')); ?>" method="get">
            <input  class="p-2 mt-2" type="text" name="search" id="" placeholder="search with name" value="<?php echo e(@$search); ?>">
            <button class="btn btn-warning ms-2 mb-1">search</button>
        </form>
        <ul class="list-group mt-3">
            <?php $__currentLoopData = $applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $application): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="list-group-item">
               <p><strong>Title: <td><?php echo e($application->job->title ?? 'N/A'); ?></strong></p>
                    <p><strong>Name:</strong> <?php echo e($application->name); ?></p>
                    <p><strong>Email:</strong> <?php echo e($application->email); ?></p>
                    <p><strong>Cover Letter:</strong></p>
                    <p><?php echo e($application->cover_letter); ?></p>
                    <p ><strong style="color:black;">Status: <?php echo e($application->status); ?></strong></p>
                    <p><strong>Interview_Details:</strong></p>
                    <p><?php echo e($application->interview); ?></p>
                </li>
                
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
        
 
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layout1.home1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\mysql rah\htdocs\Jobfolio\resources\views/applications/show_applicants.blade.php ENDPATH**/ ?>