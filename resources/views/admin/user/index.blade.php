<?php

use Carbon\Carbon;

?>

@section('title', 'All Users')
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

    <x-panel-header title="All Users" />

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <x-card-header title="All Users" />

                        <!-- /.card-header -->
                        <div class="card-body">
                            <table class="table table-bordered" id="users-datatable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Locked Till</th>
                                        <th>Services Used</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($users as $key => $user)
                                        <tr>
                                            <td>
                                                {{ $key + 1 }}
                                            </td>
                                            <td>
                                                {{ ucfirst($user->name) }}
                                            </td>
                                            <td>
                                                {{ $user->email }}
                                            </td>
                                            <td>
                                                @if($user->roles->isNotEmpty())
                                                    {{ strtoupper(str_replace('_', '', $model->isrole($user->roles))) }}
                                                @else
                                                    {{ strtoupper($user->type) }}
                                                @endif
                                            </td>

                                            <td>
                                                @if($user->lockout_time)
                                                    {{ Carbon::parse($user->lockout_time)->diffForHumans() }}
                                                @else
                                                    Not Locked
                                                @endif
                                            </td>

                                            <td>
                                                {{ $user->purchases_count }}
                                            </td>


                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('user.edit', $user->id) }}" class="btn btn-info"><i
                                                            class="fas fa-eye"></i></a>
                                                    <a href="{{ route('user.destroy', $user->id) }}"
                                                        class="btn btn-danger delete" data-iid="{{ $user->id }}"><i
                                                            class="fas fa-trash"></i></a>
                                                    <a href="{{ route('user.unblock', $user->id) }}"
                                                        class="btn btn-success unblock"><i class="fas fa-unlock"></i></a>

                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div>
                    <!-- /.card -->
                </div>
                <!-- /.col -->
            </div>


            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </section>


</div>
<!-- End Content Wrapper. Contains page content -->

@push('scripts')
    <script>
        // Initialize DataTable without ajax
        $('#users-datatable').DataTable();
        // onclick delete button with ajax and sweet alert
        $(document).on('click', '.delete', function (e) {
            e.preventDefault();
            var url = $(this).attr('href');
            var token = $("meta[name='csrf-token']").attr("content");
            var userId = $(this).data('iid');

            $.ajax({
                url: "{{ route('user.getuserw') }}",
                type: "POST",
                data: {
                    user_id: userId
                },
                headers: {
                    'X-CSRF-TOKEN': token // Use headers for CSRF token
                },
                success: function (res) {
                    if (res.status == true) {
                        var uu = res.uu;
                        console.log(uu);
                        var html = `<select class="form-control" required>
                                        <option value="">Change ownership</option>
                                        // for (var i = 0; i < $uu.length; i++) {
                                            ${uu.map(u => `<option value="${u.id}">${u.name}</option>`).join('')}
                                        // }
                                    </select>`;

                        Swal.fire({
                            title: "Are you sure?",
                            text: "You won't be able to revert this!",
                            icon: "warning",
                            showCancelButton: true,
                            confirmButtonColor: "#3085d6",
                            cancelButtonColor: "#d33",
                            confirmButtonText: "Yes, delete it!",
                            backdrop: true,
                            focusConfirm: false,
                            showCancelButton: true,
                            reverseButtons: true,
                            html: html
                        }).then((result) => {
                            if (result.isConfirmed) {
                                $.ajax({
                                    url: url,
                                    type: "delete",
                                    data: {
                                        user_id: $("select.form-control").val(),
                                        _token: token
                                    },
                                    success: function (res) {

                                        Swal.fire(
                                            'Deleted!',
                                            'User has been deleted!',
                                            'success'
                                        ).then((result) => {
                                            if (result.isConfirmed) {
                                                location.reload();
                                            }
                                        });

                                    },
                                    error: function (xhr, status, error) {
                                        // Handle errors here
                                        Swal.fire(
                                            'Error2!',
                                            'An error occurred. Please try again.',
                                            'error'
                                        );
                                    }
                                });
                            }
                        });
                    }
                },
                error: function (xhr, status, error) {
                    // Handle errors here
                    Swal.fire(
                        'Error1!',
                        'An error occurred. Please try again.',
                        'error'
                    );
                }
            });
        });

        // onclick unblock button with ajax and sweet alert
        $(document).on('click', '.unblock', function (e) {
            e.preventDefault();
            var url = $(this).attr('href');
            var token = $("meta[name='csrf-token']").attr("content");

            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, unblock it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: url,
                        type: "Put",
                        headers: {
                            'X-CSRF-TOKEN': token // Use headers for CSRF token
                        },
                        success: function () {
                            Swal.fire(
                                'Unblocked!',
                                'Your User has been unblocked!',
                                'success'
                            ).then((result) => {
                                if (result.isConfirmed) {
                                    location.reload();
                                }
                            });

                        },
                        error: function (xhr, status, error) {
                            // Handle errors here
                            Swal.fire(
                                'Error!',
                                'An error occurred. Please try again.',
                                'error'
                            );
                        }
                    });
                }
            });
        });
    </script>
@endpush
@include('admin.layouts.footer')