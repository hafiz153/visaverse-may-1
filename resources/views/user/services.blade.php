@extends('layouts.user')

@section('content')
    <section class="section dashboard-section">
        <div class="container">
            @include('user.dashboard-sidebar')
            <div class="dashboard-content">
                <!-- SECTION HEAD -->
                <div class="dashboard-head-section">
                    <div class="text-content">
                        <h1 class="dashboard-head-title">My Services</h1>
                        <h3 class="dashboard-head-description">Here's an overview of all your services.</h3>
                    </div>
                    <div class="dashboard-cta">
                        <a href="/immigration-services" class="cta-btn">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_2479_25691)">
                                    <path d="M3.125 10H16.875" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M10 3.125V16.875" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                </g>
                                <defs>
                                    <clipPath id="clip0_2479_25691">
                                        <rect width="20" height="20" fill="white" />
                                    </clipPath>
                                </defs>
                            </svg>
                            Purchase Service
                        </a>
                    </div>
                </div>
                <!-- SECTION CARDS CONTAINER -->
                <div class="dashboard-card-container">
                    <div class="cards">
                     @forelse($servicess as $service)
                            <div class="card dashboard-service-card">
                                <div class="card-head">
                                    <p class="title">
                                        {{ $service->servicess->parent ? $service->servicess->parent->name . ' (' . $service->servicess->name . ')' : $service->servicess->name }}
                                    </p>
                                    <div class="group">
                                        <span class="tag">{{ $service->servicess->serviceType->name }}</span>
                                       @if ($service->userforms && count($service->userforms) > 0)
                                        <a href="/user/services/{{ $service->id }}/download-pdf" class="cta-btn download-pdf tag btn-outline small">
                                       Download </a>
                                        @endif
                                    </div>
                                </div>
                                <div class="card-body">
                                    <p class="description">{{ Str::limit($service->servicess->description, 120) }}</p>
                                    <div class="service-status-container">
                                        <div class="status-date">
                                            <span class="text">Submitted on :</span>
                                            <span class="date">
                                                {{ \Carbon\Carbon::parse($service->created_at)->setTimezone(getUserTimezone())->format('jS F, Y') }}
                                            </span>
                                        </div>
                                        <div class="service-status {{ $service->status }}">
                                            {{ $service->status }}
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <a href="#" class="cta-btn view-details-btn btn-outline"
                                        data-service-id="{{ $service->id }}" data-service-name="{{ $service->servicess->name }}"
                                        data-service-type="{{ $service->servicess->serviceType->name }}">
                                        Details
                                    </a>
                                       @if ($service->formurl && strtolower($service->status) !== 'rejected' && strtolower($service->status) !== 'completed')
                                            @if($service->status === 'draft')
                                                <a href="/{{ $service->form->slug }}?purchase={{ $service->id }}"
                                                    class="cta-btn draft">Continue Application</a>
                                            @else
                                                <a href="/{{ $service->form->slug }}?purchase={{ $service->id }}" class="cta-btn">Apply</a>
                                            @endif
                                        @endif
                                </div>
                            </div>
                        @empty
                            <div class="no-data-message">
                                <p>You have no active services yet.</p>
                                <a href="/immigration-services" class="cta-btn">Purchase Your First Service</a>
                            </div>
                        @endforelse
                    </div>
                </div>
                <!-- SERVICES CONTAINER -->
                <div class="services-container">
                    <div class="services-tabs">
                        <button class="tab-btn active" data-target="all-services">All</button>
                        @foreach($servicesTypes as $type)
                            <button class="tab-btn" data-target="{{ Str::slug($type->name) }}-services">
                                {{ $type->name }}
                            </button>
                        @endforeach
                    </div>
                    <div class="services">
                        @foreach($servicesTypes as $type)
                            <div class="service-items active" data-tab="{{ Str::slug($type->name) }}-services">
                                <div class="dashboard-card-container">
                                    <div class="cards">
                                        @foreach($type->services as $service)
                                            <div class="card dashboard-service-apply-card">
                                                <div class="card-head">
                                                    <p class="title">{!! $service->name !!}</p>
                                                </div>
                                                <div class="card-body">
                                                    <p class="description">{!! $service->description !!}</p>
                                                </div>
                                                @if ($service->service_type_id != 5)
                                                    <div class="card-footer">
                                                        <a href="/immigration-services#{{ Str::slug($service->name) }}" class="cta-btn">Purchase</a>
                                                    </div>
                                                @else
                                                    <div class="card-footer">
                                                        <a href="/live-document-application-review-flow" class="cta-btn">Purchase</a>
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <!-- SERVICE HISTORY SIDE PANEL -->
        <div class="service-history">
            <div class="history-content">
                <button class="close-cta">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12.5 16.25L6.25 10L12.5 3.75" stroke="#1F2937" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span>Close</span>
                </button>
                @foreach($servicess as $service)
                    <div class="history-status" id="history-status-{{ $service->id }}" style="display: none;">
                        <div class="service-details">
                            <span class="tag" id="history-service-type">{{ $service->servicess->serviceType->name }}</span>
                            <p class="title" id="history-service-name">{{ $service->servicess->name }}</p>
                        </div>
                        <div class="history-status-list">
                             @if($service->history && $service->history !== 'null')
                                    @php
                                        $historyData = json_decode($service->history, true);
                                    @endphp
                                    @if(is_array($historyData))
                                        @foreach($historyData as $history)
                                            <div class="history-item">
                                                <p class="title">
                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM12 20C7.59 20 4 16.41 4 12C4 7.59 7.59 4 12 4C16.41 4 20 7.59 20 12C20 16.41 16.41 20 12 20ZM11 7H13V13H11V7ZM11 15H13V17H11V15Z" fill="#6B7280"/>
                                                    </svg>
                                                    <span>{{ \Carbon\Carbon::parse($history['timestamp'])->format('jS F, Y') }}</span>
                                                </p>
                                                <p class="description">Status changed from {{ $history['previous_status'] }} to {{ $history['status'] }}</p>
                                            </div>
                                        @endforeach
                                    @endif
                                @endif
                                <div class="history-item">
                                    <p class="title">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM12 20C7.59 20 4 16.41 4 12C4 7.59 7.59 4 12 4C16.41 4 20 7.59 20 12C20 16.41 16.41 20 12 20ZM11 7H13V13H11V7ZM11 15H13V17H11V15Z" fill="#6B7280"/>
                                        </svg>
                                        <span>{{ \Carbon\Carbon::parse($service->created_at)->setTimezone(getUserTimezone())->format('jS F, Y') }}</span>
                                    </p>
                                    <p class="description">Welcome email sent.</p>
                                </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection