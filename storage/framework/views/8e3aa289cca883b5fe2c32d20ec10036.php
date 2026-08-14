

<body class="bg-light d-flex justify-content-center align-items-center vh-100">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h1 class="card-title text-center mb-4">Add Company</h1>
                        <form action="<?php echo e(route('company.store')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <div class="mb-3">
                                <label for="name" class="form-label">Company Name:</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Company Email:</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="address" class="form-label">Company Address:</label>
                                <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="industry" class="form-label">Company Industry:</label>
                                <textarea class="form-control" id="industry" name="industry" rows="2" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Add Company</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


<?php echo $__env->make('layout1.home1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\mysql rah\htdocs\Jobfolio\resources\views/company/company_form.blade.php ENDPATH**/ ?>