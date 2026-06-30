 



    



<div class="container ptb-100">
    <div class="row align-items-end mb-30">
        <div class="col-xxl-5 col-xl-6 col-lg-7 col-md-8">
            <div class="section-title-one ">
                <span>Our Blog</span>
                <h2>Upgrade Your Knowledge With Our Blog Post & Content</h2>
            </div>
        </div>
        <div class="col-xxl-7 col-xl-6 col-lg-5 col-md-4 text-md-end sm-none">
            <a href="<?php echo e(url('blogs')); ?>" class="btn-one">View All Blog Post</a>
        </div>
    </div>

    <div class="row justify-content-center">

        <?php $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

        <div class="col-xl-4 col-lg-6 col-md-6"
             data-aos="fade-up"
             data-aos-duration="1000">

            <div class="blog-card-one">

                <div class="blog-card-img">
                    <img src="<?php echo e(asset('uploads/blog/'.$blog->image)); ?>"
                         alt="<?php echo e($blog->image_alt); ?>">
                </div>

                <div class="blog-card-info">

                    <ul class="blog-metainfo list-style">
                        <li>
                            <i class="ri-user-3-line"></i>
                            <a href="#">By Admin</a>
                        </li>

                        <li>
                            <i class="ri-calendar-line"></i>
                            <?php echo e(date('d M Y', strtotime($blog->created_at))); ?>

                        </li>
                    </ul>

                    <div class="blog-title">
      

                        <a href="<?php echo e(url('blogs/'.$blog->slug)); ?>"
                           class="blog-date">
                            <span><?php echo e(date('d', strtotime($blog->created_at))); ?></span>
                            <?php echo e(date('M', strtotime($blog->created_at))); ?>

                        </a>

                        <h3>
                            <a href="<?php echo e(url('blogs/'.$blog->slug)); ?>">
                                <?php echo e(\Illuminate\Support\Str::limit($blog->title, 60)); ?>

                            </a>
                        </h3> 
    

                    </div>

                </div>

            </div>

        </div>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </div>

    <div class="text-center d-md-none">
        <a href="<?php echo e(url('blogs')); ?>" class="btn-one">View All Blog Post</a>
    </div>
</div><?php /**PATH C:\xampp\htdocs\addons\resources\views/frontend/partials/blog.blade.php ENDPATH**/ ?>