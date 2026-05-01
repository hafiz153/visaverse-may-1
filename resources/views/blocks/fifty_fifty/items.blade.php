<div class="sticky-card rcic-content">
    <div class="rcic-left">
        <h2 class="rcic-title">
            @if(__('messages.' . $data->title) != 'messages.' . $data->title)
                {!! __('messages.' . $data->title) !!}
            @else
                {!! $data->title !!}
            @endif
        </h2>
        <p class="rcic-description">
            @if(__('messages.' . $data->description) != 'messages.' . $data->description)
                {!! __('messages.' . $data->description) !!}
            @else
                {!! $data->description !!}
            @endif
        </p>
        <ul class="rcic-features">
            @php
                $listContent = $data->list;
                // Add the SVG icon span before each <li> tag
                $listWithIcons = preg_replace('/<li>/i', '<li><span class="icon"><svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="40" height="40" rx="20" fill="white" /><path d="M18.0515 27.3553L11.4102 20.7139L13.0195 19.1046L17.8362 23.9326L26.4382 12.8259L28.2402 14.2086L18.0515 27.3553Z" fill="#283AFF" /></svg></span>', $listContent);
            @endphp
            @if(__('messages.' . $listWithIcons) != 'messages.' . $listWithIcons)
                {!! __('messages.' . $listWithIcons) !!}
            @else
                {!! $listWithIcons !!}
            @endif
        </ul>
        <div class="cta-container">
            <a href="{{ $data->button_link }}" class="btn-primary">
                @if(__('messages.' . $data->button_text) != 'messages.' . $data->button_text)
                    {!! __('messages.' . $data->button_text) !!}
                @else
                    {!! $data->button_text !!}
                @endif
            </a>
        </div>
    </div>
    <div class="rcic-right">
        <img src="{{ asset('' . $data->image) }}" alt="{!! $data->title !!}" class="rcic-image">
    </div>
</div>