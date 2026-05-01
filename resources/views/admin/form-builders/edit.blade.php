@section('title', 'Edit Form Builder')
@include('admin.layouts.header')

<div class="content-wrapper">
    <x-panel-header title="Edit Form Builder" />
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-primary">
                        <x-card-header title="Edit Form Builder" />
                        <form id="form-builder-form" action="{{ route('form-builders.update', $formBuilder->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="card-body">
                                <!-- Basic Form Info -->
                                <div class="row">
                                    <div class="col-md-6"><div class="form-group"><label for="name">Name <span class="text-danger">*</span></label><input type="text" class="form-control" id="name" name="name" value="{{ old('name', $formBuilder->name) }}" required></div></div>
                                    <div class="col-md-6"><div class="form-group"><div class="custom-control custom-switch mt-4 pt-2"><input type="checkbox" class="custom-control-input" id="active" name="active" value="1" {{ old('active', $formBuilder->active) ? 'checked' : '' }}><label class="custom-control-label" for="active">Active</label></div></div></div>
                                </div>
                                <div class="form-group"><label for="description">Description</label><textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $formBuilder->description) }}</textarea></div>

                                <!-- Steps Section -->
                                <div id="steps-container">
                                    <h4 class="mt-4 mb-3">Form Steps</h4>
                                    <div class="steps-list">
                                        {{-- Loop through existing steps --}}
                                        @foreach ($formBuilder->steps as $stepIndex => $step)
                                            <div class="step-container card mb-4 border border-primary">
                                                <div class="card-header bg-light"><div class="d-flex justify-content-between align-items-center"><h5 class="mb-0">Step <span class="step-number">{{ $stepIndex + 1 }}</span></h5><button type="button" class="btn btn-sm btn-danger remove-step"><i class="mdi mdi-delete"></i> Delete Step</button></div></div>
                                                <div class="card-body">
                                                    <div class="step-info mb-4">
                                                        <div class="form-group"><label>Step Name <span class="text-danger">*</span></label><input type="text" class="form-control step-name" value="{{ old('steps.'.$stepIndex.'.name', $step['name'] ?? '') }}" required></div>
                                                        <div class="form-group"><label>Step Description</label><textarea class="form-control step-description" rows="2">{{ old('steps.'.$stepIndex.'.description', $step['description'] ?? '') }}</textarea></div>
                                                    </div>

                                                    {{-- SECTIONS CONTAINER --}}
                                                    <div class="sections-container">
                                                        <h6 class="border-bottom pb-2 mb-3">Sections in this Step</h6>
                                                        @foreach ($step['sections'] ?? [] as $sectionIndex => $section)
                                                            <div class="section-container card mb-4 border-info">
                                                                <div class="card-header bg-light py-2"><div class="d-flex justify-content-between align-items-center"><h6 class="mb-0 text-info">Section</h6><button type="button" class="btn btn-sm btn-outline-danger remove-section"><i class="mdi mdi-delete"></i> Remove Section</button></div></div>
                                                                <div class="card-body">
                                                                    <div class="form-group"><label>Section Title</label><input type="text" class="form-control section-title" value="{{ old('steps.'.$stepIndex.'.sections.'.$sectionIndex.'.title', $section['title'] ?? '') }}"></div>
                                                                    
                                                                    {{-- GROUPS CONTAINER --}}
                                                                    <div class="groups-container mt-3">
                                                                        @foreach ($section['groups'] ?? [] as $groupIndex => $group)
                                                                            <div class="group-container card mb-3 border">
                                                                                <div class="card-header bg-light py-2"><div class="d-flex justify-content-between align-items-center"><h6 class="mb-0 text-muted">Field Group</h6><button type="button" class="btn btn-sm btn-outline-danger remove-group"><i class="mdi mdi-delete"></i> Remove Group</button></div></div>
                                                                                <div class="card-body">
                                                                                    <div class="row">
                                                                                        <div class="col-md-8"><div class="form-group"><label>Group Title</label><input type="text" class="form-control group-title" value="{{ old('steps.'.$stepIndex.'.sections.'.$sectionIndex.'.groups.'.$groupIndex.'.title', $group['title'] ?? '') }}"></div><div class="form-group"><label>Group Description</label><textarea class="form-control group-description" rows="2">{{ old('steps.'.$stepIndex.'.sections.'.$sectionIndex.'.groups.'.$groupIndex.'.description', $group['description'] ?? '') }}</textarea></div></div>
                                                                                        <div class="col-md-4"><div class="form-group"><label>Group Column Count</label><input type="number" class="form-control group-col-count" value="{{ old('steps.'.$stepIndex.'.sections.'.$sectionIndex.'.groups.'.$groupIndex.'.col_count', $group['col_count'] ?? '12') }}" min="1" max="12"></div></div>
                                                                                    </div>
                                                                                    <div class="fields-container mt-3">
                                                                                        <h6 class="border-bottom pb-2 mb-3">Fields in this Group</h6>
                                                                                        <div class="fields-list">
                                                                                            @foreach ($group['fields'] ?? [] as $fieldIndex => $field)
                                                                                                @include('admin.form-builders.partials.field-row', ['stepIndex' => $stepIndex, 'sectionIndex' => $sectionIndex, 'groupIndex' => $groupIndex, 'fieldIndex' => $fieldIndex, 'field' => $field])
                                                                                            @endforeach
                                                                                        </div>
                                                                                        <div class="text-center mt-3"><button type="button" class="btn btn-sm btn-outline-primary add-field"><i class="mdi mdi-plus-circle"></i> Add Field to End</button></div>
                                                                                    </div>
                                                                                </div>
                                                                                {{-- NEW: Button to add another group after this one --}}
                                                                                <div class="card-footer bg-light py-2 text-right"><button type="button" class="btn btn-sm btn-outline-info add-group-after"><i class="mdi mdi-view-grid-plus mr-1"></i> Add Group After</button></div>
                                                                            </div>
                                                                        @endforeach
                                                                    </div>
                                                                    <div class="text-center mt-3"><button type="button" class="btn btn-outline-info add-group"><i class="mdi mdi-view-grid-plus mr-1"></i> Add Field Group to End</button></div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                    <div class="text-center mt-3"><button type="button" class="btn btn-outline-success add-section"><i class="mdi mdi-buffer mr-1"></i> Add Section</button></div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="text-center mt-3 mb-4"><button type="button" id="add-step" class="btn btn-outline-primary"><i class="mdi mdi-plus-circle mr-1"></i> Add Step</button></div>
                                </div>
                            </div>
                            <div class="card-footer"><a href="{{ route('form-builders.index') }}" class="btn btn-secondary">Cancel</a><button type="submit" class="btn btn-primary float-right">Update Form Builder</button></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@include('admin.form-builders.partials.templates')

