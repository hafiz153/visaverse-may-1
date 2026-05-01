@section('title', 'All Pages')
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

    <x-panel-header title="All Pages" />

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <x-card-header title="All Pages" />

                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="dataTables_wrapper">
                                <table route="{{ route('getPage') }}"
                                    class="table table-bordered table-striped dataTable dtr-inline" id="pages">
                                    {{-- data loaded with ajax --}}
                                </table>
                            </div>

                            {{-- {{ $pages->links() }} --}}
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
        $('#pages').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route('getPage') }}',
            columns: [{
                    data: "created_at",
                    title: "Created At",
                    width: "20%"
                },

                {
                    data: "title",
                    title: "Page"
                },
                {
                    data: "lang",
                    title: "Lang"
                },
                {
                    data: "user.name",
                    title: "Author"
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
                                'Poof! Your page has been deleted!',
                                'success'
                            );
                            $('#pages').DataTable().ajax.reload();
                        }
                    });
                }
            });
        });
    </script>
@endpush

@include('admin.layouts.footer')
