<!-- Rcic Members page  -->
<section class="section rcic-members-page">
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

        <form class="form-container" onsubmit="event.preventDefault();">
            <div class="form-row">
                <div class="form-group">
                    <input type="text" id="search-rcic" class="form-control" placeholder="Search your preferred RCIC">
                </div>
            </div>
        </form>
        <div class="member-card-container" id="member-card-container">
            @foreach ($teams as $member)

                <div class="member-card">
                    <div class="card-head">
                        <div class="left">
                            <img src="{{ asset('' . $member->photo) }}" alt="">
                        </div>
                        <div class="right">
                            <p class="user-name">{!! $member->name !!}</p>
                            <p class="user-title">{!! $member->position !!}</p>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="user-details">
                            {!! Str::limit(strip_tags($member->message), 115) !!}
                        </p>
                        <div class="group">
                            <a href="{{ url('members/' . Str::slug($member->name)) }}" class="btn-primary">View Details</a>
                            {{-- <a href="{{ url('members/' . Str::slug($member->name)) }}#expertise-card-container" class="btn-outline">Book a Session</a> --}}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        @if($teams->hasMorePages())

            <div class="cta-buttons">
                <button id="load-more-btn" class="btn-outline">Load More</button>
            </div>
        @endif

        
    </div>
</section>

<script>
    let page = 1;
    let search = '';
    const loadMoreBtn = document.getElementById('load-more-btn');
    const memberCardContainer = document.getElementById('member-card-container');
    const searchInput = document.getElementById('search-rcic');

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            search = this.value;
            page = 1;
            fetchMembers(true);
        });
    }

    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', function (e) {
            e.preventDefault();
            page++;
            fetchMembers(false);
        });
    }

    function fetchMembers(reset = false) {
        fetch(`/rcic-members-ajax?page=${page}&search=${encodeURIComponent(search)}`)
            .then(response => response.json())
            .then(data => {
                if (reset) {
                    memberCardContainer.innerHTML = '';
                }
                data.members.forEach(member => {
                    const card = document.createElement('div');
                    card.className = 'member-card';
                    card.innerHTML = `
                        <div class="card-head">
                            <div class="left">
                                <img src="${member.photo}" alt="">
                            </div>
                            <div class="right">
                                <p class="user-name">${member.name}</p>
                                <p class="user-title">${member.position}</p>
                            </div>
                        </div>
                        <div class="card-body">
                            <p class="user-details">
                                ${member.message}
                            </p>
                            <div class="group">
                                <a href="/members/${member.slug}" class="btn-primary">View Details</a>
                                {{-- <a href="/members/${member.slug}#expertise-card-container" class="btn-outline">Book a Session</a> --}}
                            </div>
                        </div>
                    `;
                    memberCardContainer.appendChild(card);
                });
                if (!data.hasMore) {
                    if (loadMoreBtn) loadMoreBtn.style.display = 'none';
                } else {
                    if (loadMoreBtn) loadMoreBtn.style.display = 'inline-block';
                }
            });
    }
</script>