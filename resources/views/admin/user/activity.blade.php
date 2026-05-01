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
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Status</th>
                                        <th>IP</th>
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
                                            {{ $model->isRole($user->roles) }}
                                        </td>
                                        <td class="text-center">
                                            @if (Cache::has('user-is-online-' . $user->id))
                                            <span style="display:inline-block;width:10px;height:10px;border-radius:50%;background-color:green;margin-right:5px;"></span>
                                            @else
                                            <span style="display:inline-block;width:10px;height:10px;border-radius:50%;background-color:red;border:1px solid #fff;"></span>
                                            @endif
                                        </td>
                                        <td>
                                            @foreach ($user->ip as $ip)
                                            {{ $ip->ip }}
                                            @endforeach
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('user.activityview', $user->id) }}" class="btn btn-info"><i class="fas fa-eye"></i></a>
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
    // onclick delete button with ajax and sweet alert
    $(document).on('click', '.delete', function(e) {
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
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    type: "DELETE",
                    headers: {
                        'X-CSRF-TOKEN': token // Use headers for CSRF token
                    },
                    success: function() {
                        Swal.fire(
                            'Deleted!',
                            'Your post has been deleted!',
                            'success'
                        ).then((result) => {
                            if (result.isConfirmed) {
                                location.reload();
                            }
                        });

                    },
                    error: function(xhr, status, error) {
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