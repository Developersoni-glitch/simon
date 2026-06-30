@php
    if (Auth::user()->type == 4) {
        $role_id = Auth::user()->role_id;
        $vendor_id = Auth::user()->vendor_id;
    } else {
        $role_id = '';
        $vendor_id = Auth::user()->id;
    }
    $user = App\Models\User::where('id', $vendor_id)->first();
@endphp
<ul class="navbar-nav mx-3">
    <li class="nav-item fs-7 {{ helper::check_menu($role_id, 'role_dashboard') == 1 ? 'd-block' : 'd-none' }}">
        <a class="nav-link d-flex align-items-center  {{ request()->is('admin/dashboard') ? 'active' : '' }}"
            aria-current="page" href="{{ URL::to('admin/dashboard') }}">
            <span class="{{ request()->is('admin/dashboard') ? 'sidebariconbox' : 'sidebariconbox1' }}">
                <!-- <i class="fa-solid fa-house-user"></i> -->
                <i class="fa-solid fa-desktop"></i>
            </span>
            <span class="px-2">{{ trans('labels.dashboard') }}</span>
        </a>
    </li>

    {{-- landing Page --}}
    <li class="nav-item mt-3">
        <h6 class="text-dark fw-500 mb-2 fs-7 text-uppercase mx-3">{{ trans('labels.landing_page') }}</h6>
    </li>

    {{-- <li class="nav-item mb-2 fs-7 {{ helper::check_menu($role_id, 'role_pages') == 1 ? 'd-block' : 'd-none' }}">
        <a class="nav-link d-flex align-items-center {{ request()->is('admin/pages*') ? 'active' : '' }}"
            aria-current="page" href="{{ URL::to('/admin/pages') }}">
            <span class="{{ request()->is('admin/pages*') ? 'sidebariconbox' : 'sidebariconbox1' }}">
                <i class="fa-regular fa-file-lines"></i>
            </span>
            <span class="px-2">Pages</span>
        </a>
    </li> --}}
    {{-- <li class="nav-item mb-2 fs-7">
        <a class="nav-link d-flex align-items-center {{ request()->is('admin/features*') ? 'active' : '' }}"
            aria-current="page" href="{{ URL::to('/admin/features') }}">
            <span class="{{ request()->is('admin/features') ? 'sidebariconbox' : 'sidebariconbox1' }}">
                <!-- <i class="fa-solid fa-list"></i> -->
                <i class="fa-solid fa-lightbulb"></i>
            </span>
            <span class="px-2">{{ trans('labels.features') }}</span>
        </a>
    </li> --}}


