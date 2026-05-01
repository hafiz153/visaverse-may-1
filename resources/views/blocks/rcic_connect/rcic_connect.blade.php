<!-- RCIC Connect Section  -->
<section class="section rcic-connect-section">
    <div class="container">
        <div class="left">
            <!-- SECTION HEAD  -->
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
            <div class="right-inner">
                <div class="message-card-container">
                    {!! $data->content !!}
                </div>
            </div>
            <ul class="connect-list">

                @foreach(explode('</li><li>', trim(strip_tags($data->list, '<li>'))) as $item)
                    <li>
                        <svg width="34" height="34" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="0.5" y="0.5" width="33" height="33" rx="16.5" fill="white" />
                            <rect x="0.5" y="0.5" width="33" height="33" rx="16.5" stroke="#E5E7EB" />
                            <path
                                d="M15.3444 23.252L9.69922 17.6069L11.0672 16.239L15.1613 20.3428L22.473 10.9021L24.0047 12.0774L15.3444 23.252Z"
                                fill="#283AFF" />
                        </svg>
                        <span>
                            @if(__('messages.' . $item) != 'messages.' . $item)
                                {!! __('messages.' . $item) !!}
                            @else
                                {!! $item !!}
                            @endif
                        </span>
                    </li>
                @endforeach
            </ul>

            <a href="{{ $data->button_link }}" class="btn-outline">
                @if(__('messages.' . $data->button_title) != 'messages.' . $data->button_title)
                    {!! __('messages.' . $data->button_title) !!}
                @else
                    {!! $data->button_title !!}
                @endif
            </a>
        </div>
        <div class="right">
            <div class="message-card-container">
                {!! $data->content !!}
            </div>
        </div>
    </div>
</section>