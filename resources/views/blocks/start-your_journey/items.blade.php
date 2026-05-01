<div class="journey-card" id="{!! Str::slug($data->title) !!}">
    <div class="text-content">
        <h4 class="journey-title">
            @if(__('messages.' . $data->title) != 'messages.' . $data->title)
                {!! __('messages.' . $data->title) !!}
            @else
                {!! $data->title !!}
            @endif
        </h4>
        <ul>
            @foreach(explode('</li><li>', trim(strip_tags($data->list, '<li>'))) as $item)
                <li>
                    <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="40" height="40" rx="20" fill="white" />
                        <path
                            d="M18.0515 27.3553L11.4102 20.7139L13.0195 19.1046L17.8362 23.9326L26.4382 12.8259L28.2402 14.2086L18.0515 27.3553Z"
                            fill="#283AFF" />
                    </svg>
                    <span>
                        @php
                            $text = str_replace(['<li>', '</li>'], '', $item);
                            $parts = explode(':', $text, 2);
                        @endphp
                        @if(count($parts) > 1)
                            <strong>
                                @if(__('messages.' . trim($parts[0])) != 'messages.' . trim($parts[0]))
                                    {!! __('messages.' . trim($parts[0])) !!}
                                @else
                                    {!! trim($parts[0]) !!}
                                @endif
                            </strong>:
                            @if(__('messages.' . trim($parts[1])) != 'messages.' . trim($parts[1]))
                                {!! __('messages.' . trim($parts[1])) !!}
                            @else
                                {!! trim($parts[1]) !!}
                            @endif
                        @else
                            @if(__('messages.' . $text) != 'messages.' . $text)
                                {!! __('messages.' . $text) !!}
                            @else
                                {!! $text !!}
                            @endif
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
    <div class="image-content">
        <img src="{{ asset('' . $data->image) }}" alt="">
    </div>
</div>