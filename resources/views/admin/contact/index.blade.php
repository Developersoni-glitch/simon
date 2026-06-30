@extends('admin.layout.default')

@section('title', 'Contact Enquiries')

@section('content')

<div class="row justify-content-between align-items-center">

    <div class="col-12 col-md-4">

        <h5 class="pages-title fs-2">
            Contact Enquiries
        </h5>

        @include('admin.layout.breadcrumb')

    </div>

</div>


@if (session('success'))

    <div class="alert alert-success">
        {{ session('success') }}
    </div>

@endif


<div class="row mb-7">

    <div class="col-12">

        <div class="card border-0 mb-3">

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-striped table-bordered py-3 zero-configuration w-100">

                        <thead>

                            <tr class="fw-500">

                                <td></td>

                                <td>ID</td>

                                <td>Name</td>

                                <td>Email</td>

                                <td>Mobile</td>

                                <td>Requirement</td>

                                <td>Message</td>

                                <td>Created Date</td>

                                <td>Action</td>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($contacts as $contact)

                            <tr class="fs-7">

                                <!-- Drag Icon -->
                                <td>
                                    <a tooltip="Move">
                                        <i class="fa-light fa-up-down-left-right mx-2"></i>
                                    </a>
                                </td>

                                <!-- ID -->
                                <td>
                                    {{ $contact->id }}
                                </td>

                                <!-- Name -->
                                <td>
                                    {{ $contact->name }}
                                </td>

                                <!-- Email -->
                                <td>
                                    {{ $contact->email }}
                                </td>

                                <!-- Mobile -->
                                <td>
                                    {{ $contact->mobile }}
                                </td>

                                <!-- Requirement -->
                                <td>
                                    {{ $contact->requirement }}
                                </td>

                                <!-- Message -->
                                <td style="max-width:250px; white-space:normal;">
                                    {{ \Illuminate\Support\Str::limit($contact->message, 120) }}
                                </td>

                                <!-- Created Date -->
                                <td>

                                    {{ date('d M Y', strtotime($contact->created_at)) }}
                                    <br>

                                    {{ date('h:i A', strtotime($contact->created_at)) }}

                                </td>

                                <!-- Action -->
                                <td>

                                    <a href="javascript:void(0)"
                                       onclick="if(confirm('Are you sure?')){ window.location='{{ url('admin/contact/delete/' . $contact->id) }}'; }"
                                       class="btn btn-sm btn-danger btn-size"
                                       tooltip="Delete">

                                        <i class="fa-regular fa-trash"></i>

                                    </a>

                                </td>

                            </tr>

                            @empty

                            <tr>

                                <td colspan="9" class="text-center">
                                    No Contact Enquiries Found.
                                </td>

                            </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection