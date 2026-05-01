    <!-- Why Us Section  -->
    <section class="section why-us-section">
        <div class="container">
            <!-- SECTION HEAD  -->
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

            <div class="cards-container">
               {!! $data->content !!}
            </div>

            <img class="bg-image" src="{{ asset(''. $data->background_image) }}" alt="">
        </div>
    </section>
