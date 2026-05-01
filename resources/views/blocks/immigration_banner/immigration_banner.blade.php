    <!-- Immigration Banner  -->
    <section class="section immigration-banner secondary-banner">
        <div class="container">
            <div class="banner-content">
                <div class="banner-content-inner">
                    <h1 class="title">
                        @if(__('messages.' . $data->title) != 'messages.' . $data->title)
                            {!! __('messages.' . $data->title) !!}
                        @else
                            {!! $data->title !!}
                        @endif
                    </h1>
                    <p class="description">
                        @if(__('messages.' . $data->description) != 'messages.' . $data->description)
                            {!! __('messages.' . $data->description) !!}
                        @else
                            {!! $data->description !!}
                        @endif
                    </p>
                    @if ($data->button1_title != null)         
                    <div class="banner-cta">
                        <a href="{{ $data->button1_link }}" class="btn-primary">
                            @if(__('messages.' . $data->button1_title) != 'messages.' . $data->button1_title)
                                {!! __('messages.' . $data->button1_title) !!}
                            @else
                                {!! $data->button1_title !!}
                            @endif
                        </a>
                        <a href="{{ $data->button2_link }}" class="btn-outline">
                            @if(__('messages.' . $data->button2_title) != 'messages.' . $data->button2_title)
                                {!! __('messages.' . $data->button2_title) !!}
                            @else
                                {!! $data->button2_title !!}
                            @endif
                        </a>
                    </div>
                    @endif
                </div>
            </div>
            <div class="banner-image">
                <img src="{{ asset(''. $data->image) }}" alt="">
            </div>
        </div>
    </section>