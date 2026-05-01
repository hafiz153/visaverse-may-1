<!-- Who We are  -->
<section class="section who-we-are">
    <div class="container">
        <!-- SECTION HEAD  -->
        <div class="section-head center top">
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
                    {!! $data->description!!}
                </p>
                <div class="cta-container">
                    <a href="{{ $data->button_link }}" class="btn-primary">{{ $data->button_text }}</a>
                </div>
            </div>
        </div>


        <div class="card-container">
            {!! $data->content!!}
        </div>

        <div class="section-head bottom">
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
                <a href="{{ $data->button_link }}" class="btn btn-primary">
                    @if(__('messages.' . $data->button_text) != 'messages.' . $data->button_text)
                        {{ __('messages.' . $data->button_text) }}
                    @else
                        {{ $data->button_text }}
                    @endif
                </a>
            </div>
        </div>

    </div>
</section>