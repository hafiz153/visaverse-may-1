@section('title', 'Add Service Type')
@include('admin.layouts.header')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <x-panel-header title="Add Service Type" />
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

                        <x-card-header title="Add Service Type" />

                        <!-- /.card-header -->
                        <!-- form start -->
                        <form action="{{ route('service-types.store') }}" method="POST" enctype="multipart/form-data" id="CategoryTypeForm">
                            @csrf
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="name">Name</label>
                                    <input type="text" name="name" class="form-control" placeholder="Enter name" required>
                                </div>
                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea name="description" class="form-control" rows="3" placeholder="Enter description" required></textarea>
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
            </div>
        </div>
    </section>
</div>
<!-- End Content Wrapper. Contains page content -->

@push('scripts')
    <script>
        // Ajax Request form
        $('#CategoryTypeForm').on('submit', function(e) {
            e.preventDefault();
            var form = $(this);
            var url = form.attr('action'),
                method = form.attr('method');

            $.ajax({
                type: method,
                url: url,
                data: new FormData(this), // serializes the form's elements.
                dataType: 'JSON',
                contentType: false,
                cache: false,
                processData: false,
                beforeSend: function() {
                    // Show loading before sending the request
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
                    // swal close
                    Swal.close();
                    // swal success message and redirect to posts index page
                    if (res.status === 'success') {
                        Swal.fire({
                            title: "Success!",
                            text: res.message,
                            icon: "success",
                            button: "Ok",
                        }).then(function() {
                            window.location.href = "{{ route('service-types.index') }}";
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
