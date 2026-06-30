@extends('admin.layout.default')

@section('title', 'Edit Category')

@section('content')

<div class="row justify-content-between align-items-center">
    <div class="col-12">
        <h5 class="pages-title fs-2">Edit Category</h5>
        @include('admin.layout.breadcrumb')
    </div>
</div>

<div class="row mt-3">
    <div class="col-12">
        <div class="card border-0 box-shadow">
            <div class="card-body">

                <form method="POST" action="{{ url('admin/categories/update/'.$category->id) }}">
                    @csrf

                    <div class="row">

                        <!-- Name -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category Name <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="name"
                                   value="{{ $category->name }}"
                                   class="form-control">
                        </div>

                        <!-- Status -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control">
                                <option value="1" {{ $category->status == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ $category->status == 0 ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>

                        <!-- Description -->
                        <div class="col-12 mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description"
                                      class="form-control"
                                      rows="4">{{ $category->description }}</textarea>
                        </div>

                    </div>

                    <!-- Buttons -->
                    <div class="text-end">
                        <a href="{{ url('admin/categories') }}" class="btn btn-danger m-1">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-primary m-1">
                            <i class="fa fa-save me-1"></i> Update Category
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

@endsection