@extends('frontend.layouts.app')

@section('title', 'About Us - Warnmat')

@section('content')
  <!--Page Title-->
       <section class="page-title" style="background-image: url('{{ asset('frontend/warnmat/sub_banner.jpg') }}');">
            <div class="auto-container">
                <h1>About Us</h1>
                <ul class="page-breadcrumb">
                    <!-- <li><a href="index.html">Home</a></li> -->
                    <li>We Are The Leading Company In The Country, With Quality Products.</li>
                </ul>
            </div>
        </section>
        <!--End Page Title-->

        <!--Welcome Section-->
        <section class="welcome-section alternate">
            <div class="auto-container">
                <div class="row clearfix">

                    <!--Content Column-->
                    <div class="content-column col-lg-7 col-md-12 col-sm-12">
                        <div class="inner-column">
                            <h2>Who <span>We Are?</span></h2>
                            <div class="text">
                                <p>V4You, Owned by Mr. Kedar Nath and Mrs. Mohini Singh is a principal provider of plastic films, sheets and bond assurance cover under the brand name WarnMat worldwide. Our clients include major players in the development, media transmission, electrical, and gas pipeline sectors.</p>
                                <p>The V4You Group is an ISO-9001:2008 certified company, founded in 2003 with the aim to create premier models at minimum cost.</p>
                                <p>Additionally, the company aims to provide customized solutions as per the client’s requirements, all the while keeping pace with the latest developments in technology, and adhering to the strictest quality standards.</p>
                                <p>For more details, <a href="{{ url('/contact-us') }}">Contact Us</a></p>
                            </div>
                        </div>
                    </div>

                    <!--image Column-->
                    <div class="image-column col-lg-5 col-md-12 col-sm-12">
                        <video width="100%" controls>
                            <source src="{{ asset('frontend/warnmat/about-us.mp4') }}" type="video/mp4">
                          </video>
                    </div>

                    <!--Content Column-->
                    <div class="content-column col-lg-12 col-md-12 col-sm-12">
                        <div class="text">
                            <h3 class="sub_heading">A Leading Manufacturers of Warning Tapes and Caution Tapes</h3>
                            <p>Established in the year 1990 in Delhi, V4You Group is one of the leading manufacturers and suppliers of premium-quality warning and caution tapes. The tapes are manufactured in complete compliance with industrial norms at our ultra-modern facility using the highest quality raw materials. Available to clients in bright colors, and multiple thickness specifications, they can be installed for various purposes; from cautioning people from entering a particular area, as well as to prevent entry altogether. We also provide premium quality tapes for packaging purposes. Priced economically to suit varied budgets, they are made available to clients within a short and stipulated period.</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!--End Welcome Section-->

        <!--Services Section Three-->
        <section class="services-section-three">
            <div class="auto-container">
                <!--Sec Title-->
                <div class="sec-title centered">
                    <h2>Core Values</h2>
                    <div class="separater"></div>
                    <div class="text corePara"><strong>Conduct our work with a sense of equanimity, transparency, and sincerity to fulfill the legacy of trust signified by the WARNMAT mark.</strong></div>
                </div>
                <div class="row clearfix">

                    <!--Services Block Three-->
                    <div class="services-block-three col-lg-4 col-md-6 col-sm-12">
                        <div class="inner-box">
                            <div class="icon-box">
                                <img src="{{ asset('frontend/warnmat/icons/vision.png') }}" alt="">
                            </div>
                            <h3><a href="javascript:void(0);">Vision</a></h3>
                            <div class="text">Our vision is to grow in all possible ways. We want to grow vertically as well as horizontally. We aspire to become the most preferred supplier of warning tapes. Since our inspection we have worked with a lot of agencies and we always got the best feedback on our products.</div>
                        </div>
                    </div>

                    <!--Services Block Three-->
                    <div class="services-block-three col-lg-4 col-md-6 col-sm-12">
                        <div class="inner-box">
                            <div class="icon-box">
                                <img src="{{ asset('frontend/warnmat/icons/mission.png') }}" alt="">
                            </div>
                            <h3><a href="javascript:void(0);">Mission</a></h3>
                            <div class="text">To capture the market as well as the mind space of the consumer by providing the highest quality at the most economical price > To be perceived as the pioneer in the industry > To promote continuous and long-term growth > To create a conducive work environment at SMPL.</div>
                        </div>
                    </div>

                    <!--Services Block Four-->
                    <div class="services-block-three col-lg-4 col-md-6 col-sm-12">
                        <div class="inner-box">
                            <div class="icon-box">
                                <img src="{{ asset('frontend/warnmat/icons/spirit-of-entrepreneurship.png') }}" alt="">
                            </div>
                            <h3><a href="javascript:void(0);">Spirit of Entrepreneurship</a></h3>
                            <div class="text">Cultivate the creative spirit of both individual and collective growth that would, in turn, foster company growth. We also aim to create a sense of ownership and responsibility among employees about the company and its dealings.</div>
                        </div>
                    </div>

                    <!--Services Block Four-->
                    <div class="services-block-three col-lg-4 col-md-6 col-sm-12">
                        <div class="inner-box">
                            <div class="icon-box">
                                <img src="{{ asset('frontend/warnmat/icons/passion-for-excellence.png') }}" alt="">
                            </div>
                            <h3><a href="javascript:void(0);">Passion for Excellence</a></h3>
                            <div class="text">A zeal for brilliance must drive each of our endeavors, and deliver, without compromise, the highest standards in our day-to-day work, and the products and services we offer. We must attempt to achieve the ‘best in class status in each of our procedures and final products.</div>
                        </div>
                    </div>

                    <!--Services Block Three-->
                    <div class="services-block-three col-lg-4 col-md-6 col-sm-12">
                        <div class="inner-box">
                            <div class="icon-box">
                                <img src="{{ asset('frontend/warnmat/icons/agility.png') }}" alt="">
                            </div>
                            <h3><a href="javascript:void(0);">Agility</a></h3>
                            <div class="text">Do away with a hierarchical culture that curtails the potential for growth and making adaptability and flexibility the mainstays of our work culture to preserve a space for swift and adaptable solutions for all our clients’ needs. Contact us for more details to know our process.</div>
                        </div>
                    </div>

                    <!--Services Block Four-->
                    <div class="services-block-three col-lg-4 col-md-6 col-sm-12">
                        <div class="inner-box">
                            <div class="icon-box">
                                <img src="{{ asset('frontend/warnmat/icons/unity.png') }}" alt="">
                            </div>
                            <h3><a href="javascript:void(0);">Unity</a></h3>
                            <div class="text">Aim to work closely with our associates, clients, and accomplices from around the globe, to utilize collaborations and build reliable communication channels to achieve coordinated effort and shared participation. Contact us to understand how we can be your best partner for Caution and Warning tapes.</div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!--End Services Section Three-->
    
