@section('title', 'All Chatbot FAQs')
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
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <x-card-header title="All Chatbot FAQs" />

                        <div class="card-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <h3 class="card-title">All Chatbot FAQs</h3>
                                <a href="{{ route('chatbots.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Create New
                                </a>
                                <a href="{{ route('chatbots.retrain') }}" class="btn btn-info retrain">
                                    <i class="fas fa-redo"></i> Retrain
                                </a>
                                <a href="{{ route('chatbots.delete-all') }}" class="btn btn-danger deleteall">
                                    <i class="fas fa-trash-alt"></i> Delete All
                                </a>
                            </div>
                        </div>

                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="dataTables_wrapper">
                                <table class="table table-bordered table-striped dataTable dtr-inline" id="chatbots">
                                    <thead>
                                        <tr>
                                            <th>Question</th>
                                            <th>Answer</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($datas as $data)
                                            <tr>
                                                <td>{{ $data['question'] }}</td>
                                                <td>{{ Str::limit($data['answer'], 100) }}</td>
                                                <td>
                                                    <div style="gap: 10px" class="btn-group">

                                                        <a href="{{ route('chatbots.destroy', $data['id']) }}"
                                                            class="btn btn-sm btn-danger delete">
                                                            <i class="fas fa-trash"></i>
                                                        </a>
                                                       
                                                    </div>

                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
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
        // Initialize DataTable without ajax
        $('#chatbots').DataTable();

        // onclick delete button with ajax and sweet alert
        $(document).on('click', '.delete', function (e) {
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
                        success: function () {
                            Swal.fire(
                                'Delete!',
                                'Your FAQ has been deleted!',
                                'success'
                            );
                            location.reload();
                        }
                    });
                }
            });
        });
        $(document).on('click', '.deleteall', function (e) {
            e.preventDefault();
            var url = $(this).attr('href');
            console.log(url);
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
                        success: function () {
                            Swal.fire(
                                'Delete!',
                                'Your FAQ has been deleted!',
                                'success'
                            );
                            location.reload();
                        }
                    });
                }
            });
        });

        // onclick retrain button with ajax and sweet alert
        $(document).on('click', '.retrain', function (e) {
            e.preventDefault();
            var url = $(this).attr('href');
            var token = $("meta[name='csrf-token']").attr("content");

            Swal.fire({
                title: "Are you sure?",
                text: "This will retrain the chatbot with current FAQs!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, retrain it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading state
                    Swal.fire({
                        title: 'Retraining in progress...',
                        html: 'Please wait while the chatbot is being retrained.',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading()
                        }
                    });

                    $.ajax({
                        url: url,
                        type: "POST",
                        data: {
                            "_token": token,
                        },
                        success: function (response) {
                            Swal.fire(
                                'Success!',
                                'Chatbot has been retrained successfully!',
                                'success'
                            );
                        },
                        error: function (xhr, status, error) {
                            Swal.fire(
                                'Error!',
                                'Something went wrong while retraining.',
                                'error'
                            );
                        }
                    });
                }
            });
        });
    </script>
@endpush

@include('admin.layouts.footer')