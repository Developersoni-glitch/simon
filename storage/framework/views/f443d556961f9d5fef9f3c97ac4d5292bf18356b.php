

<?php $__env->startSection('title', 'Business Hours'); ?>

<?php $__env->startSection('content'); ?>

<div class="row justify-content-between align-items-center">
    <div class="col-12 col-md-4">
        <h5 class="pages-title fs-2">Business Hours</h5>
        <?php echo $__env->make('admin.layout.breadcrumb', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>

    <div class="col-12 col-md-8">
        <div class="d-flex justify-content-end">
            <a href="<?php echo e(route('business-hours.create')); ?>"
               class="btn-add">
                <i class="fa-regular fa-plus mx-1"></i>
                Add Working Hour
            </a>
        </div>
    </div>
</div>

<?php if(session('success')): ?>
<div class="alert alert-success">
    <?php echo e(session('success')); ?>

</div>
<?php endif; ?>

<div class="row mb-7">
    <div class="col-12">
        <div class="card border-0">
            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-striped table-bordered zero-configuration w-100">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Day</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php $__empty_1 = true; $__currentLoopData = $hours; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hour): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                        <tr>

                            <td><?php echo e($hour->id); ?></td>

                            <td><?php echo e($hour->day_name); ?></td>

                            <td>
                                <?php echo e(date('h:i A',strtotime($hour->start_time))); ?>

                            </td>

                            <td>
                                <?php echo e(date('h:i A',strtotime($hour->end_time))); ?>

                            </td>

                            <td>
                                <?php if($hour->status == 1): ?>
                                    <span class="badge bg-success">
                                        Active
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger">
                                        Inactive
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td>

                                <a href="<?php echo e(route('business-hours.edit',$hour->id)); ?>"
                                   class="btn btn-sm btn-info">
                                    <i class="fa-regular fa-pen-to-square"></i>
                                </a>

                                <a href="<?php echo e(route('business-hours.delete',$hour->id)); ?>"
                                   onclick="return confirm('Are you sure?')"
                                   class="btn btn-sm btn-danger">
                                    <i class="fa-regular fa-trash"></i>
                                </a>

                            </td>

                        </tr>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                        <tr>
                            <td colspan="6" class="text-center">
                                No Business Hours Found
                            </td>
                        </tr>

                        <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layout.default', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\simon\resources\views/admin/business-hours/index.blade.php ENDPATH**/ ?>