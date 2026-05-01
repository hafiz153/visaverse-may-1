@section('title', 'Edit Purchase')
@include('admin.layouts.header')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <x-panel-header title="Edit Purchase" />
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">

                    @if (\Session::has('success'))
                        <div class="alert alert-success">
                            <ul>
                                <li>{!! \Session::get('success') !!}</li>
                            </ul>
                        </div>
                    @endif

                    <div class="alert alert-danger d-none"></div>

                    <div class="card card-primary">
                        <x-card-header title="Edit Purchase" />

                        <form action="{{ route('purchases.update', $purchase) }}" method="POST" enctype="multipart/form-data" id="purchases">
                            @csrf
                            @method('PUT')

                            <div class="card-body">
                                
                                <div class="form-group">
                                    <label for="commission">Commission</label>
                                    <input type="number" name="commission" class="form-control" value="{{ $purchase->commission }}" step="0.01">
                                </div>
                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Update</button>
                                <a href="{{ route('purchases.index') }}" class="btn btn-light">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@push('scripts')
<script>
    $('#purchases').on('submit', function(e) {
        e.preventDefault();
        var form = $(this);
        var url = form.attr('action'),
            method = form.attr('method');

        $.ajax({
            type: method,
            url: url,
            data: new FormData(this),
            dataType: 'JSON',
            contentType: false,
            cache: false,
            processData: false,
            beforeSend: function() {
                Swal.fire({
                    title: 'Processing...',
                    text: 'Please wait',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            },
            success: function(res) {
                Swal.close();
                if (res.status === 'success') {
                    Swal.fire({
                        title: "Success!",
                        text: res.message,
                        icon: "success",
                        button: "Ok",
                    }).then(function() {
                        window.location.href = "{{ route('purchases.index') }}";
                    });
                } else {
                    Swal.fire({
                        title: "Error!",
                        text: res.message,
                        icon: "warning",
                        button: "Ok",
                    });
                }
            },
            error: function(err) {
                Swal.close();
                var errors = err.responseJSON.errors;
                var error = '';
                $.each(errors, function(key, value) {
                    error += value + '<br>';
                });
                Swal.fire({
                    title: "Error!",
                    html: error,
                    icon: "error",
                    button: "Ok",
                });
            }
        });
    });
</script>
@endpush

@include('admin.layouts.footer')
