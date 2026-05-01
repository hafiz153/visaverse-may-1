@include('admin.layouts.header')

<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Analytics Dashboard</h1>
                </div>
            </div>

            <!-- Revenue Cards -->
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Today's Revenue</h5>
                            <h2 class="card-text">${{ number_format($todayRevenue, 2) }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Weekly Revenue</h5>
                            <h2 class="card-text">${{ number_format($weeklyRevenue, 2) }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Monthly Revenue</h5>
                            <h2 class="card-text">${{ number_format($monthlyRevenue, 2) }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Total Revenue</h5>
                            <h2 class="card-text">${{ number_format($totalRevenue, 2) }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Top Services Table -->
            <div class="row mt-4">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Top Services</h3>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Service Name</th>
                                            <th>Total Orders</th>
                                            <th>Revenue</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($topServices as $service)
                                        <tr>
                                            <td>{{ $service->name }}</td>
                                            <td>{{ $service->purchase_count }}</td>
                                            <td>${{ number_format($service->total_price, 2) }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@include('admin.layouts.footer')