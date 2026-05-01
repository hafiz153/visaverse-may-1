    <!-- Start Your Journey Section  -->
    <section class="section start-your-journey-section" id="pre-arrival">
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
            </div>

            <div class="journey-card-container">
               {!! $data->content !!}
            </div>
        </div>
    </section>