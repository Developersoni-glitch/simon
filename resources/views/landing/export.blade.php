@extends('frontend.layouts.app')

@section('title', 'Export - Warnmat')

@section('content')

<!-- PAGE TITLE -->
<section class="page-title"
    style="background-image:url('{{ asset('frontend/warnmat/sub_banner.jpg') }}')">

    <div class="auto-container">

        <h1>Export</h1>

        <ul class="page-breadcrumb">

            <li>
                <a href="{{ url('/') }}">Home</a>
            </li>

            <li>Export</li>

        </ul>

    </div>

</section>

<!-- GLOBAL PRESENCE -->
<section class="global-presence">

    <div class="auto-container">

        <!-- TITLE -->
        <div class="sec-title centered">

            <h2>
                Our Global Presence
            </h2>

            <div class="separater"></div>

            <div class="text mt-3">

                We proudly supply warning tapes, safety products and protection
                equipment across multiple countries worldwide.

            </div>

        </div>

        <div class="row clearfix align-items-center">

            <!-- LEFT CONTENT -->
            <div class="col-lg-4 col-md-12 col-sm-12">

                <div class="presence-content">

                    <h3>
                        Worldwide Presence
                    </h3>

                    <!-- NORTH AMERICA -->
                    <div class="presence-item">

                        <span class="icon fa fa-globe"></span>

                        <div>

                            <strong>North America</strong>

                            <p>
                                USA, Canada & surrounding regions
                            </p>

                        </div>

                    </div>

                    <!-- SOUTH AMERICA -->
                    <div class="presence-item">

                        <span class="icon fa fa-globe"></span>

                        <div>

                            <strong>South America</strong>

                            <p>
                                Brazil, Argentina & nearby countries
                            </p>

                        </div>

                    </div>

                    <!-- EUROPE -->
                    <div class="presence-item">

                        <span class="icon fa fa-globe"></span>

                        <div>

                            <strong>Europe</strong>

                            <p>
                                Germany, France, Italy & European regions
                            </p>

                        </div>

                    </div>

                    <!-- AFRICA -->
                    <div class="presence-item">

                        <span class="icon fa fa-globe"></span>

                        <div>

                            <strong>Africa</strong>

                            <p>
                                South Africa & African regions
                            </p>

                        </div>

                    </div>

                    <!-- ASIA -->
                    <div class="presence-item">

                        <span class="icon fa fa-globe"></span>

                        <div>

                            <strong>Asia</strong>

                            <p>
                                India, UAE, Saudi Arabia & Asian countries
                            </p>

                        </div>

                    </div>

                    <!-- AUSTRALIA -->
                    <div class="presence-item">

                        <span class="icon fa fa-globe"></span>

                        <div>

                            <strong>Australia</strong>

                            <p>
                                Australia & Oceania region
                            </p>

                        </div>

                    </div>

                </div>

            </div>

            <!-- RIGHT MAP -->
            <div class="col-lg-8 col-md-12 col-sm-12">

                <div class="map-wrapper">

                    <div id="map"></div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- LEAFLET CSS -->
<link rel="stylesheet"
      href="https://unpkg.com/leaflet/dist/leaflet.css"/>

<!-- LEAFLET JS -->
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>

    // INIT MAP
    var map = L.map('map', {

        zoomControl: true,
        scrollWheelZoom: false

    }).setView([20, 10], 2);

    // MAP TILE
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {

        attribution: '&copy; OpenStreetMap'

    }).addTo(map);

    // GLOBAL LOCATIONS
    var locations = [

        {
            name: "North America",
            lat: 54.5260,
            lng: -105.2551
        },

        {
            name: "South America",
            lat: -14.2350,
            lng: -51.9253
        },

        {
            name: "Europe",
            lat: 54.5260,
            lng: 15.2551
        },

        {
            name: "Africa",
            lat: 1.6508,
            lng: 17.6791
        },
        
        {
            name: "India",
            lat: 20.5937,
            lng: 78.9629
        },

        {
            name: "Asia",
            lat: 34.0479,
            lng: 100.6197
        },

        {
            name: "Australia",
            lat: -25.2744,
            lng: 133.7751
        }

    ];

    // ADD MARKERS
    locations.forEach(function(location){

        L.circleMarker([location.lat, location.lng], {

            radius: 10,
            fillColor: "#ff6600",
            color: "#ffffff",
            weight: 3,
            opacity: 1,
            fillOpacity: 0.9

        })

        .addTo(map)

        .bindPopup(

            "<div style='padding:8px 10px;text-align:center'>" +

            "<h5 style='margin:0;font-size:18px;font-weight:700'>" +

            location.name +

            "</h5>" +

            "</div>"

        );

    });

    // FIX MAP LOAD
    setTimeout(function () {

        map.invalidateSize();

    }, 500);

</script>

<style>

/* GLOBAL PRESENCE */
.global-presence{
    padding:90px 0;
    background:#f8f9fa;
}

/* LEFT BOX */
.presence-content{
    background:#fff;
    padding:40px 30px;
    border-radius:20px;
    box-shadow:0 10px 40px rgba(0,0,0,0.08);
}

.presence-content h3{
    font-size:30px;
    font-weight:700;
    margin-bottom:35px;
}

/* ITEMS */
.presence-item{
    display:flex;
    align-items:flex-start;
    margin-bottom:25px;
}

.presence-item .icon{
    width:55px;
    height:55px;
    line-height:55px;
    text-align:center;
    background:#ff6600;
    color:#fff;
    border-radius:50%;
    font-size:22px;
    margin-right:18px;
    flex-shrink:0;
}

.presence-item strong{
    display:block;
    margin-bottom:5px;
    font-size:18px;
    color:#111;
}

.presence-item p{
    margin:0;
    color:#666;
    line-height:28px;
}

/* MAP */
.map-wrapper{
    width:100%;
    overflow:hidden;
    border-radius:20px;
    box-shadow:0 10px 40px rgba(0,0,0,0.10);
    position:relative;
}

#map{
    width:100%;
    height:650px;
    border-radius:20px;
}

/* LEAFLET */
.leaflet-container{
    background:#dfefff;
}

.leaflet-popup-content-wrapper{
    border-radius:12px;
}

.leaflet-popup-content{
    margin:10px 14px;
}

/* MOBILE */
@media(max-width:991px){

    .presence-content{
        margin-bottom:30px;
    }

}

@media(max-width:767px){

    .global-presence{
        padding:60px 0;
    }

    .presence-content{
        padding:25px;
    }

    .presence-content h3{
        font-size:24px;
    }

    #map{
        height:400px;
    }

    .page-title{
        padding:90px 0;
    }

    .page-title h1{
        font-size:36px;
    }

}

</style>

@endsection