{{-- 

    <li class="nav-item mb-2 fs-7">
        <a class="nav-link d-flex align-items-center {{ request()->is('admin/banners*') ? 'active' : '' }}"
            href="{{ url('admin/banners') }}">

            <span class="{{ request()->is('admin/banners*') ? 'sidebariconbox' : 'sidebariconbox1' }}">
                <i class="fa-solid fa-bullhorn"></i>
            </span>

            <span class="px-2">
                {{ trans('labels.promotional_banners') }}
            </span>
        </a>
    </li> --}}
{{-- //new changes  --}}

    <li class="nav-item mb-2 fs-7">
    <a class="nav-link d-flex align-items-center {{ request()->is('admin/services*') ? 'active' : '' }}"
        aria-current="page" href="{{ url('admin/services') }}">

        <span class="{{ request()->is('admin/services*') ? 'sidebariconbox' : 'sidebariconbox1' }}">
            <i class="fa-solid fa-briefcase-medical"></i>
        </span>

        <span class="px-2">Services</span>
    </a>
</li>

<li class="nav-item mb-2 fs-7">
    <a class="nav-link d-flex align-items-center {{ request()->is('admin/appointments*') ? 'active' : '' }}"
        aria-current="page"
        href="{{ route('appointments.index') }}">

        <span class="{{ request()->is('admin/appointments*') ? 'sidebariconbox' : 'sidebariconbox1' }}">
            <i class="fa-solid fa-calendar-check"></i>
        </span>

        <span class="px-2">Appointments</span>
    </a>
</li>

<li class="nav-item mb-2 fs-7">
    <a class="nav-link d-flex align-items-center {{ request()->is('admin/business-hours*') ? 'active' : '' }}"
        href="{{ route('business-hours.index') }}">

        <span class="{{ request()->is('admin/business-hours*') ? 'sidebariconbox' : 'sidebariconbox1' }}">
            <i class="fa-solid fa-clock"></i>
        </span>

        <span class="px-2">Business Hours</span>
    </a>
</li>



<li class="nav-item mb-2 fs-7">
    <a class="nav-link d-flex align-items-center {{ request()->is('admin/teams*') ? 'active' : '' }}"
        aria-current="page" href="{{ url('admin/teams') }}">

        <span class="{{ request()->is('admin/teams*') ? 'sidebariconbox' : 'sidebariconbox1' }}">
            <i class="fa-solid fa-users"></i>
        </span>

        <span class="px-2">Teams</span>
    </a>
</li>


    {{-- <li class="nav-item mt-3">
        <h6 class="text-dark fw-500 mb-2 fs-7 text-uppercase mx-3">{{ trans('labels.product_system') }}</h6>
    </li>
    <li class="nav-item mb-2 fs-7 ">
        <a class="nav-link d-flex align-items-center {{ request()->is('admin/categories*') ? 'active' : '' }}"
            aria-current="page" href="{{ url('admin/categories') }}">
            <span class="{{ request()->is('admin/categories*') ? 'sidebariconbox' : 'sidebariconbox1' }}">
                <i class="fa-solid fa-layer-group"></i>
            </span>
            <span class="px-2">{{ trans('labels.categories') }}</span>
        </a>
    </li> --}}

    {{-- <li class="nav-item mb-2 fs-7 ">
        <a class="nav-link d-flex align-items-center {{ request()->is('admin/gallery*') ? 'active' : '' }}"
            aria-current="page" href="{{ url('admin/gallery') }}">
            <span class="{{ request()->is('admin/gallery*') ? 'sidebariconbox' : 'sidebariconbox1' }}">
                <i class="fa-solid fa-images"></i>
            </span>
            <span class="px-2">{{ trans('labels.gallery') }}</span>
        </a>
    </li> --}}

    {{-- <li class="nav-item mb-2 fs-7 ">
        <a class="nav-link d-flex align-items-center {{ request()->is('admin/products*') ? 'active' : '' }}"
            aria-current="page" href="{{ url('admin/products') }}">
            <span class="{{ request()->is('admin/products*') ? 'sidebariconbox' : 'sidebariconbox1' }}">
                <i class="fa-solid fa-box"></i>
            </span>
            <span class="px-2">{{ trans('labels.products') }}</span>
        </a>
    </li> --}}


    <li class="nav-item mt-3">
        <h6 class="text-dark fw-500 mb-2 fs-7 text-uppercase mx-3">{{ trans('labels.blogs') }}</h6>
    </li>
    <li class="nav-item mb-2 fs-7">
        <a class="nav-link d-flex align-items-center {{ request()->is('admin/blogs*') ? 'active' : '' }}"
            aria-current="page" href="{{ URL::to('/admin/blogs') }}">
            <span class="{{ request()->is('admin/blogs*') ? 'sidebariconbox' : 'sidebariconbox1' }}">
                <i class="fa-solid fa-blog"></i>
            </span>
            <span class="nav-text px-2">{{ trans('labels.blogs') }}</span>
            @if (env('Environment') == 'sendbox')
                <span class="badge badge bg-danger float-right mr-1 mt-1">{{ trans('labels.addon') }}</span>
            @endif
        </a>
    </li>


    <li class="nav-item mb-2 fs-7">
        <a class="nav-link d-flex align-items-center {{ request()->is('admin/faqs*') ? 'active' : '' }}"
            aria-current="page" href="{{ URL::to('/admin/faqs') }}">
            <span class="{{ request()->is('admin/faqs*') ? 'sidebariconbox' : 'sidebariconbox1' }}">
                <i class="fa-solid fa-question"></i>
            </span>
            <span class="px-2">{{ trans('labels.faqs') }}</span>
        </a>
    </li>
    <li class="nav-item mb-2 fs-7">
        <a class="nav-link d-flex align-items-center {{ request()->is('admin/testimonials*') ? 'active' : '' }}"
            aria-current="page" href="{{ URL::to('/admin/testimonials') }}">
            <span class="{{ request()->is('admin/testimonials*') ? 'sidebariconbox' : 'sidebariconbox1' }}">
                <!-- <i class="fa-solid fa-comment-dots"></i> -->
                <i class="fa-solid fa-star"></i>
            </span>
            <span class="px-2">{{ trans('labels.testimonials') }}</span>
        </a>
    </li>

    <li class="nav-item mb-2 fs-7">
        <a class="nav-link d-flex align-items-center {{ request()->is('admin/contact*') ? 'active' : '' }}"
            aria-current="page" href="{{ URL::to('/admin/contact') }}">
            <span class="{{ request()->is('admin/contact*') ? 'sidebariconbox' : 'sidebariconbox1' }}">
                <!-- <i class="fa-solid fa-comment-dots"></i> -->
                <i class="fa-solid fa-star"></i>
            </span>
            <span class="px-2">{{ trans('labels.contact') }}</span>
        </a>
    </li>









</ul>
