@extends('admin.layout.default')

@section('title', 'Blogs')

@section('content')

<div class="row justify-content-between align-items-center">
    <div class="col-12 col-md-4">
        <h5 class="pages-title fs-2">Blogs</h5>
        @include('admin.layout.breadcrumb')
    </div>

    <div class="col-12 col-md-8">
        <div class="d-flex justify-content-end">
            <a href="{{ url('admin/blogs/add') }}" class="btn-add">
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
                                <td>Image</td>
                                <td>Created Date</td>
                                <td>Action</td>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($blogs as $blog)

                            <tr class="fs-7">

                                <!-- Drag Icon -->
                                <td>
                                    <a tooltip="Move">
                                        <i class="fa-light fa-up-down-left-right mx-2"></i>
                                    </a>
                                </td>

                                <td>{{ $blog->id }}</td>

                                <td>{{ \Illuminate\Support\Str::limit($blog->title, 50) }}</td>

                                <td>
                                    @if($blog->image)
                                        <img src="{{ asset('uploads/blog/' . $blog->image) }}"
                                             width="60"
                                             class="rounded">
                                    @else
                                        <span class="text-muted">No Image</span>
                                    @endif
                                </td>

                                <td>
                                    {{ date('d M Y', strtotime($blog->created_at)) }} <br>
                                    {{ date('h:i A', strtotime($blog->created_at)) }}
                                </td>

                                <td>

                                    <a href="{{ url('admin/blogs/edit/' . $blog->id) }}"
                                       class="btn btn-sm btn-info btn-size" tooltip="Edit">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>

                                    <a href="javascript:void(0)"
                                       onclick="if(confirm('Are you sure?')){ window.location='{{ url('admin/blogs/delete/' . $blog->id) }}'; }"
                                       class="btn btn-sm btn-danger btn-size" tooltip="Delete">
                                        <i class="fa-regular fa-trash"></i>
                                    </a>

                                </td>

                            </tr>

                            @empty
                            <tr>
                                <td colspan="6" class="text-center">No blogs found.</td>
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