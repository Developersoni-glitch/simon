@extends('admin.layout.default')

@section('title','Edit Business Hour')

@section('content')

<div class="row justify-content-between align-items-center">
    <div class="col-md-6">
        <h5 class="pages-title fs-2">
            Edit Business Hour
        </h5>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

@if($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="card">
    <div class="card-body">

        <form action="{{ route('business-hours.update',$businessHour->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">
                    Day
                </label>

                <select name="day_name"
                        class="form-control"
                        required>

                    <option value="">Select Day</option>

                    <option value="Monday"
                        {{ $businessHour->day_name == 'Monday' ? 'selected' : '' }}>
                        Monday
                    </option>

                    <option value="Tuesday"
                        {{ $businessHour->day_name == 'Tuesday' ? 'selected' : '' }}>
                        Tuesday
                    </option>

                    <option value="Wednesday"
                        {{ $businessHour->day_name == 'Wednesday' ? 'selected' : '' }}>
                        Wednesday
                    </option>

                    <option value="Thursday"
                        {{ $businessHour->day_name == 'Thursday' ? 'selected' : '' }}>
                        Thursday
                    </option>

                    <option value="Friday"
                        {{ $businessHour->day_name == 'Friday' ? 'selected' : '' }}>
                        Friday
                    </option>

                    <option value="Saturday"
                        {{ $businessHour->day_name == 'Saturday' ? 'selected' : '' }}>
                        Saturday
                    </option>

                    <option value="Sunday"
                        {{ $businessHour->day_name == 'Sunday' ? 'selected' : '' }}>
                        Sunday
                    </option>

                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Start Time
                </label>

                <input type="time"
                       name="start_time"
                       value="{{ $businessHour->start_time }}"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    End Time
                </label>

                <input type="time"
                       name="end_time"
                       value="{{ $businessHour->end_time }}"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Status
                </label>

                <select name="status"
                        class="form-control">

                    <option value="1"
                        {{ $businessHour->status == 1 ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="0"
                        {{ $businessHour->status == 0 ? 'selected' : '' }}>
                        Inactive
                    </option>

                </select>
            </div>

            <button type="submit"
                    class="btn btn-success">
                Update Business Hour
            </button>

            <a href="{{ route('business-hours.index') }}"
               class="btn btn-secondary">
                Back
            </a>

        </form>

    </div>
</div>

@endsection