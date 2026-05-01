@extends('layouts.user')

@section('content')
    <section class="section dashboard-section">
        <div class="container">

            {{-- Your existing sidebar include --}}
            @include('rcic.dashboard-sidebar')

            <div class="dashboard-content">

                <!-- SECTION HEAD  -->
                <div class="dashboard-head-section">
                    <div class="text-content">
                        <h1 class="dashboard-head-title">Dashboard</h1>
                        <h3 class="dashboard-head-description">Track your meetings, reviews, and client milestones in real
                            time..</h3>
                    </div>
                </div>

                <div class="dashboard-cards-container">
                    <div class="card">
                        <span class="number">{{ $purchases->upcomingMeetings }}</span>
                        <h3>Upcoming Consultations</h3>
                        <p>Newly {{ $purchases->currentMonthPurchases }} onboarded this month.</p>
                    </div>
                    <div class="card">
                        <span class="number">{{ $purchases->pendingPurchases }}</span>
                        <h3>Pending Form Reviews</h3>
                        <p>Newly {{ $purchases->currentMonthSpecificPurchases }} onboarded this month.</p>
                    </div>
                    <div class="card">
                        <span class="number">{{ $purchases->totalActiveClient }}</span>
                        <h3>Total Active Clients</h3>
                        <p>Newly {{ $purchases->currentMonthPurchases }} onboarded this month.</p>
                    </div>
                    <div class="card">
                        <span class="number">{{ $purchases->newDocumentSubmission }}</span>
                        <h3>New Document Submissions</h3>
                        <p>Newly {{ $purchases->currentMonthNewDocumentSubmission }} in the last 48 hrs.</p>
                    </div>
                </div>

                <div class="dashboard-head-section">
                    <div class="text-content">
                        <h1 class="dashboard-head-subtitle">Purchase History</h1>
                    </div>
                </div>
                <div class="group-container">
                    <div class="history-table">
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Client Name</th>
                                        <th>Service Opted</th>
                                        <th>Last Update</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($purchases as $purchase)
                                        <tr>
                                            <td>{{ $purchase->submissions->user->name }}</td>
                                            <td>
                                        {{ $purchase->servicess->parent ? $purchase->servicess->parent->name : $purchase->servicess->name }}
                                            </td>
                                            <td>
                                                {{ $purchase->updated_at->format('M d, Y') }}
                                            </td>
                                            <td>
                                                <span class="status {{ str_replace(' ', '-', strtolower($purchase->status)) }}">{{ $purchase->status }}</span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">No purchase history found</td>
                                        </tr>
                                    @endforelse

                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="chart-container">
                        <div class="chart-title">Service Type</div>
                        <canvas id="myChart" data-chart="{{ json_encode($purchases->chartData) }}"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection