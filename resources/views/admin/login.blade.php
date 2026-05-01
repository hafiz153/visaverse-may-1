<html>

<head>
    <title>Login - Visa Verse</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="/styles/admin/plugins/fontawesome-free/css/all.min.css">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="/styles/admin/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="/styles/admin/dist/css/adminlte.min.css">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/favicon.png">
</head>

<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
    <div class="wrapper">
        <div class="login">
            <div class="container-fluid">
                <div class="row align-content-center h-100">
                    <div class="col-8 offset-2">
                        @if (Session::has('success'))
                        <div class="alert alert-warning">
                            <i class="fas fa-times"></i> {{ Session::get('success') }}
                        </div>
                        @endif

                        @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        <!-- Your login form here -->

                        <div class="card card-info">
                            <!-- /.card-header -->

                            <x-card-header title="Login" />


                            <!-- form start -->
                            <form class="form-horizontal" method="POST" action="{{ url('/login') }}">
                                @csrf
                                <div class="card-body">
                                    <div class="form-group row">
                                        <label for="inputEmail3" class="col-sm-2 col-form-label">Email</label>
                                        <div class="col-sm-10">
                                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" id="inputEmail3" placeholder="Email" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="inputPassword3" class="col-sm-2 col-form-label">Password</label>
                                        <div class="col-sm-10">
                                            <input type="password" name="password" class="form-control" id="inputPassword3" placeholder="Password" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" id="exampleCheck2">
                                                <label class="form-check-label" name="remember" for="exampleCheck2">Remember me</label>
                                            </div>

                                        </div>
                                        <div class="col-sm-6 text-right">
                                            <a href="{{ route('password.forgot') }}">Forgot password?</a>
                                        </div>
                                    </div>
                                    {{-- <div style="margin: auto;">{!! NoCaptcha::display() !!}</div> --}}
                                </div>
                                <!-- /.card-body -->
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-info">Send otp</button>
                                </div>
                                <!-- /.card-footer -->

                                @if ($errors->has('error'))
                                <div class="alert alert-danger" role="alert">
                                    {{ $errors->first('error') }}
                                </div>
                                @endif
                                @if (session('error'))
                                <div class="alert alert-danger" role="alert">
                                    {{ session('error') }}
                                </div>
                                @endif
                                @if (session('status'))
                                <div class="alert alert-success" role="alert">
                                    {{ session('status') }}
                                </div>
                                @endif
                                {{-- {!! NoCaptcha::renderJs() !!} --}}
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ./wrapper -->
</body>
<!-- REQUIRED SCRIPTS -->
<!-- jQuery -->
<script src="/styles/admin/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap -->
<script src="/styles/admin/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- overlayScrollbars -->
<script src="/styles/admin/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="/styles/admin/dist/js/adminlte.js"></script>

<!-- PAGE PLUGINS -->
<!-- jQuery Mapael -->
<script src="/styles/admin/plugins/jquery-mousewheel/jquery.mousewheel.js"></script>
<script src="/styles/admin/plugins/raphael/raphael.min.js"></script>
<script src="/styles/admin/plugins/jquery-mapael/jquery.mapael.min.js"></script>
<script src="/styles/admin/plugins/jquery-mapael/maps/usa_states.min.js"></script>
<!-- ChartJS -->
<script src="/styles/admin/plugins/chart.js/Chart.min.js"></script>

</html>
