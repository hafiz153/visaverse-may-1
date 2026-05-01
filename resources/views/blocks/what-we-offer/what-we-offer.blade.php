    <!-- What we Offer Section  -->
    <section class="section what-we-offer">
        <div class="container">
            <div class="offer-container">
                <div class="image-content">
                    <img src="{{ asset(''. $data->image) }}" alt="">
                </div>
                <div class="text-content">
                    <h1 class="title">{!! $data->title !!}</h1>
                    <p class="description">
                        @if(__('messages.' . $data->description) != 'messages.' . $data->description)
                            {!! nl2br(__('messages.' . $data->description)) !!}
                        @else
                            {!! nl2br($data->description) !!}
                        @endif
                    </p>

                    <div class="key-points-container">
                        {!! $data->content !!}
                    </div>

                    <div class="offer-cta-container">
                        @if ($data->button1_title)
                        <a href="{{ $data->button1_link }}" class="btn-primary">
                            @if(__('messages.' . $data->button1_title) != 'messages.' . $data->button1_title)
                                {!! __('messages.' . $data->button1_title) !!}
                            @else
                                {!! $data->button1_title !!}
                            @endif
                        </a>
                        @endif
                        @if ($data->button2_title)

                        <a href="{{ $data->button2_link }}" class="btn-outline">
                            @if(__('messages.' . $data->button2_title) != 'messages.' . $data->button2_title)
                                {!! __('messages.' . $data->button2_title) !!}
                            @else
                                {!! $data->button2_title !!}
                            @endif
                        </a>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </section>