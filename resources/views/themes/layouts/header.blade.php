<!DOCTYPE html>
<html lang="en" data-lenis-prevent>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('dist/css/style.min.css') }}?v={{ filemtime('dist/css/style.min.css') }}">
    <link rel="shortcut icon" href="/favicon.png" type="image/x-icon">
    <title>
        @if (isset($page['meta_title'])){{ $page['meta_title'] }}
        @else
            @if (isset($page['title']))
                Visaverse - {!! $page['title'] !!}
            @endif
        @endif
    </title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if(env('APP_ENV') == 'local')
        <meta name="robots" content="noindex, nofollow">
    @endif

    {{-- @if (isset($page['meta_title']))
        <meta name="title" content="{{ $page['meta_title'] }}">
    @endif --}}
    @if (isset($page['meta_description']))
        <meta name="description" content="{{ $page['meta_description'] }}">
    @endif
    @if (isset($page['meta_keywords']))
        <meta name="keywords" content="{{ $page['meta_keywords'] }}">
    @endif
    @if (isset($page['h1_tag']))
        <meta name="h1" content="{{ $page['h1_tag'] }}">
    @endif

    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-PQT4GLZ4');
    </script>
    <!-- End Google Tag Manager -->

    @stack('styles')
</head>

<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PQT4GLZ4" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->


    @include('themes.layouts.partials.header')
