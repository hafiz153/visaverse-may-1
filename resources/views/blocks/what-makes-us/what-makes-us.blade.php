    <!-- Whats Make Us Different  -->
    <section class="section what-makes-us">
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

            <div class="diff-card-container what-make-us-cards swiper">
                <div class="swiper-wrapper">
                {!! $data->content !!}
                </div>
            </div>
        </div>
    </section>