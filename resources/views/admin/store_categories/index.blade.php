@extends('admin.layout.default')
@section('title', 'Categories')

@section('content')

<div class="row justify-content-between align-items-center">
    <div class="col-12 col-md-4">
        <h5 class="pages-title fs-2">Categories</h5>
        @include('admin.layout.breadcrumb')
    </div>
    <div class="col-12 col-md-8">
        <div class="d-flex justify-content-end">
            <a href="{{ url('admin/categories/create') }}" class="btn-add">
                <i class="fa-regular fa-plus mx-1"></i>Add
            </a>
        </div>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@error('name')
    <span class="text-danger">{{ $message }}</span>
@enderror

<div class="row mb-7">
    <div class="col-12">
        <div class="card border-0 mb-3">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered py-3 zero-configuration w-100">
                        <thead>
                            <tr class="fw-500">
                                <td>ID</td>
                                <td>Name</td>
                                <td>Slug</td>
                                <td>Status</td>
                                <td>Action</td>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($categories as $category)
                            <tr class="fs-7">

                                <td>{{ $category->id }}</td>

                                <td>{{ $category->name }}</td>

                                <td>{{ $category->slug }}</td>

                                <td>
                                    @if($category->status == 1)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ url('admin/categories/edit/' . $category->id) }}" 
                                       class="btn btn-sm btn-info btn-size" tooltip="Edit">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>

                                    <a href="javascript:void(0)" 
                                       onclick="if(confirm('Are you sure?')){ window.location='{{ url('admin/categories/delete/' . $category->id) }}'; }" 
                                       class="btn btn-sm btn-danger btn-size" tooltip="Delete">
                                        <i class="fa-regular fa-trash"></i>
                                    </a>

                                    <a href="{{ url('admin/categories/status/' . $category->id) }}" 
                                       class="btn btn-sm btn-warning btn-size" tooltip="Toggle Status">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                </td>

                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">No categories found.</td>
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