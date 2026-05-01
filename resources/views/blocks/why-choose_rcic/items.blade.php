<div class="why-choose-card">
    <img src="{{ asset(''. $data->icon) }}" alt="{!! $data->title !!}">
    <p class="card-title">
        @if(__('messages.' . $data->title) != 'messages.' . $data->title)
            {!! __('messages.' . $data->title) !!}
        @else
            {!! $data->title !!}
        @endif
    </p>
</div>