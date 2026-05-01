@section('title', 'All Posts')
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


    <x-panel-header title="All Posts" />

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">

                    <div class="card">
                        <x-card-header title="All Posts" />

                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="Post" class="table table-bordered table-striped dataTable dtr-inline">
                                {{-- data loaded with ajax --}}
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
        $('#Post').DataTable({
            processing: true,
            pageLength: 25,
            serverSide: true,
            ajax: '{{ route('getPost') }}',
            columns: [{
                    data: "created_at",
                    title: "Created At",
                    width: "20%"
                },

                {
                    data: "title",
                    title: "Title"
                },
                {
                    data: "user.name",
                    title: "Author"
                },
                {
                    data: "category.name",
                    title: "Category"
                },
                {
                    data: "status",
                    title: "Status"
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
                                'Deleted!',
                                'Your post has been deleted.',
                                'success'
                            );
                            $('#Post').DataTable().ajax.reload();
                        }
                    });
                }
            });
        });
    </script>
@endpush

@include('admin.layouts.footer')
