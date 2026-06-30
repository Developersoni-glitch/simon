<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <?php echo $__env->make('frontend.layouts.head', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>
<body class="scroll-smooth">
    <!-- Modern Preloader -->
    <div class="preloader">
        <div class="spinner"></div>
    </div>

    <!-- Enhanced Scroll to Top -->
    

    <!-- Header -->
    <?php echo $__env->make('frontend.layouts.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <!-- Main Content -->
    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- Footer -->
    <?php echo $__env->make('frontend.layouts.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <!-- Scripts -->
    <?php echo $__env->make('frontend.layouts.scripts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->yieldContent('scripts'); ?>

    
</body>
</html>
<?php /**PATH C:\xampp\htdocs\addons\resources\views/frontend/layouts/app.blade.php ENDPATH**/ ?>