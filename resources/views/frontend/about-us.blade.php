
@extends('frontend.layouts.app')

@section('title', 'About Us')

@section('content')

<style>

.about-banner{
    padding:260px 0 140px;
    background:linear-gradient(rgba(10,30,90,.75),rgba(10,30,90,.75)),
    url('{{ asset("frontend/simon/assets/img/about/about-img-1.jpg") }}');
    background-size:cover;
    background-position:center;
    text-align:center;
}

.about-banner h1{
    color:#fff;
    font-size:60px;
    font-weight:700;
    margin-bottom:15px;
}

.about-banner p{
    color:#fff;
    font-size:20px;
}

.about-section{
    padding:100px 0;
}

.about-image img{
    width:100%;
    border-radius:20px;
}

.about-content span{
    color:#ff8a00;
    font-weight:600;
    text-transform:uppercase;
}

.about-content h2{
    color:#0b1f66;
    font-size:42px;
    margin:15px 0 20px;
}

.about-content p{
    color:#666;
    line-height:30px;
}

.about-list{
    margin-top:25px;
}

.about-list li{
    margin-bottom:12px;
    list-style:none;
}

.stats-section{
    background:#0b1f66;
    padding:80px 0;
}

.stat-box{
    text-align:center;
    color:#fff;
}

.stat-box h3{
    font-size:42px;
    color:#ff8a00;
    margin-bottom:10px;
}

.stat-box p{
    margin:0;
    color:#fff;
}



@media(max-width:768px){

    .about-banner{
        padding:140px 0 80px;
    }

    .about-banner h1{
        font-size:38px;
    }

    .about-content{
        margin-top:30px;
    }

    .about-content h2{
        font-size:30px;
    }
}

/* why choose us */
.why-choose-section{
    padding:100px 0;
    background:#f8f9fa;
}

.section-title span{
    color:#ff8a00;
    font-weight:600;
    text-transform:uppercase;
}

.section-title h2{
    color:#0b1f66;
    font-size:42px;
    margin-top:10px;
}

.choose-card{
    background:#fff;
    padding:35px 25px;
    border-radius:15px;
    text-align:center;
    height:100%;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    transition:.3s;
}

.choose-card:hover{
    transform:translateY(-8px);
}

.choose-card h4{
    color:#0b1f66;
    margin-bottom:15px;
}

.choose-card p{
    color:#666;
    line-height:28px;
}


/* mission section */

.mission-section{
    padding:100px 0;
}

.mission-card{
    background:#fff;
    padding:40px;
    border-radius:20px;
    height:100%;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    border-top:4px solid #ff8a00;
}

.mission-card span{
    color:#ff8a00;
    font-weight:600;
    text-transform:uppercase;
}

.mission-card h3{
    color:#0b1f66;
    margin:15px 0;
    font-size:32px;
}

.mission-card p{
    color:#666;
    line-height:30px;
}



/* Meet Our Team section */

/* .team-preview-section{
    padding:100px 0;
    background:#f8f9fa;
}

.team-card{
    background:#fff;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    transition:.3s;
}

.team-card:hover{
    transform:translateY(-8px);
}

.team-card img{
    width:100%;
    height:320px;
    object-fit:cover;
}

.team-content{
    padding:25px;
    text-align:center;
}

.team-content h4{
    color:#0b1f66;
    margin-bottom:8px;
}

.team-content p{
    color:#ff8a00;
    margin:0;
} */

/* .team-card{
    height:100%;
    display:flex;
    flex-direction:column;
}

.team-content p{
    min-height:60px;
}

.team-content .btn-two{
    margin-top:auto;
} */


/* treatment process */

.process-section{
    padding:100px 0;
}

.process-card{
    background:#fff;
    padding:35px 25px;
    border-radius:20px;
    text-align:center;
    height:100%;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    transition:.3s;
}

.process-card:hover{
    transform:translateY(-8px);
}

.process-number{
    width:70px;
    height:70px;
    line-height:70px;
    margin:0 auto 20px;
    border-radius:50%;
    background:#ff8a00;
    color:#fff;
    font-size:24px;
    font-weight:700;
}

