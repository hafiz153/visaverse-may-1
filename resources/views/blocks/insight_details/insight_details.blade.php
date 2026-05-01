<section class="section rich-text-head">
    <div class="container rich-text-container">
        <h1 class="title">
            @if (__('messages.' . $page->title) != 'messages.' . $page->title)
                {!! __('messages.' . $page->title) !!}
            @else
                {!! $page->title !!}
            @endif
        </h1>

        <div class="bottom-styles">
            <div class="left">
                <div class="date">
                    {{ date('jS M, Y', strtotime($page->date)) }}
                </div>
                <div class="category">
                    {{ $page->category->name }}
                </div>
            </div>
            {{-- <div class="right">
                <p>Share this post</p>
                <button>
                    <svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_1180_6578)">
                            <path d="M7.11719 11.3836L11.8844 6.60938" stroke="black" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M10.6942 12.5789L8.7044 14.5688C8.39092 14.8822 8.01876 15.1309 7.60918 15.3006C7.1996 15.4702 6.76062 15.5575 6.31729 15.5575C5.42195 15.5575 4.56328 15.2019 3.93018 14.5688C3.29708 13.9356 2.94141 13.077 2.94141 12.1816C2.94141 11.2863 3.29708 10.4276 3.93018 9.79453L5.92002 7.80469"
                                stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M13.0789 10.1953L15.0688 8.20547C15.7019 7.57237 16.0575 6.7137 16.0575 5.81836C16.0575 4.92302 15.7019 4.06435 15.0688 3.43125C14.4356 2.79815 13.577 2.44247 12.6816 2.44247C11.7863 2.44247 10.9276 2.79815 10.2945 3.43125L8.30469 5.42109"
                                stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </g>
                        <defs>
                            <clipPath id="clip0_1180_6578">
                                <rect width="18" height="18" fill="white" transform="translate(0.5)" />
                            </clipPath>
                        </defs>
                    </svg>
                    <span>
                        Copy Link
                    </span>
                </button>
            </div> --}}
        </div>
    </div>
</section>


<section class="section rich-text-section ">
    <div class="container rich-text-container">
        <img src="{{ asset('' . $data->image_1) }}" alt="">
        @if (__('messages.' . $data->details) != 'messages.' . $data->details)
            {!! nl2br(__('messages.' . $data->details)) !!}
        @else
            {!! nl2br($data->details) !!}
        @endif
    </div>
</section>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const spans = document.querySelectorAll("h2 span");
        spans.forEach((span, index) => {
            // Generate a safe ID from the span text
            let id = span.textContent
                .toLowerCase() // lowercase
                .replace(/[^a-z0-9]+/g, '-') // replace non-alphanumeric with hyphen
                .replace(/^-+|-+$/g, ''); // remove leading/trailing hyphens

            // Ensure unique ID in case of duplicates
            if (document.getElementById(id)) {
                id = id + "-" + (index + 1);
            }

            span.id = id;
        });
    });
</script>
