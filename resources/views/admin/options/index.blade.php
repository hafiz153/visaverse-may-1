@section('title', 'Theme Options')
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

    <x-panel-header title="Settings" />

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
                <x-card-header title="Settings" />

                <!-- /.card-header -->

                <!-- form start -->
                <form action="{{ route('options.update') }}" method="POST" id="optionForm" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">

                        <div class="form-group">
                            <label for="meta_title">Meta Title</label>
                            <input type="text" name="meta_title" class="form-control" placeholder="Title"
                                value="{{ $formValue->meta_title }}">
                        </div>
                        <div class="form-group">
                            <label for="address">Address</label>
                            <textarea name="address" class="form-control" placeholder="Address">{{ $formValue->address }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="phone_number">Phone Number</label>
                                    <input type="text" name="phone_number" class="form-control"
                                        placeholder="Phone Number" value="{{ $formValue->phone_number }}">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="text" name="email" class="form-control" placeholder="Email"
                                        value="{{ $formValue->email }}">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="vat_tax">Vat Tax</label>
                            <input type="text" name="vat_tax" class="form-control" placeholder="Vat Tax"
                                value="{{ $formValue->vat_tax ?? '' }}">
                        </div>

                        <div class="row">
                            <div class="col-md-5">
                                <div class="form-group social-input-row-left">
                                    <label for="social">Social</label>
                                    @foreach ($socials as $key => $social)
                                        <input type="text" name="soical[]" class="form-control soical-input"
                                            placeholder="Social" value="{{ $key }}">
                                    @endforeach
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group social-input-row-right">
                                    <label for="social_url">Url</label>
                                    @foreach ($socials as $key => $url)
                                        <input type="text" name="soical_url[]" class="form-control soical-input"
                                            placeholder="Url" value="{{ $url }}">
                                    @endforeach
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="add-more-social form-group">
                                    <button type="button" class="btn btn-info btn-flat"><i
                                            class="nav-icon fas fa-plus"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="input-group mb-3">
                            <label class="input-group-text" for="inputGroupFile01">Logo Upload</label>
                            <input type="file" name="photo" class="form-control" id="fileUpload">
                        </div>

                        <div id="csrf" style="display:none">{{ csrf_token() }}</div>
                        <div data-route="{{ route('options.remove.featured') }}" data-url="{{ $formValue->src }}"
                            class="preview-image">
                            @empty(!$formValue->src)
                                <img src="{{ Storage::url($formValue->src) }}" alt="">
                            @endempty
                        </div>

                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Update</button>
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
        // Add More Soical Inputs
        $('.add-more-social').on('click', function(e) {
            e.preventDefault();
            $('.social-input-row-left').append(
                '<input class="form-control soical-input" name="soical[]" placeholder="Social" type="text">');
            $('.social-input-row-right').append(
                '<input class="form-control soical-input" name="soical_url[]" placeholder="Url" type="text">');
        });

        // Triger Submit Accusation
        $('#optionForm').on('submit', function(e) {
            e.preventDefault();
            var form = $(this);
            var url = form.attr('action');

            $.ajax({
                url: url,
                method: "POST",
                data: new FormData(this),
                dataType: 'JSON',
                contentType: false,
                cache: false,
                processData: false,
                success: function(res) {
                    if (res.status === 'success') {
                        Swal.fire('Success', res.message, 'success');
                    } else {
                        Swal.fire('Error', 'Unexpected response format', 'error');
                    }
                },
                error: function(res) {
                    const errorMessage = res.responseJSON?.message || 'Something went wrong!';
                    Swal.fire('Error', errorMessage, 'error');
                }

            });

        });
        // OnChange Image Preview
        $('#fileUpload').on('change', function(e) {
            let that = $(this),
                src = window.URL.createObjectURL(this.files[0]);
            var x = document.createElement("IMG");
            x.setAttribute("src", src);
            $('.preview-image').html(x);

        });
        // OnChange Image Preview
        $('#fileUpload1').on('change', function(e) {
            let that = $(this),
                src = window.URL.createObjectURL(this.files[0]);
            var x = document.createElement("IMG");
            x.setAttribute("src", src);
            $('.preview-image1').html(x);

        });
    </script>
@endpush

@include('admin.layouts.footer')
