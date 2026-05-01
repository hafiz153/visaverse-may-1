<!-- Who we are Section  -->
<section class="section who-we-are-section">
    <div class="container">
        <div class="who-we-are-container">
            <div class="text-content">
                <h1 class="title">
                    @if(__('messages.' . $data->title) != 'messages.' . $data->title)
                        {!! __('messages.' . $data->title) !!}
                    @else
                        {!! $data->title !!}
                    @endif
                </h1>
                <p class="description">
                    @if(__('messages.' . $data->description) != 'messages.' . $data->description)
                        {!! nl2br(__('messages.' . $data->description)) !!}
                    @else
                        {!! nl2br($data->description) !!}
                    @endif
                </p>

                <div class="key-points-container">
                    {!! $data->content !!}
                </div>
            </div>
            <div class="video-content">
                <video controls width="100%">
                    <source src="https://pub-0d4fb0c791fc4e29a7b981d1115e2b4e.r2.dev/Visa%20Verse%203%20v4.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>
        </div>
    </div>
</section>