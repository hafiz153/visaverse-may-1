@section('title', 'Campaigns')
@include('admin.layouts.header')

<meta name="csrf-token" content="{{ csrf_token() }}">


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

    @if (\Session::has('success'))
        <div class="alert alert-success">
            <ul>
                <li>{!! \Session::get('success') !!}</li>
            </ul>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <x-panel-header title="Campaigns" />

    <section class="content">
        <div class="container-fluid">
            <!-- general form elements -->
            <div class="d-flex justify-content-end mb-4">
                <a class="btn btn-primary" href="{{ route('mailchimp.campaigns.create') }}" role="button">Add Campaigns</a>
            </div>

            <div class="card card-primary">

                <x-card-header title="Campaigns" />

                <!-- /.card-header -->
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Template ID</th>
                            <th>Emails Sent</th>
                            <th style="width: 40px">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($campaigns as $key => $campaign)
                            <tr>
                                <td> {{ $key + 1 }}</td>
                                @if(isset($campaign['settings']) && !empty($campaign['settings']))
                                     <td>{{ $campaign['settings']['title'] ?? '' }}</td>
                                @endif
                                <td>{{ ucfirst($campaign['type'] ?? '') }}</td>
                                <td>
                                    @php
                                        $status = $campaign['status'] ?? 'draft';
                                        $statusClass = '';
                                        switch($status) {
                                            case 'sent':
                                                $statusClass = 'badge-success';
                                                break;
                                            case 'sending':
                                                $statusClass = 'badge-warning';
                                                break;
                                            case 'paused':
                                                $statusClass = 'badge-secondary';
                                                break;
                                            case 'schedule':
                                                $statusClass = 'badge-info';
                                                break;
                                            default:
                                                $statusClass = 'badge-primary';
                                        }
                                    @endphp
                                    <span class="badge {{ $statusClass }}">{{ ucfirst($status) }}</span>
                                </td>
                                @if(isset($campaign['settings']) && !empty($campaign['settings']))
                                <td>{{ $campaign['settings']['template_id'] ?? '' }}</td>
                                @endif
                                <td>{{ $campaign['emails_sent'] ?? '' }}</td>
                                <td>
                                    <div class="d-flex">
                                        <button class="btn btn-success mr-2 send-now-btn" data-campaign-id="{{ $campaign['id'] }}" title="Send Now">
                                            <i class="fas fa-paper-plane"></i>
                                        </button>
                                        <button class="btn btn-info mr-2 schedule-btn" data-campaign-id="{{ $campaign['id'] }}" title="Schedule">
                                            <i class="fas fa-clock"></i>
                                        </button>
                                        @php
                                            $canEdit = !in_array($campaign['status'] ?? 'draft', ['sent', 'sending', 'paused']);
                                        @endphp
                                        <a href="{{ route('mailchimp.campaigns.edit', $campaign['id']) }}" 
                                           class="btn btn-warning mr-2 {{ !$canEdit ? 'disabled' : '' }}" 
                                           title="{{ $canEdit ? 'Edit Campaign' : 'Cannot edit - Campaign status: ' . ucfirst($campaign['status'] ?? 'draft') }}"
                                           @if(!$canEdit) onclick="return false;" @endif>
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="/starlight-bridgetech-249/mailchimp/campaigns/{{ $campaign['id'] }}"
                                            class="btn btn-danger mr-2 delete" title="Delete Campaign">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
            <!-- /.card -->
        </div>
    </section>

    <!-- Schedule Campaign Modal -->
    <div class="modal fade" id="scheduleModal" tabindex="-1" role="dialog" aria-labelledby="scheduleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="scheduleModalLabel">Schedule Campaign</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="scheduleForm">
                        <div class="form-group">
                            <label for="send_time">Send Date & Time</label>
                            <input type="datetime-local" class="form-control" id="send_time" name="send_time" required>
                            <small class="form-text text-muted">Select the date and time when you want to send this campaign.</small>
                        </div>
                        <input type="hidden" id="campaign_id" name="campaign_id">
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="confirmSchedule">Schedule Campaign</button>
                </div>
            </div>
        </div>
    </div>

