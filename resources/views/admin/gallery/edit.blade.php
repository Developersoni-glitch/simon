@extends('admin.layout.default')



@section('content')

<div class="row justify-content-between align-items-center">

    <div class="col-12">

        <h5 class="pages-title fs-2">
            Edit Gallery Image
        </h5>

        @include('admin.layout.breadcrumb')

    </div>

</div>

<div class="row mt-3">

    <div class="col-12">

        <div class="card border-0 box-shadow">

            <div class="card-body">

                <form action="{{ URL::to('/admin/gallery/update/'.$gallery->id) }}"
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

                                @foreach($categories as $category)

                                    <option value="{{ $category->id }}"
                                        {{ $gallery->category_id == $category->id ? 'selected' : '' }}>

                                        {{ $category->name }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <!-- OLD IMAGE -->
                        <div class="form-group mt-3">

                            <label class="form-label">
                                Current Image
                            </label>

                            <br>

                            <img src="{{ asset('uploads/gallery/'.$gallery->image) }}"
                                 width="150"
                                 class="rounded border">

                        </div>

                        <!-- NEW IMAGE -->
                        <div class="form-group mt-3">

                            <label class="form-label">
                                New Image
                            </label>

                            <input type="file"
                                   class="form-control"
                                   name="image">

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

                            Update

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection