@section('title', 'Form Builders')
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

    <x-panel-header title="Form Builders" />

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <x-card-header title="Form Builders">
                            <a href="{{ route('form-builders.create') }}" class="btn btn-danger"><i class="mdi mdi-plus-circle mr-2"></i> Add Form Builder</a>
                        </x-card-header>

                        <div class="card-body">
                            <div class="dataTables_wrapper">
                                <table class="table table-bordered table-striped dataTable dtr-inline" id="form-builders-datatable">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Title</th>
                                            <th>Description</th>
                                            <th>Purchase Count</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($formBuilders as $formBuilder)
                                        <tr>
                                            <td>{{ $formBuilder->id }}</td>
                                            <td>{{ $formBuilder->name }}</td>
                                            <td>{{ $formBuilder->description }}</td>
                                            <td>{{ $formBuilder->purchase_count }}</td>
                                            <td>
                                                <div class="custom-control custom-switch">
                                                    <input type="checkbox" class="custom-control-input toggle-status" 
                                                        id="status{{ $formBuilder->id }}"
                                                        data-id="{{ $formBuilder->id }}"
                                                        {{ $formBuilder->active ? 'checked' : '' }}>
                                                    <label class="custom-control-label" for="status{{ $formBuilder->id }}"></label>
                                                </div>
                                            </td>
                                            <td style="width: 10%" class="d-flex">
                                                <a href="/{{ $formBuilder->slug }}" target="_blank" class="btn btn-info btn-sm">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('form-builders.edit', $formBuilder->id) }}" 
                                                   class="btn btn-primary btn-sm mx-1">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button type="button" class="btn btn-danger btn-sm delete" 
                                                        data-id="{{ $formBuilder->id }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        $('#form-builders-datatable').DataTable();

        // Toggle active status
        $(document).on('change', '.toggle-status', function() {
            const id = $(this).data('id');
            $.ajax({
                url: `{{ url('starlight-bridgetech-249/form-builders/toggle-active') }}/${id}`,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: response.message,
                            showConfirmButton: false,
                            timer: 3000
                        });
                        $('#form-builders-datatable').DataTable().ajax.reload();
                    } else {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'error',
                            title: response.message,
                            showConfirmButton: false,
                            timer: 3000
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Ajax error:', error);
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'error',
                        title: 'An error occurred while toggling the status',
                        showConfirmButton: false,
                        timer: 3000
                    });
                }
            });
        });

        // Delete form builder
        $(document).on('click', '.delete', function() {
            const id = $(this).data('id');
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
                        url: `{{ url('starlight-bridgetech-249/form-builders') }}/${id}`,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire(
                                    'Deleted!',
                                    response.message,
                                    'success'
                                );
                                $('#form-builders-datatable').DataTable().ajax.reload();
                            } else {
                                Swal.fire(
                                    'Error!',
                                    response.message,
                                    'error'
                                );
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Ajax error:', error);
                            Swal.fire(
                                'Error!',
                                'An error occurred while deleting the form builder',
                                'error'
                            );
                        }
                    });
                }
            });
        });
    });
</script>
@endpush

@include('admin.layouts.footer')
