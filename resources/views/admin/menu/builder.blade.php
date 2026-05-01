@section('title', 'Menu')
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


    <x-panel-header title="{{ $menu->name }}" />

    <section class="content">
        <div class="container-fluid">
            <!-- general form elements -->
            <div class="display-inline mb-3">
                <a class="btn btn-primary" href="{{ route('menusitem.create', $id) }}" role="button">Add New Menu</a>
            </div>
            <div class="card card-primary">
                <div class="main-card mb-3 card">

                    <div class="card-body">
                        <h5 class="card-title">How To Use:</h5>
                        <p>You can output a menu anywhere on your site by calling <code>menu('name')</code></p>
                    </div>
                </div>

                <div class="main-card mb-3 card">
                    <div class="card-body menu-builder">

                        <h5 class="card-title">Drag and drop the menu Items below to re-arrange them.</h5>
                        <div class="dd">

                            <ol class="dd-list">
                                @foreach ($menu->menuItems->sortBy('order') as $item)
                                    <li class="dd-item" data-id="{{ $item->id }}">
                                        <div class="action-group d-flex">
                                            <a href="{{ route('menusitem.edit', $item->id) }}"
                                                class="edit__menu_item btn btn-primary">
                                                <i class="fa fa-edit" aria-hidden="true"></i>
                                            </a>
                                            <a href="{{ route('menusitem.delete', $item->id) }}"
                                                class="delete btn btn-danger">
                                                <i class="fa fa-trash" aria-hidden="true"></i>
                                            </a>
                                        </div>

                                        <div class="dd-handle">
                                            {{ $item->title }}
                                        </div>
                                        @if (!$item->childs->isEmpty())
                                            <ol class="dd-list">
                                                @foreach ($item->childs->sortBy('order') as $child)
                                                    <li class="dd-item" data-id="{{ $child->id }}">
                                                        <div class="action-group d-flex">
                                                            <a href="{{ route('menusitem.edit', $child->id) }}"
                                                                class="edit__menu_item btn btn-primary">
                                                                <i class="fa fa-edit" aria-hidden="true"></i>
                                                            </a>
                                                            <a href="{{ route('menusitem.delete', $child->id) }}"
                                                                class="delete btn btn-danger">
                                                                <i class="fa fa-trash" aria-hidden="true"></i>
                                                            </a>
                                                        </div>
                                                        <div class="dd-handle">
                                                            {{ $child->title }}
                                                        </div>
                                                        @if (!$child->childs->isEmpty())
                                                            <ol class="dd-list">
                                                                @foreach ($child->childs->sortBy('order') as $grandchild)
                                                                    <li class="dd-item" data-id="{{ $grandchild->id }}">
                                                                        <div class="action-group d-flex">
                                                                            <a href="{{ route('menusitem.edit', $grandchild->id) }}"
                                                                                class="edit__menu_item btn btn-primary">
                                                                                <i class="fa fa-edit" aria-hidden="true"></i>
                                                                            </a>
                                                                            <a href="{{ route('menusitem.delete', $grandchild->id) }}"
                                                                                class="delete btn btn-danger">
                                                                                <i class="fa fa-trash" aria-hidden="true"></i>
                                                                            </a>
                                                                        </div>
                                                                        <div class="dd-handle">
                                                                            {{ $grandchild->title }}
                                                                        </div>
                                                                    </li>
                                                                @endforeach
                                                            </ol>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ol>
                                        @endif
                                    </li>
                                @endforeach
                            </ol>
                        </div>
                    </div>
                    <!-- /.card-body -->
                </div>

            </div>
            <!-- /.card -->
        </div>
    </section>


</div>
<!-- End Content Wrapper. Contains page content -->

@push('scripts')
    <script>
        $('.dd').nestable();
        $('.dd').on('change', function(e) {
            var order = JSON.stringify($('.dd').nestable('serialize'));
            $.ajax({
                method: 'POST',
                url: '{{ route('menusorder.store', $menu->id) }}',
                data: {
                    _token: '{{ csrf_token() }}',
                    order: order
                },
                error: function() {
                    alert('Something Error');
                },
                success: function(res) {
                    Swal.fire(
                        'Update Menu!',
                        'You have update menu successfully',
                        'success'
                    );

                }
            });
        });


        $('.delete').on('click', function(e) {
            e.preventDefault();
            var url = $(this).attr('href');
            var parents = $(this).parents('.dd-item');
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
                    Swal.fire(
                        'Deleted!',
                        'Your file has been deleted.',
                        'success'
                    );

                    parents.remove();

                    $.ajax({
                        method: 'POST',
                        url: url,
                        data: {
                            _token: '{{ csrf_token() }}',
                        },
                        error: function() {
                            alert('Something Error');
                        },
                    });
                }
            })

        });
    </script>
@endpush

@include('admin.layouts.footer')
