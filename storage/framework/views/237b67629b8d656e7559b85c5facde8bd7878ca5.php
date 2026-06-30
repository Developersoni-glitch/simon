

<?php $__env->startSection('title', 'Appointments'); ?>

<?php $__env->startSection('content'); ?>

<div class="row justify-content-between align-items-center">
    <div class="col-12 col-md-4">
        <h5 class="pages-title fs-2">Appointments</h5>
        <?php echo $__env->make('admin.layout.breadcrumb', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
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
                            <th>Service</th>
                            <th>Patient Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                        </thead>

                        <tbody>

                        <?php $__empty_1 = true; $__currentLoopData = $appointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $appointment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                        <tr>

                            <td><?php echo e($appointment->id); ?></td>

                            <td>
                                <?php echo e($appointment->service->page_title ?? 'N/A'); ?>

                            </td>

                            <td>
                                <?php echo e($appointment->patient_name); ?>

                            </td>

                            <td>
                                <?php echo e($appointment->patient_email); ?>

                            </td>

                            <td>
                                <?php echo e($appointment->patient_phone); ?>

                            </td>

                            <td>
                                <?php echo e(date('d M Y',strtotime($appointment->appointment_date))); ?>

                            </td>

                            <td>
                                <?php echo e(date('h:i A',strtotime($appointment->appointment_time))); ?>

                            </td>

                            <td>

                                <?php if($appointment->status == 'pending'): ?>
                                    <span class="badge bg-warning">
                                        Pending
                                    </span>

                                <?php elseif($appointment->status == 'confirmed'): ?>
                                    <span class="badge bg-success">
                                        Confirmed
                                    </span>

                                <?php elseif($appointment->status == 'completed'): ?>
                                    <span class="badge bg-primary">
                                        Completed
                                    </span>

                                <?php elseif($appointment->status == 'cancelled'): ?>
                                    <span class="badge bg-danger">
                                        Cancelled
                                    </span>

                                <?php endif; ?>

                            </td>

                            <td>

                                <div class="dropdown">

                                    <button
                                        class="btn btn-info btn-sm dropdown-toggle"
                                        data-bs-toggle="dropdown">

                                        Change Status

                                    </button>

                                    <ul class="dropdown-menu">

                                        <li>
                                            <a class="dropdown-item"
                                               href="<?php echo e(route('appointments.status',[$appointment->id,'confirmed'])); ?>">
                                                Confirm
                                            </a>
                                        </li>

                                        <li>
                                            <a class="dropdown-item"
                                               href="<?php echo e(route('appointments.status',[$appointment->id,'completed'])); ?>">
                                                Complete
                                            </a>
                                        </li>

                                        <li>
                                            <a class="dropdown-item"
                                               href="<?php echo e(route('appointments.status',[$appointment->id,'cancelled'])); ?>">
                                                Cancel
                                            </a>
                                        </li>

                                    </ul>

                                </div>

                            </td>

                        </tr>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                        <tr>
                            <td colspan="9" class="text-center">
                                No Appointments Found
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
<?php echo $__env->make('admin.layout.default', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\simon\resources\views/admin/appointments/index.blade.php ENDPATH**/ ?>