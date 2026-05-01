@extends('layouts.user')

@section('content')
    <section class="section dashboard-section">
        <div class="container">
            @include('rcic.dashboard-sidebar')
            <div class="dashboard-content">
                <!-- SECTION HEAD -->
                <div class="dashboard-head-section">
                    <div class="text-content">
                        <h1 class="dashboard-head-title">My Clients</h1>
                        <h3 class="dashboard-head-description">A list of all your assigned or booked clients</h3>
                    </div>
                </div>
                <div class="history-table">
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Client Name</th>
                                    <th>Service Name</th>
                                    <th>Status</th>
                                    <th>Last Update</th>
                                    <th>Uploaded Document</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($purchases as $purchase)
                                    <tr>
                                        <td>#{{ $purchase->submissions->order_id }}</td>
                                        <td>{{ $purchase->submissions->user->name }}</td>
                                        <td>{{ $purchase->servicess->parent ? $purchase->servicess->parent->name : $purchase->servicess->name }}
                                        </td>
                                        <td>
                                            <select
                                                class="status {{ str_replace(' ', '-', strtolower($purchase->status)) }} status-dropdown"
                                                data-purchase-id="{{ $purchase->id }}">
                                                <option value="draft" {{ strtolower($purchase->status) === strtolower('Draft') ? 'selected' : '' }}>Draft</option>
                                                <option value="Under Review" {{ strtolower($purchase->status) === strtolower('Under Review') ? 'selected' : '' }}>Under Review</option>
                                                <option value="Awaiting Review" {{ strtolower($purchase->status) === strtolower('Awaiting Review') ? 'selected' : '' }}>Awaiting Review</option>
                                                <option value="Review Completed" {{ strtolower($purchase->status) === strtolower('Review Completed') ? 'selected' : '' }}>Review Completed</option>
                                                <option value="Rejected" {{ strtolower($purchase->status) === strtolower('Rejected') ? 'selected' : '' }}>
                                                    Rejected</option>
                                                <option value="pending" {{ strtolower($purchase->status) === strtolower('Pending') ? 'selected' : '' }}>Pending</option>
                                                <option value="In Progress" {{ strtolower($purchase->status) === strtolower('In Progress') ? 'selected' : '' }}>In Progress</option>
                                                <option value="completed" {{ strtolower($purchase->status) === strtolower('Completed') ? 'selected' : '' }}>Completed</option>
                                            </select>
                                        </td>
                                        <td>{{ $purchase->updated_at->format('M d, Y') }}</td>
                                        <td>
                                            @if($purchase->documents)
                                                <a href="{{ route('auth.rcic.download.documents', $purchase->id) }}"
                                                    class="badge badge-success">Download</a>
                                            @else
                                                <span class="badge badge-danger">No</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="#" class="cta-btn view-details-btn" data-service-id="{{ $purchase->id }}"
                                                data-service-name="{{ $purchase->servicess->name }}"
                                                data-service-type="{{ $purchase->servicess->type ?? 'N/A' }}">
                                                <span>View Details</span>
                                                <span>@include('rcic.view-profile-icon')</span>
                                            </a>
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
            </div>
        </div>

        <!-- SERVICE HISTORY SIDE PANEL -->
        <div class="service-history">
            <div class="history-content">
                <button class="close-cta">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12.5 16.25L6.25 10L12.5 3.75" stroke="#1F2937" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                    <span>Close</span>
                </button>
                @foreach ($purchases as $purchase)
                    <div class="history-status" id="history-status-{{ $purchase->id }}" style="display: none;">
                        <div class="user-details">
                            <div class="up">
                                <div class="user-image">
                                @if($purchase->submissions->user->avatar)
                                    <img height="100" width="100" src="{{ asset('storage/' . $purchase->submissions->user->avatar) }}" alt="User Profile Image">
                                @else
                                    <svg width="100" height="100" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M21.6486 19.8751C20.2208 17.4067 18.0205 15.6367 15.4527 14.7976C16.7229 14.0415 17.7097 12.8893 18.2617 11.518C18.8136 10.1468 18.9002 8.63224 18.5081 7.20701C18.116 5.78178 17.2668 4.52467 16.0911 3.62873C14.9154 2.73279 13.4781 2.24756 11.9999 2.24756C10.5217 2.24756 9.08438 2.73279 7.90866 3.62873C6.73294 4.52467 5.88382 5.78178 5.49171 7.20701C5.09959 8.63224 5.18616 10.1468 5.73813 11.518C6.29009 12.8893 7.27692 14.0415 8.54708 14.7976C5.97926 15.6357 3.77895 17.4057 2.35114 19.8751C2.29878 19.9605 2.26405 20.0555 2.249 20.1545C2.23394 20.2535 2.23888 20.3545 2.2635 20.4516C2.28813 20.5487 2.33195 20.6399 2.39238 20.7197C2.45281 20.7996 2.52862 20.8666 2.61535 20.9167C2.70207 20.9667 2.79795 20.999 2.89733 21.0114C2.99671 21.0238 3.09757 21.0163 3.19397 20.9891C3.29037 20.9619 3.38034 20.9157 3.45859 20.8532C3.53684 20.7907 3.60178 20.7131 3.64958 20.6251C5.41583 17.5726 8.5377 15.7501 11.9999 15.7501C15.4621 15.7501 18.584 17.5726 20.3502 20.6251C20.398 20.7131 20.4629 20.7907 20.5412 20.8532C20.6194 20.9157 20.7094 20.9619 20.8058 20.9891C20.9022 21.0163 21.0031 21.0238 21.1024 21.0114C21.2018 20.999 21.2977 20.9667 21.3844 20.9167C21.4712 20.8666 21.547 20.7996 21.6074 20.7197C21.6678 20.6399 21.7116 20.5487 21.7363 20.4516C21.7609 20.3545 21.7658 20.2535 21.7508 20.1545C21.7357 20.0555 21.701 19.9605 21.6486 19.8751ZM6.74989 9.00011C6.74989 7.96176 7.05779 6.94672 7.63467 6.08337C8.21155 5.22001 9.03149 4.5471 9.9908 4.14974C10.9501 3.75238 12.0057 3.64841 13.0241 3.85099C14.0425 4.05356 14.978 4.55357 15.7122 5.2878C16.4464 6.02202 16.9464 6.95748 17.149 7.97589C17.3516 8.99429 17.2476 10.0499 16.8503 11.0092C16.4529 11.9685 15.78 12.7884 14.9166 13.3653C14.0533 13.9422 13.0382 14.2501 11.9999 14.2501C10.608 14.2486 9.27347 13.695 8.28922 12.7108C7.30498 11.7265 6.75138 10.392 6.74989 9.00011Z" fill="#242424"/>
                                    </svg>
                                @endif
                                </div>
                                <div class="user-info">
                                    <h3 class="name">{{ $purchase->submissions->user->name }}</h3>
                                    <p class="title" id="history-service-name">{{ $purchase->servicess->name }}</p>
                                    <select
                                        class="status {{ str_replace(' ', '-', strtolower($purchase->status)) }} status-dropdown"
                                        data-purchase-id="{{ $purchase->id }}">
                                        <option value="Draft" {{ strtolower($purchase->status) === strtolower('Draft') ? 'selected' : '' }}>Draft</option>
                                        <option value="Under Review" {{ strtolower($purchase->status) === strtolower('Under Review') ? 'selected' : '' }}>Under Review</option>
                                        <option value="Awaiting Review" {{ strtolower($purchase->status) === strtolower('Awaiting Review') ? 'selected' : '' }}>Awaiting Review</option>
                                        <option value="Review Completed" {{ strtolower($purchase->status) === strtolower('Review Completed') ? 'selected' : '' }}>Review Completed</option>
                                        <option value="Rejected" {{ strtolower($purchase->status) === strtolower('Rejected') ? 'selected' : '' }}>Rejected</option>
                                        <option value="Pending" {{ strtolower($purchase->status) === strtolower('Pending') ? 'selected' : '' }}>Pending</option>
                                        <option value="In Progress" {{ strtolower($purchase->status) === strtolower('In Progress') ? 'selected' : '' }}>In Progress</option>
                                        <option value="Completed" {{ strtolower($purchase->status) === strtolower('Completed') ? 'selected' : '' }}>Completed</option>
                                    </select>
                                </div>
                            </div>
                            <div class="down">
                                <div class="client-details">
                                    <div class="detail-item">
                                        <span class="label">Email:</span>
                                        <span class="value">{{ $purchase->submissions->user->email }}</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="label">Phone:</span>
                                        <span class="value">{{ $purchase->submissions->user->phone_number }}</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="label">Country:</span>
                                        <span class="value">{{ $purchase->submissions->user->country }}</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="label">Booking Date:</span>
                                        <span class="value">{{ $purchase->created_at->format('M d, Y') }}</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="label">Last Update:</span>
                                        <span class="value">{{ $purchase->updated_at->format('M d, Y') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            $(document).ready(function () {
                // Initialize original status for each dropdown
                $('.status-dropdown').each(function () {
                    $(this).data('original-status', $(this).val());
                });

                $('.status-dropdown').on('change', function () {
                    var $dropdown = $(this);
                    var purchaseId = $dropdown.data('purchase-id');
                    var newStatus = $dropdown.val();

                    Swal.fire({
                        title: 'Are you sure?',
                        text: `Do you want to change the status to ${newStatus}?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, update it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: '{{ route("auth.rcic.form.review.update-status") }}',
                                type: 'POST',
                                data: {
                                    purchase_id: purchaseId,
                                    status: newStatus,
                                    _token: '{{ csrf_token() }}'
                                },
                                success: function (response) {
                                    if (response.success) {
                                        // Update all dropdowns with the same purchase ID
                                        $('.status-dropdown[data-purchase-id="' + purchaseId + '"]').each(function () {
                                            // Remove all status classes
                                            $(this).removeClass('draft under-review awaiting-review review-completed rejected pending in-progress completed');
                                            // Add the new status class
                                            $(this).addClass(newStatus.toLowerCase().replace(' ', '-'));
                                            // Set the dropdown value
                                            $(this).val(newStatus);
                                            // Update original status
                                            $(this).data('original-status', newStatus);
                                        });

                                        Swal.fire(
                                            'Updated!',
                                            'The status has been updated successfully.',
                                            'success'
                                        );
                                    } else {
                                        Swal.fire(
                                            'Error!',
                                            response.message || 'Something went wrong.',
                                            'error'
                                        );
                                        // Revert to original status
                                        $dropdown.val($dropdown.data('original-status'));
                                    }
                                },
                                error: function () {
                                    Swal.fire(
                                        'Error!',
                                        'Failed to update status. Please try again.',
                                        'error'
                                    );
                                    // Revert to original status
                                    $dropdown.val($dropdown.data('original-status'));
                                }
                            });
                        } else {
                            // Revert to original status if cancelled
                            $dropdown.val($dropdown.data('original-status'));
                        }
                    });
                });
            });
        </script>
    @endpush

@endsection