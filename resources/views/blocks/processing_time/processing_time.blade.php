<!-- Processing Time Section -->
<section class="section processing-time-section">
    <div class="container">
        <div class="processing-time-content">
            <h2 class="processing-time-title">
                @if(__('messages.' . $data->title) != 'messages.' . $data->title)
                    {!! __('messages.' . $data->title) !!}
                @else
                    {!! $data->title !!}
                @endif
            </h2>
            <p class="processing-time-description">
                @if(__('messages.' . $data->description) != 'messages.' . $data->description)
                    {!! __('messages.' . $data->description) !!}
                @else
                    {!! $data->description !!}
                @endif
            </p>
            <a href="{{ $data->button_link }}" target="_blank" class="btn-primary">
                @if(__('messages.' . $data->subtitle) != 'messages.' . $data->subtitle)
                    {!! __('messages.' . $data->subtitle) !!}
                @else
                    {!! $data->subtitle !!}
                @endif
            </a>
        </div>
    </div>
</section>