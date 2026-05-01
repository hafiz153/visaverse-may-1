    <!-- Step By Step Section  -->
    <section class="section step-by-step">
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
                        @if(__('messages.' . $data->description) != 'messages.' . $data->description)
                            {!! __('messages.' . $data->description) !!}
                        @else
                            {!! $data->description !!}
                        @endif
                    </p>
                </div>
            </div>


            <div class="process-container">
               {!! $data->content!!}
            </div>


            <div class="section-head center bottom">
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
            </div>

            <!-- Cta Button  -->
            <div class="cta-container">
                <a class="btn-outline" href="{{ $data->button_link }}">
                    @if(__('messages.' . $data->button_text) != 'messages.' . $data->button_text)
                        {!! __('messages.' . $data->button_text) !!}
                    @else
                        {!! $data->button_text !!}
                    @endif
                </a>
            </div>
        </div>
    </section>