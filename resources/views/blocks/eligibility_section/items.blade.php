<div class="card eligibility-card">
    <h3 class="title">
        @if(__('messages.' . $data->title) != 'messages.' . $data->title)
            {!! __('messages.' . $data->title) !!}
        @else
            {!! $data->title !!}
        @endif
    </h3>
    <p class="description">
        @if(__('messages.' . $data->description) != 'messages.' . $data->description)
            {!! __('messages.' . $data->description) !!}
        @else
            {!! $data->description !!}
        @endif
    </p>
</div>