@props([
    'stepIndex', 
    'sectionIndex',
    'groupIndex', 
    'fieldIndex', 
    'field', 
    'isChild' => false, 
    'parentFieldIndex' => null
])

@php
    $fieldId = \Illuminate\Support\Str::random(8); // Unique ID for this render to avoid conflicts
    if ($isChild) {
        $childIndex = $fieldIndex; 
        $fieldIndex = $parentFieldIndex;
        
        // Construct the 'old' helper name for validation errors
        $oldBaseName = "steps.{$stepIndex}.sections.{$sectionIndex}.groups.{$groupIndex}.fields.{$fieldIndex}.child_fields.{$childIndex}";
        // Construct a unique ID for the 'for' attribute of the label
        $idBase = "required-{$stepIndex}-{$sectionIndex}-{$groupIndex}-{$fieldIndex}-child-{$childIndex}-{$fieldId}";
    } else {
        // Construct the 'old' helper name for validation errors
        $oldBaseName = "steps.{$stepIndex}.sections.{$sectionIndex}.groups.{$groupIndex}.fields.{$fieldIndex}";
        // Construct a unique ID for the 'for' attribute of the label
        $idBase = "required-{$stepIndex}-{$sectionIndex}-{$groupIndex}-{$fieldIndex}-{$fieldId}";
    }
@endphp

