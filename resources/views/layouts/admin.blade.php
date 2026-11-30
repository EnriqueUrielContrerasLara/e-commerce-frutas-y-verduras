<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>@yield('title', 'Panel') | {{ config('app.name', 'Ecommerce') }}</title>

    {{-- Core INSPINIA / Bootstrap 4.1 styles --}}
    <link href="{{ asset('assets/inspinia/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/inspinia/font-awesome/css/font-awesome.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/inspinia/css/animate.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/inspinia/css/style.css') }}" rel="stylesheet">

    @stack('styles')

</head>

<body>

    <div id="wrapper">

        @include('partials.admin.sidebar')

        <div id="page-wrapper" class="gray-bg">

            @include('partials.admin.navbar')

            @yield('content')

            <div class="footer">
                <div class="float-right">
                    <strong>Ecommerce</strong> &mdash; Panel de administración
                </div>
                <div>
                    <strong>Copyright</strong> {{ config('app.name', 'Ecommerce') }} &copy; {{ date('Y') }}
                </div>
            </div>

        </div>

    </div>

    {{-- Core INSPINIA scripts --}}
    <script src="{{ asset('assets/inspinia/js/jquery-3.1.1.min.js') }}"></script>
    <script src="{{ asset('assets/inspinia/js/popper.min.js') }}"></script>
    <script src="{{ asset('assets/inspinia/js/bootstrap.js') }}"></script>
    <script src="{{ asset('assets/inspinia/js/plugins/metisMenu/jquery.metisMenu.js') }}"></script>
    <script src="{{ asset('assets/inspinia/js/plugins/slimscroll/jquery.slimscroll.min.js') }}"></script>

    {{-- INSPINIA custom initialization --}}
    <script src="{{ asset('assets/inspinia/js/inspinia.js') }}"></script>
    <script src="{{ asset('assets/inspinia/js/plugins/pace/pace.min.js') }}"></script>

    @stack('scripts')

</body>

</html>
