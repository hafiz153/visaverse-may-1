<!-- Welcome to Canada   -->
<section class="section welcome-to-canada">
    <div class="container">
        <!-- SECTION HEAD  -->
        <div class="section-head top">
            <div class="left">
                <h4 class="subtitle">
                    @if(__('messages.' . $data->subtitle) != 'messages.' . $data->subtitle)
                        {!! __('messages.' . $data->subtitle) !!}
                    @else
                        {!! $data->subtitle !!}
                    @endif
                </h4>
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
                <a href="{{ $data->button_link }}" class="btn btn-primary">
                    @if(__('messages.' . $data->button_text) != 'messages.' . $data->button_text)
                        {!! __('messages.' . $data->button_text) !!}
                    @else
                        {!! $data->button_text !!}
                    @endif
                </a>
            </div>
        </div>

        <!-- Pathway Cards -->
        <div class="welcome-cards swiper">
            <div class="swiper-wrapper">
                @foreach ($services as $service)
                    <div class="welcome-card swiper-slide">
                        <div class="card-head">
                            <h3 class="card-title">
                                @if(__('messages.' . $service->name) != 'messages.' . $service->name)
                                    {!! __('messages.' . $service->name) !!}
                                @else
                                    {!! $service->name !!}
                                @endif
                            </h3>
                            <p class="card-description">
                                @if(__('messages.' . $service->description) != 'messages.' . $service->description)
                                    {!! __('messages.' . $service->description) !!}
                                @else
                                    {!! $service->description !!}
                                @endif
                            </p>
                        </div>
                        <a href="{{ $service->button_link }}?selected={{ $service->id }}">
                            @if(__('messages.' . $service->button_title) != 'messages.' . $service->button_title)
                                {!! __('messages.' . $service->button_title) !!}
                            @else
                                {!! $service->button_title !!}
                            @endif
                        </a>
                    </div>
                @endforeach
                <div class="welcome-card swiper-slide">
                        <div class="card-head">
                            <h3 class="card-title">
                                Discover more
                            </h3>
                            <p class="card-description">
                                Explore our full range of services and find the perfect solution for your needs.
                            </p>
                        </div>
                        <a href="/immigration-services">
                            Discover more
                        </a>
                    </div>
            </div>

            <div class="navigation-container">
                <div class="welcome-swiper-prev">
                    <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M28 20H12" stroke="#242424" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                        <path d="M19 14L12 20L19 26" stroke="#242424" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </div>

                <div class="welcome-swiper-next">
                    <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 20H28" stroke="#242424" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                        <path d="M21 14L28 20L21 26" stroke="#242424" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </div>
            </div>
        
        </div>

        <div class="section-head bottom">
            <div class="left">
                <h2 class="title">
                    {!! $data->title!!}
                </h2>
            </div>
            <div class="right">
                <p class="description">
                    {!! $data->description !!}.
                </p>
                <a href="{{ $data->button_link }}" class="btn btn-primary">{{ $data->button_text }}</a>
            </div>
        </div>
    </div>
</section>