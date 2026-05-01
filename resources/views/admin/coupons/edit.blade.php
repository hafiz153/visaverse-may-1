@section('title', 'Edit Coupon')
@include('admin.layouts.header')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <x-panel-header title="Edit Coupon" />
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

                    <!-- general form elements -->
                    <div class="card card-primary">

                        <x-card-header title="Edit Coupon" />

                        <!-- /.card-header -->
                        <!-- form start -->
                        <form action="{{ route('coupons.update', $data->id) }}" method="POST" enctype="multipart/form-data" id="CouponForm">
                            @csrf
                            @method('PUT')
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="code">Code</label>
                                    <input type="text" name="code" class="form-control" placeholder="Enter coupon code" value="{{ $data->code }}" required>
                                </div>
                                <div class="form-group">
                                    <label for="discount_amount">Discount Amount</label>
                                    <input type="number" name="discount_amount" class="form-control" placeholder="Enter discount amount" value="{{ $data->discount_amount }}" required>
                                </div>
                                <div class="form-group">
                                    <label for="discount_type">Discount Type</label>
                                    <select name="discount_type" class="form-control" required>
                                        <option value="percent" {{ $data->discount_type == 'percent' ? 'selected' : '' }}>Percentage</option>
                                        <option value="fixed" {{ $data->discount_type == 'fixed' ? 'selected' : '' }}>Fixed</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="expire_at">Expiration Date</label>
                                    <input type="date" name="expires_at" class="form-control" value="{{ $data->expires_at }}" required>
                                </div>
                                {{-- <div class="form-group">
                                    <label for="usage_limit">Usage Limit</label>
                                    <input type="number" name="usage_limit" class="form-control" placeholder="Enter usage limit" value="{{ $data->usage_limit }}" required>
                                </div> --}}
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select name="status" class="form-control" required>
                                        <option value="1" {{ $data->status == 1 ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ $data->status == 0 ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                            </div>
                            <!-- /.card-body -->
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </form>
                    </div>
                    <!-- /.card -->
                </div>
            </div>
        </div>
    </section>
</div>
<!-- End Content Wrapper. Contains page content -->

@push('scripts')
    <script>
        // Ajax Request form
        $('#CouponForm').on('submit', function(e) {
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
                            window.location.href = "{{ route('coupons.index') }}";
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
