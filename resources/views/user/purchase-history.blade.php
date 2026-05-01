@extends('layouts.user')
@section('content')
    <section class="section dashboard-section">
        <div class="container">
            @include('user.dashboard-sidebar')
            <div class="dashboard-content">
                <!-- SECTION HEAD  -->
                <div class="dashboard-head-section">
                    <div class="text-content">
                        <h1 class="dashboard-head-title">My Purchase History</h1>
                        <h3 class="dashboard-head-description">Here's an overview of your Purchase history.</h3>
                    </div>
                </div>

                <div class="history-table">
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Purchase Date</th>
                                    <th>Service Name</th>
                                    <th>RCIC Consultant</th>
                                    <th>Pricing</th>
                                    <th>Status</th>
                                    <th>Invoice</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($purchases as $purchase)
                                <tr>
                                    <td>#{{ $purchase->submissions->order_id }}</td>
                                    <td>{{ $purchase->created_at->format('M d, Y') }}</td>
                                    <td>{{ $purchase->servicess->name }}{{ $purchase->servicess->parent ? ' (' . $purchase->servicess->parent->name . ')' : '' }}</td>
                                    <td class="{{ !$purchase->rcic ? 'unassigned' : '' }}">
                                        {{ $purchase->rcic ? $purchase->rcic->name : 'Not assigned' }}
                                    </td>
                                    <td>${{ number_format($purchase->submissions->total, 2) }}</td>
                                    <td><span class="status {{ str_replace(' ', '-', strtolower($purchase->status)) }} ">{{ $purchase->status }}</span></td>
                                    <td>
                                        <a href="{{ route('auth.export.pdf', $purchase->submissions->id) }}" class="download-link">
                                            <span>Download</span>
                                            <span> @include('user.download-icon')</span>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">No purchase history found</td>
                                </tr>
                                @endforelse
                                {{-- <tr>
                                    <td>#WSA12345</td>
                                    <td>Feb 10, 2025</td>
                                    <td>Work Permit Application</td>
                                    <td>Agnes Pouros</td>
                                    <td>$130</td>
                                    <td><span class="status pending">Pending</span></td>
                                    <td>
                                        <a href="#" class="download-link">
                                            <span>Download</span>
                                            <span> @include('user.download-icon')</span>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#WSA12345</td>
                                    <td>Feb 10, 2025</td>
                                    <td>Work Permit Application</td>
                                    <td>Agnes Pouros</td>
                                    <td>$130</td>
                                    <td><span class="status under-review">Under Review</span></td>
                                    <td>
                                        <a href="#" class="download-link">
                                            <span>Download</span>
                                            <span> @include('user.download-icon')</span>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#WSA12345</td>
                                    <td>Feb 10, 2025</td>
                                    <td>Business Immigration Strategy</td>
                                    <td>Agnes Pouros</td>
                                    <td>$130</td>
                                    <td><span class="status in-progress">In Progress</span></td>
                                    <td>
                                        <a href="#" class="download-link">
                                            <span>Download</span>
                                            <span> @include('user.download-icon')</span>
                                        </a>
                                    </td>
                                </tr> --}}
                       

                            </tbody>
                        </table>
                    </div>

                </div>

            </div>
        </div>
    </section>
@endsection