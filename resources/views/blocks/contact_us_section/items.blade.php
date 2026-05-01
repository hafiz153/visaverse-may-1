<div class="key-points-card">
    <div class="icon">
        <img src="{{ asset(''. $data->icon) }}" alt="">
    </div>
    <div class="card-content">
        <p class="card-title">
            @if(__('messages.' . $data->title) != 'messages.' . $data->title)
                {!! __('messages.' . $data->title) !!}
            @else
                {!! $data->title !!}
            @endif
        </p>

        <p class="point-text">
            @if(__('messages.' . $data->description) != 'messages.' . $data->description)
                {!! __('messages.' . $data->description) !!}
            @else
                {!! $data->description !!}
            @endif
        </p>
    </div>
</div>