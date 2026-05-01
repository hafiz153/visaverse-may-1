@section('title', 'Edit Menu')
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

    <x-panel-header title="Edit Menu" />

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

                <x-card-header title="Edit Menu" />

                <!-- /.card-header -->
                <!-- form start -->
                <form action="{{ route('menus.update', $data->id) }}" method="POST" id="MenuForm">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="form-group">
                            <label for="title">Title</label>
                            <input type="text" name="title" id="title" class="form-control" placeholder="Title" value="{{ $data->name }}" required>
                        </div>
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea name="description" id="description" class="form-control">{{ $data->description }}</textarea>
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
    </section>


</div>
<!-- End Content Wrapper. Contains page content -->

@push('scripts')
    <script>
        // Ajax Request form
        $('#MenuForm').on('submit', function(e) {
            e.preventDefault();
            var form = $(this),
                formData = form.serializeArray();

            $.ajax({
                method: form.attr('method'),
                url: form.attr('action'),
                data: formData,
                error: function() {
                    alert('Something Error');
                },
                success: function(res) {
                    Swal.fire(
                        'Update Menu!',
                        'You have update successfully',
                        'success'
                    );
                    document.getElementById("MenuForm").reset();
                }
            });
        });
    </script>
@endpush

@include('admin.layouts.footer')
