@section('title', 'Edit Ad')
@include('admin.layouts.header')

@push('styles')
    <!-- Summernote CSS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
@endpush

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <x-panel-header title="Edit Ad" />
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
                        <x-card-header title="Edit Ad" />

                        <!-- form start -->
                        <form id="ad-form" action="{{ route('ads.update', $ad->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="title">Title <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="title" name="title"
                                                value="{{ old('title', $ad->title) }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="ads_type">Ad Type</label>
                                            <select class="form-control" id="ads_type" name="ads_type">
                                                <option value="">Select type</option>
                                                <option value="modal"
                                                    {{ old('ads_type', $ad->ads_type) == 'modal' ? 'selected' : '' }}>
                                                    Modal</option>
                                                <option value="primary"
                                                    {{ old('ads_type', $ad->ads_type) == 'primary' ? 'selected' : '' }}>
                                                    Primary</option>
                                                <option value="secondary"
                                                    {{ old('ads_type', $ad->ads_type) == 'secondary' ? 'selected' : '' }}>
                                                    Secondary</option>
                                            </select>
                                            <small class="text-muted">Options: modal, secondary, primary</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="ads_category">Ads Category</label>
                                            <select class="form-control" id="ads_category" name="ads_category">
                                                <option value="">Select category</option>
                                                <option value="subscription"
                                                    {{ old('ads_category', $ad->ads_category) == 'subscription' ? 'selected' : '' }}>
                                                    Subscription</option>
                                                <option value="normal"
                                                    {{ old('ads_category', $ad->ads_category) == 'normal' ? 'selected' : '' }}>
                                                    Normal</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="hide">Hide Option</label>
                                            <select class="form-control" id="hide" name="hide">
                                                <option value="manual"
                                                    {{ old('hide', $ad->hide) == 'manual' ? 'selected' : '' }}>
                                                    Manual</option>
                                                <option value="auto"
                                                    {{ old('hide', $ad->hide) == 'auto' ? 'selected' : '' }}>
                                                    Auto</option>
                                            </select>
                                            <small class="text-muted">Auto will hide the ad after 5 seconds
                                                (Normal category only)</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="status">Status</label>
                                            <select class="form-control" id="status" name="status">
                                                <option value="1"
                                                    {{ old('status', $ad->status) == true ? 'selected' : '' }}>Show
                                                </option>
                                                <option value="0"
                                                    {{ old('status', $ad->status) == false ? 'selected' : '' }}>Hide
                                                </option>
                                            </select>
                                            <small class="text-muted">Choose whether to display this ad</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="description">Description <span class="text-danger">*</span></label>
                                    <textarea class="form-control summernote" id="description" name="description" rows="4" required>{{ old('description', $ad->description) }}</textarea>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="icon">Image</label>
                                            <div class="input-group">
                                                <span class="input-group-btn">
                                                    <a id="lfm" data-input="thumbnail" data-preview="holder"
                                                        class="btn btn-primary">
                                                        <i class="fa fa-picture-o"></i> Choose
                                                    </a>
                                                </span>
                                                <input id="thumbnail" class="form-control" type="text" name="image"
                                                    value="{{ old('image', $ad->image) }}">
                                            </div>
                                            <div id="holder" style="margin-top:15px;max-height:100px;">
                                                @if ($ad->image)
                                                    <img src="{{ $ad->image }}" style="height: 5rem;">
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="button_title">Button Title</label>
                                            <input type="text" class="form-control" id="button_title"
                                                name="button_title"
                                                value="{{ old('button_title', $ad->button_title) }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="button_link">Button Link</label>
                                            <input type="text" class="form-control" id="button_link"
                                                name="button_link" value="{{ old('button_link', $ad->button_link) }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="identifier">Identifier</label>
                                    <select class="form-control" id="identifier" name="identifier">
                                        <option value="">Select identifier</option>
                                        <option value="home-hero"
                                            {{ old('identifier', $ad->identifier) == 'home-hero' ? 'selected' : '' }}>
                                            Home Hero</option>
                                        <option value="pathway-section"
                                            {{ old('identifier', $ad->identifier) == 'pathway-section' ? 'selected' : '' }}>
                                            Pathway Section</option>
                                        <option value="welcome-to-canada"
                                            {{ old('identifier', $ad->identifier) == 'welcome-to-canada' ? 'selected' : '' }}>
                                            Welcome to Canada</option>
                                        <option value="rcic-sticky-cards"
                                            {{ old('identifier', $ad->identifier) == 'rcic-sticky-cards' ? 'selected' : '' }}>
                                            RCIC Sticky Cards</option>
                                        <option value="who-we-are"
                                            {{ old('identifier', $ad->identifier) == 'who-we-are' ? 'selected' : '' }}>
                                            Who We Are</option>
                                        <option value="eligibility-section"
                                            {{ old('identifier', $ad->identifier) == 'eligibility-section' ? 'selected' : '' }}>
                                            Eligibility Section</option>
                                        <option value="step-by-step"
                                            {{ old('identifier', $ad->identifier) == 'step-by-step' ? 'selected' : '' }}>
                                            Step by Step</option>
                                        <option value="what-makes-us"
                                            {{ old('identifier', $ad->identifier) == 'what-makes-us' ? 'selected' : '' }}>
                                            What Makes Us</option>
                                        <option value="why-canada"
                                            {{ old('identifier', $ad->identifier) == 'why-canada' ? 'selected' : '' }}>
                                            Why Canada</option>
                                        <option value="latest-news"
                                            {{ old('identifier', $ad->identifier) == 'latest-news' ? 'selected' : '' }}>
                                            Latest News</option>
                                        <option value="processing-time-section"
                                            {{ old('identifier', $ad->identifier) == 'processing-time-section' ? 'selected' : '' }}>
                                            Processing Time Section</option>
                                        <option value="cta-section"
                                            {{ old('identifier', $ad->identifier) == 'cta-section' ? 'selected' : '' }}>
                                            CTA Section</option>
                                    </select>
                                </div>
                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Update Ad</button>
                                <a href="{{ route('ads.index') }}" class="btn btn-default">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@push('scripts')
    <!-- Summernote JS -->
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
    <script>
        $('#lfm').on('click', function(event) {
            event.preventDefault();
            window.open('/laravel-filemanager?type=files', 'FileManager', 'width=900,height=600');
            window.SetUrl = function(items) {
                var file_path = items.map(function(item) {
                    return item.url;
                }).join(',');
                $('#thumbnail').val(file_path);
                $('#holder').html('<img src="' + file_path + '" style="height: 5rem;">');
            };
        });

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
                    ['style', ['style']],
                    ['font', ['bold', 'underline', 'clear']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    // ['table', ['table']],
                    ['insert', ['link']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });

            $('#ad-form').on('submit', function(e) {
                e.preventDefault();

                const form = $(this);

                // Sync Summernote content to textarea before serializing
                $('.summernote').each(function() {
                    let rawContent = $(this).summernote('code');
                    let cleanedContent = sanitizeSummernoteContent(rawContent);
                    $(this).val(cleanedContent);
                });

                const url = form.attr('action');
                const formData = form.serialize();

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: response.message,
                                showConfirmButton: true,
                                confirmButtonText: 'Go to Ads List',
                                showCancelButton: true,
                                cancelButtonText: 'Continue Editing'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = '{{ route('ads.index') }}';
                                }
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.message
                            });
                        }
                    },
                    error: function(xhr) {
                        const errors = xhr.responseJSON.errors;
                        let errorMessage = '';

                        for (const key in errors) {
                            errorMessage += errors[key][0] + '<br>';
                        }

                        $('.alert-danger').removeClass('d-none').html(errorMessage);

                        $('html, body').animate({
                            scrollTop: $('.alert-danger').offset().top - 100
                        }, 500);
                    }
                });
            });
        });
    </script>
@endpush
@include('admin.layouts.footer')
