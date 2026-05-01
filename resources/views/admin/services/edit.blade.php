@section('title', 'Edit Service')
@include('admin.layouts.header')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <x-panel-header title="Edit Service" />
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

                        <x-card-header title="Edit Service" />

                        <!-- /.card-header -->
                        <!-- form start -->
                        <form action="{{ route('services.update', $data->id) }}" method="POST" enctype="multipart/form-data" id="services">
                            @csrf
                            @method('PUT')
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="service_type_id">Service Type</label>
                                    <select name="service_type_id" class="form-control" required>
                                        <option value="">Select Service Type</option>
                                        @foreach($serviceTypes as $type)
                                            <option value="{{ $type->id }}" {{ $data->service_type_id == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="type">Type</label>
                                    <select name="type" class="form-control">
                                        <option value="normal" {{ $data->type == 'normal' ? 'selected' : '' }}>Normal</option>
                                        <option value="sub-service" {{ $data->type == 'sub-service' ? 'selected' : '' }}>Sub Service</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="parent_id">Parent Service</label>
                                    <select name="parent_id" class="form-control">
                                        <option value="">Select Parent Service (Optional)</option>
                                        @foreach($services as $service)
                                            <option value="{{ $service->id }}" {{ $data->parent_id == $service->id ? 'selected' : '' }}>{{ $service->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="name">Name</label>
                                    <input type="text" name="name" class="form-control" placeholder="Enter name" value="{{ $data->name }}" required>
                                </div>
                                <div class="form-group">
                                    <label for="title">Title for Service selection</label>
                                    <input type="text" name="title" class="form-control" placeholder="Enter title" value="{{ $data->title }}">
                                </div>
                                <div class="form-group">
                                    <label for="price">Price</label>
                                    <input type="number" name="price" class="form-control" placeholder="Enter price" value="{{ $data->price }}" required>
                                </div>
                                <div class="form-group">
                                    <label for="commission">Commission</label>
                                    <input type="number" name="commission" class="form-control" placeholder="Enter commission" value="{{ $data->commission }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="processing_time">Processing Time</label>
                                    <input type="text" name="processing_time" class="form-control" placeholder="Enter processing time (e.g. [1,2,3])" value="{{ $data->processing_time }}">
                                </div>
                                <div class="form-group">
                                    <label for="serial">Serial</label>
                                    <input type="number" name="serial" class="form-control" placeholder="Enter serial number" value="{{ $data->serial }}">
                                </div>
                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea name="description" class="form-control" rows="3" placeholder="Enter description" required>{{ $data->description }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label for="icon">Icon</label>
                                    <div class="input-group">
                                        <span class="input-group-btn">
                                            <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary">
                                                <i class="fa fa-picture-o"></i> Choose
                                            </a>
                                        </span>
                                        <input id="thumbnail" class="form-control" type="text" name="icon" value="{{ $data->icon }}">
                                    </div>
                                    <div id="holder" style="margin-top:15px;max-height:100px;">
                                        @if($data->icon)
                                            <img src="{{ $data->icon }}" style="height: 5rem;">
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="formurl">Form Id</label>
                                    <input type="text" value="{{ $data->formurl }}" name="formurl" class="form-control" placeholder="Enter form Id" >
                                </div>

                                <div class="form-group">
                                    <label for="button_title">Button Title</label>
                                    <input type="text" value="{{ $data->button_title }}" name="button_title" class="form-control" placeholder="Enter button title" >
                                </div>
                                <div class="form-group">
                                    <label for="button_link">Button Link</label>
                                    <input type="text" value="{{ $data->button_link }}" name="button_link" class="form-control" placeholder="Enter button link" >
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
        // Laravel File Manager integration
        $('#lfm').on('click', function(event) {
            event.preventDefault();
            window.open('/laravel-filemanager?type=files', 'FileManager', 'width=900,height=600');
            window.SetUrl = function (items) {
                var file_path = items.map(function (item) {
                    return item.url;
                }).join(',');
                // set the selected file path to the input
                $('#thumbnail').val(file_path);
                // show preview if needed
                $('#holder').html('<img src="' + file_path + '" style="height: 5rem;">');
            };
        });

        // Ajax Request form
        $('#services').on('submit', function(e) {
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
                            window.location.href = "{{ route('services.index') }}";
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
