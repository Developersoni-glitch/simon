

<?php $__env->startSection('title', $service->meta_title ?: $service->page_title); ?>
<?php $__env->startSection('meta_description', $service->meta_description); ?>

<?php $__env->startSection('content'); ?>


<section class="service-details-section">

    <div class="container">

        <div class="row">

            <!-- Left Side -->

            <div class="col-lg-8 mb-4">

                <div class="service-main-card">

                    <div class="service-image">

                        <img src="<?php echo e(asset('uploads/services/'.$service->image)); ?>"
                             alt="<?php echo e($service->image_alt); ?>">

                    </div>

                    <div class="service-content">

                        <h1 class="service-title">
                            <?php echo e($service->page_title); ?>

                        </h1>

                        <div class="service-description">
                            <?php echo $service->content; ?>

                        </div>

                       <a href="<?php echo e(url('/')); ?>" class="back-btn">
    ← Back To Home
</a>

                    </div>

                </div>

            </div>

            <!-- Sidebar -->

            <div class="col-lg-4">

                <div class="sidebar-box">

                    <h3 class="sidebar-title">
                        Other Services
                    </h3>

                    <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <?php if($item->id != $service->id): ?>

                        <div class="recent-service">

                            <img src="<?php echo e(asset('uploads/services/'.$item->image)); ?>"
                                 alt="<?php echo e($item->image_alt); ?>">

                            <div>

                                <h5>
                                    <a href="<?php echo e(route('service.detail',$item->slug)); ?>">
                                        <?php echo e(\Illuminate\Support\Str::limit($item->page_title,40)); ?>

                                    </a>
                                </h5>

                            </div>

                        </div>

                        <?php endif; ?>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </div>

            </div>

        </div>

    </div>

</section>

<?php $__env->stopSection(); ?>




















































 
<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\simon\resources\views/frontend/service-detail.blade.php ENDPATH**/ ?>