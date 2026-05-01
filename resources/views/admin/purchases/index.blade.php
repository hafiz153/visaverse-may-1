@section('title', 'All Purchases')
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
                                <h3 class="card-title">All Purchases</h3>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table class="table table-bordered table-striped" id="purchases-table">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Name</th>
                                        <th>RCIC</th>
                                        <th>Services</th>
                                        <th>Subtotal</th>
                                        <th>Discount</th>
                                        <th>VAT</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Meeting Time</th>
                                        <th>Commission</th>
                                        <th width="120px">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($purchases as $purchase)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($purchase->created_at)->format('M d, Y') }}</td>
                                            <td>{{ $purchase->submissions->user->name }}</td>
                                            <td>{{ $purchase->rcic ? $purchase->rcic->name : 'Not assigned' }}</td>
                                            <td>{{ $purchase->servicess->name }} {{ $purchase->servicess->parent ? '(' . $purchase->servicess->parent->name . ')' : '' }}</td>
                                            <td>${{ number_format($purchase->submissions->subtotal ?? 0, 2) }}</td>
                                            <td>${{ number_format($purchase->submissions->discount ?? 0, 2) }}</td>
                                            <td>${{ number_format($purchase->submissions->vat ?? 0, 2) }}</td>
                                            <td>${{ number_format($purchase->submissions->total ?? 0, 2) }}</td>
                                            <td>
                                                <span
                                                    class="badge badge-{{ $purchase->status === 'pending' ? 'warning' : ($purchase->status === 'completed' ? 'success' : 'danger') }}">
                                                    {{ ucfirst($purchase->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($purchase->meeting_time)
                                                    @php
                                                        $meetingData = json_decode($purchase->meeting_time, true);
                                                    @endphp
                                                    {{ $meetingData['time'] ?? 'N/A' }}
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                            <td>${{ number_format($purchase->commission, 2) }}</td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="{{ route('purchases.edit', $purchase->id) }}"
                                                        class="btn btn-sm btn-warning">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    {{-- <a href="{{ route('purchases.destroy', $purchase->id) }}"
                                                        class="btn btn-sm btn-danger delete">
                                                        <i class="fas fa-trash"></i>
                                                    </a> --}}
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

@push('scripts')
    <script>
        $(function () {
            // Initialize the DataTable
            var table = $('#purchases-table').DataTable();
            // Sort the first column (Date) in descending order by default
            table.order([0, 'desc']);
            table.draw();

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
                                    'Your purchase has been deleted!',
                                    'success'
                                );
                                // Reload the table data instead of the whole page
                                table.ajax.reload();
                            },
                            error: function (xhr) {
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