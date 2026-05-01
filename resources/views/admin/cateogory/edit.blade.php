@section('title', 'Edit Category')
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

    <x-panel-header title="Edit Category" />

    <section class="content">
        <div class="container-fluid">
            <!-- general form elements -->
            <div class="card card-primary">

                <x-card-header title="Edit Category" />

                <!-- /.card-header -->
                <!-- form start -->

                <form action="{{ route('category.update', $value->id) }}" method="POST" class="category__update">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="form-group">
                            <label for="name">Add Category</label>
                            <input type="text" name="name" value="{{ $value->name }}" class="form-control" placeholder="Category Name">
                        </div>
                        <div class="form-group">
                            <label for="parent">Add Parent</label>
                            <select id="parent" class="form-control @error('parent') is-invalid @enderror" name="parent"
                                value="{{ old('parent') }}" autofocus>
                                <option value="none"> No Any Parents </option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ $value->parent_id === $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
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
        $(document).ready(function() {
            $('.category__update').on('submit', function(e) {
                e.preventDefault();

                var form = $(this),
                    formData = form.serializeArray();

                $.ajax({
                    method: form.attr('method'),
                    url: form.attr('action'),
                    data: formData,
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
                                window.location.href = "{{ route('category.index') }}";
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
        });
    </script>
@endpush
<!-- REQUIRED SCRIPTS -->
@include('admin.layouts.footer')
