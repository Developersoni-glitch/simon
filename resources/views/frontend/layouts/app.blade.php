<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    @include('frontend.layouts.head')
</head>


<body class="scroll-smooth">
    <!-- Modern Preloader -->
    <div class="preloader">
        <div class="spinner"></div>
    </div>

    <!-- Enhanced Scroll to Top -->
    {{-- <a href="#" class="scroll-top" id="scrollTop" aria-label="Scroll to top">
        <i class="fas fa-arrow-up"></i>
    </a> --}}

    <!-- Header -->
    @include('frontend.layouts.header')

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    @include('frontend.layouts.footer')

    <!-- Scripts -->
    @include('frontend.layouts.scripts')
    @yield('scripts')

    <script type="text/javascript">
        var Tawk_API = Tawk_API || {},
            Tawk_LoadStart = new Date();
        (function() {
            var s1 = document.createElement("script"),
                s0 = document.getElementsByTagName("script")[0];
            s1.async = true;
            s1.src = 'https://embed.tawk.to/6a3e2a36680a601d49f66e03/1js1d9r2b';
            s1.charset = 'UTF-8';
            s1.setAttribute('crossorigin', '*');
            s0.parentNode.insertBefore(s1, s0);
        })();
    </script>
</body>

</html>
