    {{-- <!-- Check your Eligibility  -->
    <section class="section eligibility-section">
        <div class="container">
            <!-- SECTION HEAD  -->
            <div class="section-head top">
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
                    <div class="cta-container">
                        <a href="{{ $data->button_link }}" class="btn-primary">
                            @if(__('messages.' . $data->button_text) != 'messages.' . $data->button_text)
                                {!! __('messages.' . $data->button_text) !!}
                            @else
                                {!! $data->button_text !!}
                            @endif
                        </a>
                    </div>
                </div>
            </div>

            <div class="cards-container">
                {!! $data->content !!}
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
                    <div class="cta-container">
                        <a href="{{ $data->button_link }}" class="btn-primary">
                            @if(__('messages.' . $data->button_text) != 'messages.' . $data->button_text)
                                {!! __('messages.' . $data->button_text) !!}
                            @else
                                {!! $data->button_text !!}
                            @endif
                        </a>
                    </div>
                </div>
            </div>
            <img class="bg-image" src="{{ asset(''. $data->background_image) }}" alt="">
        </div>
    </section> --}}