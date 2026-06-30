



<?php $__env->startSection('title', 'Add Service'); ?>

<?php $__env->startSection('content'); ?>

    <div class="row justify-content-between align-items-center">
        <div class="col-12">
            <h5 class="pages-title fs-2">Add Service</h5>
            <?php echo $__env->make('admin.layout.breadcrumb', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-12">
            <div class="card border-0 box-shadow">
                <div class="card-body">

                    <?php if($errors->any()): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="<?php echo e(route('services.save')); ?>" method="POST" enctype="multipart/form-data">

                        <?php echo csrf_field(); ?>

                        <div class="row">

                            <!-- Page Title -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label">
                                    Page Title
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="text" name="page_title" class="form-control" value="<?php echo e(old('page_title')); ?>"
                                    required>
                            </div>


                            <div class="row">

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">
                                        Duration (Minutes)
                                    </label>

                                    <input type="number" name="duration" class="form-control" placeholder="30"
                                        value="<?php echo e(old('duration')); ?>" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">
                                        Price
                                    </label>

                                    <input type="number" step="0.01" name="price" class="form-control"
                                        placeholder="100.00" value="<?php echo e(old('price')); ?>">
                                </div>

                            </div>

                            <!-- Content -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label">
                                    Content
                                </label>

                                <textarea name="content" id="ckeditor" class="form-control" rows="10"><?php echo e(old('content')); ?></textarea>
                            </div>

                            <!-- Image -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Image
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="file" name="image" class="form-control" accept="image/*" required>

                                <small class="text-muted d-block mt-1">
                                    Recommended Size: 800 × 600 px (JPG, PNG, WEBP)
                                </small>

                            </div>

                            <!-- Image Alt -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Image Alt
                                </label>

                                <input type="text" name="image_alt" class="form-control" value="<?php echo e(old('image_alt')); ?>">
                            </div>

                            <!-- Meta Title -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label">
                                    Meta Title
                                </label>

                                <input type="text" name="meta_title" class="form-control"
                                    value="<?php echo e(old('meta_title')); ?>">
                            </div>


                            <!-- Meta Description -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label">
                                    Meta Description
                                </label>

                                <textarea name="meta_description" class="form-control" rows="4"><?php echo e(old('meta_description')); ?></textarea>
                            </div>

                            <!-- Status -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Status
                                </label>

                                <select name="status" class="form-control">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>

                        </div>

                        <div class="text-end">

                            <a href="<?php echo e(route('services.index')); ?>" class="btn btn-danger m-1">
                                Cancel
                            </a>

                            <button type="submit" class="btn btn-primary m-1">

                                <i class="fa fa-save me-1"></i>
                                Save Service

                            </button>

                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>

    <script src="https://cdn.ckeditor.com/4.22.1/full-all/ckeditor.js"></script>

    <script>
        CKEDITOR.replace('ckeditor', {
            height: 300
        });
    </script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout.default', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\simon\resources\views/admin/services/add.blade.php ENDPATH**/ ?>