@push('scripts')
<script>
$(document).ready(function () {
    // ===================================
    // EVENT HANDLERS
    // ===================================
    $('#add-step').on('click', addStep);
    $(document).on('click', '.remove-step', function() { handleRemove($(this), '.step-container', 'step'); });
    
    // Section controls
    $(document).on('click', '.add-section', function() { addSection($(this).closest('.step-container')); });
    $(document).on('click', '.remove-section', function() { handleRemove($(this), '.section-container', 'section'); });
    
    // Group controls
    $(document).on('click', '.add-group', function() { addGroup($(this).closest('.section-container')); });
    $(document).on('click', '.add-group-after', function() { addGroupAfter($(this).closest('.group-container')); });
    $(document).on('click', '.remove-group', function() { handleRemove($(this), '.group-container', 'field group'); });
    
    // Field controls
    $(document).on('click', '.add-field', function() { addField($(this).closest('.group-container')); });
    $(document).on('click', '.add-field-after', function() { addFieldAfter($(this).closest('.field-row')); });
    $(document).on('click', '.remove-field', function() { $(this).closest('.field-row').remove(); updateAllIndexes(); });
    $(document).on('click', '.add-child-field', function() { addChildField($(this).closest('.field-row')); });
    
    // Option controls
    $(document).on('click', '.add-option', function() { addOption($(this).closest('.field-row')); });
    $(document).on('click', '.remove-option', function() { $(this).closest('.option-row').remove(); updateAllIndexes(); });

    // Field type change handler
    $(document).on('change', '.field-type', function () {
        const fieldRow = $(this).closest('.field-row');
        const type = $(this).val();
        
        const typesWithOptions = ['select', 'checkbox', 'radio', 'country', 'province'];
        fieldRow.find('.field-options').toggleClass('d-none', !typesWithOptions.includes(type));
        
        if (!fieldRow.hasClass('child-field-row')) {
            fieldRow.find('.child-fields-container-wrapper').toggleClass('d-none', type !== 'group');
        }
    });

    // Form submission
    $('#form-builder-form').on('submit', function (e) {
        e.preventDefault();
        updateAllIndexes();
        if ($('.steps-list .step-container').length === 0) {
            Swal.fire("Validation Error!", "Please add at least one step.", "error");
            return;
        }
        submitFormViaAjax($(this));
    });

    // ===================================
    // DYNAMIC "ADD" FUNCTIONS
    // ===================================
    function addStep() {
        const newStepElement = $($('#step-template').html());
        $('.steps-list').append(newStepElement);
        addSection(newStepElement);
    }

    function addSection(stepContainer) {
        const newSectionElement = $($('#section-template').html());
        stepContainer.find('.sections-container').append(newSectionElement);
        addGroup(newSectionElement);
    }

    // Adds a group to the END of a section and adds a default field
    function addGroup(sectionContainer) {
        const newGroupElement = $($('#group-template').html());
        sectionContainer.find('.groups-container').append(newGroupElement);
        addField(newGroupElement); // Add first field to the new group
        updateAllIndexes();
    }

    // NEW: Adds a group AFTER a specific group and adds a default field
    function addGroupAfter(currentGroupContainer) {
        const newGroupElement = $($('#group-template').html());
        currentGroupContainer.after(newGroupElement);
        addField(newGroupElement); // Add first field to the new group
        updateAllIndexes();
    }

    // Adds a field to the END of a group
    function addField(groupContainer) {
        const newField = $('#field-template').html().replace(/__field_id__/g, Date.now());
        groupContainer.find('.fields-list').append(newField);
        updateAllIndexes();
    }

    // NEW: Adds a field AFTER a specific field
    function addFieldAfter(currentFieldRow) {
        const isChild = currentFieldRow.hasClass('child-field-row');
        const templateId = isChild ? '#child-field-template' : '#field-template';
        const uniqueId = Date.now();
        const newField = $(templateId).html()
            .replace(/__field_id__/g, uniqueId)
            .replace(/__child_id__/g, uniqueId);
        currentFieldRow.after(newField);
        updateAllIndexes();
    }
    
    function addChildField(parentFieldRow) {
        const newChildField = $('#child-field-template').html().replace(/__child_id__/g, Date.now());
        parentFieldRow.find('.child-fields-list').append(newChildField);
        updateAllIndexes();
    }

    function addOption(fieldRow) {
        const newOption = $('#option-template').html();
        fieldRow.find('.options-container').append(newOption);
        updateAllIndexes();
    }

    function handleRemove(element, containerSelector, name) {
        Swal.fire({ title: 'Are you sure?', text: `Delete this ${name} and all its content?`, icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33' })
            .then((result) => { if (result.isConfirmed) { element.closest(containerSelector).remove(); updateAllIndexes(); }});
    }

    // ========================================================
    // INDEXING AND SUBMISSION FUNCTIONS
    // ========================================================
    function updateAllIndexes() {
        $('.steps-list .step-container').each(function(stepIndex) {
            const step = $(this);
            step.find('.step-number').text(stepIndex + 1);
            step.find('.step-name').attr('name', `steps[${stepIndex}][name]`);
            step.find('.step-description').attr('name', `steps[${stepIndex}][description]`);

            step.find('.section-container').each(function(sectionIndex) {
                const section = $(this);
                section.find('.section-title').attr('name', `steps[${stepIndex}][sections][${sectionIndex}][title]`);

                section.find('.group-container').each(function(groupIndex) {
                    const group = $(this);
                    group.find('.group-title').attr('name', `steps[${stepIndex}][sections][${sectionIndex}][groups][${groupIndex}][title]`);
                    group.find('.group-description').attr('name', `steps[${stepIndex}][sections][${sectionIndex}][groups][${groupIndex}][description]`);
                    group.find('.group-col-count').attr('name', `steps[${stepIndex}][sections][${sectionIndex}][groups][${groupIndex}][col_count]`);

                    group.find('.fields-list > .field-row').each(function(fieldIndex) {
                        const fieldRow = $(this);
                        const baseName = `steps[${stepIndex}][sections][${sectionIndex}][groups][${groupIndex}][fields][${fieldIndex}]`;
                        
                        fieldRow.find('.field-type').first().attr('name', `${baseName}[type]`);
                        fieldRow.find('.field-label').first().attr('name', `${baseName}[label]`);
                        fieldRow.find('.field-name').first().attr('name', `${baseName}[name]`);
                        fieldRow.find('.field-placeholder').first().attr('name', `${baseName}[placeholder]`);
                        fieldRow.find('.field-tooltip').first().attr('name', `${baseName}[tooltip]`);
                        fieldRow.find('.field-col-count').first().attr('name', `${baseName}[col_count]`);
                        fieldRow.find('.field-aria_describedby').first().attr('name', `${baseName}[aria_describedby]`);
                        
                        const requiredCheckbox = fieldRow.find('.field-required').first();
                        requiredCheckbox.attr('name', `${baseName}[required]`);
                        const newId = `required-${stepIndex}-${sectionIndex}-${groupIndex}-${fieldIndex}`;
                        requiredCheckbox.attr('id', newId);
                        requiredCheckbox.next('label').attr('for', newId);

                        fieldRow.find('.options-container .option-row').each(function(optionIndex) {
                             $(this).find('.option-label').attr('name', `${baseName}[options][${optionIndex}][label]`);
                             $(this).find('.option-value').attr('name', `${baseName}[options][${optionIndex}][value]`);
                        });

                        fieldRow.find('.child-fields-list > .child-field-row').each(function(childIndex) {
                            const childRow = $(this);
                            const childBaseName = `${baseName}[child_fields][${childIndex}]`;

                            childRow.find('.child-field-type').attr('name', `${childBaseName}[type]`);
                            childRow.find('.child-field-label').attr('name', `${childBaseName}[label]`);
                            childRow.find('.child-field-name').attr('name', `${childBaseName}[name]`);
                            childRow.find('.child-field-col-count').attr('name', `${childBaseName}[col_count]`);
                            childRow.find('.child-field-aria_describedby').attr('name', `${childBaseName}[aria_describedby]`);
                            childRow.find('.child-field-placeholder').attr('name', `${childBaseName}[placeholder]`);

                            const childRequiredCheckbox = childRow.find('.child-field-required');
                            childRequiredCheckbox.attr('name', `${childBaseName}[required]`);
                            const newChildId = `required-child-${stepIndex}-${sectionIndex}-${groupIndex}-${fieldIndex}-${childIndex}`;
                            childRequiredCheckbox.attr('id', newChildId);
                            childRequiredCheckbox.next('label').attr('for', newChildId);

                            childRow.find('.options-container .option-row').each(function(childOptionIndex) {
                                $(this).find('.option-label').attr('name', `${childBaseName}[options][${childOptionIndex}][label]`);
                                $(this).find('.option-value').attr('name', `${childBaseName}[options][${childOptionIndex}][value]`);
                            });
                        });
                    });
                });
            });
        });
    }

    function submitFormViaAjax(form) {
        $.ajax({
            type: form.attr('method'), url: form.attr('action'), data: new FormData(form[0]),
            dataType: 'JSON', contentType: false, processData: false,
            beforeSend: () => Swal.fire({title: 'Processing...', allowOutsideClick: false, didOpen: () => Swal.showLoading()}),
            success: (res) => {
                Swal.close();
                if (res.status === 'success') {
                    Swal.fire("Success!", res.message, "success").then(() => window.location.href = "{{ route('form-builders.index') }}");
                } else { Swal.fire("Error!", res.message || 'An unknown error occurred.', "warning"); }
            },
            error: (err) => {
                Swal.close();
                let error = 'An error occurred. Please try again.';
                if (err.responseJSON && err.responseJSON.errors) {
                    error = Object.values(err.responseJSON.errors).map(e => e.join('<br>')).join('<br>');
                }
                Swal.fire({ title: "Error!", html: error, icon: "error" });
            }
        });
    }

    // Initial State
    if ($('.steps-list .step-container').length === 0) {
        addStep();
    } else {
        $('.field-type').trigger('change');
        updateAllIndexes();
    }
});
</script>
@endpush

@include('admin.layouts.footer')