@extends('frontend.layouts.app')

@section('title', 'Maintenance Mode')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 text-center">
            <i class="fas fa-tools fa-5x text-warning mb-4"></i>
            <h1 class="display-4 fw-bold mb-4">Under Maintenance</h1>
            <p class="lead mb-5">Site is under maintenance. We'll be back soon!</p>
            <a href="{{ url('/') }}" class="btn btn-primary btn-lg">Home</a>
        </div>
    </div>
</div>
@endsection
