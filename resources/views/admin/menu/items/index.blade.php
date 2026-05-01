@section('title', 'Add Menu Item')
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
    <x-panel-header title="Add New Menu Item" />

    <section class="content">
        <div class="container-fluid">
            <!-- general form elements -->
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Add New Menu Item</h3>
                </div>
                <!-- /.card-header -->
                <!-- form start -->
                <form action="{{ route('menusitem.store', $id) }}" method="POST" id="MenuItemForm">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label for="title">Title</label>
                            <input type="text" name="title" id="title" class="form-control" placeholder="Title" required>
                        </div>

                        <div class="form-group">
                            <label for="custom_class">Custom Class</label>
                            <input type="text" name="custom_class" id="custom_class" class="form-control" placeholder="Custom Class">
                        </div>
                        <div class="form-group">
                            <label for="url">Url</label>
                            <input type="text" name="url" id="url" class="form-control" placeholder="Url" required>
                        </div>

                        <div class="form-group">
                            <label for="target">Target</label>
                            <select name="target" id="target" class="form-control">
                                <option value="_self">Same Tab</option>
                                <option value="_blank">New Tab</option>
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
        $('#MenuItemForm').on('submit', function(e) {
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
                        'Add Menu Item!',
                        'You have add Menu Item successfully',
                        'success'
                    );

                }
            });
        });
    </script>
@endpush

@include('admin.layouts.footer')
