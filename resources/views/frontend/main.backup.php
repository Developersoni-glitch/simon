@extends('frontend.layouts.app')

@section('title', 'Warnmat - Premium Warning Tapes & Safety Solutions')

<!-- OWL CAROUSEL CSS -->
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css"/>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css"/>

<style>
/* =====================
   CINEMATIC FADE SLIDER
===================== */
.main-slider { width:100%; position:relative; overflow:hidden; }

.custom-slider { width:100%; height:100vh; position:relative; overflow:hidden; }

.slide {
    position:absolute; width:100%; height:100%;
    top:0; left:0;
    opacity:0; visibility:hidden;
    z-index:1;
}

/* Active slide — fade in + subtle zoom OUT */
.slide.active {
    opacity:1; visibility:visible; z-index:2;
    animation: slideIn .2s ease forwards;
}

/* Exiting slide — fade out + zoom in slightly */
.slide.exiting {
    opacity:0; z-index:3;
    animation: slideOut .2s ease forwards;
}

@keyframes slideIn {
    from { opacity:0; transform:scale(1.08); }
    to   { opacity:1; transform:scale(1); }
}

@keyframes slideOut {
    from { opacity:1; transform:scale(1); }
    to   { opacity:0; transform:scale(0.97); }
}

.slide img { width:100%; height:100%; object-fit:cover; }

.slider-overlay {
    position:absolute; top:0; left:0;
    width:100%; height:100%;
    background:linear-gradient(to bottom, rgba(0,0,0,0.1), rgba(0,0,0,0.55));
    z-index:1;
}

/* Progress bar */
.slider-progress {
    position:absolute; bottom:0; left:0;
    height:3px; width:0%;
    background:#ff3c00; z-index:5;
    transition:width 7s linear;
}

/* Arrows */
.slider-btn {
    position:absolute; top:50%; transform:translateY(-50%);
    width:50px; height:50px;
    border:1.5px solid rgba(255,255,255,0.5);
    border-radius:50%;
    background:rgba(0,0,0,0.3);
    color:#fff; font-size:22px;
    cursor:pointer; z-index:5;
    transition:.25s;
    backdrop-filter:blur(4px);
}
.slider-btn:hover {
    background:#ff3c00; border-color:#ff3c00;
    transform:translateY(-50%) scale(1.08);
}
.prev-btn { left:20px; }
.next-btn { right:20px; }

/* Dots — pill style */
.slider-dots { position:absolute; bottom:20px; right:24px; display:flex; gap:8px; z-index:5; }

.dot {
    width:8px; height:8px; border-radius:50%;
    background:rgba(255,255,255,0.4);
    border:1.5px solid rgba(255,255,255,0.6);
    cursor:pointer; transition:.35s;
}
.dot.active {
    background:#ff3c00; border-color:#ff3c00;
    width:22px; border-radius:4px;
}

@media(max-width:768px){
    .custom-slider { height:40vh; }
    .slider-btn { width:38px; height:38px; font-size:17px; }
    .prev-btn { left:10px; }
    .next-btn { right:10px; }
}



</style>


@section('content')

<!-- =========================
        SIMPLE SLIDER
========================= -->

<section class="main-slider">

    <div class="custom-slider">

        @foreach ($banners as $key => $banner)

            <div class="slide {{ $key == 0 ? 'active' : '' }}">

                <div class="slider-overlay"></div>

                <img src="{{ asset('uploads/banners/' . $banner->banner_image) }}" alt="Banner">

            </div>

        @endforeach

        <!-- Buttons -->
        <button class="slider-btn prev-btn">&#10094;</button>
        <button class="slider-btn next-btn">&#10095;</button>
        
        <!-- Dots ke upar yeh add karo -->
<div class="slider-progress" id="sliderProgress"></div>

        <!-- Dots -->
        <div class="slider-dots">

            @foreach ($banners as $key => $banner)

                <span class="dot {{ $key == 0 ? 'active' : '' }}"></span>

            @endforeach

        </div>

    </div>

