    <!-- CTA Section -->
    <section class="section cta-section {{ $data->custom_class }}">
        <div class="container">
            <div class="cta-content">
                <h2 class="cta-title">
                    @if(__('messages.' . $data->title) != 'messages.' . $data->title)
                        {!! __('messages.' . $data->title) !!}
                    @else
                        {!! $data->title !!}
                    @endif
                </h2>
                <div class="cta-buttons">
                    @php $GLOBALS['cta_item_count'] = 0; @endphp
                    {!! $data->content !!}
                </div>
            </div>
            <div class="cta-background">
                <img src="{{ asset('' . $data->background_image) }}" alt="@if(__('messages.' . $data->title) != 'messages.' . $data->title){{ __('messages.' . $data->title) }}@else{{ $data->title }}@endif" class="cta-image">
                <div class="cta-overlay"></div>
            </div>
        </div>
    </section>