.process-card h4{
    color:#0b1f66;
    margin-bottom:15px;
}

.process-card p{
    color:#666;
    line-height:28px;
}

/* cta section */

.about-cta{
    padding:100px 0;
}

.cta-box{
    background:#0b1f66;
    padding:70px 40px;
    border-radius:25px;
    text-align:center;
}

.cta-box h2{
    color:#fff;
    font-size:42px;
    margin-bottom:15px;
}

.cta-box p{
    color:#fff;
    max-width:700px;
    margin:0 auto 30px;
}

</style>

<!-- Hero -->

<section class="about-banner">

    <div class="container">

        <h1>About Simon Physiotherapy & Rehab</h1>

        <p>
            Helping You Recover, Move Better & Live Pain-Free
        </p>

    </div>

</section>

<!-- About -->

<section class="about-section">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6">

                <div class="about-image">

                    <img src="{{ asset('frontend/simon/assets/img/about/about-img-1.jpg') }}"
                         alt="About Simon Physiotherapy">

                </div>

            </div>

            <div class="col-lg-6">

                <div class="about-content">

                    <span>About Our Clinic</span>

                    <h2>
                        Personalized Physiotherapy Care For Every Patient
                    </h2>

                    <p>
                        Simon Physiotherapy & Rehab Inc. is committed to helping
                        individuals recover from injuries, manage pain, and improve
                        mobility through evidence-based physiotherapy and rehabilitation services.
                    </p>

                    <p>
                        Our experienced team focuses on personalized treatment plans,
                        patient education, and long-term wellness to help every patient
                        achieve their recovery goals.
                    </p>

                    <ul class="about-list">

                        <li>✔ Experienced Healthcare Professionals</li>
                        <li>✔ Personalized Treatment Plans</li>
                        <li>✔ Evidence-Based Rehabilitation</li>
                        <li>✔ Patient-Focused Care</li>

                    </ul>

                </div>

            </div>

        </div>

    </div>

</section>
{{-- why choose us --}}
<section class="why-choose-section">
    <div class="container">

        <div class="section-title text-center mb-5">
            <span>Why Choose Us</span>
            <h2>Why Patients Trust Simon Physiotherapy</h2>
        </div>

        <div class="row">

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="choose-card">
                    <h4>Experienced Team</h4>
                    <p>Skilled physiotherapists dedicated to personalized patient care.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="choose-card">
                    <h4>Modern Treatment</h4>
                    <p>Evidence-based rehabilitation techniques for faster recovery.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="choose-card">
                    <h4>Patient Focused</h4>
                    <p>Customized treatment plans based on individual goals.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="choose-card">
                    <h4>Long-Term Results</h4>
                    <p>Helping patients achieve sustainable recovery and wellness.</p>
                </div>
            </div>

        </div>

    </div>
</section>


{{-- mission section --}}

<section class="mission-section">
    <div class="container">

        <div class="row g-4">

            <div class="col-lg-6">
                <div class="mission-card">

                    <span>Our Mission</span>

                    <h3>
                        Helping People Move Better Every Day
                    </h3>

                    <p>
                        Our mission is to provide exceptional physiotherapy
                        and rehabilitation services that help patients reduce pain,
                        restore mobility, and improve their quality of life through
                        evidence-based care.
                    </p>

                </div>
            </div>

            <div class="col-lg-6">
                <div class="mission-card">

                    <span>Our Vision</span>

                    <h3>
                        Trusted Physiotherapy Partner For The Community
                    </h3>

                    <p>
                        Our vision is to become a leading rehabilitation clinic
                        known for compassionate care, innovative treatments,
                        and outstanding patient outcomes.
                    </p>

                </div>
            </div>

        </div>

    </div>
</section>

{{-- meet our spec.. --}}

