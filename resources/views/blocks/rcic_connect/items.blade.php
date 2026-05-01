<div class="message-card">
    <p>
        @if(__('messages.' . $data->message) != 'messages.' . $data->message)
            {!! __('messages.' . $data->message) !!}
        @else
            {!! $data->message !!}
        @endif
    </p>
    <p>{!! $data->name !!}</p>
</div>