@extends('admin.layout.default')



@section('content')

<div class="row justify-content-between align-items-center">

    <div class="col-12">

        <h5 class="pages-title fs-2">
            Add Gallery Images
        </h5>

        @include('admin.layout.breadcrumb')

    </div>

</div>

<div class="row mt-3">

    <div class="col-12">

        <div class="card border-0 box-shadow">

            <div class="card-body">

                <form action="{{ URL::to('/admin/gallery/store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="row">

                        <!-- CATEGORY -->
                        <div class="form-group">

                            <label class="form-label">
                                Category
                                <span class="text-danger">*</span>
                            </label>

                            <select name="category_id"
                                    class="form-control"
                                    required>

                                <option value="">
                                    Select Category
                                </option>

                                @foreach($categories as $category)

                                    <option value="{{ $category->id }}">

                                        {{ $category->name }}

                                    </option>

                                @endforeach

                            </select>

                            @error('category_id')

                                <span class="text-danger">
                                    {{ $message }}
                                </span>

                            @enderror

                        </div>

                        <!-- IMAGE -->
                        <div class="form-group mt-3">

                            <label class="form-label">
                                Gallery Images
                                <span class="text-danger">*</span>
                            </label>

                            <input type="file"
                                   class="form-control"
                                   name="image[]"
                                   multiple
                                   required>

                            @error('image')

                                <span class="text-danger">
                                    {{ $message }}
                                </span>

                            @enderror

                        </div>

                    </div>

                    <!-- BUTTON -->
                    <div class="form-group text-end mt-4">

                        <a href="{{ URL::to('admin/gallery') }}"
                           class="btn btn-danger btn-cancel m-1">

                            Cancel

                        </a>

                        <button type="submit"
                                class="btn btn-success btn-succes m-1">

                            Save

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection