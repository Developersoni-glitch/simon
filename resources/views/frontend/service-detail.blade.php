@extends('frontend.layouts.app')

@section('title', $service->meta_title ?: $service->page_title)
@section('meta_description', $service->meta_description)

@section('content')


<section class="service-details-section">

    <div class="container">

        <div class="row">

            <!-- Left Side -->

            <div class="col-lg-8 mb-4">

                <div class="service-main-card">

                    <div class="service-image">

                        <img src="{{ asset('uploads/services/'.$service->image) }}"
                             alt="{{ $service->image_alt }}">

                    </div>

                    <div class="service-content">

                        <h1 class="service-title">
                            {{ $service->page_title }}
                        </h1>

                        <div class="service-description">
                            {!! $service->content !!}
                        </div>

                       <a href="{{ url('/') }}" class="back-btn">
    ← Back To Home
</a>

                    </div>

                </div>

            </div>

            <!-- Sidebar -->

            <div class="col-lg-4">

                <div class="sidebar-box">

                    <h3 class="sidebar-title">
                        Other Services
                    </h3>

                    @foreach($services as $item)

                        @if($item->id != $service->id)

                        <div class="recent-service">

                            <img src="{{ asset('uploads/services/'.$item->image) }}"
                                 alt="{{ $item->image_alt }}">

                            <div>

                                <h5>
                                    <a href="{{ route('service.detail',$item->slug) }}">
                                        {{ \Illuminate\Support\Str::limit($item->page_title,40) }}
                                    </a>
                                </h5>

                            </div>

                        </div>

                        @endif

                    @endforeach

                </div>

            </div>

        </div>

    </div>

</section>

@endsection




























{{-- @extends('frontend.layouts.app')

@section('title', $service->page_title)

@section('content')

<section class="page-title">
    <div class="container">
        <h1>{{ $service->page_title }}</h1>
    </div>
</section>

<section class="service-details pt-100 pb-100">
    <div class="container">

        <div class="mb-4">
            <img src="{{ asset('uploads/services/'.$service->image) }}"
                 alt="{{ $service->image_alt }}"
                 class="img-fluid rounded">
        </div>

        <div>
            {!! $service->content !!}
        </div>

    </div>
</section>

@endsection --}}























 