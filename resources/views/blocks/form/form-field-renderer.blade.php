@props(['field'])

@php
    $colSpan = $field['col_count'] ?? 12;
    $colSpanClass = 'col-span-' . $colSpan;
    $fieldId = Str::slug($field['name']);
@endphp

<div class="@if($field['type'] === 'textarea') form-builder-textarea-input @else form-builder-input @endif {{ $colSpanClass }}">
    @if(!empty($field['label']))
        <div class="input-label">
            <label for="{{ $fieldId }}">{{ $field['label'] }}</label>
            @if (!empty($field['tooltip']))
                <div class="tooltip">
                    {{-- Tooltip SVG and content --}}
                </div>
            @endif
        </div>
    @endif

    @if(in_array($field['type'], ['text', 'email', 'number', 'password']))
        <input class="input-field" type="{{ $field['type'] }}" id="{{ $fieldId }}" name="{{ $field['name'] }}" placeholder="{{ $field['placeholder'] ?? '' }}" autocomplete="off" {{ !empty($field['required']) ? 'required' : '' }}>
    
    @elseif($field['type'] == 'date')
        <div class="date-input-wrapper">
            <input class="input-field" type="text" id="{{ $fieldId }}" name="{{ $field['name'] }}" placeholder="{{ $field['placeholder'] ?? 'Select date' }}" autocomplete="off" {{ !empty($field['required']) ? 'required' : '' }}>
            {{-- Date Icon SVG --}}
        </div>

    @elseif(in_array($field['type'], ['select', 'country', 'province']))
        <select class="form-builder-select" id="{{ $fieldId }}" name="{{ $field['name'] }}" 
                data-type="{{ $field['type'] }}" placeholder="{{ $field['placeholder'] ?? 'Select an option' }}" 
                {{ !empty($field['required']) ? 'required' : '' }}>
            
            {{-- For standard selects, render options from JSON. For country/province, JS will populate this. --}}
            @if($field['type'] == 'select')
                @if(!empty($field['placeholder'])) <option value="">{{ $field['placeholder'] }}</option> @endif
                @foreach($field['options'] ?? [] as $option)
                    <option value="{{ $option['value'] }}">{{ $option['label'] }}</option>
                @endforeach
            @else
                {{-- This will be replaced by the JavaScript --}}
                <option value="">Loading...</option>
            @endif
        </select>

    @elseif($field['type'] == 'textarea')
        <textarea class="input-field" id="{{ $fieldId }}" name="{{ $field['name'] }}" placeholder="{{ $field['placeholder'] ?? '' }}" autocomplete="off" {{ !empty($field['required']) ? 'required' : '' }}></textarea>
    @endif
</div>