<div class="field-row card mb-3 {{ $isChild ? 'child-field-row bg-light' : '' }}">
    <div class="card-body pb-2">
        <div class="d-flex justify-content-end mb-2">
            <button type="button" class="btn btn-sm btn-danger remove-field"><i class="mdi mdi-delete"></i></button>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label>Field Type <span class="text-danger">*</span></label>
                    <select class="form-control field-type {{ $isChild ? 'child-field-type' : '' }}" required>
                        <option value="text" @selected(old($oldBaseName.'.type', $field['type'] ?? '') == 'text')>Text</option>
                        <option value="textarea" @selected(old($oldBaseName.'.type', $field['type'] ?? '') == 'textarea')>Textarea</option>
                        <option value="number" @selected(old($oldBaseName.'.type', $field['type'] ?? '') == 'number')>Number</option>
                        <option value="email" @selected(old($oldBaseName.'.type', $field['type'] ?? '') == 'email')>Email</option>
                        <option value="password" @selected(old($oldBaseName.'.type', $field['type'] ?? '') == 'password')>Password</option>
                        <option value="select" @selected(old($oldBaseName.'.type', $field['type'] ?? '') == 'select')>Select Dropdown</option>
                        <option value="country" @selected(old($oldBaseName.'.type', $field['type'] ?? '') == 'country')>Country or Territory</option>
                        <option value="province" @selected(old($oldBaseName.'.type', $field['type'] ?? '') == 'province')>Province/State</option>
                        <option value="checkbox" @selected(old($oldBaseName.'.type', $field['type'] ?? '') == 'checkbox')>Checkbox</option>
                        <option value="radio" @selected(old($oldBaseName.'.type', $field['type'] ?? '') == 'radio')>Radio Buttons</option>
                        <option value="date" @selected(old($oldBaseName.'.type', $field['type'] ?? '') == 'date')>Date</option>
                        <option value="file" @selected(old($oldBaseName.'.type', $field['type'] ?? '') == 'file')>File Upload</option>
                        <option value="note" @selected(old($oldBaseName.'.type', $field['type'] ?? '') == 'note')>Note</option>

                        @if(!$isChild)
                            <option value="group" @selected(old($oldBaseName.'.type', $field['type'] ?? '') == 'group')>Field Group</option>
                        @endif
                    </select>
                </div>
            </div>
            <div class="col-md-4"><div class="form-group"><label>Label</label><input type="text" class="form-control {{ $isChild ? 'child-field-label' : 'field-label' }}" value="{{ old($oldBaseName.'.label', $field['label'] ?? '') }}"></div></div>
            <div class="col-md-4"><div class="form-group"><label>Name*</label><input type="text" class="form-control {{ $isChild ? 'child-field-name' : 'field-name' }}" value="{{ old($oldBaseName.'.name', $field['name'] ?? '') }}" required></div></div>
        </div>
        
        <div class="row">
            @if(!$isChild)
                <div class="col-md-6"><div class="form-group"><label>Placeholder</label><input type="text" class="form-control field-placeholder" value="{{ old($oldBaseName.'.placeholder', $field['placeholder'] ?? '') }}"></div></div>
                <div class="col-md-6"><div class="form-group"><label>Tooltip Text</label><input type="text" class="form-control field-tooltip" value="{{ old($oldBaseName.'.tooltip', $field['tooltip'] ?? '') }}"></div></div>
            @endif
        </div>

        <div class="row">
            <div class="col-md-{{ $isChild ? '2' : '4' }}"><div class="form-group"><label>Column Count</label><input type="number" class="form-control {{ $isChild ? 'child-field-col-count' : 'field-col-count' }}" value="{{ old($oldBaseName.'.col_count', $field['col_count'] ?? '6') }}" min="1" max="12"></div></div>
            <div class="col-md-{{ $isChild ? '4' : '4' }}"><div class="form-group"><label>Aria Described By</label><input type="text" class="form-control {{ $isChild ? 'child-field-aria_describedby' : 'field-aria_describedby' }}" value="{{ old($oldBaseName.'.aria_describedby', $field['aria_describedby'] ?? '') }}"></div></div>
            @if ($isChild)
                <div class="col-md-4"><div class="form-group"><label>Placeholder</label><input type="text" class="form-control child-field-placeholder" value="{{ old($oldBaseName.'.placeholder', $field['placeholder'] ?? '') }}"></div></div>
            @endif
            <div class="col-md-{{ $isChild ? '2' : '4' }}"><div class="form-group"><div class="custom-control custom-switch mt-4 pt-2"><input type="checkbox" class="custom-control-input {{ $isChild ? 'child-field-required' : 'field-required' }}" id="{{ $idBase }}" value="1" @checked(old($oldBaseName.'.required', $field['required'] ?? false))><label class="custom-control-label" for="{{ $idBase }}">Required</label></div></div></div>
        </div>

        @php $typesWithOptions = ['select', 'checkbox', 'radio', 'country', 'province']; @endphp
        <div class="field-options {{ in_array($field['type'] ?? '', $typesWithOptions) ? '' : 'd-none' }}">
            <div class="d-flex justify-content-between align-items-center mb-2"><h6 class="mb-0">Options</h6><button type="button" class="btn btn-sm btn-outline-primary add-option"><i class="mdi mdi-plus"></i> Add Option</button></div>
            <div class="options-container">
                @foreach ($field['options'] ?? [] as $optionIndex => $option)
                    <div class="option-row input-group mb-2">
                        <input type="text" class="form-control option-label" placeholder="Option Label" value="{{ old($oldBaseName.'.options.'.$optionIndex.'.label', $option['label'] ?? '') }}" required>
                        <input type="text" class="form-control option-value" placeholder="Option Value" value="{{ old($oldBaseName.'.options.'.$optionIndex.'.value', $option['value'] ?? '') }}" required>
                        <div class="input-group-append"><button type="button" class="btn btn-danger remove-option"><i class="mdi mdi-delete"></i></button></div>
                    </div>
                @endforeach
            </div>
        </div>

        @if(!$isChild)
        <div class="child-fields-container-wrapper {{ ($field['type'] ?? '') == 'group' ? '' : 'd-none' }}">
            <h6 class="mt-3 border-top pt-2">Child Fields</h6>
            <div class="child-fields-list">
                @foreach ($field['child_fields'] ?? [] as $childIndex => $childField)
                    @include('admin.form-builders.partials.field-row', ['stepIndex' => $stepIndex, 'sectionIndex' => $sectionIndex, 'groupIndex' => $groupIndex, 'parentFieldIndex' => $fieldIndex, 'fieldIndex' => $childIndex, 'field' => $childField, 'isChild' => true])
                @endforeach
            </div>
            <div class="text-center mt-2"><button type="button" class="btn btn-sm btn-outline-info add-child-field"><i class="mdi mdi-plus-circle"></i> Add Child Field</button></div>
        </div>
        @endif
        
        <div class="text-right mt-2 border-top pt-2">
            <button type="button" class="btn btn-sm btn-outline-primary add-field-after"><i class="mdi mdi-plus-circle"></i> Add Field After</button>
        </div>
    </div>
</div>