<!-- =========================
     TEAM SECTION START
========================= -->


<section class="team-sec py-5 bg-white">
    <div class="container">

        <!-- Section Title -->
        <div class="sec-title centered">
            <h2 class="fw-bold">Our Team</h2>
            <div class="separater mb-2"></div>
            <p class="text-muted">
                Meet our experienced and dedicated team members.
            </p>
        </div>

        <div class="row g-4">

            <!-- Team Member -->
            <!--<div class="col-lg-4 col-md-6 col-sm-12">-->
            <!--    <div class="card border-0 shadow-sm h-100 text-center overflow-hidden">-->

            <!--        <div class="position-relative">-->
            <!--            <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=800&auto=format&fit=crop"-->
            <!--                class="card-img-top"-->
            <!--                style="height:320px; object-fit:cover;"-->
            <!--                alt="Team Member">-->

                        <!-- Social Icons -->
                        
            <!--        </div>-->

            <!--        <div class="card-body">-->
            <!--            <h5 class="fw-bold mb-1">Rahul Sharma</h5>-->
            <!--            <p class="text-muted mb-0">Managing Director</p>-->
            <!--        </div>-->

            <!--    </div>-->
            <!--</div>-->

            <!-- Team Member -->
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card border-0 shadow-sm h-100 text-center overflow-hidden">

                    <div class="position-relative">
                        <img src="{{ asset('frontend/warnmat/ceo1.jpeg') }}"
                            class="card-img-top"
                            style="height:350px; object-fit:cover;"
                            alt="Team Member">

                        
                    </div>

                    <div class="card-body">
                        <h5 class="fw-bold mb-1">Kedar Nath Yadav</h5>
                        <p class="text-muted mb-0">CEO / Founder</p>
                    </div>

                </div>
            </div>

            <!-- Team Member -->
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card border-0 shadow-sm h-100 text-center overflow-hidden">

                    <div class="position-relative">
                        <img src="{{ asset('frontend/warnmat/ceo.jpeg') }}"
                            class="card-img-top"
                            style="height:350px; object-fit:cover;"
                            alt="Team Member">

                       
                    </div>

                    <div class="card-body">
                        <h5 class="fw-bold mb-1">Amit Kumar</h5>
                        <p class="text-muted mb-0">Technical Head</p>
                    </div>

                </div>
            </div>

           

        </div>
    </div>
</section>



<!-- =========================
     TEAM SECTION END
========================= -->




        

     

@endsection
