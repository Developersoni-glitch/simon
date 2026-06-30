@extends('admin.layout.default')

@section('title', 'Appointments')

@section('content')

<div class="row justify-content-between align-items-center">
    <div class="col-12 col-md-4">
        <h5 class="pages-title fs-2">Appointments</h5>
        @include('admin.layout.breadcrumb')
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="row mb-7">
    <div class="col-12">
        <div class="card border-0">
            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-striped table-bordered zero-configuration w-100">

                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Service</th>
                            <th>Patient Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                        </thead>

                        <tbody>

                        @forelse($appointments as $appointment)

                        <tr>

                            <td>{{ $appointment->id }}</td>

                            <td>
                                {{ $appointment->service->page_title ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $appointment->patient_name }}
                            </td>

                            <td>
                                {{ $appointment->patient_email }}
                            </td>

                            <td>
                                {{ $appointment->patient_phone }}
                            </td>

                            <td>
                                {{ date('d M Y',strtotime($appointment->appointment_date)) }}
                            </td>

                            <td>
                                {{ date('h:i A',strtotime($appointment->appointment_time)) }}
                            </td>

                            <td>

                                @if($appointment->status == 'pending')
                                    <span class="badge bg-warning">
                                        Pending
                                    </span>

                                @elseif($appointment->status == 'confirmed')
                                    <span class="badge bg-success">
                                        Confirmed
                                    </span>

                                @elseif($appointment->status == 'completed')
                                    <span class="badge bg-primary">
                                        Completed
                                    </span>

                                @elseif($appointment->status == 'cancelled')
                                    <span class="badge bg-danger">
                                        Cancelled
                                    </span>

                                @endif

                            </td>

                            <td>

                                <div class="dropdown">

                                    <button
                                        class="btn btn-info btn-sm dropdown-toggle"
                                        data-bs-toggle="dropdown">

                                        Change Status

                                    </button>

                                    <ul class="dropdown-menu">

                                        <li>
                                            <a class="dropdown-item"
                                               href="{{ route('appointments.status',[$appointment->id,'confirmed']) }}">
                                                Confirm
                                            </a>
                                        </li>

                                        <li>
                                            <a class="dropdown-item"
                                               href="{{ route('appointments.status',[$appointment->id,'completed']) }}">
                                                Complete
                                            </a>
                                        </li>

                                        <li>
                                            <a class="dropdown-item"
                                               href="{{ route('appointments.status',[$appointment->id,'cancelled']) }}">
                                                Cancel
                                            </a>
                                        </li>

                                    </ul>

                                </div>

                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="9" class="text-center">
                                No Appointments Found
                            </td>
                        </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>
        </div>
    </div>
</div>

@endsection