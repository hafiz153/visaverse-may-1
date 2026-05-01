<!-- Home Hero Section  -->
<section class="section home-hero">
    <div class="container">
        <!-- slider  -->
        <div class="slider-container">
            <div class="swiper hero-slider">
                <div class="swiper-wrapper">
                    {!! $data->content !!}
                </div>
            </div>

            <div class="hero-slider-pagination">
            </div>

            @if ($data->popup == 'yes')
            @else
                        </div>
                    </div>
                </section>
            @endif