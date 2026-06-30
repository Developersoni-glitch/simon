@extends('admin.layout.default')

@section('content')
    <div class="row justify-content-between align-items-center">

        <div class="col-12 col-md-4">

            <h5 class="pages-title fs-2">
                Gallery Images
            </h5>

            @include('admin.layout.breadcrumb')

        </div>

        <div class="col-12 col-md-8">

            <div class="d-flex justify-content-end">

                <a href="{{ URL::to('admin/gallery/add') }}" class="btn-add">

                    <i class="fa-regular fa-plus mx-1"></i>
                    Add Images

                </a>

            </div>

        </div>

    </div>

    <div class="row mb-7">

        <div class="col-12">

            <div class="card border-0 mb-3">

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-striped table-bordered py-3 zero-configuration w-100">

                            <thead>

                                <tr class="fw-500">

                                    <td></td>

                                    <td>Sr No</td>

                                    <td>Category</td>

                                    <td>Image</td>

                                    <td>Created Date</td>

                                    <td>Updated Date</td>

                                    <td>Action</td>

                                </tr>

                            </thead>

                            <tbody id="tabledetails">

                                @php
                                    $i = 1;
                                @endphp

                                @foreach ($galleryImages as $image)
                                    <tr class="fs-7 row1" id="dataid{{ $image->id }}" data-id="{{ $image->id }}">

                                        <!-- REORDER -->
                                        <td>

                                            <a tooltip="Move">

                                                <i class="fa-light fa-up-down-left-right mx-2"></i>

                                            </a>

                                        </td>

                                        <!-- SR -->
                                        <td>

                                            {{ $i++ }}

                                        </td>

                                        <!-- CATEGORY -->
                                        <td>

                                            {{ $image->category->name ?? '' }}

                                        </td>

                                        <!-- IMAGE -->
                                        <td>

                                            <img src="{{ asset('uploads/gallery/' . $image->image) }}" width="100"
                                                class="rounded border">

                                        </td>

                                       <!-- CREATED -->
<td>

    {{ date('d M Y', strtotime($image->created_at)) }}

    <br>

    {{ date('h:i A', strtotime($image->created_at)) }}

</td>

<!-- UPDATED -->
<td>

    {{ date('d M Y', strtotime($image->updated_at)) }}

    <br>

    {{ date('h:i A', strtotime($image->updated_at)) }}

</td>

                                        <!-- ACTION -->
                                        <td>

                                            <a href="{{ URL::to('/admin/gallery/edit/' . $image->id) }}"
                                                class="btn btn-sm btn-info btn-size" tooltip="Edit">

                                                <i class="fa-regular fa-pen-to-square"></i>

                                            </a>

                                            <!-- DELETE -->
                                            <a href="javascript:void(0)"
                                                onclick="statusupdate('{{ URL::to('admin/gallery/delete/' . $image->id) }}')"
                                                class="btn btn-sm btn-danger btn-size" tooltip="Delete">

                                                <i class="fa-regular fa-trash"></i>

                                            </a>

                                        </td>

                                    </tr>
                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection
