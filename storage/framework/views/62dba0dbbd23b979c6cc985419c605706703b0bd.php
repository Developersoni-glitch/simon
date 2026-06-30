<div class="navbar-area header-one" id="navbar">
    <div class="container">
        <nav class="navbar navbar-expand-lg">

            <a class="navbar-brand" href="<?php echo e(url('/')); ?>">
                <img class="logo-light"
                     src="<?php echo e(asset('frontend/simon/assets/img/logo.png')); ?>"
                     alt="logo">
            </a>

            

                            <a class="navbar-toggler"
                data-bs-toggle="offcanvas"
                href="#navbarOffcanvas"
                role="button"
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
 <a href="/about-us" class="nav-link">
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
                                    <a href="<?php echo e(route('service.detail',$service->slug)); ?>" class="nav-link">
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
                        <a href="/blogs" class="nav-link">Blog</a>
                    </li>

 
<li class="nav-item">
    <a href="<?php echo e(route('contact.us')); ?>" class="nav-link">
        Contact
    </a>
</li>

                </ul>

                <div class="others-option d-flex align-items-center">
                    <div class="option-item">
                        <a href="#" class="btn-two">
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
                        <a class="accordion-button without-icon active" href="/">Home</a>
                    </div>
                    <div class="accordion-item">
                        <a class="accordion-button without-icon" href="/about-us">About Us</a>
                    </div>
                    <div class="accordion-item">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseServices" aria-expanded="false" aria-controls="collapseServices">
                            Services
                        </button>
                        <div id="collapseServices" class="accordion-collapse collapse" data-bs-parent="#navbarAccordion">
                            <div class="accordion-body">
                                <div class="accordion" id="navbarAccordionServices">
                                    <div class="accordion-item"><a href="#" class="accordion-link">Physiotherapy</a></div>
                                    <div class="accordion-item"><a href="#" class="accordion-link">Massage Therapy</a></div>
                                    <div class="accordion-item"><a href="#" class="accordion-link">Kinesiology / Active Rehab</a></div>
                                    <div class="accordion-item"><a href="#" class="accordion-link">Acupuncture</a></div>
                                    <div class="accordion-item"><a href="#" class="accordion-link">Chiropractor</a></div>
                                    <div class="accordion-item"><a href="#" class="accordion-link">Pelvic Floor Therapy</a></div>
                                    <div class="accordion-item"><a href="#" class="accordion-link">Vestibular Rehabilitation</a></div>
                                    <div class="accordion-item"><a href="#" class="accordion-link">Dry Needling</a></div>
                                    <div class="accordion-item"><a href="#" class="accordion-link">Concussion Management</a></div>
                                    <div class="accordion-item"><a href="#" class="accordion-link">Shockwave Therapy</a></div>
                                    <div class="accordion-item"><a href="#" class="accordion-link">Laser Therapy</a></div>
                                    <div class="accordion-item"><a href="#" class="accordion-link">Cupping</a></div>
                                    <div class="accordion-item"><a href="#" class="accordion-link">Sports Injury Management</a></div>
                                    <div class="accordion-item"><a href="#" class="accordion-link">Post Surgical Rehabilitation</a></div>
                                    <div class="accordion-item"><a href="#" class="accordion-link">Manual Therapy</a></div>
                                    <div class="accordion-item"><a href="#" class="accordion-link">ICBC Physiotherapy</a></div>
                                    <div class="accordion-item"><a href="#" class="accordion-link">Worksafe Physiotherapy</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <a class="accordion-button without-icon" href="/team">Team</a>
                    </div>
                    <div class="accordion-item">
                        <a class="accordion-button without-icon" href="#">Testimonials</a>
                    </div>
                    <div class="accordion-item">
                        <a class="accordion-button without-icon" href="#">FAQ</a>
                    </div>
                    

                    <div class="accordion-item">
    <a class="accordion-button without-icon" href="/blogs">
        Blog
    </a>
</div>
                    <div class="accordion-item">
                        <a class="accordion-button without-icon" href="contact-us">Contact</a>
                    </div>
                    <div class="accordion-item">
                        <a class="accordion-button without-icon" href="terms-conditions.html">Terms &amp; Conditions</a>
                    </div>
                </div>

                <div class="offcanvas-contact-info">
                    <h4>Contact Info</h4>
                    <ul class="contact-info list-style">
                        <li>
                            <i class="ri-map-pin-fill"></i>
                            <p>302-2845 Cruickshank Street,  Abbotsford BC V2T 6X1, Canada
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
                        <a href="appointment.html" class="btn-two">Book Appointment</a>
                    </div>
                </div>
            </div>
        </div>

































 <?php /**PATH C:\xampp\htdocs\addons\resources\views/frontend/layouts/header.blade.php ENDPATH**/ ?>