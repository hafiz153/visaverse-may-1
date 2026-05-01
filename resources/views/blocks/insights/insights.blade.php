    <!-- Latest News Section  -->
    <section class="section latest-news insights">
        <div class="container">
            <!-- SECTION HEAD  -->
            <div class="section-head">
                <div class="left">
                    <h2 class="title">
                        @if(__('messages.' . $data->title) != 'messages.' . $data->title)
                            {!! __('messages.' . $data->title) !!}
                        @else
                            {!! $data->title !!}
                        @endif
                    </h2>
                </div>
            </div>
            <!-- News Cards -->
            <div class="news-cards">
                @foreach ($events as $insight)  
                <a href="/insight/{{ $insight->slug }}" class="news-card">
                    <div class="card-image">
                        <img src="{{ asset('' . $insight->thumbnail) }}" alt="Immigration Tips">
                        <span class="tag">{{ $insight->category->name }}</span>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <h3 class="card-title">{!! $insight->title !!}</h3>
                        </div>
                        <div class="card-footer">
                            <span class="news-date">{{ date('jS M, Y', strtotime($insight->date)) }}</span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>