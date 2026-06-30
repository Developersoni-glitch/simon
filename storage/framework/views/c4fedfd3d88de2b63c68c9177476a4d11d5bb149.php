<?php

    if (Auth::user()->type == 4) {
        $vendor_id = Auth::user()->vendor_id;
    } else {
        $vendor_id = Auth::user()->id;
    }

?>

<?php $__env->startSection('content'); ?>

    <div class="row justify-content-between align-items-center mb-3">
        <div class="col-12">
            <h5 class="pages-title fs-2"><?php echo e(trans('labels.welcome_dashboard')); ?></h5>
        </div>
    </div>
    <div class="row mb-0 mb-md-4">
        <div class="col-12 col-md-12 col-lg-12 col-xl-6">
            <div class="card h-100 border-0 shadow desh_left">
                <div class="card-body p-4">
                    <div class="row justify-content-between align-items-center">
                        <div class="col-12 col-md-6">
                            <h4 class="card-title fw-600 fs-2"><?php echo e(trans('labels.quick_access_card_title')); ?></h4>
                            <p class="card-text pb-3">
                                <?php echo e(trans('labels.quick_access_card_description')); ?>

                            </p>
                            
                        </div>
                        <div class="col-12 col-md-6 d-flex justify-content-end">
                            <img src="<?php echo e(url('admin-assets/images/about/seo-dashboard.png')); ?>" alt=""
                                class="desh-chart-img d-none d-md-block">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
    
    
<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
    <!--- Admin -------- users-chart-script --->
    <!--- VendorAdmin -------- orders-count-chart-script --->
    <script type="text/javascript">
        var doughnut = null;
        var doughnutlabels = <?php echo e(Js::from($doughnutlabels)); ?>;
        var doughnutdata = <?php echo e(Js::from($doughnutdata)); ?>;
    </script>
    <!--- Admin ------ revenue-by-plans-chart-script --->
    <!--- vendorAdmin ------ revenue-by-orders-script --->
    <script type="text/javascript">
        var revenuechart = null;
        var labels = <?php echo e(Js::from($revenuelabels)); ?>;
        var revenuedata = <?php echo e(Js::from($revenuedata)); ?>;
    </script>
    <script src="<?php echo e(url('admin-assets/js/dashboard.js')); ?>"></script> REPLACE
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout.default', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\simon\resources\views/admin/dashboard/index.blade.php ENDPATH**/ ?>