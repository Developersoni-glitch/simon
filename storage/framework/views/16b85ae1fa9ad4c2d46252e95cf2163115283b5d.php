

<?php $__env->startSection('title','Add Business Hour'); ?>

<?php $__env->startSection('content'); ?>

<div class="row justify-content-between align-items-center">
    <div class="col-md-6">
        <h5 class="pages-title fs-2">
            Add Business Hour
        </h5>
    </div>
</div>

<div class="card">
    <div class="card-body">

        <form action="<?php echo e(route('business-hours.store')); ?>"
              method="POST">

            <?php echo csrf_field(); ?>

            <div class="mb-3">
                <label class="form-label">
                    Day
                </label>

                <select name="day_name"
                        class="form-control"
                        required>

                    <option value="">
                        Select Day
                    </option>

                    <option value="Monday">Monday</option>
                    <option value="Tuesday">Tuesday</option>
                    <option value="Wednesday">Wednesday</option>
                    <option value="Thursday">Thursday</option>
                    <option value="Friday">Friday</option>
                    <option value="Saturday">Saturday</option>
                    <option value="Sunday">Sunday</option>

                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Start Time
                </label>

                <input type="time"
                       name="start_time"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    End Time
                </label>

                <input type="time"
                       name="end_time"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Status
                </label>

                <select name="status"
                        class="form-control">

                    <option value="1">
                        Active
                    </option>

                    <option value="0">
                        Inactive
                    </option>

                </select>
            </div>

            <button type="submit"
                    class="btn btn-primary">

                Save Business Hour

            </button>

        </form>

    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layout.default', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\simon\resources\views/admin/business-hours/create.blade.php ENDPATH**/ ?>