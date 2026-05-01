<div class="card-wrapper swiper-slide">
    <div class="card why-canada-card">
        <img src="{{ asset(''. $data->image) }}" alt="">
        <p class="description">
            @if(__('messages.' . $data->title) != 'messages.' . $data->title)
                {!! __('messages.' . $data->title) !!}
            @else
                {!! $data->title !!}
            @endif
        </p>
    </div>
    <div class="mobile-content">
        <p class="mobile-description">
            @if(__('messages.' . $data->title) != 'messages.' . $data->title)
                {!! __('messages.' . $data->title) !!}
            @else
                {!! $data->title !!}
            @endif
        </p>
    </div>
</div>