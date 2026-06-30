@extends('admin.layout.default')

@section('title', 'Edit Service')

@section('content')

    <div class="row justify-content-between align-items-center">
        <div class="col-12">
            <h5 class="pages-title fs-2">Edit Service</h5>
            @include('admin.layout.breadcrumb')
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-12">
            <div class="card border-0 box-shadow">
                <div class="card-body">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('services.update', $service->id) }}" method="POST" enctype="multipart/form-data">

                        @csrf

                        <div class="row">

                            <!-- Page Title -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label">
                                    Page Title
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="text" name="page_title" class="form-control"
                                    value="{{ old('page_title', $service->page_title) }}" required>
                            </div>

                            <div class="row">

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">
                                        Duration (Minutes)
                                    </label>

                                    <input type="number" name="duration" class="form-control"
                                        value="{{ old('duration', $service->duration) }}" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">
                                        Price
                                    </label>

                                    <input type="number" step="0.01" name="price" class="form-control"
                                        value="{{ old('price', $service->price) }}">
                                </div>

                            </div>

                            <!-- Content -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label">
                                    Content
                                </label>

                                <textarea name="content" id="ckeditor" class="form-control" rows="10">{{ old('content', $service->content) }}</textarea>
                            </div>

                            <!-- Current Image -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Current Image
                                </label>
                                <br>

                                @if ($service->image)
                                    <img src="{{ asset('uploads/services/' . $service->image) }}" width="120"
                                        class="rounded">
                                @endif
                            </div>

                            <!-- Change Image -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Change Image
                                </label>

                                <input type="file" name="image" class="form-control" accept="image/*">


                                <small class="text-muted d-block mt-1">
                                    Recommended Size: 800 × 600 px (JPG, PNG, WEBP)
                                </small>

                            </div>

                            <!-- Image Alt -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Image Alt
                                </label>

                                <input type="text" name="image_alt" class="form-control"
                                    value="{{ old('image_alt', $service->image_alt) }}">
                            </div>

                            <!-- Meta Title -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label">
                                    Meta Title
                                </label>

                                <input type="text" name="meta_title" class="form-control"
                                    value="{{ old('meta_title', $service->meta_title) }}">
                            </div>

                            <!-- Meta Description -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label">
                                    Meta Description
                                </label>

                                <textarea name="meta_description" class="form-control" rows="4">{{ old('meta_description', $service->meta_description) }}</textarea>

                            </div>
                        </div>

                        <!-- Status -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Status
                            </label>

                            <select name="status" class="form-control">
                                <option value="1" {{ $service->status == 1 ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="0" {{ $service->status == 0 ? 'selected' : '' }}>
                                    Inactive
                                </option>
                            </select>
                        </div>

                </div>

                <div class="text-end">

                    <a href="{{ route('services.index') }}" class="btn btn-danger m-1">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary m-1">

                        <i class="fa fa-save me-1"></i>
                        Update Service

                    </button>

                </div>

                </form>

            </div>
        </div>
    </div>
    </div>

@endsection

@section('scripts')

    <script src="https://cdn.ckeditor.com/4.22.1/full-all/ckeditor.js"></script>

    <script>
        CKEDITOR.replace('ckeditor', {
            height: 300
        });
    </script>

@endsection




































{{-- @extends('admin.layout.default')

@section('content')

<div class="container-fluid">
    <h3>Edit Service</h3>
</div>


<form action="{{ route('services.update',$service->id) }}"
      method="POST"
      enctype="multipart/form-data">
    @csrf
    

    <div class="form-group mb-3">
        <label>Page Title</label>
        <input type="text" name="page_title" class="form-control">
    </div>

    <div class="form-group mb-3">
        <label>Image</label>
        <input type="file" name="image" class="form-control">
    </div>
    

    <div class="form-group mb-3">
        <label>Image Alt</label>
        <input type="text" name="image_alt" class="form-control">
    </div>

    <div class="form-group mb-3">
        <label>Meta Title</label>
        <input type="text" name="meta_title" class="form-control">
    </div>

    <div class="form-group mb-3">
        <label>Meta Description</label>
        <textarea name="meta_description" class="form-control"></textarea>
    </div>

    <div class="form-group mb-3">
        <label>Content</label>
        <textarea name="content" class="form-control"></textarea>
    </div>

    <div class="form-group mb-3">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="1">Active</option>
            <option value="0">Inactive</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">
        udate Service
    </button>

</form>

@endsection --}}