</div>
<!-- End Content Wrapper. Contains page content -->

@push('styles')
<style>
    .btn.disabled {
        opacity: 0.6;
        cursor: not-allowed;
        pointer-events: none;
    }
</style>
@endpush

@push('scripts')
    <script>
        // Setup CSRF token for AJAX requests
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Send Now button functionality
        $('.send-now-btn').on('click', function(e) {
            e.preventDefault();
            var campaignId = $(this).data('campaign-id');
            var button = $(this);
            
            Swal.fire({
                title: 'Send Campaign Now?',
                text: "This campaign will be sent immediately to all subscribers.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, Send Now!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Disable button and show loading
                    button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
                    
                    $.ajax({
                        method: 'POST',
                        url: '/starlight-bridgetech-249/mailchimp/campaigns/' + campaignId + '/send',
                        success: function(response) {
                            Swal.fire(
                                'Sent!',
                                'Campaign has been sent successfully.',
                                'success'
                            );
                            button.prop('disabled', false).html('<i class="fas fa-paper-plane"></i>');
                        },
                        error: function(xhr) {
                            var errorMessage = 'Failed to send campaign.';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
                            }
                            Swal.fire(
                                'Error!',
                                errorMessage,
                                'error'
                            );
                            button.prop('disabled', false).html('<i class="fas fa-paper-plane"></i>');
                        }
                    });
                }
            });
        });

        // Schedule button functionality
        $('.schedule-btn').on('click', function(e) {
            e.preventDefault();
            var campaignId = $(this).data('campaign-id');
            $('#campaign_id').val(campaignId);
            $('#scheduleModal').modal('show');
        });

        // Schedule form submission
        $('#confirmSchedule').on('click', function() {
            var campaignId = $('#campaign_id').val();
            var sendTime = $('#send_time').val();
            var button = $(this);
            
            if (!sendTime) {
                Swal.fire('Error!', 'Please select a date and time.', 'error');
                return;
            }
            
            // Disable button and show loading
            button.prop('disabled', true).text('Scheduling...');
            
            $.ajax({
                method: 'POST',
                url: '/starlight-bridgetech-249/mailchimp/campaigns/' + campaignId + '/schedule',
                data: {
                    send_time: sendTime
                },
                success: function(response) {
                    $('#scheduleModal').modal('hide');
                    Swal.fire(
                        'Scheduled!',
                        'Campaign has been scheduled successfully.',
                        'success'
                    );
                    button.prop('disabled', false).text('Schedule Campaign');
                    $('#scheduleForm')[0].reset();
                },
                error: function(xhr) {
                    var errorMessage = 'Failed to schedule campaign.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    Swal.fire(
                        'Error!',
                        errorMessage,
                        'error'
                    );
                    button.prop('disabled', false).text('Schedule Campaign');
                }
            });
        });

        // Delete functionality
        $('.delete').on('click', function(e) {
            e.preventDefault();
            var url = $(this).attr('href');
            var parents = $(this).parents('.table tr');
            var button = $(this);
            
            // Debug: Log the URL being used
            console.log('Delete URL:', url);
            
            Swal.fire({
                title: 'Delete Campaign?',
                text: "This campaign will be permanently deleted. This action cannot be undone.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Disable button and show loading
                    button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
                    
                    $.ajax({
                        method: 'DELETE',
                        url: url,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            Swal.fire(
                                'Deleted!',
                                'Campaign has been deleted successfully.',
                                'success'
                            );
                            parents.fadeOut(300, function() {
                                $(this).remove();
                            });
                            window.location.reload();
                        },
                        error: function(xhr) {
                            window.location.reload();
                        }
                    });
                }
            });
        });
    </script>
@endpush

@include('admin.layouts.footer')
