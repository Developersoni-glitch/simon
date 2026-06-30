

<footer class="footer-wrap">

    <div class="footer-top position-relative">

        <!-- Shapes (same as your design) -->
        <img src="<?php echo e(asset('frontend/simon/assets/img/footer-shape-1.webp')); ?>" class="footer-shape-one d-none d-md-block"
            alt="Image">

        <img src="<?php echo e(asset('frontend/simon/assets/img/footer-shape-2.webp')); ?>" class="footer-shape-two d-none d-md-block"
            alt="Image">

        <div class="container">

            <div class="row g-4 py-5">

                <!-- Logo + About -->
                <div class="col-lg-4 col-md-6">
                    <div class="footer-widget">

                        <a href="<?php echo e(url('/')); ?>" class="footer-logo d-inline-block mb-3">
                            <img src="<?php echo e(asset('frontend/simon/assets/img/logof2.jpg')); ?>" class="logo-light img-fluid"
                                alt="Logo" style="max-width:180px;">
                        </a>

                        <p class="comp-desc">
                            Simon Physiotherapy and Rehab Inc. is dedicated to helping you recover,
                            move better, and live pain-free through evidence-based physiotherapy and rehabilitation
                            services.
                        </p>

                        <ul class="social-profile list-inline mt-3">
                            <li class="list-inline-item">
                                <a href="https://www.facebook.com/simonphysiotherapy/">
                                    <i class="ri-facebook-fill"></i>
                                </a>
                            </li>

                            <li class="list-inline-item">
                                <a href="https://www.instagram.com/simon_physiotherapy/">
                                    <i class="ri-instagram-fill"></i>
                                </a>
                            </li>

                            <li class="list-inline-item">
                                <a href="#"><i class="ri-twitter-fill"></i></a>
                            </li>

                            <li class="list-inline-item">
                                <a href="#"><i class="ri-linkedin-fill"></i></a>
                            </li>
                        </ul>

                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6">
                    <div class="footer-widget">

                        <h5 class="footer-widget-title">Quick Links</h5>

                        <ul class="list-unstyled footer-menu">
                            <li><a href="<?php echo e(url('/about-us')); ?>">About Us</a></li>
                            <li><a href="<?php echo e(route('team.list')); ?>">Our Team</a></li>
                            <li><a href="<?php echo e(route('book.appointment')); ?>">Book Appointment</a></li>
                            <li><a href="<?php echo e(route('contact.us')); ?>">Contact Us</a></li>
                            <li><a href="<?php echo e(url('/blogs')); ?>">Blogs</a></li>
                        </ul>

                    </div>
                </div>

                <!-- Services -->
                <div class="col-lg-3 col-md-6">
                    <div class="footer-widget">

                        <h5 class="footer-widget-title">Our Services</h5>

                        <ul class="list-unstyled footer-menu">
                            <?php $__currentLoopData = $footerServices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li>
                                    <a href="<?php echo e(route('service.detail', $service->slug)); ?>">
                                        <?php echo e($service->page_title); ?>

                                    </a>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>

                    </div>
                </div>

                <!-- Contact -->
                <div class="col-lg-3 col-md-6">
                    <div class="footer-widget">

                        <h5 class="footer-widget-title">Contact Info</h5>

                        <ul class="list-unstyled contact-info">
                            <li class="mb-2">
    <i class="ri-printer-fill me-2"></i>
    <a href="Fax: +1 (604) 854-3075">Fax: +1 (604) 854-3075</a>
   
</li>

                            <li class="mb-2">
                                <i class="ri-phone-fill me-2"></i>
                                <a href="tel:+16048543090">+1 (604) 854-3090</a>
                            </li>

                            <li class="mb-2">
                                <i class="ri-mail-fill me-2"></i>
                                <a href="mailto:info@simonphysio.ca">info@simonphysio.ca</a>
                            </li>

                            <li>
                                <i class="ri-map-pin-2-fill me-2"></i>
                                <a target="_blank"
                                    href="https://maps.google.com/?q=302-2845+Cruickshank+Street+Abbotsford+BC+V2T+6X1+Canada">
                                    302-2845 Cruickshank Street, Abbotsford BC V2T 6X1, Canada
                                </a>
                            </li>

                        </ul>

                    </div>
                </div>

            </div>

        </div>
    </div>

    <!-- Copyright -->
    <div class="text-center py-3 border-top">
        <p class="copyright-text">
            <i class="ri-copyright-line"></i>
            <span>Simon Physiotherapy and Rehab Inc.</span>.
            All Rights Reserved.
        </p>
    </div>

</footer>

<!-- Back to Top -->

<?php /**PATH C:\xampp\htdocs\simon\resources\views/frontend/layouts/footer.blade.php ENDPATH**/ ?>