@section('title', 'Add Menu')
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

    <x-panel-header title="Add New Menu" />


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

                <x-card-header title="Add New Menu" />

                <!-- /.card-header -->
                <!-- form start -->
                <form action="{{ route('menus.store') }}" method="POST" id="MenuForm">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label for="title">Title</label>
                            <input type="text" class="form-control" id="title" name="title" placeholder="Title" required>
                        </div>
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea class="form-control" id="description" name="description"></textarea>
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
                        'Add Menu!',
                        'You have add Menu successfully',
                        'success'
                    );
                    document.getElementById("MenuForm").reset();
                }
            });
        });
    </script>
@endpush

@include('admin.layouts.footer')
