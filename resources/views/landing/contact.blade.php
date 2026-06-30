@extends('frontend.layouts.app')

@section('title', 'Contact Us - Warnmat')

@section('content')

<!-- Page Title -->
<section class="page-title"
    style="background-image:url('{{ asset('frontend/warnmat/sub_banner.jpg') }}')">

    <div class="auto-container">

        <h1>Contact Us</h1>

        <ul class="page-breadcrumb">
            <li>
                <a href="{{ url('/') }}">Home</a>
            </li>

            <li>Contact Us</li>
        </ul>

    </div>

</section>
<!-- End Page Title -->


<!-- Contact Section -->
<section class="contact-section py-5">

    <div class="auto-container">

        <!-- Heading -->
        <div class="sec-title centered mb-5">

            <h2>Get In Touch</h2>

            <div class="separater"></div>

            <div class="text mt-3">
                Feel free to contact us for any inquiry related to warning tapes,
                barricade tapes, cable protection covers and safety products.
            </div>

        </div>


        <!-- Success Message -->
        @if(session('success'))

            <div class="alert alert-success alert-dismissible fade show">

                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"></button>

            </div>

        @endif


        <!-- Error Message -->
        @if($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif


        <div class="row clearfix">

            <!-- FORM COLUMN -->
            <div class="form-column col-lg-7 col-md-12 col-sm-12 mb-4">

                <div class="inner-column">

                    <div class="contact-form-box">

                        <div class="default-form contact-form">

                            <form method="POST"
                                  action="{{ url('/contact-save') }}"
                                  id="contact-form">

                                @csrf

                                <div class="row clearfix">

                                    <!-- NAME -->
                                    <div class="col-lg-6 col-md-6 col-sm-12 form-group">

                                        <input type="text"
                                               name="name"
                                               value="{{ old('name') }}"
                                               placeholder="Enter Your Name"
                                               required>

                                    </div>

                                    <!-- EMAIL -->
                                    <div class="col-lg-6 col-md-6 col-sm-12 form-group">

                                        <input type="email"
                                               name="email"
                                               value="{{ old('email') }}"
                                               placeholder="Enter Your Email"
                                               required>

                                    </div>

                                    <!-- PHONE -->
                                    <div class="col-lg-6 col-md-6 col-sm-12 form-group">

                                        <input type="text"
                                               name="phone"
                                               value="{{ old('phone') }}"
                                               placeholder="Enter Phone Number"
                                               required>

                                    </div>

                                    <!-- REQUIREMENT -->
                                    <div class="col-lg-6 col-md-6 col-sm-12 form-group">

                                        <input type="text"
                                               name="requirement"
                                               value="{{ old('requirement') }}"
                                               placeholder="Your Requirement"
                                               required>

                                    </div>

                                    <!-- MESSAGE -->
                                    <div class="col-lg-12 col-md-12 col-sm-12 form-group">

                                        <textarea name="message"
                                                  placeholder="Write Your Message..."
                                                  required>{{ old('message') }}</textarea>

                                    </div>

                                    <!-- BUTTON -->
                                    <div class="col-lg-12 col-md-12 col-sm-12 form-group mb-0">

                                        <button class="theme-btn btn-style-one"
                                                type="submit">

                                            <span class="txt">
                                                Send Message
                                            </span>

                                        </button>

                                    </div>

                                </div>

                            </form>

                        </div>

                    </div>

                </div>

            </div>


            <!-- INFO COLUMN -->
            <div class="info-column col-lg-5 col-md-12 col-sm-12">

                <div class="contact-info-box">

                    <h3 class="mb-4">
                        Contact Information
                    </h3>

                    <ul class="list-style-three">

                        <li>
                            <span class="icon flaticon-note"></span>

                            <strong>Email Address</strong>

                            info@v4yougroup.com <br>
                            v4yougroup@gmail.com
                        </li>

                        <li>
                            <span class="icon flaticon-telephone"></span>

                            <strong>Mobile Number</strong>

                            +91-9555764646 <br>
                            +91-9999669334
                        </li>

                        <li>
                            <span class="icon flaticon-telephone"></span>

                            <strong>Telephone</strong>

                            01128125501
                        </li>

                        <li>
                            <span class="icon fa fa-map-marker"></span>

                            <strong>Office Address</strong>

                            B-72, First Floor, Mayapuri Industrial Area Phase-1,
                            Ram Mandir, New Delhi - 110064
                        </li>

                    </ul>


                    <!-- SOCIAL -->
                    <ul class="social-icon-two">

                        <li class="follow">
                            Follow us :
                        </li>

                        <li>
                            <a href="#">
                                <span class="fa fa-facebook"></span>
                            </a>
                        </li>

                        <li>
                            <a href="#">
                                <span class="fa fa-twitter"></span>
                            </a>
                        </li>

                        <li>
                            <a href="#">
                                <span class="fa fa-instagram"></span>
                            </a>
                        </li>

                        <li>
                            <a href="#">
                                <span class="fa fa-linkedin"></span>
                            </a>
                        </li>

                    </ul>

                </div>

            </div>

        </div>

    </div>

</section>
<!-- End Contact Section -->


<style>

/* PAGE TITLE */
.page-title{
    position:relative;
    padding:120px 0;
    background-size:cover;
    background-position:center;
}

.page-title::before{
    content:"";
    position:absolute;
    left:0;
    top:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.60);
}

