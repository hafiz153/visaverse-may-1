    <!-- SECTION HEAD  -->
    <div class="section get-in-touch-container">
        <div class="section-head center top">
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
        <!-- card -->
        <div class="section key-points-container">
            {!! $data->content !!}
        </div>

    </div>