</section>





    <!--End Main Slider-->

    <!--Welcome Section-->
    <section class="welcome-section">
        <div class="auto-container">
            <div class="row clearfix">

                <!--Content Column-->
                <div class="content-column col-lg-7 col-md-12 col-sm-12">
                    <div class="inner-column">
                        <h2>Welcome to <span>Warnmat</span></h2>
                        <div class="text">
                            <p class="tex">V4You is a principal provider of plastic films, sheets and bond assurance
                                cover under the brand name Warnmat worldwide. Our clients include major players in the
                                development, media transmission, electrical and gas pipeline sectors. The <strong>V4You
                                    Group is an ISO-9001:2008 certified company</strong>, founded in 2003 with the aim to
                                create premier models at minimum cost. Additionally, the company aims to provide customized
                                solutions as per the client’s requirements, all the while keeping pace with the latest
                                developments in technology, and adhering to the strictest quality standards.</p>
                        </div>
                        <a href="{{ url('/about-us') }}" class="theme-btn btn-style-three">Read More</a>
                    </div>
                </div>

                <div class="image-column col-lg-5 col-md-12 col-sm-12">
                        <video width="100%" controls>
                            <source src="{{ asset('frontend/warnmat/about-us.mp4') }}" type="video/mp4">
                          </video>
                    </div>

            </div>
        </div>
    </section>
    <!--End Welcome Section-->

    <!--Services Section-->
     @php
        use Illuminate\Support\Str;
    @endphp

   <section class="services-section">

    <div class="auto-container">

        <!-- TITLE -->
        <div class="sec-title centered">

            <h2>Our Products</h2>

            <div class="separater"></div>

        </div>

        <!-- PRODUCT SLIDER -->
        <div class="owl-carousel product-slider">

            @foreach($products as $product)

                <div class="item">

                    <div class="news-block-three">

                        <div class="inner-box">

                            <!-- IMAGE -->
                            <div class="image">

                                @if ($product->image)

                                    <img src="{{ asset('uploads/products/' . $product->image) }}"
                                        alt="{{ $product->name }}"
                                        style="height:240px;width:100%;object-fit:cover;" />

                                @else

                                    <img src="{{ asset('frontend/warnmat/no-image.jpg') }}"
                                        alt="No Image"
                                        style="height:240px;width:100%;object-fit:cover;" />

                                @endif

                                <a class="overlay-link"
                                    href="{{ route('product.detail', $product->slug) }}">

                                    <span class="icon fa fa-link"></span>

                                </a>

                            </div>

                            <!-- CONTENT -->
                            <div class="lower-content">

                                <h3 style="font-size: 18px;">
                                    <a href="{{ route('product.detail', $product->slug) }}">
                                        {{ $product->name }}
                                    </a>
                                </h3>

                                <div class="text">
                                   {{ Str::limit(strip_tags($product->description), 38) }}
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</section>
    <!--End Services Section-->

    <!--Product Section-->
    <section class="product-section">

        <div class="upper-box" style="background-image:url('{{ asset('images/background/1.jpg') }}')">

            <div class="auto-container">
                <h2>
                    {!! str_replace('Product Solutions', '<span class="theme_color">Product Solutions</span>', $feature->title) !!}
                </h2>

            </div>
        </div>

        <div class="auto-container">

            <div class="lower-box">

                <div class="clearfix">

                    <!-- IMAGE -->
                    <div class="image-column col-lg-6 col-md-12 col-sm-12">

                        <div class="image">

                            <img src="{{ asset('uploads/features/' . $feature->image) }}"
                                alt="{{ $feature->title ?? '' }}" />

                        </div>

                    </div>

                    <!-- CONTENT -->
                    <div class="content-column col-lg-6 col-md-12 col-sm-12">

                        <div class="inner-column">

                            @php
                                $description = explode("\r\n", $feature->description);
                            @endphp

                            @foreach ($description as $line)
                                @if (Str::contains($line, 'OUR HISTORY'))
                                    <h3>{{ $line }}</h3>
                                @elseif(Str::contains($line, 'OUR MISSION'))
                                    <h4 style="font-weight:700;">
                                        {{ $line }}
                                    </h4>
                                @elseif(Str::contains($line, '✔'))
                                    <ul>
                                        <li>
                                            {{ str_replace('✔', '✔', $line) }}
                                        </li>
                                    </ul>
                                @else
                                    <p class="text-justify">
                                        {{ $line }}
                                    </p>
                                @endif
                            @endforeach

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>
    <!--End Product Section-->

    <!--Gallery Section-->

    @foreach ($gallerySections as $section)
        <section class="gallery-section">

            <div class="auto-container">

                <div class="sec-title centered">

                    <h2>{{ $section->name }}</h2>

                    <div class="separater"></div>

                </div>

            </div>

            <!--Sortable Masonry-->
            <div class="sortable-masonry">

                <div class="items-container row clearfix">

                    @foreach ($section->galleryImages as $image)
                        <!--Default Portfolio Item-->
                        <div class="default-portfolio-item small-column masonry-item all mechanical agriculture">

                            <div class="inner-box">

                                <figure class="image-box">

                                    <img src="{{ asset('uploads/gallery/' . $image->image) }}" alt="">

                                </figure>

                                <!--Overlay Box-->
                                <div class="overlay-box">

                                    <div class="overlay-inner">

                                        <div class="content">

                                            <a href="{{ asset('uploads/gallery/' . $image->image) }}"
                                                class="lightbox-image link" data-fancybox="images" data-caption=""
                                                title="">

                                                <span class="icon fa fa-search"></span>

                                            </a>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>
                    @endforeach

                </div>

            </div>

        </section>
    @endforeach
    
    <script>

