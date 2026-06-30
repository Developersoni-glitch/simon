

<?php $__env->startSection('title','Edit Business Hour'); ?>

<?php $__env->startSection('content'); ?>

<div class="row justify-content-between align-items-center">
    <div class="col-md-6">
        <h5 class="pages-title fs-2">
            Edit Business Hour
        </h5>
    </div>
</div>

<?php if(session('success')): ?>
<div class="alert alert-success">
    <?php echo e(session('success')); ?>

</div>
<?php endif; ?>

<?php if($errors->any()): ?>
<div class="alert alert-danger">
    <ul class="mb-0">
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e($error); ?></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-body">

        <form action="<?php echo e(route('business-hours.update',$businessHour->id)); ?>"
              method="POST">

            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="mb-3">
                <label class="form-label">
                    Day
                </label>

                <select name="day_name"
                        class="form-control"
                        required>

                    <option value="">Select Day</option>

                    <option value="Monday"
                        <?php echo e($businessHour->day_name == 'Monday' ? 'selected' : ''); ?>>
                        Monday
                    </option>

                    <option value="Tuesday"
                        <?php echo e($businessHour->day_name == 'Tuesday' ? 'selected' : ''); ?>>
                        Tuesday
                    </option>

                    <option value="Wednesday"
                        <?php echo e($businessHour->day_name == 'Wednesday' ? 'selected' : ''); ?>>
                        Wednesday
                    </option>

                    <option value="Thursday"
                        <?php echo e($businessHour->day_name == 'Thursday' ? 'selected' : ''); ?>>
                        Thursday
                    </option>

                    <option value="Friday"
                        <?php echo e($businessHour->day_name == 'Friday' ? 'selected' : ''); ?>>
                        Friday
                    </option>

                    <option value="Saturday"
                        <?php echo e($businessHour->day_name == 'Saturday' ? 'selected' : ''); ?>>
                        Saturday
                    </option>

                    <option value="Sunday"
                        <?php echo e($businessHour->day_name == 'Sunday' ? 'selected' : ''); ?>>
                        Sunday
                    </option>

                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Start Time
                </label>

                <input type="time"
                       name="start_time"
                       value="<?php echo e($businessHour->start_time); ?>"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    End Time
                </label>

                <input type="time"
                       name="end_time"
                       value="<?php echo e($businessHour->end_time); ?>"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Status
                </label>

                <select name="status"
                        class="form-control">

                    <option value="1"
                        <?php echo e($businessHour->status == 1 ? 'selected' : ''); ?>>
                        Active
                    </option>

                    <option value="0"
                        <?php echo e($businessHour->status == 0 ? 'selected' : ''); ?>>
                        Inactive
                    </option>

                </select>
            </div>

            <button type="submit"
                    class="btn btn-success">
                Update Business Hour
            </button>

            <a href="<?php echo e(route('business-hours.index')); ?>"
               class="btn btn-secondary">
                Back
            </a>

        </form>

    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layout.default', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\simon\resources\views/admin/business-hours/edit.blade.php ENDPATH**/ ?>