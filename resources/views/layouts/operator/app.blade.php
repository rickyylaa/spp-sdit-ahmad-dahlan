<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SPP SDIT Ahmad Dahlan') }}</title>

    <link href="{{ asset('assets/vendors/bootstrap/dist/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/vendors/font-awesome/css/fontawesome.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/vendors/themify-icons/css/themify-icons.css') }}" rel="stylesheet" type="text/css">
    @stack('css')

    <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet" type="text/css">

    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="icon" href="{{ asset('assets/img/icons/icon.png') }}" sizes="763x763" type="image/png">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="theme-color" content="#ffffff">

    @stack('style')

</head>
<body class="fixed-navbar">
    <div class="page-wrapper">
        @include('layouts.operator.header')

        @include('layouts.operator.sidebar')

        <div class="content-wrapper">
            {{ $slot }}

            @include('layouts.operator.footer')
        </div>
    </div>

    @stack('modal')

    <div class="sidenav-backdrop backdrop"></div>
    <div class="preloader-backdrop">
        <div class="page-preloader">Loading</div>
    </div>

    <script src="{{ asset('assets/vendors/jquery/dist/jquery.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/vendors/popper.js/dist/umd/popper.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/vendors/bootstrap/dist/js/bootstrap.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/vendors/metisMenu/dist/metisMenu.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/vendors/jquery-slimscroll/jquery.slimscroll.min.js') }}" type="text/javascript"></script>
    @stack('js')

    <script src="{{ asset('assets/js/app.js') }}" type="text/javascript"></script>

    @stack('script')
</body>
</html>
