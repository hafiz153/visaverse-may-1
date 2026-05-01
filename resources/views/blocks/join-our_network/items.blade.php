<div class="join-card">
    <h4 class="card-title">
        @if(__('messages.' . $data->title) != 'messages.' . $data->title)
            {!! __('messages.' . $data->title) !!}
        @else
            {!! $data->title !!}
        @endif
    </h4>
    <p class="card-description">
        @if(__('messages.' . $data->description) != 'messages.' . $data->description)
            {!! __('messages.' . $data->description) !!}
        @else
            {!! $data->description !!}
        @endif
    </p>
</div>