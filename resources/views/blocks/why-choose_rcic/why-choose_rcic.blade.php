    <!-- WHY CHOOSE RCIC  -->
    <section class="section why-choose-rcic">
        <div class="container">
            <h2 class="section-title">
                @if(__('messages.' . $data->title) != 'messages.' . $data->title)
                    {!! __('messages.' . $data->title) !!}
                @else
                    {!! $data->title !!}
                @endif
            </h2>
            <div class="why-choose-rcic-cards">
               {!! $data->content!!}
            </div>

            <a href="{{ $data->button_link }}" class="btn-primary">
                @if(__('messages.' . $data->button_title) != 'messages.' . $data->button_title)
                    {!! __('messages.' . $data->button_title) !!}
                @else
                    {!! $data->button_title !!}
                @endif
            </a>

        </div>

    </section>