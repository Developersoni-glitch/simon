@extends('frontend.layouts.app')
@section('title', 'Simon Physiotherapy')

@section('content')

    <!-- Hero Section Start -->
    <div class="hero-wrap hero-one">
        <img src="{{ asset('frontend/simon/assets/img/hero/hero-shape-1.webp') }}" alt="Image"
            class="hero-shape-one md-none">
        <!-- <div class="container"> -->
        <div class="container-fluid px-0">
            <div class="swiper hero-slider-one">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="hero-slide-item bg-f hero-slide-one">
                            <!-- <div class="hero-video" data-aos="fade-right" data-aos-duration="1000" data-aos-delay="200">
                                                    <img src="assets/img/hero/hero-video-bg.webp" alt="Image">
                                                    <a class="play-now" data-fslightbox href="https://www.youtube.com/watch?v=qZV1j8lHOgA">
                                                        <i class="ri-play-fill"></i>
                                                        <span class="ripple"></span>
                                                    </a>
                                                    <p>Stay Healthy With Physical Therapy</p>
                                                </div> -->
                            <div class="hero-content">
                                {{-- <div class="hero-bg-shape-one"></div>
                                <div class="hero-bg-shape-two"></div>
                                <div class="hero-bg-shape-three"></div> --}}
                                <span data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">Simon Is The Best
                                    Physical Therapy Clinic </span>
                                <h1 data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">Physiotherapy &
                                    Chiropractor Clinic</h1>
                                <!-- <h1 data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">Advanced Physiotherapy Care for a Pain-Free Life </h1> -->
                                <div class="hero-btn" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="400">
                                    <a href="#" class="btn-one">Our Services</a>
                                    <div class="client-likes">
                                        <ul class="list-style">
                                            <ul class="list-style">
                                                <li><img src="{{ asset('frontend/simon/assets/img/clients/client-3.webp') }}"
                                                        alt="Image"></li>
                                                <li><img src="{{ asset('frontend/simon/assets/img/clients/client-4.webp') }}"
                                                        alt="Image"></li>
                                                <li><img src="{{ asset('frontend/simon/assets/img/clients/client-2.webp') }}"
                                                        alt="Image"></li>
                                                <li><img src="{{ asset('frontend/simon/assets/img/clients/client-1.webp') }}"
                                                        alt="Image"></li>
                                            </ul>
                                        </ul>
                                        <h6>10k+ Members</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="hero-slide-item bg-f hero-slide-two">
                            <!-- <div class="hero-video" data-aos="fade-right" data-aos-duration="1000" data-aos-delay="200">
                                                    <img src="assets/img/hero/hero-video-bg.webp" alt="Image">
                                                    <a class="play-now" data-fslightbox href="https://www.youtube.com/watch?v=qZV1j8lHOgA">
                                                        <i class="ri-play-fill"></i>
                                                        <span class="ripple"></span>
                                                    </a>
                                                    <p>Stay Healthy With Physical Therapy</p>
                                                </div> -->
                            <div class="hero-content">
                                {{-- <div class="hero-bg-shape-one"></div>
                                <div class="hero-bg-shape-two"></div>
                                <div class="hero-bg-shape-three"></div> --}}
                                <span data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">Same-Day Relief When
                                    You Need It Most</span>
                                <h1 data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">Complete Health
                                    Treatment</h1>
                                <div class="hero-btn" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="400">
                                    <a href="#" class="btn-one">Our Services</a>
                                    <div class="client-likes">
                                        <ul class="list-style">
                                            <li><img src="{{ asset('frontend/simon/assets/img/clients/client-3.webp') }}"
                                                    alt="Image"></li>
                                            <li><img src="{{ asset('frontend/simon/assets/img/clients/client-4.webp') }}"
                                                    alt="Image"></li>
                                            <li><img src="{{ asset('frontend/simon/assets/img/clients/client-2.webp') }}"
                                                    alt="Image"></li>
                                            <li><img src="{{ asset('frontend/simon/assets/img/clients/client-1.webp') }}"
                                                    alt="Image"></li>
                                        </ul>
                                        <h6>10k+ Members</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- <div class="hero-pagination"></div> -->

                <div class="hero-button-prev">
                    <i class="ri-arrow-left-s-line"></i>
                </div>

                <div class="hero-button-next">
                    <i class="ri-arrow-right-s-line"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Hero Section End -->

    <!-- Feature Card Section Start -->
    <!-- <div class="feature-card-wrap">
                            <div class="container pt-100 pb-75">
                                <div class="row justify-content-center">
                                    <div class="col-xl-4 col-lg-6 col-md-6" data-aos="fade-in" data-aos-duration="1000" data-aos-delay="200">
                                        <div class="feature-card">
                                            <span class="feature-counter">01</span>
                                            <span class="feature-icon">
                                                <i class="flaticon-team"></i>
                                            </span>
                                            <h3>Expert Therapists</h3>
                                            <p>Our qualified physiotherapists use proven techniques and modern rehabilitation methods to help you achieve lasting recovery.</p>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-md-6" data-aos="fade-in" data-aos-duration="1000" data-aos-delay="500">
                                        <div class="feature-card">
                                            <span class="feature-counter">02</span>
                                            <span class="feature-icon">
                                                <i class="flaticon-24-hours"></i>
                                            </span>
                                            <h3>Emergency Service</h3>
                                            <p>Quick assistance and professional guidance for acute injuries and urgent rehabilitation requirements.</p>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-md-6" data-aos="fade-in" data-aos-duration="1000" data-aos-delay="700">
                                        <div class="feature-card">
                                            <span class="feature-counter">03</span>
                                            <span class="feature-icon">
                                                <i class="flaticon-conversation"></i>
                                            </span>
                                            <h3>Free Consultation</h3>
                                            <p>Schedule an initial consultation to discuss your condition and discover the best treatment approach</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->
    <!-- Feature Card Section End -->

    <!-- About Section Start -->
    <div class="about-wrap-one ptb-100">
        <img src="{{ asset('frontend/simon/assets/img/about/about-shape-1.webp') }}" alt="Image"
            class="about-shape-one moveHorizontal md-none">
        <img src="{{ asset('frontend/simon/assets/img/about/about-shape-2.webp') }}" alt="Image"
            class="about-shape-two md-none">
        <img src="{{ asset('frontend/simon/assets/img/about/about-thumb-1.png') }}" alt="Image"
            class="about-thumb-img bounce md-none">

        <div class="container">
            <div class="row align-items-center gx-5">
                <div class="col-lg-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                    <div class="about-img">
                        <img src="{{ asset('frontend/simon/assets/img/about/about-img-1.jpg') }}" alt="Image">
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                    <div class="about-content">
                        <div class="content-title-one">
                            <span> About Us</span>
                            <h2>We Provide Comprehensive Physiotherapy Solutions</h2>
                            <p>At Simon Physiotherapy and Rehab inc., we are committed to helping individuals overcome
                                pain, improve mobility, and return to an active lifestyle. Our patient-centered approach
                                combines advanced treatment methods with personalized care plans to ensure effective
                                recovery.</p>
                            <ul class="content-feature-list list-style">
                                <li><i class="ri-check-line"></i>Individualized Treatment Programs</li>
                                <li><i class="ri-check-line"></i>Evidence-Based Physiotherapy Techniques</li>
                                <li><i class="ri-check-line"></i>State-of-the-Art Rehabilitation Equipment</li>
                                <li><i class="ri-check-line"></i>Compassionate and Professional Care</li>
                            </ul>
                            <a href="#" class="btn-one">Discover More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About Section End -->

    <!-- Why Choose Us Section Start -->
    <!-- <div class="wh-wrap-one pt-100 pb-75">
                            <img src="assets/img/about/wh-shape-5.webp" alt="Image" class="wh-shape-one md-none">
                            <div class="container">
                                <div class="row">
                                    <div class="col-xl-6 offset-xl-3 col-lg-8 offset-lg-2">
                                        <div class="section-title-one text-center mb-30">
                                            <span>Why Choose Us</span>
                                            <h2>Why Patients Choose Our Clinic</h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="row justify-content-center">
                                    <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                                        <div class="wh-card-one">
                                            <span class="wh-icon">
                                                <i class="flaticon-treatment"></i>
                                            </span>
                                            <div class="wh-info">
                                                <h3>Personalized Treatment</h3>
                                                <p>Every patient receives a customized treatment plan for their condition & recovery goals.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">
                                        <div class="wh-card-one">
                                            <span class="wh-icon">
                                                <i class="flaticon-gene-therapy"></i>
                                            </span>
                                            <div class="wh-info">
                                                <h3>Advanced Technology</h3>
                                                <p>We utilize modern equipment and innovative therapy techniques for effective rehabilitation.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="400">
                                        <div class="wh-card-one">
                                            <span class="wh-icon">
                                                <i class="flaticon-doctors"></i>
                                            </span>
                                            <div class="wh-info">
                                                <h3>Experienced Specialists</h3>
                                                <p>Our highly trained physiotherapists bring years of clinical expertise across various conditions.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="500">
                                        <div class="wh-card-one">
                                            <span class="wh-icon">
                                                <i class="flaticon-hospital"></i>
                                            </span>
                                            <div class="wh-info">
                                                <h3>Comfortable Environment</h3>
                                                <p>Enjoy treatment in a welcoming, professional, and patient-friendly setting.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->

    <!-- Why Choose Us Section End -->

    <!-- Moving Text Start -->


    <div class="direct-billing-wrap ptb-100">
        <div class="container">

            <div class="section-title-one text-center mb-30 ">
                <span>We Direct Bill</span>
                <h2>Insurance Companies We Work With</h2>
            </div>

            <div class="swiper insurance-slider">
                <div class="swiper-wrapper">
                    <div class="swiper-slide"><img
                            src="{{ asset('frontend/simon/assets/img/insurance/insurance-1.png') }}" alt="">
                    </div>
                    <div class="swiper-slide"><img
                            src="{{ asset('frontend/simon/assets/img/insurance/insurance-2.png') }}" alt="">
                    </div>
                    <div class="swiper-slide"><img
                            src="{{ asset('frontend/simon/assets/img/insurance/insurance-3.png') }}" alt="">
                    </div>
                    <div class="swiper-slide"><img
                            src="{{ asset('frontend/simon/assets/img/insurance/insurance-4.png') }}" alt="">
                    </div>
                    <div class="swiper-slide"><img
                            src="{{ asset('frontend/simon/assets/img/insurance/insurance-5.png') }}" alt="">
                    </div>
                    <div class="swiper-slide"><img
                            src="{{ asset('frontend/simon/assets/img/insurance/insurance-6.png') }}" alt="">
                    </div>
                    <div class="swiper-slide"><img
                            src="{{ asset('frontend/simon/assets/img/insurance/insurance-7.png') }}" alt="">
                    </div>
                    <div class="swiper-slide"><img
                            src="{{ asset('frontend/simon/assets/img/insurance/insurance-8.png') }}" alt="">
                    </div>
                    <div class="swiper-slide"><img
                            src="{{ asset('frontend/simon/assets/img/insurance/insurance-9.png') }}" alt="">
                    </div>
                    <div class="swiper-slide"><img
                            src="{{ asset('frontend/simon/assets/img/insurance/insurance-10.png') }}" alt="">
                    </div>
                    <div class="swiper-slide"><img
                            src="{{ asset('frontend/simon/assets/img/insurance/insurance-11.png') }}" alt="">
                    </div>
                    <div class="swiper-slide"><img
                            src="{{ asset('frontend/simon/assets/img/insurance/insurance-12.png') }}" alt="">
                    </div>
                    <div class="swiper-slide"><img
                            src="{{ asset('frontend/simon/assets/img/insurance/insurance-13.png') }}" alt="">
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Moving Text End -->

    <!-- Service Section Start -->





    <!-- all services are listed below in a grid format with images and descriptions. -->

    @include('frontend.partials.services')

    <!-- Service Section End -->

    <div class="container ptb-100">
        <div class="row gx-xxl-5">
            <div class="col-lg-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                <div class="appointment-content">
                    <div class="content-title-one">
                        <span>Solutions To Your Pain</span>
                        <h2>Exceptional Physiotherapy Care with Proven Results</h2>
                        <p>Our mission is to help patients regain independence, reduce discomfort, and improve overall
                            physical performance through expert physiotherapy care.</p>
                    </div>
                    <div class="feature-list-wrap list-style">
                        <div class="feature-list">
                            <h3><span>01</span>Accurate Assessment</h3>
                            <p>Comprehensive evaluations to identify the root cause of pain and dysfunction.</p>
                        </div>
                        <div class="feature-list">
                            <h3><span>02</span>Customized Treatment</h3>
                            <p>Personalized rehabilitation plans tailored to your lifestyle and recovery objectives.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
               
                <form action="{{ route('appointment.store') }}" method="POST" class="appointment-form-one">
                    @csrf

                    <h3>Fill The Form</h3>

                    <div class="row">

                        <!-- Full Name -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <input type="text" name="patient_name" class="form-control"
                                    placeholder="Enter your full name" value="{{ old('patient_name') }}"
                                    pattern="[A-Za-z\s]+" title="Only letters allowed" required>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <input type="email" name="patient_email" class="form-control"
                                    placeholder="Enter your email address" value="{{ old('patient_email') }}" required>
                            </div>
                        </div>

                        <!-- Canada Phone -->
                        <div class="col-md-12 mb-3">
                            {{-- <label class="form-label">Mobile Number</label> --}}

                            <div class="input-group">
                                <span class="input-group-text">CA +1</span>

                                <input type="text" name="patient_phone" class="form-control" maxlength="10"
                                    pattern="[0-9]{10}" oninput="this.value=this.value.replace(/[^0-9]/g,'')"
                                    placeholder=" 4165551234" value="{{ old('patient_phone') }}" required>
                            </div>
                        </div>

                        <!-- Message -->
                        <div class="col-md-12">
                            <div class="form-group">
                                <textarea name="notes" rows="6" class="form-control"
                                    placeholder="Tell us how we can help you or describe your requirements..." required>{{ old('notes') }}</textarea>
                            </div>
                        </div>

                        <!-- Submit -->
                        <div class="col-md-12">
                            <button type="submit" class="btn-one">
                                Submit Request
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Video Section End -->

    <!-- Team Section Start -->

    {{--     
    <div class="team-wrap">
        <img src="frontend/simon/assets/img/team/team-shape-3.webp" alt="Image" class="team-shape-one md-none">
        <img src="frontend/simon/assets/img/team/team-shape-4.webp" alt="Image" class="team-shape-two md-none">
        <div class="container ptb-100">
            <div class="row">
                <div class="col-xxl-6 offset-xxl-3 col-xl-8 offset-xl-2 col-lg-8 offset-lg-3">
                    <div class="section-title-one text-center mb-30">
                        <span>Our Team</span>
                        <h2>Physiotherapy Services From Professionals Therapists</h2>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-in" data-aos-duration="1000"
                    data-aos-delay="200">
                    <div class="team-card-one">
                        <div class="team-img">
                            <img src="frontend/simon/assets/img/team/team-1.webp" alt="Image">
                        </div>
                        <h3>Buford Fitzgerald</h3>
                        <span>Director</span>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-in" data-aos-duration="1000"
                    data-aos-delay="500">
                    <div class="team-card-one">
                        <div class="team-img">
                            <img src="frontend/simon/assets/img/team/team-2.webp" alt="Image">
                        </div>
                        <h3>Gregory Harrison</h3>
                        <span>Senior Therapist</span>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-in" data-aos-duration="1000"
                    data-aos-delay="800">
                    <div class="team-card-one">
                        <div class="team-img">
                            <img src="frontend/simon/assets/img/team/team-3.webp" alt="Image">
                        </div>
                        <h3>Linwood Crane</h3>
                        <span>Chief Physician</span>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-in" data-aos-duration="1000"
                    data-aos-delay="1100">
                    <div class="team-card-one">
                        <div class="team-img">
                            <img src="frontend/simon/assets/img/team/team-4.webp" alt="Image">
                        </div>
                        <h3>Keven Freeman</h3>
                        <span>Manager</span>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}


    @include('frontend.partials.team')
    <!-- Team Section End -->

    <!-- blog section start new position  -->
    {{-- <div class="container ptb-100">
        <div class="row align-items-end mb-30">
            <div class="col-xxl-5 col-xl-6 col-lg-7 col-md-8">
                <div class="section-title-one ">
                    <span>Our Blog</span>
                    <h2>Upgrade Your Knowledge With Our Blog Post & Content</h2>
                </div>
            </div>
            <div class="col-xxl-7 col-xl-6 col-lg-5 col-md-4 text-md-end sm-none">
                <a href="#" class="btn-one">View All Blog Post</a>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-xl-4 col-lg-6 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                <div class="blog-card-one">
                    <div class="blog-card-img">
                        <img src="frontend/simon/assets/img/blog/blog-1.webp" alt="Image">
                    </div>
                    <div class="blog-card-info">
                        <ul class="blog-metainfo list-style">
                            <li><i class="ri-user-3-line"></i><a href="posts-by-date.html">By Admin</a></li>
                            <li><i class="ri-chat-3-line"></i>No Comment</li>
                        </ul>
                        <div class="blog-title">
                            <a href="posts-by-date.html" class="blog-date"><span>25</span>Mar</a>
                            <h3><a href="blog-details-left-sidebar.html">Identifying And Treating Pain From Nerve
                                    Tension</a></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-lg-6 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">
                <div class="blog-card-one">
                    <div class="blog-card-img">
                        <img src="frontend/simon/assets/img/blog/blog-2.webp" alt="Image">
                    </div>
                    <div class="blog-card-info">
                        <ul class="blog-metainfo list-style">
                            <li><i class="ri-user-3-line"></i><a href="posts-by-date.html">By Admin</a></li>
                            <li><i class="ri-chat-3-line"></i>3 Comments</li>
                        </ul>
                        <div class="blog-title">
                            <a href="posts-by-date.html" class="blog-date"><span>22</span>Mar</a>
                            <h3><a href="blog-details-left-sidebar.html">Therapy Found Effective For Carpal Syndrome</a>
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-lg-6 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="400">
                <div class="blog-card-one">
                    <div class="blog-card-img">
                        <img src="frontend/simon/assets/img/blog/blog-3.webp" alt="Image">
                    </div>
                    <div class="blog-card-info">
                        <ul class="blog-metainfo list-style">
                            <li><i class="ri-user-3-line"></i><a href="posts-by-date.html">By Admin</a></li>
                            <li><i class="ri-chat-3-line"></i>1 Comment</li>
                        </ul>
                        <div class="blog-title">
                            <a href="posts-by-date.html" class="blog-date"><span>10</span>Mar</a>
                            <h3><a href="blog-details-left-sidebar.html">How Physiotherapists Help Sports Energy
                                    Recovery</a></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center d-md-none">
            <a href="blog-left-sidebar.html" class="btn-one">View All Blog Post</a>
        </div>
    </div> --}}

    @include('frontend.partials.blog')

    <!-- Testimonial Section Start -->
    <div class="section-title-one testimonial-title">
        <span>Testimonial</span>
        <h2>
            What Our Patients Say
            About Us
        </h2>
    </div>
    <div class="testimonial-wrap ptb-100 bg_ash">

        <div class="testimonial-bg bg-f"></div>
        <div class="container">
            <div class="row">
                <div class="col-xl-6 offset-xl-6 col-lg-7 offset-lg-5">

                    <div class="swiper testimonial-slider-one">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide testimonial-card-one">
                                <div class="client-info-wrap">
                                    <div class="client-img">
                                        <img src="{{ asset('frontend/simon/assets/img/clients/client-1.webp') }}"
                                            alt="Image">
                                    </div>
                                    <div class="client-info">
                                        <h5>Sheldon Hinton</h5>
                                        <span>Developer</span>
                                    </div>
                                    <ul class="rating list-style">
                                        <li><i class="ri-star-fill"></i></li>
                                        <li><i class="ri-star-fill"></i></li>
                                        <li><i class="ri-star-fill"></i></li>
                                        <li><i class="ri-star-fill"></i></li>
                                        <li><i class="ri-star-fill"></i></li>
                                    </ul>
                                </div>
                                <p class="client-quote">“All the Lorem Ipsum generators on the Internet tend to
                                    repeat predefined chunks as necessary, making this the first true generator on the
                                    Internet. It uses a dictionary of over atin
                                    words, combined with a handful of model”</p>
                                <div class="quote-icon">
                                    <img src="{{ asset('frontend/simon/assets/img/icons/quote.svg') }}" alt="Image">
                                </div>
                            </div>
                            <div class="swiper-slide testimonial-card-one">
                                <div class="client-info-wrap">
                                    <div class="client-img">
                                        <img src="{{ asset('frontend/simon/assets/img/clients/client-2.webp') }}"
                                            alt="Image">
                                    </div>
                                    <div class="client-info">
                                        <h5>Mark Towen</h5>
                                        <span>Entrepreneur</span>
                                    </div>
                                    <ul class="rating list-style">
                                        <li><i class="ri-star-fill"></i></li>
                                        <li><i class="ri-star-fill"></i></li>
                                        <li><i class="ri-star-fill"></i></li>
                                        <li><i class="ri-star-fill"></i></li>
                                        <li><i class="ri-star-fill"></i></li>
                                    </ul>
                                </div>
                                <p class="client-quote">“All the Lorem Ipsum generators on the Internet tend to
                                    repeat predefined chunks as necessary, making this the first true generator on the
                                    Internet. It uses a dictionary of over atin
                                    words, combined with a handful of model”</p>
                                <div class="quote-icon">
                                    <img src="{{ asset('frontend/simon/assets/img/icons/quote.svg') }}" alt="Image">
                                </div>
                            </div>
                            <div class="swiper-slide testimonial-card-one">
                                <div class="client-info-wrap">
                                    <div class="client-img">
                                        <img src="{{ asset('frontend/simon/assets/img/clients/client-3.webp') }}"
                                            alt="Image">
                                    </div>
                                    <div class="client-info">
                                        <h5>Nicolas Cage</h5>
                                        <span>Physician</span>
                                    </div>
                                    <ul class="rating list-style">
                                        <li><i class="ri-star-fill"></i></li>
                                        <li><i class="ri-star-fill"></i></li>
                                        <li><i class="ri-star-fill"></i></li>
                                        <li><i class="ri-star-fill"></i></li>
                                        <li><i class="ri-star-fill"></i></li>
                                    </ul>
                                </div>
                                <p class="client-quote">“All the Lorem Ipsum generators on the Internet tend to
                                    repeat predefined chunks as necessary, making this the first true generator on the
                                    Internet. It uses a dictionary of over atin
                                    words, combined with a handful of model”</p>
                                <div class="quote-icon">
                                    <img src="{{ asset('frontend/simon/assets/img/icons/quote.svg') }}" alt="Image">
                                </div>
                            </div>
                        </div>
                        <div class="testimonial-one-pagination"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: "{{ session('success') }}"
    });
});
</script>
@endif
@endsection