{{-- <section class="team-preview-section">

    <div class="container">

        <div class="section-title text-center mb-5">
            <span>Our Team</span>
            <h2>Meet Our Specialists</h2>
        </div>

        <div class="row">

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="team-card">
                 <img src="{{ asset('frontend/simon/assets/img/team/team-3.webp') }}" alt="">
                    <div class="team-content">
                        <h4>Ruchi</h4>
                        <p>Senior Physiotherapist</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="team-card">
                      <img src="{{ asset('frontend/simon/assets/img/team/team-8.webp') }}" alt="">
                    <div class="team-content">
                        <h4>Parm</h4>
                        <p>Registered Massage Therapist</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="team-card">
                   <img src="{{ asset('frontend/simon/assets/img/team/team-4.webp') }}" alt="">
                    <div class="team-content">
                        <h4>Team Member</h4>
                        <p>Rehabilitation Specialist</p>
                    </div>
                </div>
            </div>

        </div>

    </div>

</section> --}}

 

 
<div class="team-wrap">
    <img src="{{ asset('frontend/simon/assets/img/team/team-shape-3.webp') }}" alt="Image" class="team-shape-one md-none">
    <img src="{{ asset('frontend/simon/assets/img/team/team-shape-4.webp') }}" alt="Image" class="team-shape-two md-none">

    <div class="container ptb-100">
        <div class="row">
            <div class="col-xxl-6 offset-xxl-3 col-xl-8 offset-xl-2 col-lg-8 offset-lg-2">
                <div class="section-title-one text-center mb-30">
                    <span>Our Team</span>
                    <h2>Physiotherapy Services From Professional Therapists</h2>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">

            @forelse($teams as $team)

            <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                 <a href="{{ route('team.detail',$team->slug) }}"
       class="text-decoration-none">
                <div class="team-card-one">

                    <div class="team-img">
                        <img src="{{ asset('uploads/teams/'.$team->image) }}"
                             alt="{{ $team->image_alt }}">
                    </div>

                    <h3>{{ $team->full_name }}</h3>

                    <span>{{ $team->designation }}</span>

                </div>
            </a>
            </div>

            @empty

            <div class="col-12 text-center">
                <p>No Team Members Found</p>
            </div>

            @endforelse

        </div>
    </div>
</div>
 


{{-- treatment section --}}


<section class="process-section">
    <div class="container">

        <div class="section-title text-center mb-5">
            <span>Our Process</span>
            <h2>Your Journey To Recovery</h2>
            <p>We follow a personalized and evidence-based approach to help you achieve long-term wellness.</p>
        </div>

        <div class="row">

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="process-card">
                    <div class="process-number">01</div>
                    <h4>Initial Assessment</h4>
                    <p>We carefully evaluate your condition, symptoms, and recovery goals.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="process-card">
                    <div class="process-number">02</div>
                    <h4>Personalized Plan</h4>
                    <p>A customized treatment strategy is created based on your needs.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="process-card">
                    <div class="process-number">03</div>
                    <h4>Active Treatment</h4>
                    <p>Hands-on therapy, rehabilitation exercises, and guided recovery.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="process-card">
                    <div class="process-number">04</div>
                    <h4>Recovery & Prevention</h4>
                    <p>Helping you maintain results and prevent future injuries.</p>
                </div>
            </div>

        </div>

    </div>
</section>


{{-- cta section --}}


<section class="about-cta">
    <div class="container">
        <div class="cta-box">

            <h2>Ready To Start Your Recovery Journey?</h2>

            <p>
                Book an appointment today and take the first step toward
                better health, mobility, and a pain-free lifestyle.
            </p>

            <a href="#" class="btn-two">
                Book Appointment
            </a>

        </div>
    </div>
</section>

<!-- Stats -->

<section class="stats-section">

    <div class="container">

        <div class="row">

            <div class="col-md-3 col-6">
                <div class="stat-box">
                    <h3>15+</h3>
                    <p>Years Experience</p>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="stat-box">
                    <h3>5000+</h3>
                    <p>Patients Treated</p>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="stat-box">
                    <h3>10+</h3>
                    <p>Specialized Services</p>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="stat-box">
                    <h3>98%</h3>
                    <p>Patient Satisfaction</p>
                </div>
            </div>

        </div>

    </div>

</section>





@endsection