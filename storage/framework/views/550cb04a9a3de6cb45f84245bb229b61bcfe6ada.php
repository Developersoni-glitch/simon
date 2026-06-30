

<?php $__env->startSection('title', 'Contact Us'); ?>

<?php $__env->startSection('content'); ?>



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

                        <p>
                            <a href="tel:+16048543090">
                                +1 (604) 854-3090
                            </a>
                        </p>

                        <span>Call us for appointments & inquiries</span>

                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="contact-card">

                        <div class="icon-box">
                            <i class="ri-mail-fill"></i>
                        </div>

                        <h4>Email Address</h4>

                        <p>
                            <a href="mailto:info@simonphysio.ca">
                                info@simonphysio.ca
                            </a>
                        </p>

                        <span>We'll respond within 24 hours</span>

                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="contact-card">

                        <div class="icon-box">
                            <i class="ri-map-pin-fill"></i>
                        </div>

                        <h4>Clinic Address</h4>

                        <p>Abbotsford, BC</p>

                        <span>
                            302-2845 Cruickshank Street,<br>
                            Abbotsford BC V2T 6X1, Canada
                        </span>

                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="contact-card">

                        <div class="icon-box">
                            <i class="ri-time-fill"></i>
                        </div>

                        <h4>Working Hours</h4>

                        <p>Monday - Saturday</p>

                        <span>
                            09:00 AM - 07:00 PM
                        </span>

                    </div>
                </div>

            </div>

        </div>

    </section>


    

    <section class="contact-form-section" id="contact-form">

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

                       

                        <form action="<?php echo e(route('contact.store')); ?>" method="POST">
                            <?php echo csrf_field(); ?>

                            <div class="row">

                                <!-- Name -->
                                <div class="col-md-6 mb-4">
                                    <input type="text" name="name" class="form-control"
                                        placeholder="Enter your full name" value="<?php echo e(old('name')); ?>" pattern="[A-Za-z\s]+"
                                        title="Only letters allowed" required>
                                </div>

                                <!-- Canada Phone -->
                                <div class="col-md-6 mb-4">
                                    <div class="input-group">
                                        <span class="input-group-text">CA +1</span>

                                        <input type="text" name="mobile" class="form-control" maxlength="10"
                                            pattern="[0-9]{10}" placeholder="e.g. 4165551234" value="<?php echo e(old('mobile')); ?>"
                                            oninput="this.value=this.value.replace(/[^0-9]/g,'')" required>
                                    </div>
                                </div>

                                <!-- Email -->
                                <div class="col-12 mb-4">
                                    <input type="email" name="email" class="form-control"
                                        placeholder="Enter your email address" value="<?php echo e(old('email')); ?>" required>
                                </div>

                                <!-- Message -->
                                <div class="col-12 mb-4">
                                    <textarea name="message" rows="6" class="form-control"
                                        placeholder="Tell us how we can help you or describe your requirements..." required><?php echo e(old('message')); ?></textarea>
                                </div>

                                <!-- Submit -->
                                <div class="col-12">
                                    <button type="submit" class="btn-two">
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
                    width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy">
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

                <a href="<?php echo e(url('/book-appointment')); ?>" class="btn-two">
                    Book Appointment
                </a>

            </div>

        </div>

    </section>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php if(session('success')): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: "<?php echo e(session('success')); ?>"
                });
            });
        </script>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\simon\resources\views/frontend/contact-us.blade.php ENDPATH**/ ?>