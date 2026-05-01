<div class="mission-vision-card">
    <h3 class="card-title">
        @if(__('messages.' . $data->title) != 'messages.' . $data->title)
            {!! nl2br(__('messages.' . $data->title)) !!}
        @else
            {!! nl2br($data->title) !!}
        @endif
    </h3>
    <p class="card-description">
        @if(__('messages.' . $data->description) != 'messages.' . $data->description)
            {!! nl2br(__('messages.' . $data->description)) !!}
        @else
            {!! nl2br($data->description) !!}
        @endif
    </p>
</div>