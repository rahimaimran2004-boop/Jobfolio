
<?php $__env->startSection('content'); ?>

<div class="container mt-5">
    <div class="card shadow-lg rounded">
        <div class="card-header bg-primary text-white rounded-top">
            <h3 class="text-center">Employee Seeker Form</h3>
        </div>
        <div class="card-body">
            <form action="<?php echo e(route('employee.seekers.store')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                
                <div class="form-group mt-3">
                    <label for="name" class="font-weight-bold">Full Name</label>
                    <input type="text" class="form-control rounded" id="name" name="name" required>
                </div>

                <!-- Email -->
                <div class="form-group mt-3">
                    <label for="email" class="font-weight-bold">Email</label>
                    <input type="email" class="form-control rounded" id="email" name="email" required>
                </div>

                <!-- Phone Number -->
                <div class="form-group mt-3">
                    <label for="phone" class="font-weight-bold">Phone Number</label>
                    <input type="text" class="form-control rounded" id="phone" name="phone" required>
                </div>

                <!-- Address -->
                <div class="form-group mt-3">
                    <label for="address" class="font-weight-bold">Address</label>
                    <input type="text" class="form-control rounded" id="address" name="address" required>
                </div>

                <!-- Education -->
                <div class="form-group mt-3">
                    <label for="education" class="font-weight-bold">Education</label>
                    <select class="form-control rounded" name="education" required>
                        <option value="Inter">InterMediate</option>
                        <option value="Bachelor">Bachelor's Degree</option>
                        <option value="Graduate">Graduate Degree</option>
                        <option value="Phd">PhD</option>
                        <option value="BA">BA (Bachelor of Arts)</option>
                        <option value="BCs">BS (Bachelor of Computer Science)</option>
                        <option value="MA">MA (Masters of Arts)</option>
                    </select>
                </div>

                <!-- Resume Upload -->
                <div class="form-group mt-3">
                    <label for="resume" class="font-weight-bold">Upload Resume (PDF, DOC, DOCX)</label>
                    <input type="file" class="form-control-file" id="resume" name="resume" accept=".pdf,.doc,.docx" required>
                </div>

                <!-- Skills -->
                <div class="form-group mt-3">
                    <label for="skills" class="font-weight-bold">Skills (comma-separated)</label>
                    <input type="text" class="form-control rounded" id="skills" name="skills" placeholder="e.g., PHP, Laravel, JavaScript" required>
                </div>

                <!-- Desired Job -->
                <div class="form-group mt-3">
                    <label for="desired_job" class="font-weight-bold">Desired Job</label>
                    <input type="text" class="form-control rounded" id="desired_job" name="desired_job" placeholder="e.g., Web Developer, Software Engineer" required>
                </div>

                <!-- Preferred Location -->
                <div class="form-group mt-3">
                    <label for="location" class="font-weight-bold">Preferred Location</label>
                    <input type="text" class="form-control rounded" id="location" name="location" placeholder="e.g., New York, Remote" required>
                </div>

                <!-- Submit Button -->
                <div class="text-center mt-3">
                    <button type="submit" class="btn btn-success btn-lg pr-5 rounded-pill">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout1.home1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\mysql rah\htdocs\Jobfolio\resources\views/seeker/seeker_form.blade.php ENDPATH**/ ?>