<section class="section profile-card-section">
    <div class="container">
        <div class="left">
            <div class="head">
                <p class="name">{!! $member->name !!}</p>
                <p class="position">{!! $member->position !!}</p>
            </div>
            <p class="description">
                {!! $member->message!!}
            </p>

            <ul>
                @if(!empty($member->experience) && isset($member->experience) && $member->experience !== null)
                    <li><strong>Experience :</strong> {!! $member->experience !!}</li>
                @endif
                @if(!empty($member->specialization) && isset($member->specialization) && $member->specialization !== null)
                    <li><strong>Specialization :</strong> {!! $member->specialization !!}</li>
                @endif
                @if(!empty($member->reg_no) && isset($member->reg_no) && $member->reg_no !== null)
                    <li><strong>RCIC Registration Number :</strong> {!! $member->reg_no !!}</li>
                @endif
                @if(!empty($member->language) && isset($member->language) && $member->language !== null)
                    <li><strong>Languages Spoken :</strong> {!! $member->language !!}</li>
                @endif
            </ul>
            {{-- <a href="/person-select?selected={{ $member->id }}" class="btn-outline">Get Started</a> --}}
        </div>
        <div class="right">
            <img src="{{ asset('' . $member->photo) }}" alt="">
        </div>
    </div>
</section>

<!-- More About Section  -->
<section class="section more-about-section">
    <div class="container">
        <div class="group">
            <div class="left">
                <h2 class="section-title">More About {!! $member->name !!} </h2>
                <p>
                    {!!nl2br($member->about)!!}
                </p>
            </div>
            @if ($member->about_image)
                <div class="right">
                    <img src="{{ asset('' . $member->about_image) }}" alt="">
                </div>
            @endif
        </div>

    </div>
</section>


<!-- Areas of Expertise Section  -->
<section class="section area-of-expertise-section" id="expertise-card-container">
    <div class="container">
        <h2 class="section-title">Areas of Expertise {!! $member->name !!} </h2>
        <p>
            {!!nl2br($member->expertise)!!}
        </p>

        <div class="expertise-card-container">
            @php
                $services = json_decode($member->services);
            @endphp
            @foreach($services as $index => $service)
                @if ($service->title !== null)
                    <div class="expertise-card">
                        <h4 class="card-title">{{ $service->title }}</h4>
                        <p class="card-description">{{ $service->details }}</p>
                        {{-- <div class="card-footer">
                            <a href="{{ $service->url ?? '#' }}" class="btn-outline">
                                {{ $service->button_title ?? 'Get Started' }}
                            </a>
                        </div> --}}
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>

@if (!empty($teams) && $teams->count() > 0)
    <!-- RCIC Member Section  -->
    <section class="section leadership-team-section members-section">
        <div class="container">
            <h3 class="section-title">
                Registered RCIC Members
            </h3>
            <div class="leadership-card-container">
                @foreach ($teams as $team)

                    <div class="leadership-card">
                        <div class="card-head">
                            <div class="left">
                                <img src="{{ asset('' . $team->photo) }}" alt="">
                            </div>
                            <div class="right">
                                <p class="user-name">{!! $team->name !!}</p>
                                <p class="user-title">{!! $team->position !!}</p>

                            </div>
                        </div>
                        <div class="card-body">
                            <p class="user-details">
                                {{ Str::limit(strip_tags($team->message), 115) }}
                            </p>
                            <div class="group">
                                <a href="{{ url('members/' . Str::slug($team->name)) }}" class="btn-primary">View Details</a>
                                {{-- <a href="{{ url('members/' . Str::slug($team->name)) }}#expertise-card-container"
                                    class="btn-outline">Book a Session</a> --}}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- <div class="section-cta">
                <a href="{{ $data->button_link }}" class="btn-primary">{!! $data->button_title !!}</a>
            </div> --}}
        </div>
    </section>

@endif