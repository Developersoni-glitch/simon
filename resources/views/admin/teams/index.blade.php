@extends('admin.layout.default')

@section('title', 'Team Members')

@section('content')

<div class="row justify-content-between align-items-center">
    <div class="col-12 col-md-4">
        <h5 class="pages-title fs-2">Team Members</h5>
        @include('admin.layout.breadcrumb')
    </div>

    <div class="col-12 col-md-8">
        <div class="d-flex justify-content-end">
            <a href="{{ route('teams.add') }}" class="btn-add">
                <i class="fa-regular fa-plus mx-1"></i>Add Team Members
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
        <div class="card border-0 mb-3">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-striped table-bordered py-3 zero-configuration w-100">

                        <thead>
                            <tr>
                                <td>ID</td>
                                <td>Full Name</td>
                                <td>Image</td>
                                <td>Designation</td>
                                <td>Status</td>
                                <td>Action</td>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($teams as $team)

                            <tr>

                                <td>{{ $team->id }}</td>

                                    <td>{{ $team->full_name }}</td>

                                    <td>
                                        @if($team->image)
                                            <img src="{{ asset('uploads/teams/'.$team->image) }}"
                                                width="60"
                                                class="rounded">
                                        @endif
                                    </td>

                                    <td>{{ $team->designation }}</td>

                                <td>
                                    @if($team->status == 1)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>

                                <td>

                                    <a href="{{ route('teams.edit',$team->id) }}"
                                       class="btn btn-sm btn-info">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>

                                    <a href="{{ route('teams.delete',$team->id) }}"
                                       onclick="return confirm('Are you sure?')"
                                       class="btn btn-sm btn-danger">
                                        <i class="fa-regular fa-trash"></i>
                                    </a>

                                </td>

                            </tr>

                            @empty

                            <tr>
                                <td colspan="6" class="text-center">
                                    No Teams Members Found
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