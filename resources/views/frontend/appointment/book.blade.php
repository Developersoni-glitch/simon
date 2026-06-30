@extends('frontend.layouts.app')

@section('title', 'Book Appointment')

@section('content')



    <div class="book-section" style="background:url('{{ asset('frontend/images/bookbg.png') }}');">
        <div class="container">

            <div class="row justify-content-center">
                <div class="col-lg-8">

                    <div class="booking-card">

                        <h2 class="booking-title">Book Appointment</h2>

                        <p class="booking-subtitle">
                            Complete the form below to schedule your appointment.
                        </p>

                        {{-- @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif --}}
                        <form action="{{ route('appointment.store') }}" method="POST">
                            @csrf

                            <div class="row">

                                <!-- Name -->
                                <div class="col-md-6 mb-3">
                                    {{-- <label class="form-label">Full Name</label> --}}
                                    <input type="text" name="patient_name" class="form-control"
                                        placeholder="Enter your full name" value="{{ old('patient_name') }}"
                                        pattern="[A-Za-z\s]+" title="Only letters allowed" required>
                                </div>

                                <!-- Phone -->
                                <div class="col-md-6 mb-3">
                                    {{-- <label class="form-label">Mobile Number</label> --}}

                                    <div class="input-group">
                                        <span class="input-group-text">CA +1</span>

                                        <input type="text" name="patient_phone" class="form-control" maxlength="10"
                                            pattern="[0-9]{10}" oninput="this.value=this.value.replace(/[^0-9]/g,'')"
                                            placeholder=" 4165551234" value="{{ old('patient_phone') }}" required>
                                    </div>
                                </div>

                                <!-- Email -->
                                <div class="col-md-12 mb-3">
                                    {{-- <label class="form-label">Email Address</label> --}}
                                    <input type="email" name="patient_email" class="form-control"
                                        placeholder="Enter your email address" value="{{ old('patient_email') }}" required>
                                </div>

                                <!-- Message -->
                                <div class="col-md-12 mb-4">
                                    {{-- <label class="form-label">Message</label> --}}
                                    <textarea name="notes" rows="5" class="form-control"
                                        placeholder="Tell us how we can help you or describe your requirements...">{{ old('notes') }}</textarea>
                                </div>

                                <!-- Button -->
                                <div class="col-md-12 text-center">
                                    <button type="submit" class="btn-book">
                                        Submit Request
                                    </button>
                                </div>
                            </div>
                        </form>

                    </div>

                </div>
            </div>

        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: "{{ session('success') }}"
                });
            });
        </script>
    @endif
@endsection
