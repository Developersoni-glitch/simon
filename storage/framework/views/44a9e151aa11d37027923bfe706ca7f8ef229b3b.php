

<?php $__env->startSection('title', 'Contact Us'); ?>

<?php $__env->startSection('content'); ?>

<style>

.contact-hero{
    position: relative;
    margin-top: 90px;
    min-height: 500px;
    display: flex;
    align-items: center;
    background-image: url('<?php echo e(asset("frontend/simon/assets/img/hero/hero-slide-2.webp")); ?>');
     
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

.contact-hero::before{
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(5, 28, 82, 0.75);
}

.contact-hero .container{
    position: relative;
    z-index: 2;
}

.hero-content{
    max-width: 650px;
}

.hero-content .sub-title{
    display: inline-block;
    color: #ff8a00;
    font-size: 14px;
    font-weight: 600;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 15px;
}

.hero-content h1{
    color: #fff;
    font-size: 60px;
    font-weight: 700;
    line-height: 1.1;
    margin-bottom: 20px;
}

.hero-content p{
    color: #fff;
    font-size: 18px;
    line-height: 30px;
    margin-bottom: 30px;
}

.breadcrumb-list{
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 0;
    margin: 0;
    list-style: none;
}

.breadcrumb-list li{
    color: #fff;
}

.breadcrumb-list li a{
    color: #fff;
    text-decoration: none;
}

.breadcrumb-list li:last-child{
    color: #ff8a00;
}

@media(max-width:991px){

    .contact-hero{
        min-height: 420px;
    }

    .hero-content h1{
        font-size: 42px;
    }
}

@media(max-width:576px){

    .contact-hero{
        min-height: 350px;
    }

    .hero-content h1{
        font-size: 32px;
    }

    .hero-content p{
        font-size: 16px;
        line-height: 26px;
    }
}


/* contact info card */

.contact-info-section{
    margin-top:-60px;
    position:relative;
    z-index:10;
    padding-bottom:80px;
}

.contact-card{
    background:#fff;
    border-radius:20px;
    padding:30px 25px;
    text-align:center;
    height:100%;
    box-shadow:0 10px 35px rgba(0,0,0,.08);
    transition:.3s;
}

.contact-card:hover{
    transform:translateY(-8px);
}

.icon-box{
    width:70px;
    height:70px;
    border-radius:50%;
    background:#eef4ff;
    margin:0 auto 20px;
    display:flex;
    align-items:center;
    justify-content:center;
}

.icon-box i{
    color:#0b2d78;
    font-size:26px;
}

.contact-card h4{
    font-size:22px;
    margin-bottom:12px;
    color:#0b2d78;
}

.contact-card p{
    font-weight:600;
    margin-bottom:8px;
}

.contact-card span{
    color:#666;
    font-size:14px;
}


/* table part */

.contact-form-section{
    padding:100px 0;
}

.contact-form-box,
.contact-info-box{
    background:#fff;
    border-radius:20px;
    padding:40px;
    box-shadow:0 10px 35px rgba(0,0,0,.08);
    height:100%;
}

.section-tag{
    display:inline-block;
    color:#ff8a00;
    font-weight:600;
    margin-bottom:12px;
    text-transform:uppercase;
}

.contact-form-box h2,
.contact-info-box h2{
    color:#0b2d78;
    margin-bottom:20px;
}

.contact-form-box .form-control{
    height:55px;
    border-radius:12px;
    border:1px solid #ddd;
}

.contact-form-box textarea.form-control{
    height:auto;
}

.contact-info-box p{
    color:#666;
    line-height:30px;
}

.contact-features{
    padding:0;
    margin:25px 0 0;
    list-style:none;
}

.contact-features li{
    margin-bottom:15px;
    font-size:16px;
    color:#222;
}

@media(max-width:991px){

    .contact-form-box,
    .contact-info-box{
        padding:30px;
    }
}


/* google map */

.map-section{
    padding:100px 0;
    background:#f8f9fa;
}

.map-wrapper{
    overflow:hidden;
    border-radius:25px;
    box-shadow:0 10px 35px rgba(0,0,0,.08);
}

.map-wrapper iframe{
    display:block;
}


/* cta section */

.contact-cta{
    padding:100px 0;
}

.cta-box{
    background:#0b2d78;
    padding:80px 50px;
    border-radius:25px;
    text-align:center;
}

.cta-box h2{
    color:#fff;
    font-size:42px;
    margin:20px 0;
}

.cta-box p{
    color:#fff;
    max-width:700px;
    margin:0 auto 30px;
    line-height:30px;
}

@media(max-width:768px){

    .cta-box{
        padding:50px 25px;
    }

    .cta-box h2{
        font-size:30px;
    }
}
</style>

<section class="contact-hero">

    <div class="container">

        <div class="hero-content">

            <span class="sub-title">
                GET IN TOUCH
            </span>

            <h1>
                Contact Us
            </h1>

            <p>
                Have questions about our services?
                Our team is here to help you book appointments
                and begin your recovery journey.
            </p>

            <ul class="breadcrumb-list">

                <li>
                    <a href="<?php echo e(url('/')); ?>">Home</a>
                </li>

                <li>/</li>

                <li>
                    Contact
                </li>

            </ul>

        </div>

    </div>

</section>



<section class="contact-info-section">

    <div class="container">

        <div class="row g-4">

            <div class="col-lg-3 col-md-6">
                <div class="contact-card">
                    <div class="icon-box">
                      <i class="ri-phone-fill"></i>
                    </div>

                    <h4>Phone Number</h4>

                    <p>+1(604)854-3090</p>

                    <span>Call us for quick assistance</span>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="contact-card">
                    <div class="icon-box">
                      <i class="ri-mail-fill"></i>
                    </div>

                    <h4>Email Address</h4>

                    <p>info@simonphysio.ca</p>

                    <span>We'll respond within 24 hours</span>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="contact-card">
                    <div class="icon-box">
                       <i class="ri-map-pin-fill"></i>
                    </div>

                    <h4>Clinic Address</h4>

                    <p>123 Main Street</p>

                    <span>302-2845 Cruickshank Street, Abbotsford BC V2T 6X1, Canada</span>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="contact-card">
                    <div class="icon-box">
                     <i class="ri-time-fill"></i>
                    </div>

                    <h4>Working Hours</h4>

                    <p>Mon - Fri: 9AM - 6PM</p>

                    <span>Saturday by Appointment</span>
                </div>
            </div>

        </div>

    </div>

</section>




<section class="contact-form-section">

    <div class="container">

        <div class="row g-5">

            <!-- Contact Form -->
            <div class="col-lg-7">

                <div class="contact-form-box">

                    <span class="section-tag">
                        Send Message
                    </span>

                    <h2>
                        Get In Touch With Us
                    </h2>

                    <form>

                        <div class="row">

                            <div class="col-md-6 mb-4">
                                <input type="text" class="form-control"
                                    placeholder="Full Name">
                            </div>

                            <div class="col-md-6 mb-4">
                                <input type="text" class="form-control"
                                    placeholder="Phone Number">
                            </div>

                            <div class="col-md-6 mb-4">
                                <input type="email" class="form-control"
                                    placeholder="Email Address">
                            </div>

                            <div class="col-md-6 mb-4">
                                <select class="form-control">

                                    <option>
                                        Select Service
                                    </option>

                                    <option>
                                        Physiotherapy
                                    </option>

                                    <option>
                                        Massage Therapy
                                    </option>

                                    <option>
                                        Chiropractic Care
                                    </option>

                                </select>
                            </div>

                            <div class="col-12 mb-4">
                                <textarea rows="6"
                                    class="form-control"
                                    placeholder="Write Your Message"></textarea>
                            </div>

                            <div class="col-12">
                                <button type="submit"
                                    class="btn-two">

                                    Send Message

                                </button>
                            </div>

                        </div>

                    </form>

                </div>

            </div>

            <!-- Right Side -->
            <div class="col-lg-5">

                <div class="contact-info-box">

                    <span class="section-tag">
                        Why Choose Us
                    </span>

                    <h2>
                        Why Patients Trust Simon Physiotherapy
                    </h2>

                    <p>
                        Our experienced healthcare professionals provide
                        personalized treatment plans designed to help patients
                        recover faster and improve their quality of life.
                    </p>

                    <ul class="contact-features">

                        <li>
                            ✔ Personalized Treatment Plans
                        </li>

                        <li>
                            ✔ Experienced Physiotherapists
                        </li>

                        <li>
                            ✔ Evidence-Based Care
                        </li>

                        <li>
                            ✔ Modern Rehabilitation Techniques
                        </li>

                        <li>
                            ✔ Friendly & Supportive Environment
                        </li>

                    </ul>

                </div>

            </div>

        </div>

    </div>

</section>



<section class="map-section">

    <div class="container">

        <div class="section-title text-center mb-5">

            <span class="section-tag">
                Our Location
            </span>

            <h2>
                Visit Our Clinic
            </h2>

        </div>

        <div class="map-wrapper">

            <iframe
                src="https://www.google.com/maps?q=302-2845+Cruickshank+Street+Abbotsford+BC+V2T+6X1+Canada&output=embed"
                width="100%"
                height="500"
                style="border:0;"
                allowfullscreen=""
                loading="lazy">
            </iframe>

        </div>

    </div>

</section>



<section class="contact-cta">

    <div class="container">

        <div class="cta-box">

            <span class="section-tag">
                Book Appointment
            </span>

            <h2>
                Ready To Start Your Recovery Journey?
            </h2>

            <p>
                Contact our team today and take the first step toward
                better mobility, pain relief, and overall wellness.
            </p>

            <a href="#" class="btn-two">
                Book Appointment
            </a>

        </div>

    </div>

</section>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\addons\resources\views/frontend/contact-us.blade.php ENDPATH**/ ?>