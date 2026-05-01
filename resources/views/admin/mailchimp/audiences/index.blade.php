@section('title', 'Audiences')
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


    <x-panel-header title="Audiences" />

    <section class="content">
        <div class="container-fluid">
    
            <div class="card card-primary">

                <x-card-header title="Audiences" />

                <!-- /.card-header -->
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>Name</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($audiences as $key => $audience)
                            <tr>
                                <td> {{ $key + 1 }}</td>
                                <td>{{ $audience['name'] ?? '' }}</td>
                                <td>
                                    <a href="{{route('mailchimp.audiences.contact',$audience['id'] ?? '')}}" 
                                           class="btn btn-warning mr-2" 
                                           title=""
                                           >
                                            <i class="fas fa-eye"></i>
                                        </a>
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
