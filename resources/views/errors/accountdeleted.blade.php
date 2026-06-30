@extends('frontend.layouts.app')

@section('title', 'Account Unavailable')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 text-center">
            <i class="fas fa-exclamation-triangle fa-5x text-danger mb-4"></i>
            <h1 class="display-4 fw-bold mb-4">Account Unavailable</h1>
            <p class="lead mb-5">This account is temporarily unavailable or expired. Please contact support.</p>
            <a href="{{ url('/') }}" class="btn btn-primary btn-lg">Back to Home</a>
        </div>
    </div>
</div>
@endsection
