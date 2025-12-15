<!doctype html>
<!--
* Tabler - Premium and Open Source dashboard template with responsive and high quality UI.
* @version 1.0.0-beta21
* @link https://tabler.io
* Copyright 2018-2024 The Tabler Authors
* Copyright 2018-2024 codecalm.net Paweł Kuna
* Licensed under MIT (https://github.com/tabler/tabler/blob/master/LICENSE)
-->
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>SPK Penentuan Kelas</title>
    <link rel="shortcut icon" href="{{ asset('assets/img/favicon.png') }}" type="image/x-icon">
    <!-- CSS files -->
    <link href="{{ asset('tabler/dist/css/tabler.min.css?1725820908') }}" rel="stylesheet" />
    <link href="{{ asset('tabler/dist/css/tabler-flags.min.css?1725820908') }}" rel="stylesheet" />
    <link href="{{ asset('tabler/dist/css/tabler-payments.min.css?1725820908') }}" rel="stylesheet" />
    <link href="{{ asset('tabler/dist/css/tabler-vendors.min.css?1725820908') }}" rel="stylesheet" />
    <link href="{{ asset('tabler/dist/css/demo.min.css?1725820908') }}" rel="stylesheet" />
    <style>
        @import url('https://rsms.me/inter/inter.css');

        :root {
            --tblr-font-sans-serif: 'Inter Var', -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif;
        }

        body {
            font-feature-settings: "cv03", "cv04", "cv11";
        }
    </style>
</head>

<body>
    <script src="{{ asset('tabler/dist/js/demo-theme.min.js?1725820908') }}"></script>
    <div class="page">
        <!-- Sidebar -->
        @include('layouts._partials.sidebar')
        <div class="page-wrapper">
            <!-- Page header -->
            @include('layouts._partials.header')
            <!-- Page body -->
            <div class="page-body">
                @yield('content')
            </div>
            @include('layouts._partials.footer')
        </div>
    </div>

    <!-- Libs JS -->
    <script src="{{ asset('/tabler/dist/libs/apexcharts/dist/apexcharts.min.js?1725820908') }}" defer></script>
    <script src="{{ asset('/tabler/dist/libs/jsvectormap/dist/jsvectormap.min.js?1725820908') }}" defer></script>
    <script src="{{ asset('/tabler/dist/libs/jsvectormap/dist/maps/world.js?1725820908') }}" defer></script>
    <script src="{{ asset('/tabler/dist/libs/jsvectormap/dist/maps/world-merc.js?1725820908') }}" defer></script>
    <!-- Tabler Core -->
    <script src="{{ asset('/tabler/dist/js/tabler.min.js?1725820908') }}" defer></script>
    <script src="{{ asset('/tabler/dist/js/demo.min.js?1725820908') }}" defer></script>
    {{-- sweet alert --}}
    <script src="{{ asset('assets/js/lib/sweetalert.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- jquery mask --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="{{ asset('assets/js/lib/jquery.mask.js') }}"></script>
    <script src="{{ asset('assets/js/lib/jquery.mask.min.js') }}"></script>
    @stack('myscript')
</body>

</html>
