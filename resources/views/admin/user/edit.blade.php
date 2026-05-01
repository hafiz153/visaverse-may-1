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
    <x-panel-header title="Edit User" />
    <section class="content">
        <div class="container-fluid">
            <!-- general form elements -->
            <div class="card card-primary">
                <x-card-header title="Edit User" />

                <!-- /.card-header -->
                <!-- form start -->

                <form action="{{ route('user.update', $userInfo->id) }}" method="POST" id="UserForm">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Name"
                                value="{{ $userInfo->name }}">
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="text" name="email" id="email" class="form-control" placeholder="Email"
                                value="{{ $userInfo->email }}" autocomplete="off">
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" name="password" id="password" class="form-control"
                                placeholder="Password" autocomplete="new-password">
                        </div>
                        <div class="form-group">
                            <label for="role">Role</label>
                            <select name="role" id="roleSelect" class="form-control">
                                @foreach($roles as $key => $value)
                                    <option value="{{ $key }}" {{ in_array($key, $userInfo->roles->pluck('id')->all()) ? 'selected' : '' }}>
                                        {{ $value }}
                                    </option>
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
                                        @php
                                            // $model = strtolower($model);
                                            $modelKey = strtolower($model);
                                            $userAbilities = $userInfo->getAbilities()->filter(function ($ability) use ($model) {
                                                return $ability->entity_type && class_basename($ability->entity_type) === $model;
                                            })->pluck('name')->toArray();
                                        @endphp
                                        <tr>
                                            <td>{{ $model }}</td>
                                            <td>
                                                <input type="checkbox" name="permissions[{{ $model }}][create]" {{ in_array('create', $userAbilities) ? 'checked' : '' }}>
                                            </td>
                                            <td>
                                                <input type="checkbox" name="permissions[{{ $model }}][edit]" {{ in_array('edit', $userAbilities) ? 'checked' : '' }}>
                                            </td>
                                            <td>
                                                <input type="checkbox" name="permissions[{{ $model }}][delete]" {{ in_array('delete', $userAbilities) ? 'checked' : '' }}>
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
                                    <option value="{{ $rcic->id }}" {{ $userInfo->team_id == $rcic->id ? 'selected' : '' }}>
                                        {{ $rcic->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Status</label>
                            <select class="form-control" name="status" id="statusSelect">
                                <option value="1" {{ $userInfo->status == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ $userInfo->status == 0 ? 'selected' : '' }}>Inactive</option>
                            </select>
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
        $(document).ready(function () {
            $('select[name="access[]"]').select2({
                placeholder: 'Select Pages',
                allowClear: true,
                multiple: true,
                width: '100%'
            });
        });
    </script>
    <script>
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
        $(document).ready(function () {
            togglePermissionsSection();

            // Run on role selection change
            $('#roleSelect').on('change', function () {
                togglePermissionsSection();
            });
        });
        // Ajax Request form
        $('#UserForm').on('submit', function (e) {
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
                success: function (res) {
                    Swal.fire({
                        title: "Success!",
                        text: "Your user has been updated.",
                        icon: "success",
                        button: "Ok",
                    }).then(function () {
                        location.reload();
                    });

                },
                error: function (err) {
                    var error = '';
                    if (err.responseJSON.message && typeof err.responseJSON.message === 'object') {
                        $.each(err.responseJSON.message, function (key, value) {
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