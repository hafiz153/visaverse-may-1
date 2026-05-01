@section('title', 'Edit Campaign')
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

    <x-panel-header title="Edit Campaign" />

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
            <!-- general form elements -->
            <div class="card card-primary">

                <x-card-header title="Edit Campaign" />

                <!-- /.card-header -->
                <!-- form start -->
                <form action="{{ route('mailchimp.campaigns.update', $campaign['id']) }}" method="POST" id="CampaignForm">
                    @csrf
                    @method('PATCH')
                    <div class="card-body">
                        <div class="form-group">
                            <label for="title">Campaign Name</label>
                            <input type="text" class="form-control" id="title" name="title" 
                                   value="{{ $campaign['settings']['title'] ?? '' }}" 
                                   placeholder="Campaign Name" required>
                        </div>
                        <div class="form-group">
                            <label for="sender_name">Sender Name</label>
                            <input type="text" class="form-control" id="sender_name" 
                                   value="{{ $campaign['settings']['from_name'] ?? auth()->user()->name }}" 
                                   name="sender_name" placeholder="Sender Name" required>
                        </div>
                        <div class="form-group">
                            <label for="sender_email">Sender Email</label>
                            <input type="email" class="form-control" id="sender_email" 
                                   value="{{ $campaign['settings']['reply_to'] ?? auth()->user()->email }}" 
                                   name="sender_email" placeholder="Sender Email" required>
                        </div>

                        <div class="form-group">
                            <label for="type">Campaign Type</label>
                            <select class="form-control" aria-label="Default select example" name="type" required>
                                <option value="">Select Campaign Type</option>
                                <option value="regular" {{ ($campaign['type'] ?? '') == 'regular' ? 'selected' : '' }}>Regular</option>
                                <option value="plaintext" {{ ($campaign['type'] ?? '') == 'plaintext' ? 'selected' : '' }}>Plaintext</option>
                                <option value="absplit" {{ ($campaign['type'] ?? '') == 'absplit' ? 'selected' : '' }}>Absplit</option>
                                <option value="rss" {{ ($campaign['type'] ?? '') == 'rss' ? 'selected' : '' }}>RSS</option>
                                <option value="variate" {{ ($campaign['type'] ?? '') == 'variate' ? 'selected' : '' }}>Variate</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="audiences">Audiences</label>
                            <select class="form-control" aria-label="Default select example" id="audiences" name="audiences[]" multiple required>
                                @foreach($audiences as $audience)
                                <option value="{{ $audience['id'] }}" 
                                        {{ isset($campaign['recipients']['list_id']) && $campaign['recipients']['list_id'] == $audience['id'] ? 'selected' : '' }}>
                                    {{ $audience['name'] }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="template">Template</label>
                            <select class="form-control" aria-label="Default select example" name="template" required>
                                <option value="">Select Template</option>
                                @foreach($templates as $template)
                                <option value="{{ $template['id'] }}" 
                                        {{ isset($campaign['settings']['template_id']) && $campaign['settings']['template_id'] == $template['id'] ? 'selected' : '' }}>
                                    {{ $template['name'] }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea class="form-control" id="description" name="description">{{ $campaign['settings']['preview_text'] ?? '' }}</textarea>
                        </div>

                    </div>
                    <!-- /.card-body -->

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Update Campaign</button>
                        <a href="{{ route('mailchimp.campaigns.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
            <!-- /.card -->
        </div>
    </section>
</div>
<!-- End Content Wrapper. Contains page content -->

@push('scripts')
<script>
    $('#audiences').select2({
        placeholder: "Select Audiences",
        allowClear: true,
        width: '100%'
    });
    
    $('#CampaignForm').on('submit', function(e) {
        e.preventDefault();
        var form = $(this),
            formData = form.serialize();

        $.ajax({
            method: form.attr('method'),
            url: form.attr('action'),
            data: formData,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
                    var errorMessage = '';
                    for (var field in errors) {
                        errorMessage += errors[field][0] + '\n';
                    }
                    Swal.fire('Validation Error', errorMessage, 'error');
                } else {
                    Swal.fire('Error', 'Something went wrong. Please try again.', 'error');
                }
            },
            success: function(response) {
                if (response.redirect) {
                    window.location.href = response.redirect;
                } else {
                    Swal.fire(
                        'Success!',
                        'Campaign updated successfully',
                        'success'
                    ).then(() => {
                        window.location.href = '{{ route("mailchimp.campaigns.index") }}';
                    });
                }
            }
        });
    });
</script>
@endpush

@include('admin.layouts.footer')
