@extends('admin.layout.default')
@section('title', 'Edit Page')

@section('content')

<div class="row justify-content-between align-items-center">
    <div class="col-12">
        <h5 class="pages-title fs-2">Edit Page</h5>
        @include('admin.layout.breadcrumb')
    </div>
</div>

<div class="row mt-3">
    <div class="col-12">
        <div class="card border-0 box-shadow">
            <div class="card-body">

                <form action="{{ url('admin/pages/update/'.$page->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">

                    <!-- Page Title -->
                    <div class="col-md-6 mb-3">
                        <label>Page Title</label>
                        <input type="text" name="title" value="{{ $page->title }}" class="form-control">
                    </div>

                     <div class="col-md-6 mb-3">
                            <label>Type</label>
                            <select name="type" class="form-control">
                                <option value="page">Page</option>
                                <option value="blog">Blog</option>
                                <option value="landing">Landing</option>
                            </select>
                        </div>

                </div>

                <hr>

                <!-- Sections -->
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5>Sections</h5>
                    <button type="button" class="btn btn-success btn-sm" onclick="addSection()">
                        + Add Section
                    </button>
                </div>

                <div id="sections">

                    @foreach($page->sections as $i => $section)
                    <div class="card p-3 mb-3">

                        <div class="row">

                            <div class="col-md-6 mb-2">
                                <label>Section Title</label>
                                <input type="text" name="sections[{{ $i }}][title]" value="{{ $section->title }}" class="form-control">
                            </div>

                            <div class="col-md-6 mb-2">
                                <label>Image</label>
                                <input type="file" name="sections[{{ $i }}][image]" class="form-control">
                                
                                @if($section->image)
                                    <div class="mt-2">
                                        <img src="{{ asset('uploads/sections/'.$section->image) }}" width="80">
                                    </div>
                                @endif
                            </div>

                            <div class="col-12 mb-2">
                                <label>Description</label>
                                <textarea name="sections[{{ $i }}][description]" class="form-control">{{ $section->description }}</textarea>
                            </div>

                            <div class="col-md-6 mb-2">
                                <label>Image Position</label>
                                <select name="sections[{{ $i }}][image_position]" class="form-control">
                                    <option value="left" {{ $section->image_position=='left'?'selected':'' }}>Left</option>
                                    <option value="right" {{ $section->image_position=='right'?'selected':'' }}>Right</option>
                                </select>
                            </div>

                            <div class="col-md-6 d-flex align-items-end">
                                <button type="button" class="btn btn-danger w-100" onclick="this.closest('.card').remove()">
                                    Remove
                                </button>
                            </div>

                        </div>

                    </div>
                    @endforeach

                </div>

                <!-- Submit -->
                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-primary">
                        Update Page
                    </button>
                </div>

                </form>

            </div>
        </div>
    </div>
</div>


<script>
let count = {{ count($page->sections) }};

function addSection(){
    let html = `
    <div class="card p-3 mb-3">
        <div class="row">

            <div class="col-md-6 mb-2">
                <label>Section Title</label>
                <input type="text" name="sections[${count}][title]" class="form-control" placeholder="Section Title">
            </div>

            <div class="col-md-6 mb-2">
                <label>Image</label>
                <input type="file" name="sections[${count}][image]" class="form-control">
            </div>

            <div class="col-12 mb-2">
                <label>Description</label>
                <textarea name="sections[${count}][description]" class="form-control"></textarea>
            </div>

            <div class="col-md-6 mb-2">
                <label>Image Position</label>
                <select name="sections[${count}][image_position]" class="form-control">
                    <option value="left">Left</option>
                    <option value="right">Right</option>
                </select>
            </div>

            <div class="col-md-6 d-flex align-items-end">
                <button type="button" class="btn btn-danger w-100" onclick="this.closest('.card').remove()">
                    Remove
                </button>
            </div>

        </div>
    </div>
    `;

    document.getElementById('sections').insertAdjacentHTML('beforeend', html);
    count++;
}
</script>
@endsection