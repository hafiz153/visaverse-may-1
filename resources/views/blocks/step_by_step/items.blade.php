<div class="step">
    <div class="step-count">
        <img src="{{ asset(''. $data->icon) }}" alt="">
    </div>
    <p class="step-description">
        @if(__('messages.' . $data->title) != 'messages.' . $data->title)
            {!! __('messages.' . $data->title) !!}
        @else
            {!! $data->title !!}
        @endif
    </p>
</div>