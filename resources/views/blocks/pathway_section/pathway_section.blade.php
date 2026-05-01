<section class="section pathway-section">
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
                <a href="{{ $data->button_link }}" class="btn-primary">
                    @if(__('messages.' . $data->button_title) != 'messages.' . $data->button_title)
                        {{ __('messages.' . $data->button_title) }}
                    @else
                        {{ $data->button_title }}
                    @endif
                </a>
            </div>
        </div>

        <!-- Pathway Cards -->
        <div class="pathway-cards">
            @foreach ($services as $service)
            <div class="pathway-card">
                <div class="card-head">
                    <a href="{{ $service->button_link }}#{{ Str::slug(str_replace('&', '-amp-', $service->name)) }}" class="card-title">
                        @if(__('messages.' . $service->name) != 'messages.' . $service->name)
                            {{ __('messages.' . $service->name) }}
                        @else
                            {{ $service->name }}
                        @endif
                    </a>
                    <div class="card-icon">
                        <img src="{{ asset(''.$service->icon)}}" alt="@if(__('messages.' . $service->name) != 'messages.' . $service->name){{ __('messages.' . $service->name) }}@else{{ $service->name }}@endif">
                    </div>
                </div>
                <p class="card-description">
                    @if(__('messages.' . $service->description) != 'messages.' . $service->description)
                        {!! __('messages.' . $service->description) !!}
                    @else
                        {!! $service->description !!}
                    @endif
                </p>
            </div>
            @endforeach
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
                <a href="{{ $data->button_link }}" class="btn-primary">
                    @if(__('messages.' . $data->button_title) != 'messages.' . $data->button_title)
                        {{ __('messages.' . $data->button_title) }}
                    @else
                        {{ $data->button_title }}
                    @endif
                </a>
            </div>
        </div>
    </div>
</section>