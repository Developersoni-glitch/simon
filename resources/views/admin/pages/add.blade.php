@extends('admin.layout.default')
@section('title', 'Add Page')

@section('content')

<div class="row justify-content-between align-items-center">
    <div class="col-12">
        <h5 class="pages-title fs-2">Add Page</h5>
        @include('admin.layout.breadcrumb')
    </div>
</div>

<div class="row mt-3">
    <div class="col-12">
        <div class="card border-0 box-shadow">
            <div class="card-body">

                <form action="{{ url('admin/pages/save') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">

                        <!-- Page Title -->
                        <div class="col-md-6 mb-3">
                            <label>Page Title</label>
                            <input type="text" name="title" class="form-control">
                        </div>

                        <!-- Type -->
                        <div class="col-md-6 mb-3">
                            <label>Type</label>
                            <select name="type" class="form-control">
                                <option value="page">Page</option>
                                <option value="blog">Blog</option>
                                <option value="landing">Landing</option>
                            </select>
                        </div>

                        <!-- Meta Title -->
                        <div class="col-md-6 mb-3">
                            <label>Meta Title</label>
                            <input type="text" name="meta_title" class="form-control">
                        </div>

                        <!-- Status -->
                        <div class="col-md-6 mb-3">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        <!-- Meta Description -->
                        <div class="col-12 mb-3">
                            <label>Meta Description</label>
                            <textarea name="meta_description" class="form-control"></textarea>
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

                    <div id="sections"></div>

                    <!-- Submit -->
                    <div class="text-end mt-3">
                        <button type="submit" class="btn btn-primary">
                            Save Page
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>


<script>
let count = 0;

function addSection(){
    let html = `
    <div class="card p-3 mb-3">
        <input type="text" name="sections[${count}][title]" class="form-control mb-2" placeholder="Section Title">

        <textarea name="sections[${count}][description]" class="form-control mb-2" placeholder="Description"></textarea>

        <input type="file" name="sections[${count}][image]" class="form-control mb-2">

        <select name="sections[${count}][image_position]" class="form-control mb-2">
            <option value="left">Left</option>
            <option value="right">Right</option>
        </select>

        <button type="button" class="btn btn-danger" onclick="this.parentElement.remove()">Remove</button>
    </div>
    `;
    document.getElementById('sections').insertAdjacentHTML('beforeend', html);
    count++;
}
</script>
@endsection