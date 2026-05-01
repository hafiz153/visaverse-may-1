@section('title', 'Add Menu')
@include('admin.layouts.header')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

    @if (\Session::has('success'))
    <div class="alert alert-success">
        <ul>
            <li>{!! \Session::get('success') !!}</li>
        </ul>
    </div>
    @endif

    <x-panel-header title="Add New Menu" />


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

                <x-card-header title="Add New Menu" />

                <!-- /.card-header -->
                <!-- form start -->
                <form action="{{ route('mailchimp.campaigns.store') }}" method="POST" id="MenuForm">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label for="title">Campaign Name</label>
                            <input type="text" class="form-control" id="title" name="title" placeholder="Campaign Name" required>
                        </div>
                        <div class="form-group">
                            <label for="title">Sender Name</label>
                            <input type="text" class="form-control" id="title" value="{{auth()->user()->name}}" name="sender_name" placeholder="Sender Name" required>
                        </div>
                        <div class="form-group">
                            <label for="title">Sender Email</label>
                            <input type="text" class="form-control" id="title" value="{{auth()->user()->email}}" name="sender_email" placeholder="Sender Email" required>
                        </div>

                        <div class="form-group">
                            <label for="title">Campaign Type</label>
                            <select class="form-control" aria-label="Default select example" name="type" required>
                                <option selected>Select Campaign Type</option>
                                <option value="regular">Regular</option>
                                <option value="plaintext">Plaintext</option>
                                <option value="absplit">Absplit</option>
                                <option value="rss">RSS</option>
                                <option value="variate">Variate</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="title">Audiences</label>
                            <select class="form-control" aria-label="Default select example" id="audiences" name="audiences[]" multiple required>
                                @foreach($audiences as $audience)
                                <option value="{{ $audience['id'] }}">{{ $audience['name'] }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="title">Template</label>
                            <select class="form-control" aria-label="Default select example" name="template" required>
                                <option selected>Select Template</option>
                                @foreach($templates as $template)
                                <option value="{{ $template['id'] }}">{{ $template['name'] }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea class="form-control" id="description" name="description"></textarea>
                        </div>

                    </div>
                    <!-- /.card-body -->

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Submit</button>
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
    $('#MenuForm').on('submit', function(e) {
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
                        'Campaign created successfully',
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