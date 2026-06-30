@extends('frontend.layouts.app')

@section('content')
<style>

.product-description img{
    max-width:100%;
}

/* LEFT IMAGE */
.product-description img[style*="float:left"]{
    margin-right:20px !important;
    margin-bottom:15px !important;
}

/* RIGHT IMAGE */
.product-description img[style*="float:right"]{
    margin-left:20px !important;
    margin-bottom:15px !important;
    
}

.gallery-card{
    border-radius:18px;
    overflow:hidden;
    background:#fff;
    transition:0.4s;
    height:100%;
    position:relative;
    border:1px solid #f1f1f1;
}

.gallery-card:hover{
    transform:translateY(-8px);
    box-shadow:0 15px 40px rgba(0,0,0,0.12);
}

.gallery-image-box{
    overflow:hidden;
    position:relative;
}

.gallery-image{
    width:100%;
    height:260px;
    object-fit:cover;
    transition:0.5s;
}

.gallery-card:hover .gallery-image{
    transform:scale(1.08);
}

.gallery-overlay{
    position:absolute;
    inset:0;
    background:rgba(0,0,0,0.35);
    opacity:0;
    transition:0.4s;
    display:flex;
    align-items:center;
    justify-content:center;
}

.gallery-card:hover .gallery-overlay{
    opacity:1;
}

.gallery-icon{
    width:55px;
    height:55px;
    border-radius:50%;
    background:#fff;
    color:#000;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:20px;
}

.gallery-content{
    padding:18px;
}

.gallery-title{
    font-size:14px;
    font-weight:600;
    margin-bottom:10px;
     text-align:center;
    color:#111;
    line-height:1.4;
}

.gallery-size{
    font-size:12px;
    display:block;
    text-align:center;
    color:#777;
}

</style>
 <section class="page-title"
    style="background-image:url('{{ asset('/frontend/warnmat/sub_banner.jpg') }}')">

    <div class="auto-container">

        <h1>{{ $product->name }}</h1>

        <ul class="page-breadcrumb">
            <li>
                <a href="{{ url('/') }}">Home</a>
            </li>

            <li>{{ $product->name }}</li>
        </ul>

    </div>
</section>


<section class="sidebar-page-container py-5">

    <div class="auto-container">

        <div class="row justify-content-center clearfix">

            <!-- FULL WIDTH CONTENT -->
            <div class="content-side col-lg-12 col-md-12 col-sm-12">

                <div class="product-content-wrapper">

                    <div class="sec-title mb-4">

                        <h2 class="proHeading">
                            {{ $product->name }}
                        </h2>

                        <div class="separater"></div>

                    </div>

                    <div class="text product-description">

                        {!! $product->description !!}

                    </div>
                    {{-- 
                    @if ($product->price)

                        <div class="price-box mt-4">

                            <h4 class="text-primary fw-bold">
                                Price : ₹{{ number_format($product->price) }}
                            </h4>

                        </div>

                    @endif --}}

                </div>

            </div>

        </div>

    </div>

</section>



   @if ($product->images->count())

<section class="ptb bg_color">

    <div class="auto-container">

        <div class="sec-title centered">

            <h2 class="sub_heading2">
                {{ $product->name }} Gallery
            </h2>

        </div>

<style>


</style>



<div class="row">

    @foreach ($product->images as $image)

        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">

            <div class="gallery-card">

                {{-- IMAGE --}}
                <div class="gallery-image-box">

                    <a href="{{ asset('uploads/products/' . $image->image) }}"
                       class="lightbox-image"
                       data-fancybox="gallery">

                        <img src="{{ asset('uploads/products/' . $image->image) }}"
                             alt="{{ $image->title }}"
                             class="gallery-image">

                        {{-- OVERLAY --}}
                        <div class="gallery-overlay">

                            <div class="gallery-icon">

                                <i class="fa fa-search-plus"></i>

                            </div>

                        </div>

                    </a>

                </div>

                {{-- CONTENT --}}
                <div class="gallery-content text-center">

                    {{-- TITLE --}}
                    <h5 class="gallery-title mb-1">

                        {{ $image->title ?? 'No Title Available' }}

                    </h5>

                    {{-- SIZE --}}
                    <span class="gallery-size">

                        {{ $image->size ?? 'N/A' }}

                    </span>

                </div>

            </div>

        </div>

    @endforeach

</div>

    </div>

</section>

@endif

    

@endsection
