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
        @if($data->details &&  $data->type == 'email')
            <div class="contact-email">
                @foreach(explode(', ', $data->details) as $email)
                    <a class="point-text" href="mailto:{{ $email }}">{{ $email }}</a>
                @endforeach
            </div>
        @elseif ($data->details &&  $data->type == 'text')
        <p class="point-text">
            {!! $data->details !!}
        </p>
        @else
        <div class="contact-number">
            @foreach(explode(',', $data->details) as $phone)
            <a class="point-text" href="tel:{{ trim($phone) }}">{{ trim($phone) }}</a>@if(!$loop->last),@endif
            @endforeach
        </div>
        @endif
    </div>
</div>
