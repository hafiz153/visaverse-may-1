<div class="card">
    <div class="card-head">
        <img src="{{ asset(''. $data->image) }}" alt="">
    </div>
    <div class="card-body">
        <div class="icon">
            <img src="{{ asset(''. $data->icon) }}" alt="">
        </div>
        <p class="card-title">
            @if(__('messages.' . $data->title) != 'messages.' . $data->title)
                {!! __('messages.' . $data->title) !!}
            @else
                {!! $data->title !!}
            @endif
        </p>
    </div>
</div>