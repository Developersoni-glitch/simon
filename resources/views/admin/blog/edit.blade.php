@extends('admin.layout.default')

@section('title', 'Edit Blog')

@section('content')

<div class="row justify-content-between align-items-center">
    <div class="col-12">
        <h5 class="pages-title fs-2">Edit Blog</h5>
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

                <form action="{{ url('admin/blogs/update/' . $blog->id) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="row">

                        <!-- Title -->
                        <div class="col-md-12 mb-3">

                            <label class="form-label">
                                Title
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="title"
                                   class="form-control"
                                   value="{{ $blog->title }}"
                                   required>

                        </div>

                        <!-- Description -->
                        <div class="col-md-12 mb-3">

                            <label class="form-label">
                                Description
                            </label>

                            <textarea name="description"
                                      id="ckeditor"
                                      class="form-control"
                                      rows="10">{{ $blog->description }}</textarea>

                        </div>

                        <!-- Current Image -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Current Image
                            </label>

                            <br>

                            @if($blog->image)

                                <img src="{{ asset('uploads/blog/' . $blog->image) }}"
                                     width="120"
                                     class="rounded">

                            @else

                                <span class="text-muted">
                                    No Image
                                </span>

                            @endif

                        </div>

                        <!-- New Image -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Change Image
                            </label>

                            <input type="file"
                                   name="image"
                                   class="form-control"
                                   accept="image/*">

                        </div>
                        <!-- Image Alt -->
<div class="col-md-6 mb-3">

    <label class="form-label">
        Image Alt
    </label>

    <input type="text"
           name="image_alt"
           class="form-control"
           value="{{ $blog->image_alt }}">

</div>

<!-- Meta Title -->
<div class="col-md-12 mb-3">

    <label class="form-label">
        Meta Title
    </label>

    <input type="text"
           name="meta_title"
           class="form-control"
           value="{{ $blog->meta_title }}">

</div>

<!-- Meta Description -->
<div class="col-md-12 mb-3">

    <label class="form-label">
        Meta Description
    </label>

    <textarea name="meta_description"
              class="form-control"
              rows="4">{{ $blog->meta_description }}</textarea>

</div>

                    </div>

                    <!-- Buttons -->
                    <div class="text-end">

                        <a href="{{ url('admin/blogs') }}"
                           class="btn btn-danger m-1">
                            Cancel
                        </a>

                        <button type="submit"
                                class="btn btn-primary m-1">

                            <i class="fa fa-save me-1"></i>
                            Update Blog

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