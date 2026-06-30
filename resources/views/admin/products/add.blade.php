@extends('admin.layout.default')

@section('title', 'Add Product')

@section('content')

    <div class="row justify-content-between align-items-center">
        <div class="col-12">
            <h5 class="pages-title fs-2">Add Product</h5>
            @include('admin.layout.breadcrumb')
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-12">
            <div class="card border-0 box-shadow">
                <div class="card-body">

                    <form method="POST" action="{{ url('admin/products/save') }}" enctype="multipart/form-data">

                        @csrf

                        <div class="row">

                            {{-- CATEGORY --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Category
                                    <span class="text-danger">*</span>
                                </label>

                                <select name="category_id" class="form-control" required>

                                    <option value="">Select Category</option>

                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->id }}">
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('category_id')
                                    <span class="text-danger">
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>

                            {{-- PRODUCT NAME --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Product Name
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="text" name="name" class="form-control" value="{{ old('name') }}"
                                    required>

                                @error('name')
                                    <span class="text-danger">
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>

                            {{-- STOCK --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Stock
                                </label>

                                <input type="number" name="stock" class="form-control" value="{{ old('stock') }}">

                                @error('stock')
                                    <span class="text-danger">
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>

                            {{-- PRICE --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Price
                                </label>

                                <input type="text" name="price" class="form-control" value="{{ old('price') }}">

                                @error('price')
                                    <span class="text-danger">
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>

                            {{-- IMAGE --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Main Image
                                </label>

                                <input type="file" name="image" class="form-control">

                                @error('image')
                                    <span class="text-danger">
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>

                            {{-- STATUS --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Status
                                </label>

                                <select name="status" class="form-control">

                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>

                                </select>
                            </div>

                            {{-- DESCRIPTION --}}
                            <div class="col-12 mb-3">

                                <label class="form-label">
                                    Description
                                </label>

                                <textarea class="form-control" id="ckeditor" name="description" rows="10">{{ old('description') }}</textarea>

                                @error('description')
                                    <span class="text-danger">
                                        {{ $message }}
                                    </span>
                                @enderror

                            </div>

                        </div>

                        {{-- BUTTONS --}}
                        <div class="text-end">

                            <a href="{{ url('admin/products') }}" class="btn btn-danger m-1">
                                Cancel
                            </a>

                            <button type="submit" class="btn btn-success m-1">

                                <i class="fa fa-save me-1"></i>
                                Save Product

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
