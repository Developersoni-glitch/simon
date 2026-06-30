@extends('admin.layout.default')

@section('title', 'Product Gallery')

@section('content')

<style>
    .gallery-card {
        border-radius: 14px;
        overflow: hidden;
        transition: 0.3s;
        background: #fff;
    }

    .gallery-card:hover {
        transform: translateY(-5px);
        box-shadow: 0px 10px 25px rgba(0,0,0,0.12);
    }

    .gallery-image {
        height: 220px;
        width: 100%;
        object-fit: cover;
        transition: 0.3s;
    }

    .gallery-card:hover .gallery-image {
        transform: scale(1.03);
    }

    .upload-card {
        border-radius: 14px;
        overflow: hidden;
    }

    .custom-btn {
        border-radius: 10px;
        font-weight: 600;
    }

    .title-text {
        font-size: 15px;
        font-weight: 700;
        color: #222;
    }

    .size-text {
        font-size: 13px;
        color: #777;
    }

    .empty-box {
        padding: 80px 20px;
    }

    .badge-custom {
        background: #f1f3f7;
        color: #333;
        font-size: 12px;
        padding: 6px 10px;
        border-radius: 20px;
    }
</style>


<div class="row justify-content-between align-items-center mb-4">

    <div class="col-md-6">
        <h3 class="fw-bold mb-1">
            Product Gallery
        </h3>

        @include('admin.layout.breadcrumb')
    </div>

    <div class="col-md-6 text-md-end mt-3 mt-md-0">

        <a href="{{ url('admin/products') }}"
           class="btn btn-dark custom-btn px-4">

            <i class="fa fa-arrow-left me-1"></i>
            Back To Products

        </a>

    </div>

</div>



{{-- SUCCESS MESSAGE --}}
@if(session('success'))

<div class="alert alert-success alert-dismissible fade show">

    <strong>Success!</strong>
    {{ session('success') }}

    <button type="button"
            class="btn-close"
            data-bs-dismiss="alert"></button>

</div>

@endif



<div class="row">

    {{-- UPLOAD SECTION --}}
    <div class="col-12">

        <div class="card border-0 shadow-sm upload-card mb-4">

            <div class="card-header bg-white border-0 py-3">

                <h5 class="mb-0 fw-bold">
                    <i class="fa fa-upload me-2 text-success"></i>
                    Upload Product Images
                </h5>

            </div>

            <div class="card-body">

                <form method="POST"
                      action="{{ url('admin/products/storeimages') }}"
                      enctype="multipart/form-data">

                    @csrf

                    <input type="hidden"
                           name="product_id"
                           value="{{ $product->id }}">

                    <div class="row align-items-end">

                        {{-- IMAGE --}}
                        <div class="col-lg-4 mb-3">

                            <label class="form-label fw-semibold">
                                Select Images
                            </label>

                            <input type="file"
                                   name="images[]"
                                   multiple
                                   class="form-control">

                        </div>


                        {{-- TITLE --}}
                        <div class="col-lg-3 mb-3">

                            <label class="form-label fw-semibold">
                                Image Title
                            </label>

                            <input type="text"
                                   name="title[]"
                                   class="form-control"
                                   placeholder="Enter image title">

                        </div>


                        {{-- SIZE --}}
                        <div class="col-lg-3 mb-3">

                            <label class="form-label fw-semibold">
                                Image Size
                            </label>

                            <input type="text"
                                   name="size[]"
                                   class="form-control"
                                   placeholder="Ex: 500x500">

                        </div>


                        {{-- BUTTON --}}
                        <div class="col-lg-2 mb-3">

                            <button type="submit"
                                    class="btn btn-success custom-btn w-100">

                                <i class="fa fa-cloud-upload me-1"></i>
                                Upload

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>



    {{-- GALLERY --}}
    <div class="col-12">

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white border-0 py-3">

                <div class="d-flex justify-content-between align-items-center">

                    <h5 class="mb-0 fw-bold">
                        <i class="fa fa-image me-2 text-primary"></i>
                        Gallery Images
                    </h5>

                    <span class="badge-custom">

                        Total :
                        {{ $product->images->count() }}

                    </span>

                </div>

            </div>

            <div class="card-body">

                <div class="row">

                    @forelse($product->images as $img)

                    <div class="col-xl-3 col-lg-4 col-md-6 mb-4">

                        <div class="gallery-card shadow-sm h-100">

                            {{-- IMAGE --}}
                            <div class="position-relative overflow-hidden">

                                <img src="{{ asset('uploads/products/'.$img->image) }}"
                                     class="gallery-image">

                            </div>


                            {{-- CONTENT --}}
                            <div class="p-3">

                                {{-- TITLE --}}
                                <h6 class="title-text mb-2">

                                    {{ $img->title ?? 'No Title' }}

                                </h6>


                                {{-- SIZE --}}
                                <p class="size-text mb-3">

                                    <i class="fa fa-expand me-1"></i>

                                    Size :
                                    {{ $img->size ?? 'N/A' }}

                                </p>


                                {{-- BUTTONS --}}
                                <div class="d-flex gap-2">

                                    {{-- EDIT --}}
                                    <a href="{{ url('admin/products/editimage/'.$img->id) }}"
                                       class="btn btn-primary btn-sm custom-btn w-50">

                                        <i class="fa fa-edit"></i>

                                    </a>


                                    {{-- DELETE --}}
                                    <a href="javascript:void(0)"
                                       onclick="if(confirm('Delete this image?')){ window.location='{{ url('admin/products/deleteimage/'.$img->id) }}'; }"
                                       class="btn btn-danger btn-sm custom-btn w-50">

                                        <i class="fa fa-trash"></i>

                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>

                    @empty

                    <div class="col-12">

                        <div class="text-center empty-box">

                            <img src="https://cdn-icons-png.flaticon.com/512/7486/7486740.png"
                                 style="width:120px; opacity:0.5;">

                            <h5 class="mt-4 text-muted">
                                No Images Found
                            </h5>

                            <p class="text-muted">
                                Upload product images to display them here.
                            </p>

                        </div>

                    </div>

                    @endforelse

                </div>

            </div>

        </div>

    </div>

</div>

@endsection