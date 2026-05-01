<section class="section who-we-are-banner">
    <div class="container">
      <div class="banner-content">
        <div class="banner-content-inner">
            <h1 class="title">
                @if(__('messages.' . $data->title) != 'messages.' . $data->title)
                    {!! __('messages.' . $data->title) !!}
                @else
                    {!! $data->title !!}
                @endif
            </h1>
            <p class="description">
                @if(__('messages.' . $data->description) != 'messages.' . $data->description)
                    {!! __('messages.' . $data->description) !!}
                @else
                    {!! $data->description !!}
                @endif
            </p>
            @if ($data->button1_title != null)
                
            <div class="banner-cta">
                <a href="{{ $data->button1_link }}" class="btn-outline">
                    @if(__('messages.' . $data->button1_title) != 'messages.' . $data->button1_title)
                        {!! __('messages.' . $data->button1_title) !!}
                    @else
                        {!! $data->button1_title !!}
                    @endif
                </a>
                {{-- <button id="openVideoPopupBtn" class="play-btn">
                    <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="36" height="36" rx="18" fill="#283AFF"/>
                        <path d="M23.4742 17.6281L15.6047 12.8156C15.5384 12.7748 15.4625 12.7523 15.3847 12.7506C15.3069 12.7489 15.23 12.7679 15.162 12.8058C15.094 12.8437 15.0374 12.8991 14.9979 12.9662C14.9584 13.0333 14.9376 13.1097 14.9375 13.1875V22.8125C14.9376 22.8903 14.9584 22.9667 14.9979 23.0338C15.0374 23.1009 15.094 23.1563 15.162 23.1942C15.23 23.2321 15.3069 23.2511 15.3847 23.2494C15.4625 23.2477 15.5384 23.2252 15.6047 23.1844L23.4742 18.3719C23.5388 18.3337 23.5924 18.2793 23.6296 18.2141C23.6668 18.1489 23.6863 18.0751 23.6863 18C23.6863 17.9249 23.6668 17.8512 23.6296 17.7859C23.5924 17.7207 23.5388 17.6663 23.4742 17.6281Z" fill="white"/>
                    </svg>
                    @if(__('messages.' . $data->button2_title) != 'messages.' . $data->button2_title)
                        {!! __('messages.' . $data->button2_title) !!}
                    @else
                        {!! $data->button2_title !!}
                    @endif
                </button> --}}
            </div>
            @endif

        </div>
      </div>
      <div class="banner-image">
        <img src="{{ asset(''. $data->image) }}" alt="">
      </div>
    </div>
</section>

<!-- Video Popup -->
<div id="videoPopup" class="video-popup">
    <div class="video-popup-content">
      <span class="video-popup-close">&times;</span>
      <video id="videoElement" controls>
        <source src="{!! $data->button2_link !!}" type="video/mp4">
        Your browser does not support the video tag.
      </video>
    </div>
  </div>