<html>

<head>
    <title>Forgot Password - Visa Verse</title>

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
                            <form class="form-horizontal" method="POST" action="{{ route('forget.submit') }}" id="UserForm">
                                @csrf
                                <div class="card-body">
                                    <div class="form-group row">
                                        <label for="inputEmail3" class="col-sm-2 col-form-label">Email</label>
                                        <div class="col-sm-10">
                                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" id="inputEmail3" placeholder="Email" required>
                                        </div>
                                    </div>
                                </div>
                                <!-- /.card-body -->

                                <div class="card-footer">
                                    <button type="submit" class="btn btn-info">Send Password Reset Link</button>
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
                type: 'POST',
                url: '/starlight-bridgetech-249/check-user-exists',
                data: {
                    email: $('input[name=email]').val(),
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                dataType: 'JSON',
                success: function(res) {
                    if (res.success) {

                        if ($('select[name=question]', form).length === 0) {
                        $('#UserForm .card-body').append('<div class="form-group row"><label for="question" class="col-sm-2 col-form-label">Secret Question</label><div class="col-sm-10"><select class="form-control" name="question" required><option value="">Select a question</option><option value="Where were you born?">Where were you born?</option><option value="What is your favorite pet?">What is your favorite pet?</option><option value="What is your favorite book?">What is your favorite book?</option><option value="What is your favorite movie?">What is your favorite movie?</option><option value="What is your favorite song?">What is your favorite song?</option><option value="What is your favorite sports team?">What is your favorite sports team?</option></select></div></div>');
                        }

                        if ($('input[name=answer]', form).length === 0) {
                        $('#UserForm .card-body').append('<div class="form-group row"><label for="answer" class="col-sm-2 col-form-label">Secret Answer</label><div class="col-sm-10"><input type="text" name="answer" class="form-control" required></div></div>');
                        }

                        $('#UserForm').submit(function(e) {
                            e.preventDefault();

                            $.ajax({
                                type: method,
                                url: url,
                                data: new FormData(this),
                                dataType: 'JSON',
                                contentType: false,
                                cache: false,
                                processData: false,
                                success: function(res) {
                                    if (res.success) {
                                        Swal.fire({
                                            title: "Success!",
                                            text: res.message,
                                            icon: "success",
                                            button: "Ok",
                                        }).then(function() {
                                            location.reload();
                                        });
                                    } else {
                                        var error = '';
                                        if (res.message && typeof res.message === 'object') {
                                            $.each(res.message, function(key, value) {
                                                error += value + '<br>';
                                            });
                                        } else if (res.message) {
                                            error = res.message;
                                        } else {
                                            error = 'Something went wrong.';
                                        }
                                        Swal.fire({
                                            title: "Error!",
                                            html: error,
                                            icon: "error",
                                            button: "Ok",
                                        });
                                    }
                                },
                                error: function(err) {
                                    var error = '';
                                    if (err.responseJSON && err.responseJSON.message && typeof err.responseJSON.message === 'object') {
                                        $.each(err.responseJSON.message, function(key, value) {
                                            error += value + '<br>';
                                        });
                                    } else if (err.responseJSON && err.responseJSON.message) {
                                        error = err.responseJSON.message;
                                    } else {
                                        error = 'Something went wrong.';
                                    }
                                    Swal.fire({
                                        title: "Error!",
                                        html: error,
                                        icon: "error",
                                        button: "Ok",
                                    });
                                },
                                beforeSend: function() {
                                    // Show loading before sending the request
                                    Swal.fire({
                                        title: "Sending...",
                                        text: "Please wait while we are sending your request.",
                                        icon: "info",
                                        button: false,
                                    });
                                }
                            });
                        });
                    } else {
                        Swal.fire({
                            title: "Error!",
                            text: "User not found.",
                            icon: "error",
                            button: "Ok",
                        });
                    }
                }
            });
        });
    })
</script>

</html>