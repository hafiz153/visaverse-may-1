{{--
<!-- Happy Clients Section  -->
<section class="section happy-clients {{ $data->custom_class }}">
    <div class="container">
        <!-- SECTION HEAD  -->
        <div class="section-head center">
            <div class="left">
                <h2 class="title">
                    {!! $data->title !!}
                </h2>
            </div>
            <div class="right">
                <p class="description">
                    {!! $data->description!!}
                </p>
                <a href="{{ $data->button_link }}" class="btn btn-primary">{{ $data->button_text }}</a>
            </div>
        </div>


        <!-- SLIDER  -->
        <div class="swiper review-cards-slider">
            <div class="swiper-wrapper">
                {!! $data->content !!}
            </div>
        </div>



        <!-- Swiper Pagination and Navigation  -->
        <div class="pagination-naviagion-container">
            <div class="navigation-container">
                <div class="review-swiper-prev">
                    <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M28 20H12" stroke="#242424" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                        <path d="M19 14L12 20L19 26" stroke="#242424" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </div>

                <div class="pagination-container">
                    <div class="review-swiper-pagination"></div>
                </div>
                <div class="review-swiper-next">
                    <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 20H28" stroke="#242424" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                        <path d="M21 14L28 20L21 26" stroke="#242424" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </div>
            </div>


        </div>

        <!-- Cta Button  -->
        <div class="cta-container">
            <a href="{{ $data->button_link }}" class="btn btn-primary">{{ $data->button_text }}</a>
        </div>
    </div>
</section>

--}}