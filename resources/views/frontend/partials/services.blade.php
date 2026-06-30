<div class="service-wrap ptb-100"  id="services">
    <div class="container-fluid">

        <div class="row">
            <div class="col-xl-6 offset-xl-3 col-lg-8 offset-lg-2">
                <div class="section-title-one text-center mb-30">
                    <span>Our Services</span>
                    <h2>Our Physiotherapy Services</h2>
                </div>
            </div>
        </div>

        <div class="row align-items-center">
            <div class="row gx-6 align-items-center">
                <div class="col-11">
                    <div class="row">

                        @foreach($services as $service)

                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="service-card-one">

                                <div class="service-top-title">
                                    {{ $service->page_title }}
                                </div>

                                <div class="service-img">
                                   <img src="{{ asset('uploads/services/'.$service->image) }}"
                                    alt="{{ $service->image_alt }}">           


                            </div>

                                <div class="service-info">

                                    <p>
                                        {{ \Illuminate\Support\Str::limit(strip_tags($service->content), 60) }}
                                    </p>

                                    <a href="{{ route('service.detail',$service->slug) }}"
                                       class="btn-one mt-2">
                                        Read More
                                    </a>

                                </div>

                            </div>
                        </div>

                        @endforeach

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>