@section('title', 'Add Page')
@include('admin.layouts.header')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <x-panel-header title="Add Page" />
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8">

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

                        <x-card-header title="Add Page" />

                        <!-- /.card-header -->
                        <!-- form start -->
                        <form action="{{ route('page.store') }}" method="POST" enctype="multipart/form-data"
                            id="PageForm">
                            @csrf
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="title">Title</label>
                                    <input type="text" name="title" class="form-control" placeholder="Title"
                                        required>
                                </div>

                                <!-- Tabs Navigation -->
                                <ul class="nav nav-tabs" id="contentTabs" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="main-content-tab" data-toggle="tab"
                                            data-target="#main-content" type="button" role="tab"
                                            aria-controls="main-content" aria-selected="true">Main Content</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="seo-content-tab" data-toggle="tab"
                                            data-target="#seo-content" type="button" role="tab"
                                            aria-controls="seo-content" aria-selected="false">SEO Content</button>
                                    </li>
                                </ul>

                                <!-- Tabs Content -->
                                <div class="tab-content mt-3" id="contentTabsContent">
                                    <!-- Main Content Tab -->
                                    <div class="tab-pane fade show active" id="main-content" role="tabpanel"
                                        aria-labelledby="main-content-tab">
                                        <div class="form-group">
                                            <textarea name="content" id="summernote" required>
                                                {{-- Place <em>some</em> <u>text</u> <strong>here</strong> --}}
                                            </textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="categories">Categories</label>
                                            <select name="type" id="categorySelect" class="form-control" required>
                                                <option value="">Select Categories...</option>
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div id="nonPageFields" class="d-none">
                                            <div class="form-group">
                                                <label for="photo">Profile Photo</label>
                                                <div class="input-group">
                                                    <span class="input-group-btn">
                                                        <a id="lfm" data-input="thumbnail" data-preview="holder"
                                                            class="btn btn-primary">
                                                            <i class="fa fa-picture-o"></i> Choose
                                                        </a>
                                                    </span>
                                                    <input id="thumbnail" class="form-control" type="text"
                                                        name="thumbnail">
                                                </div>
                                                <div id="holder" style="margin-top:15px;max-height:100px;"></div>
                                            </div>

                                            <div class="form-group">
                                                <label for="sub_category">Sub Category</label>
                                                <select name="sub_category" class="form-control">
                                                    <option value="">Select Sub Category...</option>
                                                    @foreach ($insights ?? [] as $subcategory)
                                                        <option value="{{ $subcategory->id }}">{{ $subcategory->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="form-group">
                                                <label for="description">Description</label>
                                                <textarea name="description" class="form-control" rows="3" placeholder="Short description"></textarea>
                                            </div>

                                            <div class="form-group">
                                                <label for="date">Date</label>
                                                <input type="date" name="date" class="form-control">
                                            </div>
                                        </div>

                                        {{-- <div class="form-group">
                                            <label for="lang">Language</label>
                                            <select name="lang" class="form-control" required>
                                                <option value="">Select a Language...</option>
                                                <option value="en" selected>English</option>
                                                <option value="bn">Bangla</option>
                                            </select>
                                        </div> --}}

                                        <div class="form-group">
                                            <label for="status">Status</label>
                                            <select name="status" class="form-control" required>
                                                <option value="">Pick a Status...</option>
                                                <option value="draft">Draft</option>
                                                <option value="publish">Publish</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- SEO Content Tab -->
                                    <div class="tab-pane fade" id="seo-content" role="tabpanel"
                                        aria-labelledby="seo-content-tab">
                                        <div class="form-group">
                                            <label for="meta_title">Meta Title</label>
                                            <input type="text" name="meta_title" class="form-control"
                                                placeholder="Meta Title">
                                        </div>
                                        <div class="form-group">
                                            <label for="meta_description">Meta Description</label>
                                            <textarea name="meta_description" class="form-control" rows="3" placeholder="Meta Description"></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="meta_keywords">Meta Keywords</label>
                                            <input type="text" name="meta_keywords" class="form-control"
                                                placeholder="Meta Keywords (comma separated)">
                                        </div>
                                        <div class="form-group">
                                            <label for="h1_tag">H1 Tag</label>
                                            <input type="text" name="h1_tag" class="form-control"
                                                placeholder="H1 Tag">
                                        </div>
                                    </div>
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
                <div class="col-md-4">
                    <x-blocks />
                </div>
            </div>
        </div>
    </section>
</div>
<!-- End Content Wrapper. Contains page content -->

@push('scripts')
    <script>
        $('#lfm').on('click', function(event) {
            event.preventDefault();
            window.open('/laravel-filemanager?type=files', 'FileManager', 'width=900,height=600');
            window.SetUrl = function(items) {
                var file_path = items.map(function(item) {
                    return item.url;
                }).join(',');
                // set the selected file path to the input
                $('#thumbnail').val(file_path);
                // show preview if needed
                $('#holder').html('<img src="' + file_path + '" style="height: 5rem;">');
            };
        });

        // Check if the selected category is a page type
        $('#categorySelect').on('change', function() {
            const selectedCategory = $(this).val();
            // You'll need to define which category IDs are page types
            // This is an example - replace with your actual page category IDs
            const pageCategories = ['1', '2']; // Replace with your actual page category IDs

            if (selectedCategory && !pageCategories.includes(selectedCategory)) {
                $('#nonPageFields').removeClass('d-none');
            } else {
                $('#nonPageFields').addClass('d-none');
            }
        });

        $('#inputGroupFileThumbnail').on('change', function(e) {
            let that = $(this),
                src = window.URL.createObjectURL(this.files[0]);
            console.log(src);
            var x = document.createElement("IMG");
            x.setAttribute("src", src);
            x.style.display = 'block';
            $('.preview-image').html(x);

        });
    </script>
    <script>
        // Ajax Request form
        $('#PageForm').on('submit', function(e) {
            e.preventDefault();
            var form = $(this);
            var url = form.attr('action'),
                method = form.attr('method');

            if ($('#summernote').length) {
                var summernoteContent = $('#summernote').summernote('code');
                $('#summernote').val(summernoteContent);
            }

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
                            window.location.href = "{{ route('page.index') }}";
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
