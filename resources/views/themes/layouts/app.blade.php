<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('dist/css/style.min.css') }}?v={{ filemtime('dist/css/style.min.css') }}">
    <link rel="shortcut icon" href="/favicon.png" type="image/x-icon">
    <title>Visa Verse - @yield('title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @yield('styles')
</head>

<body>
    @include('themes.layouts.partials.header')
    @yield('content')
    @include('themes.layouts.partials.footer')
</body>

</html>