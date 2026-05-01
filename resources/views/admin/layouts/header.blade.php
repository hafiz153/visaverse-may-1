<html>

<head>
    <title> @yield('title') - Visa Verse</title>

    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="/favicon.png" type="image/x-icon">
    {{--
    <meta content="text/html; charset=UTF-8; X-Content-Type-Options=nosniff" http-equiv="Content-Type" /> --}}

    <meta name="robots" content="noindex, nofollow">
    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="{{ asset('/styles/admin/plugins/fontawesome-free/css/all.min.css') }}">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="{{ asset('/styles/admin/plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('/styles/admin/dist/css/adminlte.min.css') }}">

    <link rel="stylesheet" href="{{ asset('/styles/admin/dist/css/dropzone.min.css') }}" type="text/css" />

    <link rel="stylesheet" href="{{ asset('/styles/admin/plugins/select2/css/select2.min.css') }}">

    {{--
    <link rel="stylesheet" href="{{ asset('/styles/admin/plugins/select2-bootstrap4-theme/select2-bootstrap4.min
    .css') }}"> --}}

    <link rel="stylesheet"
        href="{{ asset('/styles/admin/plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css') }}">

    <!-- summernote -->
    <link rel="stylesheet" href="{{ asset('/styles/admin/plugins/summernote/summernote-bs4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/styles/admin/plugins/codemirror/theme/monokai.css') }}">
    {{--
    <link rel="stylesheet" href="/styles/admin/plugins/simplemde/simplemde.min.css"> --}}


    <!-- Datatables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.7/css/jquery.dataTables.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('/styles/admin/dist/css/style.css') }}">


</head>

<body class="hold-transition  sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">

    <div class="modal mymodal" tabindex="-1" role="dialog" data-keyboard="false" data-backdrop="static">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Modal title</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="#" id="ModalSubmit">
                    <div class="modal-body" style="height: 400px; overflow-y: auto;">
                        <div id="fields"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Save changes</button>
                        <div class="remove-shortcode"></div>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="wrapper">
        @section('sidebar')
            <nav class="main-header navbar navbar-expand navbar-white navbar-light">
                <!-- Right navbar links -->
                <ul class="navbar-nav ml-auto">
                    <li><a href="#" data-post="{{ route('logout') }}" class="signout"><i
                                class="fas fa-sign-out-alt"></i>Sign Out</a></li>
                </ul>
            </nav>
            @include('admin.layouts.sidebar')
        @show
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">

            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i
                            class="fas fa-bars"></i></a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="{{ route('menus.index') }}" class="nav-link">Menus</a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="{{ route('user.index') }}" class="nav-link">User</a>
                </li>
            </ul>

            <ul class="navbar-nav ml-auto">

                <li class="nav-item">
                    <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                        <i class="fas fa-expand-arrows-alt"></i>
                    </a>
                </li>
                {{-- logout form request --}}
                <form class="m-0" id="logout-form" action="{{ route('logout') }}" method="POST">
                    @csrf
                    <li>
                        <a class="nav-link" href="{{ route('logout') }}"
                            onclick="event.preventDefault();
                        document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt"></i>
                        </a>
                    </li>
                </form>
            </ul>
        </nav>
        @yield('content')
