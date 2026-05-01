<section class="section join-our-network-section">
    <div class="container">
        <div class="section-head">
            <div class="left">
                <h2 class="title">
                    @if(__('messages.' . $data->title) != 'messages.' . $data->title)
                        {!! __('messages.' . $data->title) !!}
                    @else
                        {!! $data->title !!}
                    @endif
                </h2>
            </div>
            <div class="right">
                <p class="description">
                    @if(__('messages.' . $data->description) != 'messages.' . $data->description)
                        {!! __('messages.' . $data->description) !!}
                    @else
                        {!! $data->description !!}
                    @endif
                </p>
            </div>

            <a href="{{ $data->button_link }}" class="btn-primary">
                @if(__('messages.' . $data->button_title) != 'messages.' . $data->button_title)
                    {!! __('messages.' . $data->button_title) !!}
                @else
                    {!! $data->button_title !!}
                @endif
            </a>
        </div>

        <div class="join-card-container">
           {!! $data->content!!}
        </div>
    </div>
</section>