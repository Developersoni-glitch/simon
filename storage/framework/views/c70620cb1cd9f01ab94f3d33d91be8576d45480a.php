<?php $__env->startSection('title', 'Blogs'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .blog-section{
        background:#f8f9fa;
    }

    .blog-card{
        border:none;
        border-radius:18px;
        overflow:hidden;
        background:#fff;
        transition:0.4s;
        height:100%;
        box-shadow:0 8px 25px rgba(0,0,0,0.08);
    }

    .blog-card:hover{
        transform:translateY(-10px);
        box-shadow:0 15px 40px rgba(0,0,0,0.15);
    }

    .blog-image{
        height:240px;
        overflow:hidden;
        position:relative;
    }

    .blog-image img{
        width:100%;
        height:100%;
        object-fit:cover;
        transition:0.5s;
    }

    .blog-card:hover .blog-image img{
        transform:scale(1.1);
    }

    .blog-content{
        padding:25px;
    }

    .blog-title{
        font-size:22px;
        font-weight:700;
        margin-bottom:15px;
        line-height:32px;
        color:#111;
    }

    .blog-desc{
        font-size:15px;
        line-height:28px;
        color:#666;
        margin-bottom:20px;
    }

    .blog-btn{
        display:inline-block;
        padding:12px 25px;
        background:#000;
        color:#fff;
        border-radius:50px;
        text-decoration:none;
        transition:0.3s;
        font-weight:600;
    }

    .blog-btn:hover{
        background:#ff6600;
        color:#fff;
    }

    .blog-date{
        font-size:14px;
        color:#999;
        margin-bottom:10px;
    }

    .blog-section{
    background:#f8f9fa;
    margin-top:90px;
}

    @media(max-width:768px){

        .blog-title{
            font-size:20px;
            line-height:30px;
        }

        .blog-image{
            height:220px;
        }
    }
</style>

<!-- Page Banner -->


<!-- Blog Section -->
<section class="blog-section py-5">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="fw-bold">
                Latest Blogs
            </h2>

            <p class="text-muted">
                Explore our latest articles, guides and updates
            </p>

        </div>

        <div class="row">

            <?php $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                <div class="col-lg-4 col-md-6 mb-4">

                    <div class="blog-card">

                        <!-- Image -->
                        <div class="blog-image">

                            <img src="<?php echo e(asset('uploads/blog/' . $blog->image)); ?>"
                                alt="<?php echo e($blog->title); ?>">

                        </div>

                        <!-- Content -->
                        <div class="blog-content">

                            <div class="blog-date">
                                <i class="fa fa-calendar"></i>
                                <?php echo e(date('d M Y', strtotime($blog->created_at))); ?>

                            </div>

                            <h3 class="blog-title">
                                <?php echo e($blog->title); ?>

                            </h3>

                            <p class="blog-desc">
                                <?php echo e(\Illuminate\Support\Str::limit(strip_tags($blog->description), 100)); ?>

                            </p>

                            <a href="<?php echo e(url('blogs/' . $blog->slug)); ?>"
                                class="blog-btn">
                                Read More
                            </a>

                        </div>

                    </div>

                </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </div>

    </div>

</section>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\addons\resources\views/landing/blog_list.blade.php ENDPATH**/ ?>