<div class="overly-content">
    @if($data->label)
    <div class="label">
        @if(__('messages.' . $data->label) != 'messages.' . $data->label)
            {!! __('messages.' . $data->label) !!}
        @else
            {!! $data->label !!}
        @endif
    </div>
    @endif
    <h3 class="title">
        @if(__('messages.' . $data->title) != 'messages.' . $data->title)
            {!! __('messages.' . $data->title) !!}
        @else
            {!! $data->title !!}
        @endif
    </h3>
    <div class="cta">
        <div class="left">
            <a class="btn-primary" href="{!! $data->cta_button_link !!}">
                @if(__('messages.' . $data->cta_button_text) != 'messages.' . $data->cta_button_text)
                    {!! __('messages.' . $data->cta_button_text) !!}
                @else
                    {!! $data->cta_button_text !!}
                @endif
            </a>
        </div>
        <div class="right">

            {{-- TODO --}}
            {{-- <p class="client-counter">{!! $data->client_counter !!}</p>
            <div class="clients">
               {!! $data->content !!}
            </div> --}}
        </div>
    </div>
</div>
</div>
</div>
</section>