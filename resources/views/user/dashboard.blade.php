@extends('layouts.user')

@section('content')
    <section class="section dashboard-section">
        <div class="container">
            @include('user.dashboard-sidebar')
            <div class="dashboard-content">
                <!-- SECTION HEAD -->
                <div class="dashboard-head-section">
                    <div class="text-content">
                        <h1 class="dashboard-head-title">Dashboard</h1>
                        <h3 class="dashboard-head-description">Welcome back! Here's an overview of your services and
                            applications.</h3>
                    </div>
                    <div class="dashboard-cta">
                        <a href="/immigration-services" class="cta-btn">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_2479_25691)">
                                    <path d="M3.125 10H16.875" stroke="white" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M10 3.125V16.875" stroke="white" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" />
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

                <!-- SECTION CARDS CONTAINER: MY SERVICES -->
                <div class="dashboard-card-container">
                    <div class="container-head">
                        <p class="cards-title">My Services</p>
                        <a href="{{ route('auth.services') }}" class="view-all-button">View All</a>
                    </div>
                    <div class="cards">
                        @forelse($services as $service)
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

                <!-- SECTION CARDS CONTAINER: UPCOMING MEETINGS -->
                <div class="dashboard-card-container">
                    <div class="container-head">
                        <p class="cards-title">Upcoming Meetings</p>
                        <a href="{{ route('auth.rcic.list') }}" class="view-all-button">View All</a>
                    </div>
                    <div class="cards">
                        @forelse($services as $purchase)
                            @if($purchase->upcoming_meeting_time)
                                <div class="card upcoming-meeting-card">
                                    <div class="card-head">
                                        <div class="left-head">
                                            <img src="{{ $purchase->rcic->photo ?? 'https://via.placeholder.com/150' }}"
                                                alt="{{ $purchase->rcic->name ?? 'RCIC' }} Photo">
                                        </div>
                                        <div class="right-head">
                                            <p class="title">Initial Consultation</p>
                                            <span class="tag">Google Meet</span>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <ul class="details">
                                            <li class="details-item">
                                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M6.66667 2.5V4.16667H13.3333V2.5H15V4.16667H17.5C17.9608 4.16667 18.3333 4.53976 18.3333 5V16.6667C18.3333 17.1269 17.9608 17.5 17.5 17.5H2.5C2.03917 17.5 1.66667 17.1269 1.66667 16.6667V5C1.66667 4.53976 2.03917 4.16667 2.5 4.16667H5V2.5H6.66667ZM16.6667 15.8333H3.33333V9.16667H16.6667V15.8333ZM16.6667 7.5H3.33333V5.83333H16.6667V7.5Z"
                                                        fill="#6B7280" />
                                                </svg>
                                                <span>{{ \Carbon\Carbon::parse($purchase->upcoming_meeting_time)->format('F j, Y') }}</span>
                                            </li>
                                            <li class="details-item">
                                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M10 1.66667C5.3975 1.66667 1.66667 5.3975 1.66667 10C1.66667 14.6025 5.3975 18.3333 10 18.3333C14.6025 18.3333 18.3333 14.6025 18.3333 10C18.3333 5.3975 14.6025 1.66667 10 1.66667ZM10 16.6667C6.325 16.6667 3.33333 13.675 3.33333 10C3.33333 6.325 6.325 3.33333 10 3.33333C13.675 3.33333 16.6667 6.325 16.6667 10C16.6667 13.675 13.675 16.6667 10 16.6667ZM9.16667 5H10.4167V10.4167L14.5833 13.0833L13.75 14.1667L9 11.25V5Z"
                                                        fill="#6B7280" />
                                                </svg>
                                                <span>{{ \Carbon\Carbon::parse($purchase->upcoming_meeting_time)->format('g:i A') }}
                                                    ({{ getUserTimezone() }})</span>
                                            </li>
                                            <li class="details-item">
                                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M10 10C12.7617 10 15 7.76167 15 5C15 2.23833 12.7617 0 10 0C7.23833 0 5 2.23833 5 5C5 7.76167 7.23833 10 10 10ZM10 11.6667C6.5 11.6667 0 13.4167 0 16.6667V18.3333H20V16.6667C20 13.4167 13.5 11.6667 10 11.6667Z"
                                                        fill="#6B7280" />
                                                </svg>
                                                <span>{{ $purchase->rcic->name ?? 'RCIC Name' }}, {{ auth()->user()->name }}</span>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="card-footer">
                                        @if($purchase->meeting_link)
                                            <a href="{{ $purchase->meeting_link }}" class="cta-btn view" target="_blank">
                                                Join Meeting
                                            </a>
                                        @else
                                            <button class="cta-btn view disabled" disabled>
                                                Join Meeting
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        @empty
                            <div class="no-data-message">
                                <p>You have no upcoming meetings.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- SERVICE HISTORY SIDE PANEL -->
            <div class="service-history">
                <div class="history-content">
                    <button class="close-cta">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12.5 16.25L6.25 10L12.5 3.75" stroke="#1F2937" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span>Close</span>
                    </button>
                    @foreach ($services as $service)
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
                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM12 20C7.59 20 4 16.41 4 12C4 7.59 7.59 4 12 4C16.41 4 20 7.59 20 12C20 16.41 16.41 20 12 20ZM11 7H13V13H11V7ZM11 15H13V17H11V15Z"
                                                            fill="#6B7280" />
                                                    </svg>
                                                    <span>{{ \Carbon\Carbon::parse($history['timestamp'])->format('jS F, Y') }}</span>
                                                </p>
                                                <p class="description">Status changed from {{ $history['previous_status'] }} to
                                                    {{ $history['status'] }}</p>
                                            </div>
                                        @endforeach
                                    @endif
                                @endif
                                <div class="history-item">
                                    <p class="title">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM12 20C7.59 20 4 16.41 4 12C4 7.59 7.59 4 12 4C16.41 4 20 7.59 20 12C20 16.41 16.41 20 12 20ZM11 7H13V13H11V7ZM11 15H13V17H11V15Z"
                                                fill="#6B7280" />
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
        </div>
    </section>

@endsection