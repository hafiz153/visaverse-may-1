<html>

<head>
    <title>Reset Password - Robi AxEnTec</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="/styles/admin/plugins/fontawesome-free/css/all.min.css">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="/styles/admin/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="/styles/admin/dist/css/adminlte.min.css">

    <meta name="csrf-token" content="{{ csrf_token() }}">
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
                            <x-card-header title="Reset Password" />
                            <!-- form start -->
                            <form class="form-horizontal" method="POST" action="{{ route('reset.submit') }}" id="UserForm">
                                @csrf
                                <div class="card-body">
                                    <div class="form-group row">
                                        <label for="inputPassword3" class="col-sm-2 col-form-label">New Password</label>
                                        <div class="col-sm-10">
                                            <input type="password" name="password" class="form-control" id="inputPassword2" placeholder="New Password" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="inputPassword3" class="col-sm-2 col-form-label">Confirm Password</label>
                                        <div class="col-sm-10">
                                            <input type="password" name="password_confirmation" class="form-control" id="inputPassword3" placeholder="Confirm Password" required>
                                        </div>
                                    </div>
                                    <input type="hidden" name="user" value="{{ $_GET['user'] }}">
                                    <input type="hidden" name="code" value="{{ $_GET['code'] }}">
                                </div>
                                <!-- /.card-body -->

                                <div class="card-footer">
                                    <button type="submit" class="btn btn-info">Reset Password</button>
                                </div>
                                <!-- /.card-footer -->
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10" integrity="sha256-LV+lMeMKw9661nMAMSjxyprTyWTvF7VHN35+0JvUUE8=" crossorigin="anonymous"></script>




<script>
    $(document).ready(function() {
        $('#UserForm').on('submit', function(e) {
            e.preventDefault();
            var form = $(this);
            var url = form.attr('action'),
                method = form.attr('method');

            $.ajax({
                type: method,
                url: url,
                data: new FormData(this),
                dataType: 'JSON',
                contentType: false,
                cache: false,
                processData: false,
                success: function(response) {
                    console.log(response);
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: response.message,
                        }).then(function() {
                            window.location.href = response.redirect;
                        });
                    }
                },
                error: function(err) {
                    console.log('e');
                    var error = '';
                    if (err.responseJSON.message && typeof err.responseJSON.message === 'object') {
                        $.each(err.responseJSON.message, function(key, value) {
                            error += value + '<br>';
                        });
                    } else {
                        error = err.responseJSON.message;
                    }
                    Swal.fire({
                        title: "Error!",
                        html: error,
                        icon: "error",
                        button: "Ok",
                    });
                }
            })
        });
    })
</script>

</html>