@extends('admin.layout.default')

@section('title', 'Products')


@section('content')

    <div class="row justify-content-between align-items-center">
        <div class="col-12 col-md-4">
            <h5 class="pages-title fs-2">Products</h5>
            @include('admin.layout.breadcrumb')
        </div>
        <div class="col-12 col-md-8">
            <div class="d-flex justify-content-end">
                <a href="{{ url('admin/products/add') }}" class="btn-add">
                    <i class="fa-regular fa-plus mx-1"></i>Add
                </a>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success mt-2">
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
                                <tr class="fw-500">
                                    <td>ID</td>
                                    <td>Image</td>
                                    <td>Name</td>
                                    <td>Category</td>
                                 
                                    <td>Status</td>
                                    <td>Action</td>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($allProducts as $product)
                                    <tr class="fs-7">

                                        <td>{{ $product->id }}</td>

                                        <td>
                                            @if ($product->image)
                                                <img src="{{ asset('uploads/products/' . $product->image) }}" width="60"
                                                    class="rounded">
                                            @else
                                                -
                                            @endif
                                        </td>

                                        <td>{{ $product->name }}</td>

                                        <td>{{ $product->category->name ?? '-' }}</td>

                                        

                                        <td>
                                            @if ($product->status == 1)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </td>

                                        <td>

                                            {{-- EDIT --}}
                                            <a href="{{ url('admin/products/edit-' . $product->slug) }}"
                                                class="btn btn-primary" title="Edit Product">

                                                <i class="fa fa-edit"></i>

                                            </a>


                                            {{-- DELETE --}}
                                            <a href="javascript:void(0)"
                                                onclick="if(confirm('Delete this product?')){ window.location='{{ url('admin/products/delete-' . $product->slug) }}'; }"
                                                class="btn btn-danger" title="Delete Product">

                                                <i class="fa fa-trash"></i>

                                            </a>


                                            {{-- STATUS --}}
                                            <a href="{{ url('admin/products/status-' . $product->slug . '/' . $product->status == 1 ? 0 : 1) }}"
                                                class="btn btn-warning " title="Change Status">

                                                <i class="fa fa-refresh"></i>

                                            </a>


                                            {{-- GALLERY --}}
                                            <a href="{{ url('admin/products/gallery/' . $product->id) }}"
                                                class="btn btn-info " title="Manage Gallery">

                                                <i class="fa fa-images"></i>

                                            </a>

                                        </td>

                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No products found.</td>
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
