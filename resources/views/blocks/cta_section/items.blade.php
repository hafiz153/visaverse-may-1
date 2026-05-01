@php
    $GLOBALS['cta_item_count'] = ($GLOBALS['cta_item_count'] ?? 0) + 1;
@endphp

@if(($GLOBALS['cta_item_count'] ?? 0) == 2)
<a href="{{ $data->button_link }}" class="{{$data->button_class}}">
    @if(__('messages.' . $data->button_text) != 'messages.' . $data->button_text)
        {!! __('messages.' . $data->button_text) !!}
    @else
        {!! $data->button_text !!}
    @endif
</a>
@endif
