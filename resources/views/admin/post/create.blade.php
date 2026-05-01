@section('title', 'Add Post')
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
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <x-panel-header title="Add Post" />
    <!-- general form elements -->
    <section class="content">
        <div class="container-fluid">
            <div class="card card-primary">


                <x-card-header title="Add Post" />

                <!-- /.card-header -->
                <!-- form start -->
                {!! Form::open([
                    'route' => ['posts.store'],
                    'method' => 'post',
                    'enctype' => 'multipart/form-data',
                    'id' => 'postForm',
                ]) !!}
                <div class="card-body">
                    <div class="form-group">
                        {{ Form::label('text', 'Title') }}
                        {{ Form::text('title', null, ['class' => 'form-control', 'placeholder' => 'Title']) }}
                    </div>
                    <div class="form-group">
                        <textarea name="content" id="summernote2">
                            {{-- Place <em>some</em> <u>text</u> <strong>here</strong> --}}
                    </textarea>
                    </div>
                    <div class="form-group">
                        {{ Form::label('text', 'Status') }}
                        {{ Form::select('status', ['draft' => 'Draft', 'publish' => 'Publish'], null, ['class' => 'form-control', 'placeholder' => 'Pick a Status...']) }}
                    </div>

                    <div class="form-group">
                        {{ Form::label('text', 'Category') }}
                        {{ Form::select('category_id', $categories->pluck('name', 'id'), null, ['class' => 'form-control', 'placeholder' => 'Select a Category']) }}
                    </div>

                    <div class="form-group">
                        {{ Form::label('text', 'External Link') }}
                        {{ Form::url('external_link', null, ['class' => 'form-control', 'placeholder' => 'External Link']) }}
                    </div>

                    <div class="input-group mb-3">
                        <span style="block; width:100%; font-weight: 700; margin-bottom:10px"> Image Size:
                            Width: 430px - Height: 320px</span>
                        <label class="input-group-text" for="inputGroupFile01">Featured Image</label>
                        {{ Form::file('photo', ['class' => 'form-control', 'id' => 'fileUpload']) }}
                    </div>



                    <div data-route="#" data-url="#" class="preview-image">
                        <img src="#" alt="" style="display: none">
                    </div>

                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                    {{ Form::submit('Submit', ['class' => 'btn btn-primary']) }}
                </div>
                {!! Form::close() !!}
            </div>
        </div>
    </section>
    <!-- /.card -->

</div>
<!-- End Content Wrapper. Contains page content -->

@push('scripts')
    <script>
        // OnChange Image Preview 
        $('#fileUpload').on('change', function(e) {
            let that = $(this),
                src = window.URL.createObjectURL(this.files[0]);
            var x = document.createElement("IMG");
            x.setAttribute("src", src);
            x.style.display = 'block';
            $('.preview-image').html(x);

        });

        // Ajax Request form 
        $('#postForm').on('submit', function(e) {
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
                            window.location.href = "{{ route('posts.index') }}";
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
