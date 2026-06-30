 
<div class="team-wrap">
    <img src="<?php echo e(asset('frontend/simon/assets/img/team/team-shape-3.webp')); ?>" alt="Image" class="team-shape-one md-none">
    <img src="<?php echo e(asset('frontend/simon/assets/img/team/team-shape-4.webp')); ?>" alt="Image" class="team-shape-two md-none">

    <div class="container ptb-100">
        <div class="row">
            <div class="col-xxl-6 offset-xxl-3 col-xl-8 offset-xl-2 col-lg-8 offset-lg-2">
                <div class="section-title-one text-center mb-30">
                    <span>Our Team</span>
                    <h2>Physiotherapy Services From Professional Therapists</h2>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">

            <?php $__empty_1 = true; $__currentLoopData = $teams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

            <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                 <a href="<?php echo e(route('team.detail',$team->slug)); ?>"
       class="text-decoration-none">
                <div class="team-card-one">

                    <div class="team-img">
                        <img src="<?php echo e(asset('uploads/teams/'.$team->image)); ?>"
                             alt="<?php echo e($team->image_alt); ?>">
                    </div>

                    <h3><?php echo e($team->full_name); ?></h3>

                    <span><?php echo e($team->designation); ?></span>

                </div>
            </a>
            </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

            <div class="col-12 text-center">
                <p>No Team Members Found</p>
            </div>

            <?php endif; ?>

        </div>
    </div>
</div>
 































<?php /**PATH C:\xampp\htdocs\addons\resources\views/frontend/partials/team.blade.php ENDPATH**/ ?>