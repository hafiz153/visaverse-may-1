<!-- Settle In Section  -->
<section class="section settle-in-section" id="post-arrival">
    <div class="container">
        @if($data->title)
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
        @endif

        <div class="settle-in-card-container">
            {!! $data->content!!}

            {{-- <div class="settle-in-card settle-in-card1 view-more">
                <p class="more-title">More services</p>
                <a href="#" class="btn-outline" id="view-more-btn">Get Started</a>
            </div> --}}
        </div>
    </div>
</section>
