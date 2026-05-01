    <!-- Why Canada Section  -->
    <section class="section why-canada">
        <div class="container">
            <!-- SECTION HEAD -->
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
                    <a href="{{ $data->button_link }}" class="btn-primary md-none">
                        @if(__('messages.' . $data->button_text) != 'messages.' . $data->button_text)
                            {!! __('messages.' . $data->button_text) !!}
                        @else
                            {!! $data->button_text !!}
                        @endif
                    </a>
                </div>
            </div>

            <div class="why-us-cards-container why-us-slider swiper">
                <div class="swiper-wrapper">
                   {!! $data->content !!}
                </div>
            </div>


            <div class="cta-container">
                <a href="{{ $data->button_link }}" class="btn-primary">
                    @if(__('messages.' . $data->button_text) != 'messages.' . $data->button_text)
                        {!! __('messages.' . $data->button_text) !!}
                    @else
                        {!! $data->button_text !!}
                    @endif
                </a>
            </div>
            <img class="bg-image" src="{{ asset(''. $data->background_image) }}" alt="">
        </div>
    </section>
