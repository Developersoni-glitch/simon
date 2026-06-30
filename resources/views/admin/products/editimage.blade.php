@extends('admin.layout.default')

@section('title', 'Edit Product Image')

@section('content')

<div class="row">
    <div class="col-md-8 mx-auto">

        <div class="card border-0 shadow">

            <div class="card-header bg-white">
                <h5 class="mb-0">
                    Edit Product Image
                </h5>
            </div>

            <div class="card-body">

                <form method="POST"
                      action="{{ url('admin/products/updateimage/'.$image->id) }}"
                      enctype="multipart/form-data">

                    @csrf

                    <!-- OLD IMAGE -->
                    <div class="mb-3 text-center">

                        <img src="{{ asset('uploads/products/'.$image->image) }}"
                             style="height:200px;
                                    width:200px;
                                    object-fit:cover;
                                    border-radius:10px;">

                    </div>

                    <!-- TITLE -->
                    <div class="mb-3">

                        <label class="form-label fw-bold">
                            Title
                        </label>

                        <input type="text"
                               name="title"
                               class="form-control"
                               value="{{ $image->title }}">

                    </div>

                    <!-- SIZE -->
                    <div class="mb-3">

                        <label class="form-label fw-bold">
                            Size
                        </label>

                        <input type="text"
                               name="size"
                               class="form-control"
                               value="{{ $image->size }}">

                    </div>

                    <!-- IMAGE -->
                    <div class="mb-3">

                        <label class="form-label fw-bold">
                            Change Image
                        </label>

                        <input type="file"
                               name="image"
                               class="form-control">

                    </div>

                    <!-- BUTTON -->
                    <div class="text-end">

                        <a href="{{ url()->previous() }}"
                           class="btn btn-secondary">

                            Back

                        </a>

                        <button type="submit"
                                class="btn btn-success">

                            Update Image

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>
</div>

@endsection