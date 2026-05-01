@section('title', 'CMS Blocks')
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

    <x-panel-header title="CMS Blocks" />

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <x-card-header title="CMS Blocks" />

                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="dataTables_wrapper">
                                <table route="{{ route('getBlock') }}"
                                    class="table table-bordered table-striped dataTable dtr-inline" id="blocks">
                                    {{-- data loaded with ajax --}}
                                </table>
                            </div>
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
        $('#blocks').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route('getBlock') }}',
            columns: [
                {
                    data: "id",
                    title: "ID",
                    width: "20%"
                },
                {
                    data: "name",
                    title: "Name"
                },
                {
                    data: "active",
                    title: "Status",
                    render: function(data) {
                        return data ? 'Active' : 'Inactive';
                    }
                },
                {
                    data: "action",
                    title: "Action"
                },
            ],
        });

        // onclick delete button with ajax and sweet alert
        $(document).on('click', '.delete', function(e) {
            e.preventDefault();
            var url = $(this).attr('href');
            var token = $("meta[name='csrf-token']").attr("content");

            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: url,
                        type: "DELETE",
                        data: {
                            "_token": token,
                        },
                        success: function() {
                            Swal.fire(
                                'Delete!',
                                'Your block has been deleted!',
                                'success'
                            );
                            $('#blocks').DataTable().ajax.reload();
                        }
                    });
                }
            });
        });
    </script>
@endpush

@include('admin.layouts.footer')
