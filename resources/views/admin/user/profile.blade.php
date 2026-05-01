@section('title', 'Edit User')
@include('admin.layouts.header')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

    @if (\Session::has('success'))
        <div class="alert alert-success">
            <ul>
                <li>{!! \Session::get('success') !!}</li>
            </ul>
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

    @if (Auth::check() && Auth::user()->force_password_change != 1)
        <div class="alert alert-danger">
            <ul>
                <li>Please change your default password.</li>
            </ul>
        </div>
    @endif
    <x-panel-header title="Edit User" />
    <section class="content">
        <div class="container-fluid">
            <!-- general form elements -->
            <div class="card card-primary">
                <x-card-header title="Edit User" />

                <!-- /.card-header -->
                <!-- form start -->

                <form id="UserForm" method="POST" action="{{ route('user.update', $userInfo->id) }}">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" name="name" value="{{ $userInfo->name }}" class="form-control" placeholder="Name">
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="text" name="email" value="{{ $userInfo->email }}" class="form-control" placeholder="Email" autocomplete="off">
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Password" autocomplete="new-password">
                        </div>

                        <div class="form-group">
                            <label for="question">Security Question</label>
                            <select name="question" class="form-control">
                                <option value="">Pick a question...</option>
                                <option value="Where were you born?" {{ $userInfo->question == 'Where were you born?' ? 'selected' : '' }}>Where were you born?</option>
                                <option value="What is your favorite pet?" {{ $userInfo->question == 'What is your favorite pet?' ? 'selected' : '' }}>What is your favorite pet?</option>
                                <option value="What is your favorite book?" {{ $userInfo->question == 'What is your favorite book?' ? 'selected' : '' }}>What is your favorite book?</option>
                                <option value="What is your favorite movie?" {{ $userInfo->question == 'What is your favorite movie?' ? 'selected' : '' }}>What is your favorite movie?</option>
                                <option value="What is your favorite song?" {{ $userInfo->question == 'What is your favorite song?' ? 'selected' : '' }}>What is your favorite song?</option>
                                <option value="What is your favorite sports team?" {{ $userInfo->question == 'What is your favorite sports team?' ? 'selected' : '' }}>What is your favorite sports team?</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="answer">Answer</label>
                            <input type="text" name="answer" value="{{ $userInfo->answer }}" class="form-control" placeholder="Answer">
                        </div>

                        <!-- /.card-body -->
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </div>
                </form>
                    <!-- /.card -->
            </div>
    </section>


</div>
<!-- End Content Wrapper. Contains page content -->


@push('scripts')
    <script>
        $(document).ready(function() {
            $('select[name="access[]"]').select2({
                placeholder: 'Select Pages',
                allowClear: true,
                multiple: true,
                width: '100%'
            });
        });
    </script>
    <script>
        // Ajax Request form
        $('#UserForm').on('submit', function(e) {
            e.preventDefault();
            var form = $(this);
            var url = form.attr('action'),
                method = form.attr('method');

            Swal.fire({
                title: 'Enter your password',
                input: 'password',
                inputAttributes: {
                    autocapitalize: 'off',
                    autocorrect: 'off'
                },
                showCancelButton: true,
                confirmButtonText: 'Submit',
                showLoaderOnConfirm: true,
                preConfirm: (password) => {
                    // Make an AJAX call to verify the password on the server-side
                    return $.ajax({
                        type: 'POST',
                        url: '/starlight-bridgetech-249/verify-password', // Your password verification route
                        data: {
                            password: password,
                            _token: $('meta[name="csrf-token"]').attr('content') // CSRF token
                        },
                        dataType: 'json'
                    }).then(response => {
                        if (!response.success) {
                            Swal.showValidationMessage(`Incorrect password`);
                        }
                    }).catch(error => {
                        Swal.showValidationMessage(`Password verification failed`);
                    });
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // If password is correct, proceed with the form submission
                    $.ajax({
                        type: method,
                        url: url,
                        data: new FormData(form[0]), // serializes the form's elements.
                        dataType: 'JSON',
                        contentType: false,
                        cache: false,
                        processData: false,
                        success: function(res) {
                            Swal.fire(
                                'User Updated!',
                                'Your user has been updated.',
                                'success'
                            );
                        },
                        error: function(err) {
                            var error = '';
                            if (err.responseJSON && typeof err.responseJSON.message ===
                                'object') {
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
                    });
                }
            });
        });
    </script>
@endpush
@include('admin.layouts.footer')
