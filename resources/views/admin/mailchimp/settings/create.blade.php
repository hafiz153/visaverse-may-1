@section('title', 'Add Mailchimp Setting')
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

    <x-panel-header title="Add Mailchimp Setting" />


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
            <!-- general form elements -->
            <div class="card card-primary">

                <x-card-header title="Add Mailchimp Setting" />

                <!-- /.card-header -->
                <!-- form start -->
                <form action="{{ route('mailchimp.settings.store') }}" method="POST" id="SettingsForm">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label for="api_key">API Key</label>
                            <input type="text" class="form-control" id="api_key"
                                value="{{ $setting->api_key ?? '' }}" name="api_key" placeholder="API Key" required>
                        </div>
                        <div class="form-group">
                            <label for="server_prefix">Server Prefix</label>
                            <input type="text" class="form-control" id="server_prefix"
                                value="{{ $setting->server_prefix ?? '' }}" name="server_prefix"
                                placeholder="Server Prefix" required>
                        </div>

                        <div class="form-group">
                            <label for="server_prefix">Newsletter Audience Group</label>
                            <select class="form-control" id="server_prefix" name="newsletter_audience" required>
                                <option value="">Select Newsletter Audience</option>
                                @if ($setting && !empty($audiences))
                                    @foreach ($audiences as $audience)
                                        <option {{ $setting->newsletter_audience == $audience['id'] ? 'selected' : '' }}
                                            value="{{ $audience['id'] ?? '' }}">{{ $audience['name'] ?? '' }}</option>
                                    @endforeach
                                @else
                                    <option value="">No Audience Found</option>
                                @endif
                            </select>
                        </div>

                    </div>
                    <!-- /.card-body -->

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
            <!-- /.card -->
        </div>
    </section>
</div>
<!-- End Content Wrapper. Contains page content -->

@include('admin.layouts.footer')