.page-title .auto-container{
    position:relative;
    z-index:2;
}

.page-title h1{
    color:#fff;
    font-size:52px;
    font-weight:700;
    margin-bottom:15px;
}

.page-breadcrumb{
    padding:0;
    margin:0;
}

.page-breadcrumb li{
    display:inline-block;
    color:#fff;
    margin-right:10px;
    font-size:16px;
}

.page-breadcrumb li a{
    color:#fff;
    text-decoration:none;
}

/* CONTACT SECTION */
.contact-section{
    background:#f8f9fa;
}

/* CONTACT FORM */
.contact-form-box{
    background:#fff;
    padding:45px;
    border-radius:15px;
    box-shadow:0 10px 40px rgba(0,0,0,0.08);
}

.contact-form .form-group{
    margin-bottom:25px;
}

.contact-form input,
.contact-form textarea{
    width:100%;
    height:58px;
    border:1px solid #e5e5e5;
    border-radius:8px;
    padding:10px 20px;
    transition:all 0.3s ease;
    font-size:15px;
    background:#fafafa;
}

.contact-form textarea{
    height:180px;
    resize:none;
    padding-top:15px;
}

.contact-form input:focus,
.contact-form textarea:focus{
    border-color:#ff6600;
    background:#fff;
    outline:none;
    box-shadow:0 0 0 3px rgba(255,102,0,0.1);
}



.theme-btn:hover{
    background:#111;
    color:#fff;
}

/* CONTACT INFO */
.contact-info-box{
    background:#fff;
    padding:45px 35px;
    border-radius:15px;
    box-shadow:0 10px 40px rgba(0,0,0,0.08);
    height:100%;
}

.list-style-three{
    padding:0;
    margin:0;
    list-style:none;
}

.list-style-three li{
    position:relative;
    padding-left:60px;
    margin-bottom:35px;
    line-height:28px;
    color:#555;
}

.list-style-three li .icon{
    position:absolute;
    left:0;
    top:5px;
    color:#ff6600;
    font-size:30px;
}

.list-style-three li strong{
    display:block;
    color:#111;
    margin-bottom:5px;
    font-size:18px;
}



.follow{
    font-weight:600;
    color:#111;
}

/* MOBILE */
@media(max-width:767px){

    .page-title{
        padding:90px 0;
    }

    .page-title h1{
        font-size:36px;
    }

    .contact-form-box,
    .contact-info-box{
        padding:25px;
    }

}

</style>

@endsection