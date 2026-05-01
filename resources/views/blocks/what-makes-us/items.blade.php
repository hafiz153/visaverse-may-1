<div class="diff-card swiper-slide">
    <div class="icon">
        <img src="{{ asset(''. $data->icon) }}" alt="">
    </div>
    <div class="card-body">
        <h3 class="card-title">
            @if(__('messages.' . $data->title) != 'messages.' . $data->title)
                {!! __('messages.' . $data->title) !!}
            @else
                {!! $data->title !!}
            @endif
        </h3>
        <p class="card-description">
            @if(__('messages.' . $data->description) != 'messages.' . $data->description)
                {!! __('messages.' . $data->description) !!}
            @else
                {!! $data->description !!}
            @endif
        </p>
    </div>
</div>