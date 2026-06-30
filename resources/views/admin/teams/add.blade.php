

@extends('admin.layout.default')

@section('title', 'Add Team Member')

@section('content')

<div class="row justify-content-between align-items-center">
    <div class="col-12">
        <h5 class="pages-title fs-2">Add Team Member</h5>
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

                <form action="{{ route('teams.save') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="row">

                        <!-- Full name -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label">
                                Full Name
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="full_name"
                                   class="form-control"
                                   value="{{ old('full_name') }}"
                                   required>
                        </div>

                        <!-- Bio -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label">
                                Bio
                            </label>

                            <textarea name="bio"
                                      id="ckeditor"
                                      class="form-control"
                                      rows="10">{{ old('bio') }}</textarea>
                        </div>

                        <!-- Image -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Image
                                <span class="text-danger">*</span>
                            </label>

                            <input type="file"
                                   name="image"
                                   class="form-control"
                                   accept="image/*"
                                   required>

                                   <small class="text-muted d-block mt-1">
                                    Recommended Size: 800 × 600 px (JPG, PNG, WEBP)
                                </small>
            
                        </div>

<div class="col-md-6 mb-3">
    <label class="form-label">
        Designation
        <span class="text-danger">*</span>
    </label>

    <input type="text"
           name="designation"
           class="form-control"
           value="{{ old('designation') }}"
           required>
</div>

<div class="col-md-6 mb-3">
    <label class="form-label">
        Experience
        <span class="text-danger">*</span>
    </label>

    <input type="text"
           name="experience"
           class="form-control"
           value="{{ old('experience') }}"
           placeholder="10+ Years Experience"
           required>
</div>





                        <!-- Image Alt -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Image Alt
                            </label>

                            <input type="text"
                                   name="image_alt"
                                   class="form-control"
                                   value="{{ old('image_alt') }}">
                        </div>

                        
                      

                        <!-- Status -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Status
                            </label>

                            <select name="status" class="form-control">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                    </div>

                    <div class="text-end">

                        <a href="{{ route('teams.index') }}"
                           class="btn btn-danger m-1">
                            Cancel
                        </a>

                        <button type="submit"
                                class="btn btn-primary m-1">

                            <i class="fa fa-save me-1"></i>
                          Save Team Member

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