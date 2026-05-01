@extends('layouts.user')
@section('content')
    <section class="section dashboard-section">
        <div class="container">
            @include('rcic.dashboard-sidebar')
            <div class="dashboard-content">
                <!-- SECTION HEAD  -->
                <div class="dashboard-head-section">
                    <div class="text-content">
                        <h1 class="dashboard-head-title">Form Reviews</h1>
                        <h3 class="dashboard-head-description">Access and manage all your clients’ immigration forms from
                            one place.</h3>
                    </div>
                </div>

                <div class="history-table">
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Client Name</th>
                                    <th>Form Type</th>
                                    <th>Last Edited</th>
                                    <th>Language</th>
                                    <th>Form Status</th>
                                    <th>Download</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($purchases as $purchase)
                                    <tr>
                                        <td>{{ $purchase->submissions->user->name }}</td>
                                        <td>{{ $purchase->form->name ?? 'N/A' }}</td>
                                        <td>{{ $purchase->updated_at->format('M d, Y') }}</td>
                                        <td>{{ $purchase->language }}</td>
                                        <td>
                                            <select class="status {{ strtolower($purchase->status) }} status-dropdown"
                                                data-purchase-id="{{ $purchase->id }}">
                                                <option value="Draft" {{ strtolower($purchase->status) === strtolower('Draft') ? 'selected' : '' }}>Draft</option>
                                                <option value="Under Review" {{ strtolower($purchase->status) === strtolower('Under Review') ? 'selected' : '' }}>Under Review</option>
                                                <option value="Awaiting Review" {{ strtolower($purchase->status) === strtolower('Awaiting Review') ? 'selected' : '' }}>Awaiting Review</option>
                                                <option value="Review Completed" {{ strtolower($purchase->status) === strtolower('Review Completed') ? 'selected' : '' }}>Review Completed</option>
                                                <option value="Rejected" {{ strtolower($purchase->status) === strtolower('Rejected') ? 'selected' : '' }}>
                                                    Rejected</option>
                                                <option value="Pending" {{ strtolower($purchase->status) === strtolower('Pending') ? 'selected' : '' }}>Pending</option>
                                                <option value="In Progress" {{ strtolower($purchase->status) === strtolower('In Progress') ? 'selected' : '' }}>In Progress</option>
                                                <option value="Completed" {{ strtolower($purchase->status) === strtolower('Completed') ? 'selected' : '' }}>Completed</option>
                                            </select>
                                        </td>
                                        <td>
                                            @if ($purchase->userforms && count($purchase->userforms) > 0)
                                                <a href="/user/services/{{ $purchase->id }}/download-pdf"
                                                    class="cta-btn small download-pdf">
                                                    @include('user.download-icon')
                                                </a>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('auth.form.rcic.form-review.show', $purchase->id) }}"
                                                target="_blank" class="cta-btn view-details-btn">
                                                <span>View Details</span>
                                                <span>@include('rcic.view-profile-icon')</span>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No Form found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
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