document.addEventListener("DOMContentLoaded", function(){

    const slides   = document.querySelectorAll(".slide");
    const dots     = document.querySelectorAll(".dot");
    const nextBtn  = document.querySelector(".next-btn");
    const prevBtn  = document.querySelector(".prev-btn");
    const progress = document.getElementById("sliderProgress");

    let current = 0;
    let autoTimer;

    function showSlide(index){
        // Exiting animation on current
        slides[current].classList.remove("active");
        slides[current].classList.add("exiting");
        setTimeout(() => slides[current < slides.length ? current : 0].classList.remove("exiting"), 1200);

        dots[current].classList.remove("active");

        if(index >= slides.length) current = 0;
        else if(index < 0)         current = slides.length - 1;
        else                        current = index;

        slides[current].classList.add("active");
        dots[current].classList.add("active");

        // Progress bar reset + run
        progress.style.transition = "none";
        progress.style.width = "0%";
        setTimeout(() => {
            progress.style.transition = "width 7s linear";
            progress.style.width = "100%";
        }, 50);
    }

    function startAuto(){
        clearInterval(autoTimer);
        autoTimer = setInterval(() => showSlide(current + 1), 7000);
    }

    nextBtn.addEventListener("click", () => { showSlide(current + 1); startAuto(); });
    prevBtn.addEventListener("click", () => { showSlide(current - 1); startAuto(); });

    dots.forEach((dot, i) => {
        dot.addEventListener("click", () => { showSlide(i); startAuto(); });
    });

    showSlide(0);
    startAuto();
});



</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- OWL CAROUSEL -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<script>

$(document).ready(function(){

    $('.product-slider').owlCarousel({

        loop:true,
        margin:30,
        nav:true,
        dots:false,
        autoplay:true,
        autoplayTimeout:5000,
        smartSpeed:1500,

        navText:[

            "<span class='fa fa-angle-left'></span>",

            "<span class='fa fa-angle-right'></span>"

        ],

        responsive:{

            0:{
                items:1
            },

            768:{
                items:2
            },

            1200:{
                items:3
            }

        }

    });

});

</script>


<style>

/* PRODUCT CARD */
.news-block-three .inner-box{
    background:#fff;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    transition:0.4s;
}

.news-block-three .inner-box:hover{
    transform:translateY(-5px);
}

/* IMAGE */
.news-block-three .image{
    position:relative;
    overflow:hidden;
}

.news-block-three .image img{
    width:100%;
    height:240px;
    object-fit:cover;
    transition:0.5s;
}

.news-block-three .inner-box:hover img{
    transform:scale(1.05);
}

/* CONTENT */
.news-block-three .lower-content{
    padding:25px;
}

.news-block-three h3{
    font-size:22px;
    margin-bottom:15px;
}

.news-block-three .text{
    color:#666;
    line-height:28px;
}

/* NAV */
.product-slider .owl-nav{
    text-align:center;
    margin-top:35px;
}

.product-slider .owl-nav button{
    width:45px;
    height:45px;
    border-radius:50% !important;
    background:#18185b !important;
    color:#fff !important;
    font-size:20px !important;
    margin:0 5px;
    transition:0.3s;
}

.product-slider .owl-nav button:hover{
    background:#ff6600 !important;
}

.owl-nav{
    
    display: none;
}

/* MOBILE */
@media(max-width:767px){

    .news-block-three .image img{
        height:220px;
    }

}

</style>

    <!--End Gallery Section-->

    <!--Default Section-->

    <!--End Default Section-->
@endsection
