<div class="key-points-card">
    <div class="icon">
        <img src="{{ asset('' . $data->icon) }}" alt="">
    </div>
    <div class="point-text">
        @if(__('messages.' . $data->title) != 'messages.' . $data->title)
            {!! __('messages.' . $data->title) !!}
        @else
            {!! $data->title !!}
        @endif
    </div>
</div>