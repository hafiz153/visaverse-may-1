<!-- Home banner -->
<section class="home-banner">
    <video class="banner-video" loop autoplay="" playsinline="" muted="" style="pointer-events: none">
        <source src="{{ asset($shortcode->video) }}" type="video/mp4" />
    </video>
    <div class="overlay"></div>
    <h1 class="home-banner-text">
        <span style="color:#3cdd97"> {{ $titleOne }} </span>
        <span>{{ $titleTwo }}</span><br />
        <span>{{ $titleThree }}</span>
        <span>{{ $titleFour }}</span>
    </h1>
</section>
