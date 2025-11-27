<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('page-title', config('app.name', 'Laravel'))</title>
        <link rel="icon" href="{{ $companyLogo ?? asset('img/logo-default/logo-default.jpg') }}" type="image/jpeg">

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
        <link href="{{asset('libs/fontawesome/css/all.min.css')}}" rel="stylesheet" type="text/css">
        
        <!-- Styles -->
        <link href="{{ asset('libs/sbadmin/css/sb-admin-2.min.css')}}" rel="stylesheet">

        @stack('styles')
    </head>
    <body class="bg-gradient-primary">
        @yield('content')

        <!-- Scripts -->
        <script src="{{ mix('js/app.js') }}" defer></script>
        @stack('scripts')
    </body>
    
</html>
