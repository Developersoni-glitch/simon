

<footer class="footer-wrap">

    <div class="footer-top position-relative">

        <!-- Shapes (same as your design) -->
        <img src="{{ asset('frontend/simon/assets/img/footer-shape-1.webp') }}" class="footer-shape-one d-none d-md-block"
            alt="Image">

        <img src="{{ asset('frontend/simon/assets/img/footer-shape-2.webp') }}" class="footer-shape-two d-none d-md-block"
            alt="Image">

        <div class="container">

            <div class="row g-4 py-5">

                <!-- Logo + About -->
                <div class="col-lg-4 col-md-6">
                    <div class="footer-widget">

                        <a href="{{ url('/') }}" class="footer-logo d-inline-block mb-3">
                            <img src="{{ asset('frontend/simon/assets/img/logof2.jpg') }}" class="logo-light img-fluid"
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
                            <li><a href="{{ url('/about-us') }}">About Us</a></li>
                            <li><a href="{{ route('team.list') }}">Our Team</a></li>
                            <li><a href="{{ route('book.appointment') }}">Book Appointment</a></li>
                            <li><a href="{{ route('contact.us') }}">Contact Us</a></li>
                            <li><a href="{{ url('/blogs') }}">Blogs</a></li>
                        </ul>

                    </div>
                </div>

                <!-- Services -->
                <div class="col-lg-3 col-md-6">
                    <div class="footer-widget">

                        <h5 class="footer-widget-title">Our Services</h5>

                        <ul class="list-unstyled footer-menu">
                            @foreach ($footerServices as $service)
                                <li>
                                    <a href="{{ route('service.detail', $service->slug) }}">
                                        {{ $service->page_title }}
                                    </a>
                                </li>
                            @endforeach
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
{{-- <button type="button" id="backtotop" class="btn btn-primary position-fixed bottom-0 end-0 m-3 rounded-circle">
    <i class="ri-arrow-up-line"></i>
</button> --}}
