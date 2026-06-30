@extends('admin.layout.default')

@section('title', 'Edit Product')

@section('style')
<link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.4/summernote.css" rel="stylesheet">
@endsection

@section('content')

<div class="row justify-content-between align-items-center mb-3">
    <div class="col-md-6">
        <h5 class="pages-title fs-2">Edit Product</h5>
        @include('admin.layout.breadcrumb')
    </div>

    <div class="col-md-6 text-md-end mt-2 mt-md-0">
        <a href="{{ url('admin/products/gallery/' . $product->id) }}" class="btn btn-info">
            <i class="fa fa-images me-1"></i> Manage Gallery
        </a>
    </div>
</div>

<div class="row">
    <div class="col-12">

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">

                <form method="POST"
                      action="{{ url('admin/products/update-'.$product->slug) }}"
                      enctype="multipart/form-data">

                    @csrf

                    {{-- ================= BASIC INFO ================= --}}
                    <div class="mb-3">
                        <h6 class="text-primary mb-3">Basic Information</h6>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Category</label>
                                <select name="category_id" class="form-control">
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}"
                                            {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Product Name</label>
                                <input type="text"
                                       name="name"
                                       value="{{ $product->name }}"
                                       class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Price</label>
                                <input type="text"
                                       name="price"
                                       value="{{ $product->price }}"
                                       class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Stock</label>
                                <input type="number"
                                       name="stock"
                                       value="{{ $product->stock }}"
                                       class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-control">
                                    <option value="1" {{ $product->status == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ $product->status == 0 ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>

                        </div>
                    </div>

                    <hr>

                    {{-- ================= IMAGE SECTION ================= --}}
                    <div class="mb-3">
                        <h6 class="text-primary mb-3">Product Image</h6>

                        <div class="row align-items-center">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Current Image</label><br>

                                @if($product->image)
                                    <img src="{{ asset('uploads/products/'.$product->image) }}"
                                         width="120"
                                         class="rounded border p-1">
                                @else
                                    <span class="text-muted">No Image</span>
                                @endif
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Change Image</label>
                                <input type="file" name="image" class="form-control">
                            </div>

                        </div>
                    </div>

                    <hr>

                    {{-- ================= DESCRIPTION ================= --}}
                    <div class="mb-3">
                        <h6 class="text-primary mb-3">Description</h6>

                         <textarea class="form-control"
                                      id="ckeditor"
                                      name="description"
                                      rows="10">{{ $product->description }}</textarea>
                       
                    </div>

                    {{-- ================= ACTION ================= --}}
                    <div class="text-end mt-4">
                        <a href="{{ url('admin/products') }}" class="btn btn-outline-danger">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save me-1"></i> Update Product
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

            height: 400,

            extraPlugins: 'uploadimage,image2',

            removePlugins: 'easyimage,cloudservices',

            allowedContent: true,

            autoParagraph: false,

            filebrowserUploadUrl: "{{ url('admin/editor/upload-image') }}?_token={{ csrf_token() }}",

            filebrowserUploadMethod: 'form',

            imageUploadUrl: "{{ url('admin/editor/upload-image') }}?_token={{ csrf_token() }}",

            // FULL TOOLBAR
            toolbar: [

                {
                    name: 'document',
                    items: [
                        'Source',
                        '-',
                        'Save',
                        'NewPage',
                        'Preview',
                        'Print'
                    ]
                },

                {
                    name: 'clipboard',
                    items: [
                        'Cut',
                        'Copy',
                        'Paste',
                        'PasteText',
                        'PasteFromWord',
                        '-',
                        'Undo',
                        'Redo'
                    ]
                },

                {
                    name: 'editing',
                    items: [
                        'Find',
                        'Replace',
                        '-',
                        'SelectAll'
                    ]
                },

                {
                    name: 'basicstyles',
                    items: [
                        'Bold',
                        'Italic',
                        'Underline',
                        'Strike',
                        'Subscript',
                        'Superscript',
                        '-',
                        'RemoveFormat'
                    ]
                },

                {
                    name: 'paragraph',
                    items: [
                        'NumberedList',
                        'BulletedList',
                        '-',
                        'Outdent',
                        'Indent',
                        '-',
                        'Blockquote',
                        '-',
                        'JustifyLeft',
                        'JustifyCenter',
                        'JustifyRight',
                        'JustifyBlock'
                    ]
                },

                {
                    name: 'links',
                    items: [
                        'Link',
                        'Unlink',
                        'Anchor'
                    ]
                },

                {
                    name: 'insert',
                    items: [
                        'Image',
                        'Table',
                        'HorizontalRule',
                        'SpecialChar',
                        'PageBreak',
                        'Iframe'
                    ]
                },

                {
                    name: 'styles',
                    items: [
                        'Styles',
                        'Format',
                        'Font',
                        'FontSize'
                    ]
                },

                {
                    name: 'colors',
                    items: [
                        'TextColor',
                        'BGColor'
                    ]
                },

                {
                    name: 'tools',
                    items: [
                        'Maximize',
                        'ShowBlocks'
                    ]
                }
            ]

        });
    </script>
@endsection