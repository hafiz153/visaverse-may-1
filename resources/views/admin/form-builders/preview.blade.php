@extends('admin.layouts.app')
@section('title', $formBuilder->name . ' - Preview')
@section('styles')
<style>
    .form-preview-container {
        max-width: 800px;
        margin: 0 auto;
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        padding: 30px;
    }
    .form-preview-header {
        text-align: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 1px solid #eee;
    }
    .form-preview-header h2 {
        margin-bottom: 10px;
        color: #333;
    }
    .form-preview-header p {
        color: #666;
    }
    .form-preview-footer {
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #eee;
        text-align: center;
    }
    .required-field::after {
        content: ' *';
        color: #dc3545;
    }
    .form-check-label {
        font-weight: normal;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('form-builders.index') }}">Form Builders</a></li>
                        <li class="breadcrumb-item active">Preview</li>
                    </ol>
                </div>
                <h4 class="page-title">Preview Form: {{ $formBuilder->name }}</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="mdi mdi-information-outline mr-2"></i>
                        This is a preview of how your form will appear to users. Form submissions in preview mode will not be saved.
                    </div>
                    
                    <div class="form-preview-container">
                        <div class="form-preview-header">
                            <h2>{{ $formBuilder->name }}</h2>
                            @if($formBuilder->description)
                            <p>{{ $formBuilder->description }}</p>
                            @endif
                        </div>
                        
                        <form id="preview-form" action="#" method="POST">
                            @csrf
                            @if(!empty($formBuilder->fields))
                                @foreach($formBuilder->fields as $field)
                                    <div class="form-group">
                                        <label for="{{ $field['name'] }}" class="{{ $field['required'] ? 'required-field' : '' }}">
                                            {{ $field['label'] }}
                                        </label>
                                        
                                        @switch($field['type'])
                                            @case('text')
                                                <input type="text" class="form-control" id="{{ $field['name'] }}" name="{{ $field['name'] }}" 
                                                    placeholder="{{ $field['placeholder'] ?? '' }}" {{ $field['required'] ? 'required' : '' }}>
                                                @break
                                                
                                            @case('textarea')
                                                <textarea class="form-control" id="{{ $field['name'] }}" name="{{ $field['name'] }}" 
                                                    placeholder="{{ $field['placeholder'] ?? '' }}" rows="4" {{ $field['required'] ? 'required' : '' }}></textarea>
                                                @break
                                                
                                            @case('number')
                                                <input type="number" class="form-control" id="{{ $field['name'] }}" name="{{ $field['name'] }}" 
                                                    placeholder="{{ $field['placeholder'] ?? '' }}" {{ $field['required'] ? 'required' : '' }}>
                                                @break
                                                
                                            @case('email')
                                                <input type="email" class="form-control" id="{{ $field['name'] }}" name="{{ $field['name'] }}" 
                                                    placeholder="{{ $field['placeholder'] ?? '' }}" {{ $field['required'] ? 'required' : '' }}>
                                                @break
                                                
                                            @case('password')
                                                <input type="password" class="form-control" id="{{ $field['name'] }}" name="{{ $field['name'] }}" 
                                                    placeholder="{{ $field['placeholder'] ?? '' }}" {{ $field['required'] ? 'required' : '' }}>
                                                @break
                                                
                                            @case('select')
                                                <select class="form-control" id="{{ $field['name'] }}" name="{{ $field['name'] }}" {{ $field['required'] ? 'required' : '' }}>
                                                    <option value="">{{ $field['placeholder'] ?? 'Select an option' }}</option>
                                                    @if(isset($field['options']) && is_array($field['options']))
                                                        @foreach($field['options'] as $option)
                                                            <option value="{{ $option['value'] }}">{{ $option['label'] }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                                @break
                                                
                                            @case('checkbox')
                                                @if(isset($field['options']) && is_array($field['options']))
                                                    <div>
                                                        @foreach($field['options'] as $option)
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" id="{{ $field['name'] }}_{{ $loop->index }}" 
                                                                    name="{{ $field['name'] }}[]" value="{{ $option['value'] }}">
                                                                <label class="form-check-label" for="{{ $field['name'] }}_{{ $loop->index }}">
                                                                    {{ $option['label'] }}
                                                                </label>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @endif
                                                @break
                                                
                                            @case('radio')
                                                @if(isset($field['options']) && is_array($field['options']))
                                                    <div>
                                                        @foreach($field['options'] as $option)
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="radio" id="{{ $field['name'] }}_{{ $loop->index }}" 
                                                                    name="{{ $field['name'] }}" value="{{ $option['value'] }}" {{ $loop->first && $field['required'] ? 'required' : '' }}>
                                                                <label class="form-check-label" for="{{ $field['name'] }}_{{ $loop->index }}">
                                                                    {{ $option['label'] }}
                                                                </label>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @endif
                                                @break
                                                
                                            @case('date')
                                                <input type="date" class="form-control" id="{{ $field['name'] }}" name="{{ $field['name'] }}" 
                                                    {{ $field['required'] ? 'required' : '' }}>
                                                @break
                                                
                                            @case('file')
                                                <input type="file" class="form-control-file" id="{{ $field['name'] }}" name="{{ $field['name'] }}" 
                                                    {{ $field['required'] ? 'required' : '' }}>
                                                @break
                                                
                                            @default
                                                <input type="text" class="form-control" id="{{ $field['name'] }}" name="{{ $field['name'] }}" 
                                                    placeholder="{{ $field['placeholder'] ?? '' }}" {{ $field['required'] ? 'required' : '' }}>
                                        @endswitch
                                    </div>
                                @endforeach
                            @else
                                <div class="alert alert-warning">
                                    <i class="mdi mdi-alert-outline mr-2"></i>
                                    This form has no fields defined yet. Please add fields to see the preview.
                                </div>
                            @endif
                            
                            <div class="form-preview-footer">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                    
                    <div class="text-center mt-4">
                        <a href="{{ route('form-builders.edit', $formBuilder->id) }}" class="btn btn-secondary mr-2">Edit Form</a>
                        <a href="{{ route('form-builders.index') }}" class="btn btn-light">Back to List</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Prevent actual form submission in preview mode
        $('#preview-form').on('submit', function(e) {
            e.preventDefault();
            
            // Validate the form
            let isValid = true;
            $(this).find('[required]').each(function() {
                if ($(this).val() === '') {
                    isValid = false;
                    $(this).addClass('is-invalid');
                } else {
                    $(this).removeClass('is-invalid');
                }
            });
            
            if (isValid) {
                Swal.fire({
                    title: 'Form Validated',
                    text: 'This is a preview. In production, the form would be submitted now.',
                    icon: 'success',
                    confirmButtonColor: '#3085d6'
                });
            } else {
                Swal.fire({
                    title: 'Validation Error',
                    text: 'Please fill in all required fields.',
                    icon: 'error',
                    confirmButtonColor: '#3085d6'
                });
            }
        });
    });
</script>
@endsection