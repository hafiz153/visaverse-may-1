@include('admin.layouts.header')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Earnings</h1>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered table-striped" id="earnings">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>User</th>
                                <th>Service Purchased</th>
                                <th>Amount</th>
                                <th>RCIC Assigned</th>
                                <th>Commission Paid</th>
                                {{-- <th>Payment Status</th> --}}
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($earnings as $earning)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($earning->created_at)->format('M d, Y') }}</td>
                                <td>{{ $earning->submissions->user->name }}</td>
                                <td>{{ $earning->servicess->name }}</td>
                                <td>${{ number_format($earning->total, 2) }} CAD</td>
                                <td>{{ $earning->rcic ? $earning->rcic->name : '—' }}</td>
                                <td>{{ $earning->commission ? '$'.number_format($earning->commission, 2).' CAD' : '—' }}</td>
                                {{-- <td><span class="badge badge-{{ $earning->status == 'Completed' ? 'success' : 'warning' }}">{{ $earning->status }}</span></td> --}}
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- /.content-wrapper -->

@push('scripts')
<script>
     $('#earnings').DataTable();
</script>
    
@endpush

@include('admin.layouts.footer')