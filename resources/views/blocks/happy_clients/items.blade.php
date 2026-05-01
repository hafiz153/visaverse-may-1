<div class="swiper-slide review-card">
    <div class="card-head">
        <img src="{{ asset(''. $data->avatar) }}" alt="{{ $data->name }}">
        <div class="client-info">
            <h3 class="client-name">{{ $data->name }}</h3>
            <p class="client-location">{{ $data->country }}</p>
        </div>
    </div>
    <div class="card-footer">
        <p class="client-review">{!! $data->review !!}</p>
    </div>
</div>