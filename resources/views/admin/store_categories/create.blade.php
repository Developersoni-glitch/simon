@extends('admin.layout.default')

@section('title', 'Add Category')

@section('content')

<div class="row justify-content-between align-items-center">
    <div class="col-12">
        <h5 class="pages-title fs-2">Add Category</h5>
        @include('admin.layout.breadcrumb')
    </div>
</div>

<div class="row mt-3">
    <div class="col-12">
        <div class="card border-0 box-shadow">
            <div class="card-body">

                <form method="POST" action="{{ url('admin/categories/store') }}">
                    @csrf
                    @error('name')
    <span class="text-danger">{{ $message }}</span>
@enderror

                    <div class="row">

                        <!-- Name -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <!-- Description -->
                        <div class="col-12 mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="4"></textarea>
                        </div>

                    </div>

                    <!-- Buttons -->
                    <div class="text-end">
                        <a href="{{ url('admin/categories') }}" class="btn btn-danger m-1">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-success m-1">
                            <i class="fa fa-save me-1"></i> Save Category
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

@endsection