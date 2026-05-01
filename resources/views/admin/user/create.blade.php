@section('title', 'Add User')
@include('admin.layouts.header')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <x-panel-header title="Add User" />
    <section class="content">
        <div class="container-fluid">
            <!-- general form elements -->
            <div class="card card-primary">
                <x-card-header title="Add User" />

                <!-- /.card-header -->
                <!-- form start -->
                <form id="UserForm" method="POST" action="{{ route('user.store') }}">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" class="form-control" id="Name" name="name" placeholder="Name">
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" class="form-control" id="Email" name="email" placeholder="Email"
                                autocomplete="off">
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" class="form-control" id="Password" name="password"
                                placeholder="Password" autocomplete="new-password">
                        </div>
                        <div class="form-group">
                            <label>Add Role</label>
                            <select class="form-control" name="role" id="roleSelect" data-placeholder="Select a State"
                                style="width: 100%;">
                                <option value="" selected disabled>Select Role</option>
                                @foreach ($roles as $index => $role)
                                    <option value="{{ $index }}">{{ $role }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group" id="permissionsSection">
                            <label>Assign Model Permissions</label>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Model</th>
                                        <th>Create</th>
                                        <th>Edit</th>
                                        <th>Delete</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($models as $model)
                                    <tr>
                                        <td>{{ $model }}</td>
                                        <td>
                                            <input type="checkbox" name="permissions[{{ $model }}][create]" checked>
                                        </td>
                                        <td>
                                            <input type="checkbox" name="permissions[{{ $model }}][edit]" checked>
                                        </td>
                                        <td>
                                            <input type="checkbox" name="permissions[{{ $model }}][delete]" checked>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="form-group" id="rcicSection">
                            <label>Select RCIC</label>
                            <select class="form-control" name="team_id" id="rcicSelect" data-placeholder="Select RCIC"
                                style="width: 100%;">
                                <option value="" selected disabled>Select RCIC</option>
                                @foreach ($rcics as $rcic)
                                    <option value="{{ $rcic->id }}">{{ $rcic->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Status</label>
                            <select class="form-control" name="status" id="statusSelect">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <!-- /.card-body -->

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>

            </div>
            <!-- /.card -->
        </div>
    </section>


</div>
<!-- End Content Wrapper. Contains page content -->

@push('scripts')
    <script>
        // Function to toggle permissions section visibility
        function togglePermissionsSection() {
            $('#permissionsSection').hide();
            $('#rcicSection').hide();
            var selectedRole = $('#roleSelect').val();
            if (selectedRole == 5) {
                $('#rcicSection').show();
            } else {
                $('#permissionsSection').show();

            }
        }

        // Run on page load
        $(document).ready(function() {
            togglePermissionsSection();

            // Run on role selection change
            $('#roleSelect').on('change', function() {
                togglePermissionsSection();
            });
        });

        // Ajax Request form
        $('#UserForm').on('submit', function(e) {
            e.preventDefault();
            var form = $(this);
            var url = form.attr('action'),
                method = form.attr('method');

            $.ajax({
                type: method,
                url: url,
                data: new FormData(this), // serializes the form's elements.
                dataType: 'JSON',
                contentType: false,
                cache: false,
                processData: false,
                success: function(res) {
                    Swal.fire({
                        title: "Success!",
                        text: "Your user has been added.",
                        icon: "success",
                        button: "Ok",
                    }).then(function() {
                        location.reload();
                    });
                },
                error: function(err) {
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
            });
        });
    </script>
@endpush

@include('admin.layouts.footer')