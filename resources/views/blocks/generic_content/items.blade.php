@if(__('messages.' . $data->details) != 'messages.' . $data->details)
    {!! nl2br(__('messages.' . $data->details)) !!}
@else
    {!! nl2br($data->details) !!}
@endif
