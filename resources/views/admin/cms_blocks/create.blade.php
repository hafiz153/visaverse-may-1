@section('title', 'Create CMS Block')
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

    <x-panel-header title="Create CMS Block" />

    <section class="content">
        <div class="container-fluid">
            <!-- general form elements -->
            <div class="card card-primary">
                <x-card-header title="Create CMS Block" />

                <!-- form start -->
                <form action="{{ route('block.store') }}" method="POST" class="cms-block__create">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">Block Name</label>
                                    <input type="text" class="form-control" id="name" name="name"
                                        value="{{ old('name') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="type">Type</label>
                                    <select class="form-control" id="type" name="type" required>
                                        <option value="0">Component</option>
                                        <option value="1">Model</option>
                                    </select>
                                    {{-- <small class="form-text text-muted">
                                        Component: Will be registered in blocks array.<br>
                                        Model: Will be registered in register_advanced method and create a shortcode class.
                                    </small> --}}
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="fields">Fields</label>
                            <div id="fields-container">
                                <div class="field-row mb-3 card p-3">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Field Name</label>
                                                <input type="text" class="form-control field-name"
                                                    name="field_name[]" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Field Type</label>
                                                <select class="form-control field-type" name="field_type[]" required>
                                                    <option value="text">Text</option>
                                                    <option value="textarea">Textarea</option>
                                                    <option value="image">Image</option>
                                                    <option value="richtext">Rich Text</option>
                                                    <option value="select">Select</option>
                                                    <option value="complex">Complex</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3 placeholder-field">
                                            <div class="form-group">
                                                <label>Placeholder (optional)</label>
                                                <input type="text" class="form-control field-placeholder"
                                                    name="field_placeholder[]">
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <div class="form-group">
                                                <label>&nbsp;</label>
                                                <button type="button" class="btn btn-danger btn-block remove-field">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="select-options d-none">
                                        <h5>Options</h5>
                                        <div class="options-container">
                                            <div class="option-row row mb-2">
                                                <div class="col-md-5">
                                                    <input type="text" class="form-control option-value"
                                                        name="option_value[]" placeholder="Value">
                                                </div>
                                                <div class="col-md-5">
                                                    <input type="text" class="form-control option-label"
                                                        name="option_label[]" placeholder="Label">
                                                </div>
                                                <div class="col-md-2">
                                                    <button type="button" class="btn btn-danger remove-option">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-info btn-sm add-option mt-2">
                                            <i class="fas fa-plus"></i> Add Option
                                        </button>
                                    </div>

                                    <div class="complex-fields d-none">
                                        <h5>Complex Fields</h5>
                                        <div class="complex-fields-container">
                                            <!-- Complex fields will be added here -->
                                        </div>
                                        <button type="button" class="btn btn-info btn-sm add-complex-field mt-2">
                                            <i class="fas fa-plus"></i> Add Complex Field
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <button type="button" class="btn btn-success mt-2" id="add-field">
                                <i class="fas fa-plus"></i> Add Field
                            </button>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Create Block</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            // Handle field type change
            $(document).on('change', '.field-type', function() {
                var fieldRow = $(this).closest('.field-row');
                var type = $(this).val();

                fieldRow.find('.select-options, .complex-fields').addClass('d-none');
                fieldRow.find('.placeholder-field').addClass('d-none');

                if (type === 'select') {
                    fieldRow.find('.select-options').removeClass('d-none');
                } else if (type === 'complex') {
                    fieldRow.find('.complex-fields').removeClass('d-none');
                } else if (type === 'image') {
                    fieldRow.find('.placeholder-field').removeClass('d-none');
                }
            });

            $('#add-field').click(function() {
                var newField = $('#fields-container .field-row:first').clone();
                newField.find('input, textarea').val('');
                newField.find('.select-options, .complex-fields').addClass('d-none');
                newField.find('.options-container').html(newField.find('.option-row:first').clone());
                newField.find('.complex-fields-container').empty();
                $('#fields-container').append(newField);
            });

            $(document).on('click', '.remove-field', function() {
                if ($('#fields-container .field-row').length > 1) {
                    $(this).closest('.field-row').remove();
                } else {
                    Swal.fire({
                        title: "Error!",
                        text: "You need at least one field",
                        icon: "warning",
                        button: "Ok",
                    })
                }
            });

            $(document).on('click', '.add-option', function() {
                var optionsContainer = $(this).prev('.options-container');
                var newOption = optionsContainer.find('.option-row:first').clone();
                newOption.find('input').val('');
                optionsContainer.append(newOption);
            });

            $(document).on('click', '.remove-option', function() {
                var optionsContainer = $(this).closest('.options-container');
                if (optionsContainer.find('.option-row').length > 1) {
                    $(this).closest('.option-row').remove();
                } else {
                    Swal.fire({
                        title: "Error!",
                        text: "You need at least one option",
                        icon: "warning",
                        button: "Ok",
                    });
                }
            });

            $(document).on('click', '.add-complex-field', function() {
                var complexContainer = $(this).prev('.complex-fields-container');
                var newComplexField = $('#fields-container .field-row:first').clone();
                newComplexField.find('.remove-field').removeClass('remove-field').addClass(
                    'remove-complex-field');
                newComplexField.find('input, textarea').val('');
                newComplexField.find('.select-options, .complex-fields').addClass('d-none');
                complexContainer.append(newComplexField);
            });

            $(document).on('click', '.remove-complex-field', function() {
                $(this).closest('.field-row').remove();
            });

            $('.cms-block__create').on('submit', function(e) {
                e.preventDefault();

                var form = $(this);
                $.ajax({
                    method: form.attr('method'),
                    url: form.attr('action'),
                    data: form.serialize(),
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Processing...',
                            text: 'Please wait',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                    },
                    success: function(res) {
                        Swal.close();
                        if (res.status === 'success') {
                            Swal.fire({
                                title: "Success!",
                                text: res.message,
                                icon: "success",
                                button: "Ok",
                            }).then(function() {
                                // window.location.href = "{{ route('block.index') }}";
                                // window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                title: "Error!",
                                text: res.message,
                                icon: "warning",
                                button: "Ok",
                            });
                        }
                    },
                    error: function(err) {
                        Swal.close();
                        var errors = err.responseJSON.errors;
                        var error = '';
                        $.each(errors, function(key, value) {
                            error += value + '<br>';
                        });
                        Swal.fire({
                            title: "Error!",
                            html: error,
                            icon: "error",
                            button: "Ok",
                        });
                    }
                });
            });
        });
    </script>
@endpush
@include('admin.layouts.footer')
