@extends('admin.layout.default')
@section('title', 'Pages')

@php
use Illuminate\Support\Str;
@endphp

@section('content')

        <div class="row justify-content-between align-items-center">
            <div class="col-12 col-md-4">
                <h5 class="pages-title fs-2">Pages</h5>
                @include('admin.layout.breadcrumb')
            </div>
            <div class="col-12 col-md-8">
                <div class="d-flex justify-content-end">
                    <a href="{{ url('admin/pages/add') }}" class="btn-add">
                        <i class="fa-regular fa-plus mx-1"></i>Add
                    </a>
                </div>
            </div>
        </div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row mb-7">
    <div class="col-12">
        <div class="card border-0 mb-3">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered py-3 zero-configuration w-100">
                        <thead>
                            <tr class="fw-500">
                                <td></td>
                                <td>ID</td>
                                <td>Title</td>
                                <td>Type</td>
                                <td>Status</td>
                                <td>Created Date</td>
                                <td>Action</td>
                            </tr>
                        </thead>

                        <tbody id="tabledetails">
                            @forelse ($pages as $page)
                            <tr class="fs-7 row1" id="dataid{{$page->id}}" data-id="{{$page->id}}">
                                
                                <!-- Drag Icon (optional future use) -->
                                <td>
                                    <a tooltip="Move">
                                        <i class="fa-light fa-up-down-left-right mx-2"></i>
                                    </a>
                                </td>

                                <td>{{ $page->id }}</td>

                                <td>{{ Str::limit($page->title, 50) }}</td>

                                <td>{{ $page->type }}</td>

                                <td>
                                    @if($page->status == 1)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>

                                <td>
                                    {{ date('d M Y', strtotime($page->created_at)) }} <br>
                                    {{ date('h:i A', strtotime($page->created_at)) }}
                                </td>

                                <td>
                                    <a href="{{ url('admin/pages/edit/' . $page->id) }}" 
                                       class="btn btn-sm btn-info btn-size" tooltip="Edit">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>

                                    <a href="javascript:void(0)" 
                                       onclick="if(confirm('Are you sure?')){ window.location='{{ url('admin/pages/delete/' . $page->id) }}'; }" 
                                       class="btn btn-sm btn-danger btn-size" tooltip="Delete">
                                        <i class="fa-regular fa-trash"></i>
                                    </a>

                                    {{-- <a href="{{ url('admin/pages/show/' . $page->id) }}" 
                                       class="btn btn-sm btn-secondary btn-size" tooltip="View">
                                        <i class="fa-regular fa-eye"></i>
                                    </a> --}}
                                </td>

                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">No pages found.</td>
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