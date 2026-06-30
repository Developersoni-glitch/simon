@extends('frontend.layouts.app')

@section('title', $team->full_name)

@section('content')

<style>
    .service-details-section{
        background:#f8f9fa;
        padding-top:130px;
        padding-bottom:80px;
    }

    .service-main-card{
        background:#fff;
        border-radius:20px;
        overflow:hidden;
        box-shadow:0 10px 40px rgba(0,0,0,0.08);
    }

    /* .service-image img{
        width:100%;
        height:500px;
        object-fit:cover;
        
    } */

    .service-image img{
    width: 100%;
    height: 550px;
    object-fit: cover;
    object-position: top;
}


 


    .service-content{
        padding:40px;
    }

    .service-title{
        font-size:38px;
        font-weight:800;
        color:#111;
        margin-bottom:10px;
    }

    .service-description{
        font-size:17px;
        line-height:34px;
        color:#555;
    }

    .back-btn{
        display:inline-block;
        padding:12px 28px;
        background:#000;
        color:#fff;
        border-radius:50px;
        text-decoration:none;
        margin-top:40px;
    }

    .back-btn:hover{
        background:#ff7b00;
        color:#fff;
    }

    .sidebar-box{
        background:#fff;
        border-radius:20px;
        padding:25px;
        box-shadow:0 10px 35px rgba(0,0,0,0.08);
    }

    .sidebar-title{
        font-size:24px;
        font-weight:700;
        margin-bottom:25px;
        position:relative;
        padding-bottom:10px;
    }

    .sidebar-title:after{
        content:'';
        width:60px;
        height:3px;
        background:#ff7b00;
        position:absolute;
        left:0;
        bottom:0;
    }

    .recent-service{
        display:flex;
        gap:15px;
        margin-bottom:20px;
        align-items:center;
    }

    .recent-service img{
        width:90px;
        height:90px;
        object-fit:cover;
        border-radius:10px;
    }

    .recent-service h5{
        font-size:16px;
        margin-bottom:5px;
    }

    .recent-service a{
        color:#111;
        text-decoration:none;
    }

    .recent-service a:hover{
        color:#ff7b00;
    }

    @media(max-width:768px){
        .service-image img{
            height:280px;
        }

        .service-content{
            padding:25px;
        }

        .service-title{
            font-size:28px;
        }
    }
</style>

<section class="service-details-section">

    <div class="container">

        <div class="row">

            <div class="col-lg-8 mb-4">

                <div class="service-main-card">

                    <div class="service-image">
                        <img src="{{ asset('uploads/teams/'.$team->image) }}"
                             alt="{{ $team->image_alt }}">
                    </div>

                    <div class="service-content">

                        <h1 class="service-title">
                            {{ $team->full_name }}
                        </h1>

                        <h4>{{ $team->designation }}</h4>

                        <p>
                            <strong>Experience:</strong>
                            {{ $team->experience }}
                        </p>

                        <div class="service-description">
                            {!! $team->bio !!}
                        </div>

                        <a href="{{ url('/') }}" class="back-btn">
                            ← Back To Home
                        </a>

                    </div>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="sidebar-box">

                    <h3 class="sidebar-title">
                        Other Team Members
                    </h3>

                    @foreach($otherTeams as $item)

                    <div class="recent-service">

                        <img src="{{ asset('uploads/teams/'.$item->image) }}"
                             alt="{{ $item->image_alt }}">

                        <div>

                            <h5>
                                <a href="{{ route('team.detail',$item->slug) }}">
                                    {{ $item->full_name }}
                                </a>
                            </h5>

                            <small>{{ $item->designation }}</small>

                        </div>

                    </div>

                    @endforeach

                </div>

            </div>

        </div>

    </div>

</section>

@endsection