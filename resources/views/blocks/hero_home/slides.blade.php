@if ($data->image != null)
<div class="hero-slide swiper-slide">
    <img src="{{ asset(''. $data->image) }}" alt="">
</div>
@else
<div class="hero-slide swiper-slide">
    <video class="banner-video" autoplay muted preload playsinline>
        <source
        src="{{ asset(''. $data->video_link)}}"
        type="video/mp4">
        Your browser does not support HTML5 video.
    </video>
</div>
@endif