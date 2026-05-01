@section('title', 'All Categories')
@include('admin.layouts.header')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <x-panel-header title="All Categories" />

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <x-card-header title="All Categories" />

                        <!-- /.card-header -->
                        <div class="card-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Categories</th>
                                        <th>Ancestors</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($categories as $key => $category)
                                        <tr>
                                            <td>
                                                {{ $key + 1 }}
                                            </td>
                                            <td>
                                                {{ $category->name }}
                                            </td>
                                            <td>
                                                {{ $category->ancestors()->pluck('name')->implode(', ') }}
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('category.show', ['category' => $category->id]) }}"
                                                        class="btn btn-info"><i class="fas fa-eye"></i></a>
                                                    @if (Auth::user()->isA('admin') || Auth::user()->isA('super_admin'))
                                                        <a href="#" data-id="{{ $category->id }}"
                                                            class="btn btn-primary duplicate__category">
                                                            <i class="fas fa-copy"></i>
                                                        </a>
                                                        <form action="{{ route('category.destroy', $category->id) }}"
                                                            method="POST" class="category__delete">
                                                            @csrf
                                                            @method('DELETE')
                                                            <a href="#" class="btn btn-danger delete__category">
                                                                <i class="fas fa-trash"></i>
                                                            </a>
                                                            <button type="submit"
                                                                class="delete__categroy_btn">Delete</button>
                                                        </form>
                                                    @endif

                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div>
                    <!-- /.card -->
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </section>

</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            $('.delete__category').on('click', function(e) {
                e.preventDefault();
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
                        var form = $(this).closest('form');
                        $.ajax({
                            method: form.attr('method'),
                            url: form.attr('action'),
                            data: form.serialize(),
                            error: function(xhr, status, error) {
                                Swal.fire(
                                    'Error!',
                                    xhr.responseJSON?.message || 'Something went wrong',
                                    'error'
                                );
                            },
                            success: function(res) {
                                if (res.success) {
                                    Swal.fire(
                                        'Deleted!',
                                        'Your Category has been deleted.',
                                       'success'
                                    );
                                    window.location.reload();
                                }

                            }
                        });
                    }
                });
            });

            // Handle duplicate category
            $('.duplicate__category').on('click', function(e) {
                e.preventDefault();
                var categoryId = $(this).data('id');

                Swal.fire({
                    title: 'Duplicate this category?',
                    text: "A copy of this category will be created",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, duplicate it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            method: 'POST',
                            url: "{{ route('category.duplicate', '') }}/" + categoryId,
                            data: {
                                _token: "{{ csrf_token() }}"
                            },
                            error: function(xhr) {
                                Swal.fire(
                                    'Error!',
                                    'Something went wrong.',
                                    'error'
                                );
                            },
                            success: function(res) {
                                if (res.success) {
                                    Swal.fire(
                                        'Duplicated!',
                                        'Category has been duplicated.',
                                        'success'
                                    );
                                    window.location.reload();
                                }
                            }
                        });
                    }
                });
            });
        });
    </script>
@endpush
@include('admin.layouts.footer')
