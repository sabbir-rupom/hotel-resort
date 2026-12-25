<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle ?? 'Receptionist Panel' }} | @lang($general->site_name ?? 'Hotel Booking Manager')</title>

    <link rel="shortcut icon" type="image/png" href="{{ Vite::asset('resources/images/logoIcon/favicon.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link href="{{ url('build/assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ url('build/assets/css/bootstrap-toggle.min.css') }}" rel="stylesheet">
    <link href="{{ url('build/assets/css/fonts-all.min.css') }}" rel="stylesheet">
    <link href="{{ url('build/assets/css/iziToast.min.css') }}" rel="stylesheet">

    @include('partials.notify')
    @stack('style-lib')

    <link href="{{ url('build/assets/css/select2.min.css') }}" rel="stylesheet">
    <link href="{{ url('build/assets/css/datepicker.min.css') }}" rel="stylesheet">
    @vite(['resources/admin/sass/main.scss'])

    @stack('style')
</head>

<body>
    @yield('content')

    <script src="{{ url('build/assets/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ url('build/assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ url('build/assets/js/bootstrap-toggle.min.js') }}"></script>
    <script src="{{ url('build/assets/js/jquery.slimscroll.min.js') }}"></script>

    @stack('script-lib')

    <script>
        const BASE_URL = '{{ url('/') }}/';
    </script>

    <script src="{{ url('build/assets/js/select2.min.js') }}"></script>
    @vite(['resources/admin/js/main.js'])

    @stack('script')
</body>

</html>
