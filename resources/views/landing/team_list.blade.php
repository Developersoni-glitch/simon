@extends('frontend.layouts.app')

@section('title', 'Our Team')

@section('content')

<style>
    .team-section{
        background:#f8f9fa;
        
    }

    .team-card{
        border:none;
        border-radius:18px;
        overflow:hidden;
        background:#fff;
        transition:0.4s;
        height:100%;
        box-shadow:0 8px 25px rgba(0,0,0,0.08);
    }

    .team-card:hover{
        transform:translateY(-10px);
        box-shadow:0 15px 40px rgba(0,0,0,0.15);
    }

    .team-image{
        height:300px;
        overflow:hidden;
    }

    .team-image img{
        width:100%;
        height:100%;
        object-fit:cover;
        transition:0.5s;
    }

    .team-card:hover .team-image img{
        transform:scale(1.1);
    }

    .team-content{
        padding:25px;
        text-align:center;
    }

    .team-name{
        font-size:24px;
        font-weight:700;
        margin-bottom:10px;
        color:#111;
    }

    .team-designation{
        font-size:16px;
        color:#666;
        margin-bottom:20px;
    }

    .team-btn{
        display:inline-block;
        padding:12px 25px;
        background:#000;
        color:#fff;
        left: 5px;
        border-radius:50px;
        text-decoration:none;
        transition:0.3s;
        font-weight:600;
    }

    .team-btn:hover{
        background:#ff6600;
        color:#fff;
    }

    @media(max-width:768px){

        .team-image{
            height:250px;
        }

        .team-name{
            font-size:20px;
        }
    }
</style>

<section class="team-section py-5">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="fw-bold">
                Our Team
            </h2>

            <p class="text-muted">
                Meet our experienced healthcare professionals
            </p>

        </div>

        <div class="row">

            @foreach($teams as $team)

                <div class="col-lg-4 col-md-6 mb-4">

                    <div class="team-card">

                        <div class="team-image">
                            <img src="{{ asset('uploads/teams/' . $team->image) }}"
                                 alt="{{ $team->name }}">
                        </div>

                        <div class="team-content">

                            <h3 class="team-name">
                                {{ $team->name }}
                            </h3>

                            <p class="team-designation">
                                {{ $team->designation }}
                            </p>

                            <a href="{{ route('team.detail', $team->slug) }}"
                               class="team-btn">
                                View Profile
                            </a>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</section>

@endsection