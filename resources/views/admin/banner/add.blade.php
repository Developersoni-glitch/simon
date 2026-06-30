@extends('admin.layout.default')

@section('content')

<div class="row mb-3">
    <div class="col-12">
        <h5 class="pages-title fs-2">Add Banner</h5>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card border-0 box-shadow">
            <div class="card-body">

                {{-- Messages --}}
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

<form action="{{ url('admin/banners/store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- IMAGE --}}
                    <div class="mb-3">
                        <label>Banner Image</label>
                        <input type="file" name="banner_image" class="form-control" required>
                    </div>

                    {{-- PREVIEW --}}
                    <div class="mb-3">
                        <img id="preview" style="max-width:150px; display:none;">
                    </div>

                    {{-- BUTTON --}}
                    <div class="text-end">
                        <a href="{{ url('admin/banner') }}" class="btn btn-danger">Cancel</a>
                        <button type="submit" class="btn btn-success">Save</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

{{-- PREVIEW SCRIPT --}}
<script>
document.querySelector('input[name="image"]').addEventListener('change', function(e){
    let reader = new FileReader();
    reader.onload = function(){
        let preview = document.getElementById('preview');
        preview.src = reader.result;
        preview.style.display = 'block';
    }
    reader.readAsDataURL(e.target.files[0]);
});
</script>

@endsection