<div class="card why-us-card">
    <div class="icon">
        <img src="{{ asset(''. $data->icon) }}" alt="">
    </div>
    <h3 class="title">
        @if(__('messages.' . $data->title) != 'messages.' . $data->title)
            {!! __('messages.' . $data->title) !!}
        @else
            {!! $data->title !!}
        @endif
    </h3>
    <p class="sub-title">
        @if(__('messages.' . $data->subtitle) != 'messages.' . $data->subtitle)
            {!! __('messages.' . $data->subtitle) !!}
        @else
            {!! $data->subtitle !!}
        @endif
    </p>
</div>