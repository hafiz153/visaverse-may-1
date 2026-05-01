@section('title', 'Activity View')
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


    <x-panel-header title="Activity View" />

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <x-card-header title="Activity View" />

                        <div class="row">
                            <div class="col-md-4">
                                <div class="card card-default">
                                    <div class="card-body">
                                        <h5 class="card-title">Last Login</h5>
                                        <p class="card-text" id="lastLogin"></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card card-default">
                                    <div class="card-body">
                                        <h5 class="card-title">Last Activity</h5>
                                        <p class="card-text" id="lastActivity"></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card card-default">
                                    <div class="card-body">
                                        <h5 class="card-title">Logined From</h5>
                                        <p class="card-text" id="lastSeen"></p>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="dataTables_wrapper">
                                <?php

                                $url = $_SERVER['REQUEST_URI'];
                                $id = basename(parse_url($url, PHP_URL_PATH));
                                ?>
                                <table data-route="{{ route('user.getActivity',$id) }}" class="table table-bordered table-striped dataTable dtr-inline" id="Activity">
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
    $('#Activity').DataTable({
        processing: true,
        serverSide: true,
        ajax: $('#Activity').attr('data-route'),
        columns:

            [{
                    data: "created_at",
                    title: "Created At",
                    width: "20%"
                },
                {
                    data: "title",
                    title: "Title"
                },
                {
                    data: "event",
                    title: "Event"
                },
                {
                    data: "event_id",
                    title: "Event ID"
                },
            ],

    });
</script>
<script>
    $(document).ready(function() {

        setTimeout(function() {
            var time = $('#Activity tbody tr:nth-child(1) td:nth-child(1)').html();
            var lastevent = $('#Activity tbody tr:nth-child(1) td:nth-child(3)').html();
            var logintr = $('#Activity tbody tr').filter(function() {
                return $(this).find("td:nth-child(3)").html() == 'Login';
            });
            var time1 = $(logintr[0]).find("td:nth-child(1)").html();

            var logouttr = $('#Activity tbody tr:first-child td:nth-child(3)').html() == 'Logout' ? 'yes' : 'no';

            if (logouttr == 'yes') {
                $('#lastSeen').html('User is Not login yet');

            } else {
                $('#lastSeen').html('User is Not login yet');

            }

            var time2 = time1;
            if (time2) {

                var difference = (new Date() - new Date(time2));
                var seconds = Math.round(difference / 1000);
                var minutes = Math.round(seconds / 60);
                var hours = Math.round(minutes / 60);
                var days = Math.round(hours / 24);

                if (seconds < 60) {
                    $('#lastSeen').html(seconds + ' seconds');
                } else if (minutes < 60) {
                    $('#lastSeen').html(minutes + ' minutes');
                } else if (hours < 24) {
                    $('#lastSeen').html(hours + ' hours');
                } else {
                    $('#lastSeen').html(days + ' days');
                }

            }

            if (lastevent)

            {

                $('#lastActivity').html(lastevent + ' at ' + time);

            }

            if (!lastevent)

            {

                $('#lastActivity').html('No Activity');

            }

            if (time1)

            {

                $('#lastLogin').html(time1);

            }

        }, 2000);
    });
</script>
@endpush

@include('admin.layouts.footer')