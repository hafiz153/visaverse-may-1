<section class="section faq-section">
    <div class="container">
        <!-- SECTION HEAD  -->
        <div class="section-head center">
            <div class="left">
                <h2 class="title">
                    @if(__('messages.' . $data->title) != 'messages.' . $data->title)
                        {!! nl2br(__('messages.' . $data->title)) !!}
                    @else
                        {!! nl2br($data->title) !!}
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
                    @if(__('messages.' . $data->button_title) != 'messages.' . $data->button_title)
                        {!! __('messages.' . $data->button_title) !!}
                    @else
                        {!! $data->button_title !!}
                    @endif
                </a>
            </div>
        </div>
        <div class="faq-accordion-container">
          {!! $data->content!!}
        </div>
    </div>
</section>