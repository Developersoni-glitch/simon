

<?php $__env->startSection('title', 'Services'); ?>

<?php $__env->startSection('content'); ?>

<div class="row justify-content-between align-items-center">
    <div class="col-12 col-md-4">
        <h5 class="pages-title fs-2">Services</h5>
        <?php echo $__env->make('admin.layout.breadcrumb', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>

    <div class="col-12 col-md-8">
        <div class="d-flex justify-content-end">
            <a href="<?php echo e(route('services.add')); ?>" class="btn-add">
                <i class="fa-regular fa-plus mx-1"></i>Add Service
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
        <div class="card border-0 mb-3">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-striped table-bordered py-3 zero-configuration w-100">

                        <thead>
                            <tr>
                                <td>ID</td>
                                <td>Title</td>
                                <td>Image</td>
                                <td>Status</td>
                                <td>Price</td>
                                <td>duration</td>
                                <td>Action</td>
                            </tr>
                        </thead>

                        <tbody>

                            <?php $__empty_1 = true; $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                            <tr>

                                <td><?php echo e($service->id); ?></td>

                                <td><?php echo e($service->page_title); ?></td>

                                <td>
                                    <?php if($service->image): ?>
                                        <img src="<?php echo e(asset('uploads/services/'.$service->image)); ?>"
                                             width="60"
                                             class="rounded">
                                    <?php endif; ?>
                                </td>
                                

                                <td>
                                    <?php if($service->status == 1): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo e($service->price); ?> </td>
                                <td><?php echo e($service->duration); ?> </td>

                                <td>

                                    <a href="<?php echo e(route('services.edit',$service->id)); ?>"
                                       class="btn btn-sm btn-info">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>

                                    <a href="<?php echo e(route('services.delete',$service->id)); ?>"
                                       onclick="return confirm('Are you sure?')"
                                       class="btn btn-sm btn-danger">
                                        <i class="fa-regular fa-trash"></i>
                                    </a>

                                </td>

                            </tr>

                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                            <tr>
                                <td colspan="5" class="text-center">
                                    No Services Found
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
<?php echo $__env->make('admin.layout.default', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\simon\resources\views/admin/services/index.blade.php ENDPATH**/ ?>