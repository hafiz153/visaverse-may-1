@section('title', 'Ads')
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

    <x-panel-header title="Ads" />

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <x-card-header title="Ads">
                            <a href="{{ route('ads.create') }}" class="btn btn-danger"><i class="mdi mdi-plus-circle mr-2"></i> Add New Ad</a>
                        </x-card-header>

                        <div class="card-body">
                            <div class="dataTables_wrapper">
                                <table class="table table-bordered table-striped dataTable dtr-inline" id="ads-datatable">
                                    {{-- data loaded with ajax --}}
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
        $('#ads-datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route("getAds") }}',
            columns: [
                {
                    data: 'created_at',
                    title: 'Created At',
                    width: '15%'
                },
                {
                    data: 'title',
                    title: 'Title'
                },
                {
                    data: 'description',
                    title: 'Description',
                    render: function(data) {
                        return data.length > 100 ? data.substr(0, 100) + '...' : data;
                    }
                },
                {
                    data: 'ads_type',
                    title: 'Type',
                    render: function(data) {
                        return data ? data : 'N/A';
                    }
                },
                {
                    data: 'action',
                    title: 'Action',
                    orderable: false,
                    searchable: false,
                    width: '15%'
                }
            ]
        });

        // Delete item
        $(document).on('click', '.delete-item', function() {
            const id = $(this).data('id');
            const url = $(this).data('url');
            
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
                        url: url,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.status === 'success') {
                                Swal.fire(
                                    'Deleted!',
                                    response.message,
                                    'success'
                                );
                                $('#ads-datatable').DataTable().ajax.reload();
                            } else {
                                Swal.fire(
                                    'Error!',
                                    response.message,
                                    'error'
                                );
                            }
                        },
                        error: function(xhr) {
                            Swal.fire(
                                'Error!',
                                'Something went wrong!',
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