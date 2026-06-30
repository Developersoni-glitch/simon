<?php
    if (Auth::user()->type == 4) {
        $role_id = Auth::user()->role_id;
        $vendor_id = Auth::user()->vendor_id;
    } else {
        $role_id = '';
        $vendor_id = Auth::user()->id;
    }
    $user = App\Models\User::where('id', $vendor_id)->first();
?>
<ul class="navbar-nav mx-3">
    <li class="nav-item fs-7 <?php echo e(helper::check_menu($role_id, 'role_dashboard') == 1 ? 'd-block' : 'd-none'); ?>">
        <a class="nav-link d-flex align-items-center  <?php echo e(request()->is('admin/dashboard') ? 'active' : ''); ?>"
            aria-current="page" href="<?php echo e(URL::to('admin/dashboard')); ?>">
            <span class="<?php echo e(request()->is('admin/dashboard') ? 'sidebariconbox' : 'sidebariconbox1'); ?>">
                <!-- <i class="fa-solid fa-house-user"></i> -->
                <i class="fa-solid fa-desktop"></i>
            </span>
            <span class="px-2"><?php echo e(trans('labels.dashboard')); ?></span>
        </a>
    </li>

    
    <li class="nav-item mt-3">
        <h6 class="text-dark fw-500 mb-2 fs-7 text-uppercase mx-3"><?php echo e(trans('labels.landing_page')); ?></h6>
    </li>

    
    





    <li class="nav-item mb-2 fs-7">
    <a class="nav-link d-flex align-items-center <?php echo e(request()->is('admin/services*') ? 'active' : ''); ?>"
        aria-current="page" href="<?php echo e(url('admin/services')); ?>">

        <span class="<?php echo e(request()->is('admin/services*') ? 'sidebariconbox' : 'sidebariconbox1'); ?>">
            <i class="fa-solid fa-briefcase-medical"></i>
        </span>

        <span class="px-2">Services</span>
    </a>
</li>

<li class="nav-item mb-2 fs-7">
    <a class="nav-link d-flex align-items-center <?php echo e(request()->is('admin/appointments*') ? 'active' : ''); ?>"
        aria-current="page"
        href="<?php echo e(route('appointments.index')); ?>">

        <span class="<?php echo e(request()->is('admin/appointments*') ? 'sidebariconbox' : 'sidebariconbox1'); ?>">
            <i class="fa-solid fa-calendar-check"></i>
        </span>

        <span class="px-2">Appointments</span>
    </a>
</li>

<li class="nav-item mb-2 fs-7">
    <a class="nav-link d-flex align-items-center <?php echo e(request()->is('admin/business-hours*') ? 'active' : ''); ?>"
        href="<?php echo e(route('business-hours.index')); ?>">

        <span class="<?php echo e(request()->is('admin/business-hours*') ? 'sidebariconbox' : 'sidebariconbox1'); ?>">
            <i class="fa-solid fa-clock"></i>
        </span>

        <span class="px-2">Business Hours</span>
    </a>
</li>



<li class="nav-item mb-2 fs-7">
    <a class="nav-link d-flex align-items-center <?php echo e(request()->is('admin/teams*') ? 'active' : ''); ?>"
        aria-current="page" href="<?php echo e(url('admin/teams')); ?>">

        <span class="<?php echo e(request()->is('admin/teams*') ? 'sidebariconbox' : 'sidebariconbox1'); ?>">
            <i class="fa-solid fa-users"></i>
        </span>

        <span class="px-2">Teams</span>
    </a>
</li>


    

    

    


    <li class="nav-item mt-3">
        <h6 class="text-dark fw-500 mb-2 fs-7 text-uppercase mx-3"><?php echo e(trans('labels.blogs')); ?></h6>
    </li>
    <li class="nav-item mb-2 fs-7">
        <a class="nav-link d-flex align-items-center <?php echo e(request()->is('admin/blogs*') ? 'active' : ''); ?>"
            aria-current="page" href="<?php echo e(URL::to('/admin/blogs')); ?>">
            <span class="<?php echo e(request()->is('admin/blogs*') ? 'sidebariconbox' : 'sidebariconbox1'); ?>">
                <i class="fa-solid fa-blog"></i>
            </span>
            <span class="nav-text px-2"><?php echo e(trans('labels.blogs')); ?></span>
            <?php if(env('Environment') == 'sendbox'): ?>
                <span class="badge badge bg-danger float-right mr-1 mt-1"><?php echo e(trans('labels.addon')); ?></span>
            <?php endif; ?>
        </a>
    </li>


    <li class="nav-item mb-2 fs-7">
        <a class="nav-link d-flex align-items-center <?php echo e(request()->is('admin/faqs*') ? 'active' : ''); ?>"
            aria-current="page" href="<?php echo e(URL::to('/admin/faqs')); ?>">
            <span class="<?php echo e(request()->is('admin/faqs*') ? 'sidebariconbox' : 'sidebariconbox1'); ?>">
                <i class="fa-solid fa-question"></i>
            </span>
            <span class="px-2"><?php echo e(trans('labels.faqs')); ?></span>
        </a>
    </li>
    <li class="nav-item mb-2 fs-7">
        <a class="nav-link d-flex align-items-center <?php echo e(request()->is('admin/testimonials*') ? 'active' : ''); ?>"
            aria-current="page" href="<?php echo e(URL::to('/admin/testimonials')); ?>">
            <span class="<?php echo e(request()->is('admin/testimonials*') ? 'sidebariconbox' : 'sidebariconbox1'); ?>">
                <!-- <i class="fa-solid fa-comment-dots"></i> -->
                <i class="fa-solid fa-star"></i>
            </span>
            <span class="px-2"><?php echo e(trans('labels.testimonials')); ?></span>
        </a>
    </li>

    <li class="nav-item mb-2 fs-7">
        <a class="nav-link d-flex align-items-center <?php echo e(request()->is('admin/contact*') ? 'active' : ''); ?>"
            aria-current="page" href="<?php echo e(URL::to('/admin/contact')); ?>">
            <span class="<?php echo e(request()->is('admin/contact*') ? 'sidebariconbox' : 'sidebariconbox1'); ?>">
                <!-- <i class="fa-solid fa-comment-dots"></i> -->
                <i class="fa-solid fa-star"></i>
            </span>
            <span class="px-2"><?php echo e(trans('labels.contact')); ?></span>
        </a>
    </li>









</ul>
<?php /**PATH C:\xampp\htdocs\simon\resources\views/admin/layout/sidebarcommon.blade.php ENDPATH**/ ?>