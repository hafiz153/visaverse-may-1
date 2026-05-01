@section('title', 'Edit Post')
@include('admin.layouts.header')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <x-panel-header title="Edit Post" />
    <section class="content">
        <div class="container-fluid">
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




            <!-- general form elements -->
            <div class="card card-primary">
                <x-card-header title="Edit Post" />

                <!-- form start -->
                {!! Form::open([
                    'route' => ['posts.update', $formValue->id],
                    'method' => 'PUT',
                    'enctype' => 'multipart/form-data',
                    'id' => 'postForm',
                ]) !!}
                <div class="card-body">
                    <div class="form-group">
                        {{ Form::label('text', 'Title') }}
                        {{ Form::text('title', $formValue->title, ['class' => 'form-control', 'placeholder' => 'Title']) }}
                    </div>
                    <div class="form-group">

                        <textarea name="content" id="summernote2">{{ $formValue->content }}</textarea>
                    </div>
                    <div class="form-group">
                        {{ Form::label('text', 'Status') }}
                        {{ Form::select('status', ['draft' => 'Draft', 'publish' => 'Publish'], $selectedStatus, ['class' => 'form-control', 'placeholder' => 'Pick a Status...']) }}
                    </div>
                    <div class="form-group">
                        {{ Form::label('text', 'Category') }}
                        {{ Form::select('category_id', $categories, $selectedCategory, ['class' => 'form-control']) }}

                    </div>

                    <div class="form-group">
                        {{ Form::label('text', 'External Link') }}
                        {{ Form::text('external_link', $formValue->external_link, ['class' => 'form-control', 'placeholder' => 'External Link']) }}
                    </div>

                    <div class="input-group mb-3">
                        <span style="block; width:100%; font-weight: 700; margin-bottom:10px"> Image Size:
                            Width: 430px - Height: 320px</span>
                        <label class="input-group-text" for="inputGroupFile01">Featured Image</label>
                        {{ Form::file('photo', ['class' => 'form-control', 'id' => 'fileUpload']) }}
                    </div>


                    <div id="csrf" style="display:none">{{ csrf_token() }}</div>
                    <div data-route="{{ route('post.remove.featured', $formValue->id) }}"
                        data-post="{{ $formValue->id }}" data-url="{{ $formValue->thumbnail_path }}"
                        class="preview-image">
                        @empty(!$formValue->thumbnail_path)
                            <img src="{{ Storage::url($formValue->thumbnail_path) }}" alt="">
                            <div class="hover">
                                <i class="fas fa-trash"></i>
                            </div>
                        @endempty
                    </div>

                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                    {{ Form::submit('Update', ['class' => 'btn btn-primary']) }}
                </div>
                {!! Form::close() !!}
            </div>
            <!-- /.card -->

        </div>
    </section>

</div>
<!-- End Content Wrapper. Contains page content -->
@push('scripts')
    <script>
        // Remove Featured Image
        $('.preview-image').on('click', function(e) {
            var that = $(this),
                url = that.attr('data-route'),
                post = that.attr('data-post'),
                token = $('#csrf').text();
            src = that.attr('data-url');

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url,
                        method: "POST",
                        data: {
                            _token: token,
                            src,
                            post
                        },
                        dataType: 'JSON',
                        success: function(res) {
                            if (res.status == true) {
                                Swal.fire(
                                    'Deleted!',
                                    'Your file has been deleted.',
                                    'success'
                                );
                                $('.preview-image').remove();
                                return;
                            }
                            Swal.fire(
                                'Warning!',
                                'Something went wrong!',
                                'warning'
                            );

                        }
                    });
                }


            });
        });

        // Ajax Request form 
        $('#postForm').on('submit', function(e) {
            e.preventDefault();
            var form = $(this),
                url = form.attr('action');
            $.ajax({
                type: 'POST',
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
