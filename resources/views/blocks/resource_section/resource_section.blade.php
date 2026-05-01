<!-- Latest News Section  -->
<section class="section  latest-news insights resource-section">
    <div class="container">
        <!-- SECTION HEAD  -->
        <div class="section-head center">
            <div class="left">
                <h2 class="title">
                    @if(__('messages.' . $data->title) != 'messages.' . $data->title)
                        {!! __('messages.' . $data->title) !!}
                    @else
                        {!! $data->title !!}
                    @endif
                </h2>
            </div>
            <div class="right">
                <p class="description">
                    @if(__('messages.' . $data->description) != 'messages.' . $data->description)
                        {!! __('messages.' . $data->description) !!}
                    @else
                        {!! $data->description !!}
                    @endif
                </p>
            </div>
        </div>

        <div class="tabs">
            <a href="#" class="tab active" data-category="all">All</a>
            @foreach ($categories as $category)
                <a href="#" class="tab" data-category="{{ $category->id }}">{{ $category->name }}</a>
            @endforeach
        </div>

        <!-- News Cards -->
        <div class="news-cards" id="news-cards-container">
            @foreach ($insights as $insight)
                <a href="/insight/{{ $insight->slug }}" class="news-card" data-category="{{ $insight->category_id }}">
                    <div class="card-image">
                        <img src="{{ asset('' . $insight->thumbnail) }}" alt="{!! $insight->title !!}">
                        <span class="tag">{!! $insight->category->name !!}</span>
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

        @if($insights->hasMorePages())
        <div class="cta-buttons">
            <button id="load-more-btn" class="btn-outline">
                @if(__('messages.' . $data->button_title) != 'messages.' . $data->button_title)
                    {!! __('messages.' . $data->button_title) !!}
                @else
                    {!! $data->button_title !!}
                @endif
            </button>
        </div>
        @endif
        <script>
            let currentCategory = 'all';
            let page = 1;
            const loadMoreBtn = document.getElementById('load-more-btn');
            const newsCardsContainer = document.getElementById('news-cards-container');
            const tabs = document.querySelectorAll('.tabs .tab');

            tabs.forEach(tab => {
                tab.addEventListener('click', function(e) {
                    e.preventDefault();
                    tabs.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                    currentCategory = this.getAttribute('data-category');
                    page = 1;
                    fetchInsights(true);
                });
            });

            loadMoreBtn.addEventListener('click', function() {
                page++;
                fetchInsights(false);
            });

            function fetchInsights(reset = false) {
                fetch(`/insights?category=${currentCategory}&page=${page}`)
                    .then(response => response.json())
                    .then(data => {
                        if (reset) {
                            newsCardsContainer.innerHTML = '';
                        }
                        data.insights.forEach(insight => {
                            const card = document.createElement('a');
                            card.href = '/insight/' + insight.slug;
                            card.className = 'news-card';
                            card.setAttribute('data-category', insight.category_id);
                            card.innerHTML = `
                                <div class="card-image">
                                    <img src="${insight.thumbnail}" alt="${insight.title}">
                                    <span class="tag">${insight.category_name}</span>
                                </div>
                                <div class="card-content">
                                    <div class="card-body">
                                        <h3 class="card-title">${insight.title}</h3>
                                    </div>
                                    <div class="card-footer">
                                        <span class="news-date">${insight.date}</span>
                                    </div>
                                </div>
                            `;
                            newsCardsContainer.appendChild(card);
                        });
                        if (!data.hasMore) {
                            loadMoreBtn.style.display = 'none';
                        } else {
                            loadMoreBtn.style.display = 'inline-block';
                        }
                    });
            }
        </script>
    </div>
</section>