@section('title', 'Edit Team Member')
@include('admin.layouts.header')

@push('styles')
    <!-- Summernote CSS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .time-range-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .time-range-item .form-control {
            max-width: 150px;
        }
    </style>
@endpush

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <x-panel-header title="Edit Team Member" />
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">

                    @if (\Session::has('success'))
                        <div class="alert alert-success">
                            <ul>
                                <li>{!! \Session::get('success') !!}</li>
                            </ul>
                        </div>
                    @endif

                    <div class="alert alert-danger d-none"></div>

                    <!-- general form elements -->
                    <div class="card card-primary">

                        <x-card-header title="Edit Team Member" />

                        <!-- /.card-header -->
                        <!-- form start -->
                        <form action="{{ route('teams.update', $data->id) }}" method="POST"
                            enctype="multipart/form-data" id="teams">
                            @csrf
                            @method('PUT')
                            <div class="card-body">

                                <div class="form-group">
                                    <label for="name">Full Name</label>
                                    <input type="text" name="name" class="form-control"
                                        placeholder="Enter full name" value="{{ $data->name }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" name="email" class="form-control"
                                        placeholder="Enter email address" value="{{ $data->email }}">
                                </div>
                                <div class="form-group">
                                    <label for="type">Type</label>
                                    <select name="category_id" class="form-control" required>
                                        @foreach ($types as $type)
                                            <option value="{{ $type->id }}"
                                                {{ $data->category_id == $type->id ? 'selected' : '' }}>
                                                {{ $type->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="service_id">Services</label>
                                    <select name="service_id[]" id="service_id" class="form-control" multiple required>
                                        @php
                                            // Convert service_id to array for pre-selection
                                            $selectedServices = is_array($data->service_id)
                                                ? $data->service_id
                                                : (is_string($data->service_id)
                                                    ? explode(',', $data->service_id)
                                                    : []);
                                        @endphp
                                        @foreach ($services as $service)
                                            <option value="{{ $service->id }}"
                                                {{ in_array($service->id, $selectedServices) ? 'selected' : '' }}>
                                                {{ $service->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="position">Position</label>
                                    <input type="text" name="position" class="form-control"
                                        placeholder="Enter position" value="{{ $data->position }}" required>
                                </div>
                                <div class="form-group">
                                    <label for="serial">Serial</label>
                                    <input type="number" name="serial" id="serial" class="form-control"
                                        placeholder="Enter Serial" value="{{ old('serial', $data->serial) }}">
                                </div>
                                <div class="form-group">
                                    <label for="message">Message</label>
                                    <textarea name="message" class="form-control" rows="3" placeholder="Enter Message">{{ $data->message }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label for="photo">Profile Photo</label>
                                    <div class="input-group">
                                        <span class="input-group-btn">
                                            <a id="lfm" data-input="thumbnail" data-preview="holder"
                                                class="btn btn-primary">
                                                <i class="fa fa-picture-o"></i> Choose
                                            </a>
                                        </span>
                                        <input id="thumbnail" class="form-control" type="text" name="photo"
                                            value="{{ $data->photo }}">
                                    </div>
                                    <div id="holder" style="margin-top:15px;max-height:100px;">
                                        @if ($data->photo)
                                            <img src="{{ $data->photo }}" style="height: 5rem;">
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="social_links">Social Media Links</label>
                                    <div class="social-links-container">
                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fab fa-linkedin"></i></span>
                                            </div>
                                            <input type="text" name="linkedin_url" class="form-control"
                                                placeholder="LinkedIn URL" value="{{ $data->linkedin_url }}">
                                        </div>
                                    </div>
                                </div>

                                <hr>
                                <b>For RCIC member only</b>
                                <hr>

                                <div class="form-group">
                                    <label for="experience">Experience</label>
                                    <textarea name="experience" class="form-control" rows="3" placeholder="Enter Experience">{{ $data->experience }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label for="specialization">Specialization</label>
                                    <textarea name="specialization" class="form-control" rows="3" placeholder="Enter Specialization">{{ $data->specialization }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label for="reg_no">Registration Number</label>
                                    <input type="text" name="reg_no" class="form-control"
                                        placeholder="Enter Registration Number" value="{{ $data->reg_no }}">
                                </div>
                                <div class="form-group">
                                    <label for="language">Languages</label>
                                    <textarea name="language" class="form-control" rows="2" placeholder="Enter Languages">{{ $data->language }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label for="about">About</label>
                                    <textarea name="about" class="form-control summernote" rows="3" placeholder="Enter About Information">{{ $data->about }}</textarea>
                                </div>

                                <div class="form-group">
                                    <label for="about_image">About Image</label>
                                    <div class="input-group">
                                        <span class="input-group-btn">
                                            <a id="about_lfm" data-input="about_thumbnail"
                                                data-preview="about_holder" class="btn btn-primary">
                                                <i class="fa fa-picture-o"></i> Choose
                                            </a>
                                        </span>
                                        <input id="about_thumbnail" class="form-control" type="text"
                                            name="about_image" value="{{ $data->about_image }}">
                                    </div>
                                    <div id="about_holder" style="margin-top:15px;max-height:100px;">
                                        @if ($data->about_image)
                                            <img src="{{ $data->about_image }}" style="height: 5rem;">
                                        @endif
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="expertise">Expertise</label>
                                    <textarea name="expertise" class="form-control summernote" rows="3" placeholder="Enter Expertise">{{ $data->expertise }}</textarea>
                                </div>

                                <!-- AVAILABILITY SECTION - UPDATED -->
                                <hr>
                                <b>Availability Settings</b>
                                <hr>

                                <div class="form-group">
                                    <label>Recurring Unavailable Days</label>
                                    <div class="d-flex flex-wrap">
                                        @php $unavailableDays = $data->unavailable_days ?? []; @endphp
                                        @foreach (['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'] as $day)
                                            <div class="form-check mr-3">
                                                <input class="form-check-input" type="checkbox"
                                                    name="unavailable_days[]" value="{{ $day }}"
                                                    id="day_{{ $day }}"
                                                    {{ in_array($day, $unavailableDays) ? 'checked' : '' }}>
                                                <label class="form-check-label"
                                                    for="day_{{ $day }}">{{ ucfirst($day) }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Unavailable Time Periods (on available days)</label>
                                    <div id="time-ranges-container">
                                        @if (is_array($data->unavailable_times))
                                            @foreach ($data->unavailable_times as $index => $period)
                                                <div class="time-range-item mb-2">
                                                    <input type="time"
                                                        name="unavailable_times[{{ $index }}][start]"
                                                        class="form-control" value="{{ $period['start'] ?? '' }}"
                                                        required>
                                                    <span>to</span>
                                                    <input type="time"
                                                        name="unavailable_times[{{ $index }}][end]"
                                                        class="form-control" value="{{ $period['end'] ?? '' }}"
                                                        required>
                                                    <button type="button"
                                                        class="btn btn-sm btn-danger remove-time-range">-</button>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                    <button type="button" class="btn btn-sm btn-success mt-2"
                                        id="add-time-range">Add Time Period</button>
                                </div>
                                <!-- END AVAILABILITY SECTION -->

                                <!-- UPDATED SERVICES SECTION -->
                                <div class="form-group">
                                    <label for="services">Services</label>
                                    <div id="services-list">
                                        @if (isset($data->services) && !empty($data->services))
                                            @php
                                                $servicesArr = json_decode($data->services);
                                            @endphp
                                            @foreach ($servicesArr as $index => $service)
                                                <div class="service-item mb-2">
                                                    <div class="input-group">
                                                        <input type="text"
                                                            name="services[{{ $index }}][title]"
                                                            class="form-control mr-2" placeholder="Service Title"
                                                            value="{{ $service->title }}">
                                                        <input type="text"
                                                            name="services[{{ $index }}][details]"
                                                            class="form-control mr-2" placeholder="Service Details"
                                                            value="{{ $service->details }}">
                                                        {{-- <input type="text" name="services[{{$index}}][button_title]" class="form-control mr-2" placeholder="Button Title" value="{{ $service->button_title ?? 'Get Started' }}"> --}}
                                                        {{-- <input type="text" name="services[{{$index}}][button_url]" class="form-control mr-2" placeholder="Button URL" value="{{ $service->url ?? '' }}"> --}}
                                                        <button type="button"
                                                            class="btn btn-danger remove-service">-</button>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @else
                                            <div class="service-item mb-2">
                                                <div class="input-group">
                                                    <input type="text" name="services[0][title]"
                                                        class="form-control mr-2" placeholder="Service Title">
                                                    <input type="text" name="services[0][details]"
                                                        class="form-control mr-2" placeholder="Service Details">
                                                    {{-- <input type="text" name="services[0][button_title]" class="form-control mr-2" placeholder="Button Title" value="Get Started"> --}}
                                                    {{-- <input type="text" name="services[0][button_url]" class="form-control mr-2" placeholder="Button URL"> --}}
                                                    <button type="button"
                                                        class="btn btn-danger remove-service">-</button>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    <!-- Separate Add Button -->
                                    <button type="button" class="btn btn-success mt-2" id="add-service-btn">
                                        <i class="fa fa-plus"></i> Add Service
                                    </button>
                                </div>
                                <!-- END UPDATED SERVICES SECTION -->

                            </div>
                            <!-- /.card-body -->

                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </form>
                    </div>
                    <!-- /.card -->

                </div>
            </div>
        </div>
    </section>
</div>
<!-- End Content Wrapper. Contains page content -->

@push('scripts')
    <!-- Summernote JS -->
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {

            function sanitizeSummernoteContent(html) {
                return html
                    .replace(/<font color="([^"]*)"[^>]*>(.*?)<\/font>/gi, '<span style="color:$1">$2</span>')
                    .replace(/<font face="([^"]*)"[^>]*>(.*?)<\/font>/gi, '<span style="font-family:$1">$2</span>')
                    .replace(/<font size="([^"]*)"[^>]*>(.*?)<\/font>/gi, function(match, size, text) {
                        let px = (parseInt(size) * 3 + 7) + 'px';
                        return `<span style="font-size:${px};">${text}</span>`;
                    })
                    .replace(/<font style="background-color:([^"]*)"[^>]*>(.*?)<\/font>/gi,
                        '<span style="background-color:$1">$2</span>');
            }
            // Initialize Summernote
            $('.summernote').summernote({
                height: 150,
                toolbar: [
                    ['style', ['style']], ['font', ['bold', 'underline', 'clear']], ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']], ['table', ['table']],
                    ['insert', ['link', 'picture', 'video']], ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });
            // Initialize Select2 multi-select for Services
            $('#service_id').select2({
                placeholder: "Select services",
                allowClear: true,
                width: '100%'
            });

            // Updated Dynamic Services list with separate add button
            let serviceIndex = $('#services-list .service-item').length + 1;

            // Handle separate add button
            $('#add-service-btn').on('click', function() {
                let newItem = `<div class="service-item mb-2">
                    <div class="input-group">
                        <input type="text" name="services[${serviceIndex}][title]" class="form-control mr-2" placeholder="Service Title">
                        <input type="text" name="services[${serviceIndex}][details]" class="form-control mr-2" placeholder="Service Details">
                        {{-- <input type="text" name="services[${serviceIndex}][button_title]" class="form-control mr-2" placeholder="Button Title" value="Get Started"> --}}
                        {{-- <input type="text" name="services[${serviceIndex}][button_url]" class="form-control mr-2" placeholder="Button URL"> --}}
                        <button type="button" class="btn btn-danger remove-service">-</button>
                    </div>
                </div>`;
                $('#services-list').append(newItem);
                serviceIndex++;
                updateRemoveButtons();
            });

            // Handle remove service
            $('#services-list').on('click', '.remove-service', function() {
                $(this).closest('.service-item').remove();
                updateRemoveButtons();
            });

            // Function to update remove buttons visibility
            function updateRemoveButtons() {
                const serviceItems = $('#services-list .service-item');
                if (serviceItems.length === 1) {
                    // If only one service, hide the remove button
                    serviceItems.find('.remove-service').hide();
                } else {
                    // If more than one service, show all remove buttons
                    serviceItems.find('.remove-service').show();
                }
            }

            // Initialize remove buttons on page load
            updateRemoveButtons();

            // SCRIPT FOR DYNAMIC TIME RANGES
            let timeRangeIndex = {{ is_array($data->unavailable_times) ? count($data->unavailable_times) : 0 }};
            $('#add-time-range').on('click', function() {
                const timeRangeHtml = `
                    <div class="time-range-item mb-2">
                        <input type="time" name="unavailable_times[${timeRangeIndex}][start]" class="form-control" required>
                        <span>to</span>
                        <input type="time" name="unavailable_times[${timeRangeIndex}][end]" class="form-control" required>
                        <button type="button" class="btn btn-sm btn-danger remove-time-range">-</button>
                    </div>`;
                $('#time-ranges-container').append(timeRangeHtml);
                timeRangeIndex++;
            });

            $('#time-ranges-container').on('click', '.remove-time-range', function() {
                $(this).closest('.time-range-item').remove();
            });
            // END SCRIPT FOR TIME RANGES

            // Laravel File Manager integration
            $('#lfm').on('click', function(event) {
                event.preventDefault();
                window.open('/laravel-filemanager?type=files', 'FileManager', 'width=900,height=600');
                window.SetUrl = function(items) {
                    var file_path = items.map(item => item.url).join(',');
                    $('#thumbnail').val(file_path);
                    $('#holder').html(`<img src="${file_path}" style="height: 5rem;">`);
                };
            });

            // About Image
            $('#about_lfm').on('click', function(event) {
                event.preventDefault();
                window.open('/laravel-filemanager?type=files', 'FileManager', 'width=900,height=600');
                window.SetUrl = function(items) {
                    let file_path = items.map(item => item.url).join(',');
                    $('#about_thumbnail').val(file_path);
                    $('#about_holder').html(`<img src="${file_path}" style="height: 5rem;">`);
                };
            });

            // Ajax Request form
            $('#teams').on('submit', function(e) {
                e.preventDefault();
                var form = $(this);
                $('.summernote').each(function() {
                    let rawContent = $(this).summernote('code');
                    let cleanedContent = sanitizeSummernoteContent(rawContent);
                    $(this).summernote('code', cleanedContent); // replace with sanitized version
                });
                $.ajax({
                    type: form.attr('method'),
                    url: form.attr('action'),
                    data: new FormData(this),
                    dataType: 'JSON',
                    contentType: false,
                    cache: false,
                    processData: false,
                    beforeSend: () => Swal.fire({
                        title: 'Processing...',
                        text: 'Please wait',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    }),
                    success: function(res) {
                        Swal.close();
                        if (res.status === 'success') {
                            Swal.fire({
                                    title: "Success!",
                                    text: res.message,
                                    icon: "success"
                                })
                                .then(() => window.location.href =
                                    "{{ route('teams.index') }}");
                        } else {
                            Swal.fire({
                                title: "Error!",
                                text: res.message,
                                icon: "warning"
                            });
                        }
                    },
                    error: function(err) {
                        Swal.close();
                        let error = 'An unexpected error occurred.';
                        if (err.responseJSON && err.responseJSON.errors) {
                            error = Object.values(err.responseJSON.errors).map(e => e.join(
                                '<br>')).join('<br>');
                        }
                        Swal.fire({
                            title: "Error!",
                            html: error,
                            icon: "error"
                        });
                    }
                });
            });
        });
    </script>
@endpush

@include('admin.layouts.footer')
