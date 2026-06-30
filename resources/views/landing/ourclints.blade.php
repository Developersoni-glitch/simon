@extends('frontend.layouts.app')

@section('title', 'Contact Us - Warnmat')

@section('content')
    <!-- OUR CLINTS SECTION -->
    <style>
/* ===============================
        CLIENT SECTION CSS
================================= */

.client-section{
    padding:80px 0;
    background:#f8f9fc;
}

.client-title{
    text-align:center;
    margin-bottom:50px;
}

.client-title h2{
    font-size:38px;
    font-weight:700;
    color:#111;
    margin-bottom:15px;
}

.client-title .line{
    width:80px;
    height:4px;
    background:#ff5e14;
    margin:auto;
    border-radius:10px;
}

/* Sector Title */
.sector-title{
    margin-bottom:35px;
    margin-top:20px;
}

.sector-title h3{
    font-size:30px;
    font-weight:700;
    color:#111;
    position:relative;
    padding-bottom:10px;
}

.sector-title h3::after{
    content:'';
    position:absolute;
    left:0;
    bottom:0;
    width:70px;
    height:3px;
    background:#ff5e14;
}

/* Client Card */
.client-card{
    background:#fff;
    border-radius:16px;
    padding:20px;
    margin-bottom:30px;
    text-align:center;
    box-shadow:0 5px 25px rgba(0,0,0,0.06);
    transition:0.4s ease;
    height:150px;
    display:flex;
    align-items:center;
    justify-content:center;
}

.client-card:hover{
    transform:translateY(-8px);
    box-shadow:0 10px 30px rgba(0,0,0,0.12);
}

.client-card img{
    max-width:100%;
    max-height:80px;
    object-fit:contain;
    transition:0.4s ease;
}

.client-card:hover img{
    transform:scale(1.08);
}

/* Responsive */
@media(max-width:768px){

    .client-title h2{
        font-size:28px;
    }

    .sector-title h3{
        font-size:24px;
    }

    .client-card{
        height:120px;
        padding:15px;
    }

    .client-card img{
        max-height:60px;
    }
}
</style>

<section class="page-title"
    style="background-image:url('{{ asset('frontend/warnmat/sub_banner.jpg') }}')">

    <div class="auto-container">

        <h1>Our Clients</h1>

        <ul class="page-breadcrumb">
            <li>
                <a href="{{ url('/') }}">Home</a>
            </li>

            <li>Our Clients</li>
        </ul>

    </div>

</section>

<section class="client-section">
    <div class="container">

        <!-- Main Title -->
        <div class="client-title">
            <h2>Our Major Clients</h2>
            <div class="line"></div>
        </div>


        <!-- ================= POWER SECTOR ================= -->

        <div class="sector-title">
            <h3>Power Sector</h3>
        </div>

        <div class="row">

            <div class="col-lg-2 col-md-4 col-6">
                <div class="client-card">
                    <img src="{{asset('frontend/clients/Reliance-power.png')}}" alt="">
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-6">
                <div class="client-card">
                    <img src="{{asset('frontend/clients/SWOT-analysis-of-Adani-Group-2.jpg')}}" alt="">
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-6">
                <div class="client-card">
                    <img src="{{asset('frontend/clients/Power-grid.png')}}" alt="">
                </div>
            </div>

        </div>


        <!-- ================= OIL & GAS ================= -->

        <div class="sector-title mt-5">
            <h3>Oil And Gas Sectors</h3>
        </div>

        <div class="row">

            <div class="col-lg-2 col-md-4 col-6">
                <div class="client-card">
                    <img src="{{asset('frontend/clients/GAIL.png')}}" alt="">
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-6">
                <div class="client-card">
                    <img src="{{asset('frontend/clients/IOCL Indian Oil Corporation.png')}}" alt="">
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-6">
                <div class="client-card">
                    <img src="{{asset('frontend/clients/gspc-gas.jpeg')}}" alt="">
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-6">
                <div class="client-card">
                    <img src="{{asset('frontend/clients/ONGC Oil and Natural Gas Corporation.png')}}" alt="">
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-6">
                <div class="client-card">
                    <img src="{{asset('frontend/clients/Bharat Petroleum.jpg')}}" alt="">
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-6">
                <div class="client-card">
                    <img src="{{asset('frontend/clients/Reliance.png')}}" alt="">
                </div>
            </div>

        </div>


        <!-- ================= TELECOM ================= -->

        <div class="sector-title mt-5">
            <h3>Telecom Sectors</h3>
        </div>

        <div class="row">

            <div class="col-lg-2 col-md-4 col-6">
                <div class="client-card">
                    <img src="{{asset('frontend/clients/Tata-indicom.png')}}" alt="">
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-6">
                <div class="client-card">
                    <img src="{{asset('frontend/clients/bsnl.png')}}" alt="">
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-6">
                <div class="client-card">
                    <img src="{{asset('frontend/clients/idea.png')}}" alt="">
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-6">
                <div class="client-card">
                    <img src="{{asset('frontend/clients/airtel.png')}}" alt="">
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-6">
                <div class="client-card">
                    <img src="{{asset('frontend/clients/vadafone.jpeg')}}" alt="">
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-6">
                <div class="client-card">
                    <img src="{{asset('frontend/clients/Reliance-Jio.png')}}" alt="">
                </div>
            </div>

        </div>


        <!-- ================= WATER ================= -->

        <div class="sector-title mt-5">
            <h3>Water and Sewage Sectors</h3>
        </div>

        <div class="row">

            <div class="col-lg-2 col-md-4 col-6">
                <div class="client-card">
                    <img src="{{asset('frontend/clients/kuwsdb.png')}}" alt="">
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-6">
                <div class="client-card">
                    <img src="{{asset('frontend/clients/Water-supply.png')}}" alt="">
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-6">
                <div class="client-card">
                    <img src="{{ asset('frontend/clients/BWSSB.png')}}" alt="">
                </div>
            </div>

        </div>


        <!-- ================= MAJOR CLIENTS ================= -->

        <div class="sector-title mt-5">
            <h3>Major Clients</h3>
        </div>

        <div class="row">

            @for($i = 1; $i < 13; $i++)

                <div class="col-lg-2 col-md-4 col-6">
                    <div class="client-card">
                        <img src="{{ asset('frontend/clients/' . $i . '.png')}}" alt="">
                    </div>
                </div>

            @endfor

        </div>

    </div>
</section>
    @endsection
