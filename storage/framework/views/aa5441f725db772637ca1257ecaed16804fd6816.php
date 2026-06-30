

<?php $__env->startSection('title', $service->meta_title ?: $service->page_title); ?>
<?php $__env->startSection('meta_description', $service->meta_description); ?>

<?php $__env->startSection('content'); ?>

<style>
    .service-details-section{
        background:#f8f9fa;
        padding-top:130px;
        padding-bottom:80px;
    }

    .service-main-card{
        background:#fff;
        border-radius:20px;
        overflow:hidden;
        box-shadow:0 10px 40px rgba(0,0,0,0.08);
    }

    .service-image img{
        width:100%;
        height:500px;
        object-fit:cover;
    }

    .service-content{
        padding:40px;
    }

    .service-title{
        font-size:38px;
        font-weight:800;
        color:#111;
        margin-bottom:20px;
    }

    .service-description{
        font-size:17px;
        line-height:34px;
        color:#555;
    }

    .service-description img{
        max-width:100%;
        border-radius:12px;
        margin:20px 0;
    }

    .service-description h2,
    .service-description h3,
    .service-description h4{
        margin-top:25px;
        margin-bottom:15px;
        font-weight:700;
    }

    .back-btn{
        display:inline-block;
        padding:12px 28px;
        background:#000;
        color:#fff;
        border-radius:50px;
        text-decoration:none;
        margin-top:40px;
    }

    .back-btn:hover{
        background:#ff7b00;
        color:#fff;
    }

    /* Sidebar */

    .sidebar-box{
        background:#fff;
        border-radius:20px;
        padding:25px;
        box-shadow:0 10px 35px rgba(0,0,0,0.08);
    }

    .sidebar-title{
        font-size:24px;
        font-weight:700;
        margin-bottom:25px;
        position:relative;
        padding-bottom:10px;
    }

    .sidebar-title:after{
        content:'';
        width:60px;
        height:3px;
        background:#ff7b00;
        position:absolute;
        left:0;
        bottom:0;
    }

    .recent-service{
        display:flex;
        gap:15px;
        margin-bottom:20px;
        align-items:center;
    }

    .recent-service img{
        width:90px;
        height:90px;
        object-fit:cover;
        border-radius:10px;
    }

    .recent-service h5{
        font-size:16px;
        margin-bottom:5px;
    }

    .recent-service a{
        color:#111;
        text-decoration:none;
    }

    .recent-service a:hover{
        color:#ff7b00;
    }

    @media(max-width:768px){

        .service-image img{
            height:280px;
        }

        .service-content{
            padding:25px;
        }

        .service-title{
            font-size:28px;
        }
    }
</style>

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




















































 
<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\addons\resources\views/frontend/service-detail.blade.php ENDPATH**/ ?>