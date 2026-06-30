@extends('frontend.layouts.app')

@section('title', 'Get a Quote - Warnmat')

@section('content')
<main>
    <section class="page-title"
    style="background-image:url('{{ asset('/frontend/warnmat/sub_banner.jpg') }}')">

    <div class="auto-container">

        <h1>Get a Quote</h1>

        <ul class="page-breadcrumb">
            <li>
                <a href="{{ url('/') }}">Home</a>
            </li>

            <li>Get a quote</li>
        </ul>

    </div>
</section>

     <section class="contact-section">
            <div class="auto-container">
                <div class="sec-title">
                    <h2>Get A Quote</h2>
                    <div class="separater"></div>
                </div>
                <div class="row clearfix">
                    <div class="form-column col-lg-7 col-md-7 col-sm-12">
                        <div class="inner-column">
                            
                            <!-- Default Form -->
                            <div class="default-form contact-form">
                                <!--Default Form-->
                                <form method="post" action="#" id="contact-form">
                                    <div class="row clearfix">
                                        <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                            <input type="text" name="username" placeholder="Enter Name" required>
                                        </div>
                                        
                                        <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                            <input type="email" name="email" placeholder="Enter Email" required>
                                        </div>
                                        
                                        <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                            <input type="text" name="requirement" placeholder="Requirement" required>
                                        </div>
                                        
                                        <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                            <input type="text" name="phone" placeholder="Enter Phone" required>
                                        </div>
                                        
                                        <div class="col-lg-12 col-md-12 col-sm-12 form-group">
                                            <textarea name="message" placeholder="Massage"></textarea>
                                        </div>
                                        
                                        <div class="col-lg-12 col-md-12 col-sm-12 form-group">
                                            <button class="theme-btn btn-style-one" type="submit" name="submit-form">Sand Now</button>
                                        </div>
                                        
                                    </div>
                                </form>
                                    
                            </div>
                            <!--End Default Form -->
                            
                        </div>
                    </div>
                    <div class="info-column col-lg-5 col-md-5 col-sm-12">
                        <!--List Style Three-->
                        <ul class="list-style-three">
                            <li><span class="icon flaticon-note"></span><strong>Our Email</strong>info@v4yougroup.com, v4yougroup@gmail.com</li>
                            <li><span class="icon flaticon-telephone"></span><strong>Mobile no.</strong>+91-9555764646, +91-9999669334</li>
                            <li><span class="icon flaticon-telephone"></span><strong>Telephone</strong>01128125501</li>
                            <li><span class="icon fa fa-fax"></span><strong>Fax</strong>+844 – 123 456 78</li>
                            <li><span class="icon fa fa-map-marker"></span>B-72 ,First floor, Mayapuri Industrial area phase -1, Ram Mandir, New Delhi -110064</li>
                        </ul>
                        <ul class="social-icon-two">
                            <li class="follow">Follow us :</li>
                            <li><a href="#"><span class="fa fa-facebook"></span></a></li>
                            <li><a href="#"><span class="fa fa-twitter"></span></a></li>
                            <li><a href="#"><span class="fa fa-google-plus"></span></a></li>
                            <li><a href="#"><span class="fa fa-pinterest-p"></span></a></li>
                            <li><a href="#"><span class="fa fa-dribbble"></span></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
</main>
@endsection

