    <!-- Mission and Vision Section  -->
    <section class="section mission-and-vision">
        <div class="container">
            <!-- SECTION HEAD  -->
            <div class="section-head center">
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

            <div class="mission-vision-container">
                {!! $data->content !!}
            </div>
        </div>
    </section>