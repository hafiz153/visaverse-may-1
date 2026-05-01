@section('title', 'All Service Types')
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
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <x-card-header title="All Service Types" />

                        <div class="card-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <h3 class="card-title">All Service Types</h3>
                                <a href="{{ route('service-types.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Create New
                                </a>
                            </div>
                        </div>

                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="dataTables_wrapper">
                                <table class="table table-bordered table-striped dataTable dtr-inline"
                                    id="servicesTypes">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($datas as $data)
                                            <tr>
                                                <td>{{ $data->name }}</td>
                                                <td>
                                                    <!-- Example action buttons -->
                                                    <a href="{{ route('service-types.edit', $data->id) }}"
                                                        class="btn btn-sm btn-primary">Edit</a>
                                                    <a href="{{ route('service-types.destroy', $data->id) }}"
                                                        class="btn btn-sm btn-danger delete">Delete</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            {{-- {{ $pages->links() }} --}}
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

@push('scripts')
    <script>
        // Initialize DataTable without ajax
        $('#servicesTypes').DataTable();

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
                        data: {
                            "_token": token,
                        },
                        success: function() {
                            Swal.fire(
                                'Delete!',
                                'Poof! Your page has been deleted!',
                                'success'
                            );
                            location.reload();
                        }
                    });
                }
            });
        });
    </script>
@endpush

@include('admin.layouts.footer')
