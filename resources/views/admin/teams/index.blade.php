@section('title', 'All Teams')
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
                        <x-card-header title="All teams" />

                        <div class="card-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <h3 class="card-title">All Teams</h3>
                                <a href="{{ route('teams.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Create New
                                </a>
                            </div>
                        </div>

                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="dataTables_wrapper">
                                <table class="table table-bordered table-striped dataTable dtr-inline"
                                    id="teams">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Type</th>
                                            <th>Serial</th>
                                            <th>Total Customer</th>
                                            <th>Total Sells</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($datas as $data)
                                            <tr>
                                                <td>{{ $data->name }}</td>
                                                <td>{{ $data->team->name }}</td>
                                                <td>{{ $data->serial }}</td>
                                                <td>{{ $data->purchases_count }}</td>
                                                <td>{{ number_format((float) ($data->sells_sum ?? 0), 2) }}</td>
                                                <td class="d-flex">
                                                    <!-- Example action buttons -->
                                                    <a href="{{ route('teams.edit', $data->id) }}"
                                                        class="btn btn-sm btn-primary mr-1">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="{{ route('teams.duplicate', $data->id) }}"
                                                        class="btn btn-sm btn-info mr-1">
                                                        <i class="fas fa-copy"></i>
                                                    </a>
                                                    <a href="{{ route('teams.destroy', $data->id) }}"
                                                        class="btn btn-sm btn-danger delete">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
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
        $('#teams').DataTable();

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
