
<style>
    /*====================================
 Top Header Sticky
=====================================*/

.top-header{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    z-index:99999;

    background:linear-gradient(90deg,#062b63,#0a4ea1);
    color:#fff;
    padding:12px 0;
    /* box-shadow:0 5px 20px rgba(0,0,0,.12); */
}

.top-contact{
    display:flex;
    align-items:center;
    gap:30px;
}

.top-contact a{
    color:#fff;
    text-decoration:none;
    display:flex;
    align-items:center;
    gap:10px;
    font-weight:500;
}

.top-contact i{
    width:36px;
    height:36px;
    background:rgba(255,255,255,.15);
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
}

.top-social{
    display:flex;
    justify-content:flex-end;
    align-items:center;
    gap:12px;
}

.follow-text{
    margin-right:10px;
}

.top-social a{
    width:36px;
    height:36px;
    background:rgba(255,255,255,.15);
    color:#fff;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    text-decoration:none;
    transition:.3s;
}

.top-social a:hover{
    background:#fff;
    color:#062b63;
}

/*====================================
 Navbar
=====================================*/

.navbar-area{
    position:relative !important;
    margin-top:50px;
    background:#fff;
    /* box-shadow:0 5px 20px rgba(0,0,0,.08); */
    z-index:999;
}

/* Disable Theme Sticky */

.navbar-area.is-sticky{
    position:relative !important;
    top:auto !important;
    left:auto !important;
    animation:none !important;
    transform:none !important;
}

/*====================================
 Mobile
=====================================*/

@media(max-width:991px){

    .top-header{
        padding:10px 0;
    }

    .top-contact{
        justify-content:center;
        flex-wrap:wrap;
        gap:15px;
        margin-bottom:10px;
    }

    .top-social{
        justify-content:center;
    }

    .navbar-area{
        margin-top:95px;
    }
    
    .navbar-area{
    position:relative !important;
    margin-top:0px !important;
    background:#fff;
    /* box-shadow:0 5px 20px rgba(0,0,0,.08); */
    z-index:999;
}


}
</style>
<!-- Top Header -->
<div class="top-header d-none d-sm-block"">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-6 col-md-7">
                <div class="top-contact">

                    <a href="tel:+16048543090">
                        <i class="ri-phone-fill"></i>
                        <span>+1 (604) 854-3090</span>
                    </a>

                    <a href="mailto:info@simonphysio.ca">
                        <i class="ri-mail-fill"></i>
                        <span>info@simonphysio.ca</span>
                    </a>

                </div>
            </div>

            <div class="col-lg-6 col-md-5">
                <div class="top-social">

                    <span class="follow-text">Follow Us</span>

                    <a href="https://www.facebook.com/simonphysiotherapy/"><i class="ri-facebook-fill"></i></a>
                    <a href="https://www.instagram.com/simon_physiotherapy/"><i class="ri-instagram-line"></i></a>
                    <a href="#"><i class="ri-linkedin-fill"></i></a>
                    <a href="#"><i class="ri-twitter-x-line"></i></a>

                </div>
            </div>

        </div>
    </div>
</div>


<div class="navbar-area header-one" id="navbar">
    <div class="container">
        <nav class="navbar navbar-expand-lg">

            <a class="navbar-brand" href="<?php echo e(url('/')); ?>" style="width:300px;">
                <img class="logo-light" src="<?php echo e(asset('frontend/simon/assets/img/simon logo bg.png')); ?>" alt="logo" style="height: 60px;
    width: 260px;">
            </a>

            

            <a class="navbar-toggler" data-bs-toggle="offcanvas" href="#navbarOffcanvas" role="button"
                aria-controls="navbarOffcanvas">
                <span class="burger-menu">
                    <span class="top-bar"></span>
                    <span class="middle-bar"></span>
                    <span class="bottom-bar"></span>
                </span>
            </a>

            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">

                    <li class="nav-item">
                        <a href="<?php echo e(url('/')); ?>" class="nav-link active">Home</a>
                    </li>

                    <li class="nav-item">
                        <a href="<?php echo e(url('/about-us')); ?>" class="nav-link">
                            About Us
                        </a>
                    </li>

                    

                    <li class="nav-item">
                        <a href="javascript:void(0)" class="dropdown-toggle nav-link">
                            Services
                        </a>
                        
                        <ul class="dropdown-menu services-mega-menu">
                            <?php if(isset($services)): ?>
                                <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li class="nav-item">
                                        <a href="<?php echo e(route('service.detail', $service->slug)); ?>" class="nav-link">
                                            <?php echo e($service->page_title); ?>

                                        </a>
                                    </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endif; ?>
                        </ul>
                    </li>

                    

                    <li class="nav-item">
                        <a href="<?php echo e(route('team.list')); ?>" class="nav-link">
                            Team
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?php echo e(url('/blogs')); ?>" class="nav-link">Blog</a>
                    </li>


                    <li class="nav-item">
                        <a href="<?php echo e(route('contact.us')); ?>" class="nav-link">
                            Contact
                        </a>
                    </li>

                </ul>

                <div class="others-option d-flex align-items-center">
                    <div class="option-item">
                        <a href="<?php echo e(route('book.appointment')); ?>" class="btn-two">
                            Book Appointment
                        </a>
                    </div>
                </div>

            </div>
        </nav>
    </div>
</div>



<div class="responsive-navbar offcanvas offcanvas-end" data-bs-backdrop="static" tabindex="-1" id="navbarOffcanvas">
    <div class="offcanvas-header">
        <a href="index.html" class="logo d-inline-block">
            <img class="logo-light" src="frontend/simon/assets/img/logo.png" alt="logo">

        </a>
        <button type="button" class="close-btn" data-bs-dismiss="offcanvas" aria-label="Close">
            <i class="ri-close-line"></i>
        </button>
    </div>
    <div class="offcanvas-body">
        <div class="accordion" id="navbarAccordion">
            <div class="accordion-item">
                <a class="accordion-button without-icon" href="<?php echo e(url('/')); ?>">
                    Home
                </a>
            </div>

            <div class="accordion-item">
                <a class="accordion-button without-icon" href="<?php echo e(url('/about-us')); ?>">
                    About Us
                </a>
            </div>

            
            <div class="accordion-item">

                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapseServices">

                    Services

                </button>

                <div id="collapseServices" class="accordion-collapse collapse">

                    <div class="accordion-body">

                        <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="accordion-item">

                                <a href="<?php echo e(route('service.detail', $service->slug)); ?>" class="accordion-link">

                                    <?php echo e($service->page_title); ?>


                                </a>

                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </div>

                </div>

            </div>

            <div class="accordion-item">
                <a class="accordion-button without-icon" href="<?php echo e(url('/team')); ?>">
                    Team
                </a>
            </div>

            <div class="accordion-item">
                <a class="accordion-button without-icon" href="<?php echo e(url('/blogs')); ?>">
                    Blog
                </a>
            </div>

            <div class="accordion-item">
                <a class="accordion-button without-icon" href="<?php echo e(url('/contact-us')); ?>">
                    Contact
                </a>
            </div>

            
        </div>

        <div class="offcanvas-contact-info">
            <h4>Contact Info</h4>
            <ul class="contact-info list-style">
                <li>
                    <i class="ri-map-pin-fill"></i>
                    <p>302-2845 Cruickshank Street, Abbotsford BC V2T 6X1, Canada
                    </p>
                </li>
                <li>
                    <i class="ri-mail-fill"></i>
                    <a href="mailto:info@simonphysio.ca">info@simonphysio.ca</a>
                </li>
                <li>
                    <i class="ri-phone-fill"></i>
                    <a href="tel:+16041234567">+1 (604) 854-3090</a>
                </li>
            </ul>
            <ul class="social-profile list-style">
                <li><a href="https://www.fb.com/" target="_blank"><i class="ri-facebook-fill"></i></a></li>
                <li><a href="https://www.instagram.com/" target="_blank"><i class="ri-instagram-line"></i></a></li>
                <li><a href="https://www.linkedin.com/" target="_blank"><i class="ri-linkedin-fill"></i></a></li>
                <li><a href="https://www.twitter.com/" target="_blank"><i class="ri-twitter-fill"></i></a></li>
            </ul>
        </div>
        <div class="others-option d-flex d-lg-none align-items-center">
            <div class="option-item">
                <a href="<?php echo e(url('/book-appointment')); ?>" class="btn-two">Book Appointment</a>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\simon\resources\views/frontend/layouts/header.blade.php ENDPATH**/ ?>