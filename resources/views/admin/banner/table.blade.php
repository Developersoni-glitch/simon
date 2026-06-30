<table class="table table-striped table-bordered py-3 zero-configuration w-100">
    <thead>
        <tr class="fw-500">
            <td></td>
            <td>{{ trans('labels.srno') }}</td>
            <td>{{ trans('labels.image') }}</td>
            <td>{{ trans('labels.created_date') }}</td>
            <td>{{ trans('labels.updated_date') }}</td>
            <td>{{ trans('labels.action') }}</td>
        </tr>
    </thead>
    <tbody id="tabledetails" data-url="{{url('admin/banners/reorder')}}">
        @php $i = 1; @endphp
        @foreach ($banners as $banner)
        <tr class="fs-7 row1" id="dataid{{$banner->id}}" data-id="{{$banner->id}}">
        <td><a tooltip="{{ trans('labels.move') }}"><i
                        class="fa-light fa-up-down-left-right mx-2"></i></a></td>
            <td>@php echo $i++; @endphp</td>
            <td>
    <img src="{{ asset('uploads/banners/' . $banner->banner_image) }}"
         class="img-fluid rounded hw-50 object-fit-cover"
         alt="">
</td>
            </td>
            <td>{{ $banner->created_at ? $banner->created_at->format('d M Y') : '' }}<br>
                {{ $banner->created_at ? $banner->created_at->format('H:i') : '' }}

            </td>
            <td>{{ $banner->updated_at ? $banner->updated_at->format('d M Y') : '' }}<br>
                {{ $banner->updated_at ? $banner->updated_at->format('H:i') : '' }}

            </td>
            <td>
            <a href="{{ url('admin/banners/edit/' . $banner->id) }}" class="btn btn-sm btn-info btn-size" tooltip="{{trans('labels.edit')}}"><i class="fa-regular fa-pen-to-square"></i></a>
                <a href="javascript:void(0)" @if (env('Environment')=='sendbox' ) onclick="myFunction()" @else onclick="deletedata('{{ url('admin/banners/delete/' . $banner->id) }}')" @endif class="btn btn-sm btn-danger btn-size" tooltip="{{trans('labels.delete')}}"> <i class="fa-regular fa-trash"></i></a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
