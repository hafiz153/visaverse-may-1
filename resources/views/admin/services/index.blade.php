@section('title', 'All Services')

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
                        <div class="card-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <h3 class="card-title">All Services</h3>
                                <div class="d-flex align-items-center">
                                    {{-- Filter Dropdown --}}
                                    <select id="parentFilter" class="form-control mr-2" style="width: 200px;">
                                        <option value="all">All Parent Services</option>
                                        {{-- The controller now passes $servicesForFilter --}}
                                        @foreach ($servicesForFilter as $service)
                                            <option value="{{ $service->id }}">{{ $service->name }}</option>
                                        @endforeach
                                    </select>
                                    <a href="{{ route('services.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus"></i> Create New
                                    </a>
                                </div>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table class="table table-bordered table-striped" id="services-table">
                                <thead>
                                    <tr>
                                        <th>Serial</th>
                                        <th>Name</th>
                                        <th>Parent</th>
                                        <th>Type</th>
                                        <th width="120px">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- The body will be filled by DataTables --}}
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

@push('scripts')
    <script>
        $(function () {
            // Initialize the DataTable
            var table = $('#services-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('services.index') }}",
                    // Send the filter value with the AJAX request
                    data: function (d) {
                        d.parent_filter = $('#parentFilter').val();
                    }
                },
                columns: [
                    { data: 'serial', name: 'serial' },
                    { data: 'name', name: 'name' },
                    { data: 'parent', name: 'parent.name' },
                    { data: 'type', name: 'serviceType.name' },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ]
            });

            // Event listener for the filter dropdown
            $('#parentFilter').on('change', function () {
                // Reload the DataTable when the filter changes
                table.ajax.reload();
            });

            // Handle delete button with AJAX and SweetAlert
            $(document).on('click', '.delete', function (e) {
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
                            success: function (response) {
                                Swal.fire(
                                    'Deleted!',
                                    'Your service has been deleted!',
                                    'success'
                                );
                                // Reload the table data instead of the whole page
                                table.ajax.reload();
                            },
                            error: function(xhr) {
                                Swal.fire(
                                    'Error!',
                                    'Something went wrong.',
                                    'error'
                                );
                            }
                        });
                    }
                });
            });
        });
    </script>
@endpush

@include('admin.layouts.footer')