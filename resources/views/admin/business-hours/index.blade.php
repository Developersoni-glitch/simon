@extends('admin.layout.default')

@section('title', 'Business Hours')

@section('content')

<div class="row justify-content-between align-items-center">
    <div class="col-12 col-md-4">
        <h5 class="pages-title fs-2">Business Hours</h5>
        @include('admin.layout.breadcrumb')
    </div>

    <div class="col-12 col-md-8">
        <div class="d-flex justify-content-end">
            <a href="{{ route('business-hours.create') }}"
               class="btn-add">
                <i class="fa-regular fa-plus mx-1"></i>
                Add Working Hour
            </a>
        </div>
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
                                <th>Day</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                        @forelse($hours as $hour)

                        <tr>

                            <td>{{ $hour->id }}</td>

                            <td>{{ $hour->day_name }}</td>

                            <td>
                                {{ date('h:i A',strtotime($hour->start_time)) }}
                            </td>

                            <td>
                                {{ date('h:i A',strtotime($hour->end_time)) }}
                            </td>

                            <td>
                                @if($hour->status == 1)
                                    <span class="badge bg-success">
                                        Active
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td>

                                <a href="{{ route('business-hours.edit',$hour->id) }}"
                                   class="btn btn-sm btn-info">
                                    <i class="fa-regular fa-pen-to-square"></i>
                                </a>

                                <a href="{{ route('business-hours.delete',$hour->id) }}"
                                   onclick="return confirm('Are you sure?')"
                                   class="btn btn-sm btn-danger">
                                    <i class="fa-regular fa-trash"></i>
                                </a>

                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="6" class="text-center">
                                No Business Hours Found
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