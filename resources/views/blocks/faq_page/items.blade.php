<div class="faq-accordion-item">
    <div class="faq-accordion-title">
        <h2>
            @if(__('messages.' . $data->title) != 'messages.' . $data->title)
                {!! __('messages.' . $data->title) !!}
            @else
                {!! $data->title !!}
            @endif
        </h2>
        <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
            <g clip-path="url(#clip0_1180_5003)">
                <path class="visable" d="M4.69336 15H25.3184" stroke="#242424" stroke-width="1.5"
                    stroke-linecap="round" stroke-linejoin="round" />
                <path class="will-hide" d="M15.0059 4.6875V25.3125" stroke="#242424" stroke-width="1.5"
                    stroke-linecap="round" stroke-linejoin="round" />
            </g>
            <defs>
                <clipPath id="clip0_1180_5003">
                    <rect width="30" height="30" fill="white" transform="translate(0.00585938)" />
                </clipPath>
            </defs>
        </svg>
    </div>
    <div class="faq-accordion-content">
        <p class="accordion-inner">
            @if(__('messages.' . $data->description) != 'messages.' . $data->description)
                {!! __('messages.' . $data->description) !!}
            @else
                {!! $data->description !!}
            @endif
        </p>
    </div>
</div>