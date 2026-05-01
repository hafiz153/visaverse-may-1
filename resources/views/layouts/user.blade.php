<!DOCTYPE html>
<html lang="en" data-lenis-prevent>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('dist/css/style.min.css') }}">
    <link rel="shortcut icon" href="/favicon.png" type="image/x-icon">
    <title>Visa Verse @if(isset($page['title'])) - {!! $page['title'] !!}@endif</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @stack('style')
</head>

<body>

    @include('layouts.partials.header')
    @yield('content')
    @include('layouts.partials.footer')
</body>
</html>
