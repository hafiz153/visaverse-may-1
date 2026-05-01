<section class="section faq-page-section" style="background: linear-gradient(180deg, #FFFFFF 0%, rgba(255, 255, 255, 0) 47.29%, #FFFFFF 94.58%), url('{{ asset($data->image) }}');
background-position: center; background-size: cover;">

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
        <div class="faq-accordion-container">
            {!! $data->content !!}
        </div>
    </div>
</section>