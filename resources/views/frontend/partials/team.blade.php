 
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
 































{{-- <div class="team-wrap">
        <img src="frontend/simon/assets/img/team/team-shape-3.webp" alt="Image" class="team-shape-one md-none">
        <img src="frontend/simon/assets/img/team/team-shape-4.webp" alt="Image" class="team-shape-two md-none">
        <div class="container ptb-100">
            <div class="row">
                <div class="col-xxl-6 offset-xxl-3 col-xl-8 offset-xl-2 col-lg-8 offset-lg-3">
                    <div class="section-title-one text-center mb-30">
                        <span>Our Team</span>
                        <h2>Physiotherapy Services From Professionals Therapists</h2>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-in" data-aos-duration="1000"
                    data-aos-delay="200">
                    <div class="team-card-one">
                        <div class="team-img">
                            <img src="frontend/simon/assets/img/team/team-1.webp" alt="Image">
                        </div>
                        <h3>Buford Fitzgerald</h3>
                        <span>Director</span>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-in" data-aos-duration="1000"
                    data-aos-delay="500">
                    <div class="team-card-one">
                        <div class="team-img">
                            <img src="frontend/simon/assets/img/team/team-2.webp" alt="Image">
                        </div>
                        <h3>Gregory Harrison</h3>
                        <span>Senior Therapist</span>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-in" data-aos-duration="1000"
                    data-aos-delay="800">
                    <div class="team-card-one">
                        <div class="team-img">
                            <img src="frontend/simon/assets/img/team/team-3.webp" alt="Image">
                        </div>
                        <h3>Linwood Crane</h3>
                        <span>Chief Physician</span>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-in" data-aos-duration="1000"
                    data-aos-delay="1100">
                    <div class="team-card-one">
                        <div class="team-img">
                            <img src="frontend/simon/assets/img/team/team-4.webp" alt="Image">
                        </div>
                        <h3>Keven Freeman</h3>
                        <span>Manager</span>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}