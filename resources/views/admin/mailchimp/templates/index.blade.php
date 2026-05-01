@section('title', 'Templates')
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


    <x-panel-header title="Templates" />

    <section class="content">
        <div class="container-fluid">
            <!-- general form elements -->
            <div class="d-flex justify-content-end mb-4">
                <!-- <a class="btn btn-primary" href="{{ route('menus.create') }}" role="button">Add New</a> -->
            </div>

            <div class="card card-primary">

                <x-card-header title="Templates" />

                <!-- /.card-header -->
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>Name</th>
                            <th>Template ID</th>
                            <th>Thumbnail</th>
                            <th style="width: 40px">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($templates as $key => $template)
                            <tr>
                                <td> {{ $key + 1 }}</td>
                                <td>{{ $template['name'] ?? '' }}</td>
                                <td>{{ $template['id'] ?? '' }}</td>
                                <td>
                                    @if(isset($template['thumbnail']) && !empty($template['thumbnail']))
                                        <a href="{{ $template['thumbnail'] }}" target="__blank"><img src="{{ $template['thumbnail'] }}" alt="Template Thumbnail" width="100"></a>
                                    @else
                                        N/A
                                    @endif
                                <td>
                                    <div class="d-flex">
                                        <a href="{{route('mailchimp.templates.delete', $template['id'] ??'')}}"
                                            class="btn btn-danger  mr-2 delete">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
            <!-- /.card -->
        </div>
    </section>


</div>
<!-- End Content Wrapper. Contains page content -->

@push('scripts')
    <script>
        $('.delete').on('click', function(e) {
            e.preventDefault();
            var url = $(this).attr('href');
            var parents = $(this).parents('.table tr');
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
                        method: 'DELETE',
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
