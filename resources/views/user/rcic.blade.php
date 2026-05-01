@extends('layouts.user')
@section('content')
    <section class="section dashboard-section">
        <div class="container">
            @include('user.dashboard-sidebar')
            <div class="dashboard-content">
                <!-- SECTION HEAD  -->
                <div class="dashboard-head-section">
                    <div class="text-content">
                        <h1 class="dashboard-head-title">My Meetings</h1>
                        <h3 class="dashboard-head-description">Here's an overview of your Meetings.</h3>
                    </div>
                </div>

                <div class="my-rcics">
                    @if($purchases->isEmpty())
                        <div></div>
                    @else
                        @foreach($purchases as $purchase)
                            <div class="my-rcic">
                                <div class="left">
                                    <div class="appointments upcoming-appointments">
                                        <div class="head">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <g clip-path="url(#clip0_2479_26212)">
                                                    <path
                                                        d="M19.5 3.75H4.5C4.08579 3.75 3.75 4.08579 3.75 4.5V19.5C3.75 19.9142 4.08579 20.25 4.5 20.25H19.5C19.9142 20.25 20.25 19.9142 20.25 19.5V4.5C20.25 4.08579 19.9142 3.75 19.5 3.75Z"
                                                        stroke="black" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                    <path d="M16.5 2.25V5.25" stroke="black" stroke-width="1.5"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                    <path d="M7.5 2.25V5.25" stroke="black" stroke-width="1.5"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                    <path d="M3.75 8.25H20.25" stroke="black" stroke-width="1.5"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                </g>
                                                <defs>
                                                    <clipPath id="clip0_2479_26212">
                                                        <rect width="24" height="24" fill="white" />
                                                    </clipPath>
                                                </defs>
                                            </svg>
                                            <span>Upcoming Appointments</span>
                                        </div>

                                        <div class="appointment-cards">
                                            @if($purchase->upcoming_meeting)
                                                <div class="appointment-card">
                                                    <div class="card-left">
                                                        <p class="appointment-title">Initial Consultation</p>
                                                        <p class="appointment-date">
                                                            {{ \Carbon\Carbon::parse($purchase->upcoming_meeting)->format('F d, Y \a\t h:i A') }}
                                                        </p>
                                                    </div>
                                                    <div class="card-right">
                                                        <button class="notes-btn upcoming-notes-btn tag" data-purchase-id="{{ $purchase->id }}" data-meeting-type="upcoming">
                                                            Notes
                                                        </button>
                                                        <a href="{{ $purchase->meeting_link ?? '#' }}" 
                                                           class="join-meeting"
                                                           @if(!$purchase->meeting_link) disabled @endif>
                                                            Join Meeting
                                                        </a>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="appointments completed-appointments">
                                        <div class="head">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <g clip-path="url(#clip0_2479_26212)">
                                                    <path
                                                        d="M19.5 3.75H4.5C4.08579 3.75 3.75 4.08579 3.75 4.5V19.5C3.75 19.9142 4.08579 20.25 4.5 20.25H19.5C19.9142 20.25 20.25 19.9142 20.25 19.5V4.5C20.25 4.08579 19.9142 3.75 19.5 3.75Z"
                                                        stroke="black" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                    <path d="M16.5 2.25V5.25" stroke="black" stroke-width="1.5"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                    <path d="M7.5 2.25V5.25" stroke="black" stroke-width="1.5"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                    <path d="M3.75 8.25H20.25" stroke="black" stroke-width="1.5"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                </g>
                                                <defs>
                                                    <clipPath id="clip0_2479_26212">
                                                        <rect width="24" height="24" fill="white" />
                                                    </clipPath>
                                                </defs>
                                            </svg>
                                            <span>Completed Appointments</span>
                                        </div>

                                        <div class="appointment-cards">
                                            @if($purchase->completed_meeting)
                                                <div class="appointment-card">
                                                    <div class="card-left">
                                                        <p class="appointment-title">Initial Consultation</p>
                                                        <p class="appointment-date">
                                                            {{ \Carbon\Carbon::parse($purchase->completed_meeting)->format('F d, Y \a\t h:i A') }}
                                                        </p>
                                                    </div>
                                                    <div class="card-right">
                                                        <button class="notes-btn completed-notes-btn tag" data-purchase-id="{{ $purchase->id }}" data-meeting-type="completed">
                                                            Notes
                                                        </button>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="right">
                                    <div class="selected-rcic-member-card">
                                        <div class="member-card-head">
                                            <div class="head-left">
                                                <img src="{{ $purchase->rcic->photo ?? asset('image.png') }}"
                                                    alt="Rcic Image">
                                            </div>
                                            <div class="head-right">
                                                <p class="rcic-member-name">{{ $purchase->rcic->name ?? '' }}</p>
                                                <p class="rcic-member-title">{{ $purchase->rcic->service->title ?? $purchase->rcic->service->name ?? '' }}</p>
                                            </div>
                                        </div>
                                        <div class="member-card-body">
                                            <ul>
                                                <li><span>Experience :</span> {{ $purchase->rcic->experience ?? 'N/A' }}</li>
                                                <li><span>Specialization :</span> {!! $purchase->rcic->specialization ?? 'N/A' !!}</li>
                                                <li><span>RCIC Registration Number :</span>
                                                    {{ $purchase->rcic->reg_no ?? 'N/A' }}</li>
                                                <li><span>Languages Spoken :</span> {{ $purchase->rcic->language ?? 'N/A' }}</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

            <!-- Notes History Panel -->
            <div class="notes-history">
                <div class="history-content">
                    <button class="close-cta">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12.5 16.25L6.25 10L12.5 3.75" stroke="#1F2937" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span>Close</span>
                    </button>
                    
                    @foreach ($purchases as $purchase)
                        <!-- Upcoming Meeting Notes -->
                        @if ($purchase->upcoming_meeting)
                            <div class="history-status" id="notes-{{ $purchase->id }}-upcoming" style="display: none;">
                                <div class="service-details">
                                    <span class="tag">Notes</span>
                                    <p class="title">Meeting Notes</p>
                                </div>
                                <div class="history-status-list notes-list">
                                    @forelse($purchase->notes()->orderBy('created_at', 'desc')->get() as $note)
                                        <div class="history-item">
                                            <div class="note-header">
                                                 <div class="avatar">
                                                    @if($note->user->avatar)
                                                        <img class="note-author-img" src="{{ asset('storage/'.$note->user->avatar) }}" alt="{{ $note->user->name }}">
                                                    @else
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M21.6486 19.8751C20.2208 17.4067 18.0205 15.6367 15.4527 14.7976C16.7229 14.0415 17.7097 12.8893 18.2617 11.518C18.8136 10.1468 18.9002 8.63224 18.5081 7.20701C18.116 5.78178 17.2668 4.52467 16.0911 3.62873C14.9154 2.73279 13.4781 2.24756 11.9999 2.24756C10.5217 2.24756 9.08438 2.73279 7.90866 3.62873C6.73294 4.52467 5.88382 5.78178 5.49171 7.20701C5.09959 8.63224 5.18616 10.1468 5.73813 11.518C6.29009 12.8893 7.27692 14.0415 8.54708 14.7976C5.97926 15.6357 3.77895 17.4057 2.35114 19.8751C2.29878 19.9605 2.26405 20.0555 2.249 20.1545C2.23394 20.2535 2.23888 20.3545 2.2635 20.4516C2.28813 20.5487 2.33195 20.6399 2.39238 20.7197C2.45281 20.7996 2.52862 20.8666 2.61535 20.9167C2.70207 20.9667 2.79795 20.999 2.89733 21.0114C2.99671 21.0238 3.09757 21.0163 3.19397 20.9891C3.29037 20.9619 3.38034 20.9157 3.45859 20.8532C3.53684 20.7907 3.60178 20.7131 3.64958 20.6251C5.41583 17.5726 8.5377 15.7501 11.9999 15.7501C15.4621 15.7501 18.584 17.5726 20.3502 20.6251C20.398 20.7131 20.4629 20.7907 20.5412 20.8532C20.6194 20.9157 20.7094 20.9619 20.8058 20.9891C20.9022 21.0163 21.0031 21.0238 21.1024 21.0114C21.2018 20.999 21.2977 20.9667 21.3844 20.9167C21.4712 20.8666 21.547 20.7996 21.6074 20.7197C21.6678 20.6399 21.7116 20.5487 21.7363 20.4516C21.7609 20.3545 21.7658 20.2535 21.7508 20.1545C21.7357 20.0555 21.701 19.9605 21.6486 19.8751ZM6.74989 9.00011C6.74989 7.96176 7.05779 6.94672 7.63467 6.08337C8.21155 5.22001 9.03149 4.5471 9.9908 4.14974C10.9501 3.75238 12.0057 3.64841 13.0241 3.85099C14.0425 4.05356 14.978 4.55357 15.7122 5.2878C16.4464 6.02202 16.9464 6.95748 17.149 7.97589C17.3516 8.99429 17.2476 10.0499 16.8503 11.0092C16.4529 11.9685 15.78 12.7884 14.9166 13.3653C14.0533 13.9422 13.0382 14.2501 11.9999 14.2501C10.608 14.2486 9.27347 13.695 8.28922 12.7108C7.30498 11.7265 6.75138 10.392 6.74989 9.00011Z" fill="#242424"></path>
                                                        </svg>
                                                    @endif
                                                </div>
                                                <div class="note-info">
                                                    <p class="note-author-name title">{{ $note->user->name }}</p>
                                                    <p class="note-date description">
                                                        {{ \Carbon\Carbon::parse($note->created_at)->format('d M Y') }}
                                                    </p>
                                                </div>
                                            </div>
                                            <p class="description">{{ $note->note }}</p>
                                            @if (!empty($note->attachments))
                                                <div class="note-attachments">
                                                    @foreach ($note->attachments as $attachment)
                                                        <a href="/{{ $note->id }}/{{ $attachment['path'] }}" target="_blank"
                                                            class="attachment-link">
                                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                                xmlns="http://www.w3.org/2000/svg">
                                                                <g clip-path="url(#clip0_3819_4313)">
                                                                    <path
                                                                        d="M18.75 21H5.25C5.05109 21 4.86032 20.921 4.71967 20.7803C4.57902 20.6397 4.5 20.4489 4.5 20.25V3.75C4.5 3.55109 4.57902 3.36032 4.71967 3.21967C4.86032 3.07902 5.05109 3 5.25 3H14.25L19.5 8.25V20.25C19.5 20.4489 19.421 20.6397 19.2803 20.7803C19.1397 20.921 18.9489 21 18.75 21Z"
                                                                        stroke="#242424" stroke-width="1.5" stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                    <path d="M14.25 3V8.25H19.5" stroke="#242424" stroke-width="1.5"
                                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                                    <path d="M9 12.75H15" stroke="#242424" stroke-width="1.5"
                                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                                    <path d="M9 15.75H15" stroke="#242424" stroke-width="1.5"
                                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                                </g>
                                                                <defs>
                                                                    <clipPath id="clip0_3819_4313">
                                                                        <rect width="24" height="24" fill="white" />
                                                                    </clipPath>
                                                                </defs>
                                                            </svg>
                                                            <span>{{ $attachment['name'] }}</span>
                                                        </a>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    @empty
                                        <div class="no-data-message">
                                            <p>No notes for this upcoming meeting yet.</p>
                                        </div>
                                    @endforelse
                                </div>
                                <div class="modal-footer">
                                    <button class="cta-btn add-note-btn btn-primary" data-purchase-id="{{ $purchase->id }}">Add
                                        Notes</button>
                                </div>
                            </div>
                        @endif

                        <!-- Completed Meeting Notes -->
                        @if ($purchase->completed_meeting)
                            <div class="history-status" id="notes-{{ $purchase->id }}-completed" style="display: none;">
                                <div class="service-details">
                                    <span class="tag">Notes</span>
                                    <p class="title">Meeting Notes</p>
                                </div>
                                <div class="history-status-list notes-list">
                                    @forelse($purchase->notes()->orderBy('created_at', 'desc')->get() as $note)
                                        <div class="history-item">
                                            <div class="note-header">
                                                 <div class="avatar">
                                                    @if($note->user->avatar)
                                                        <img class="note-author-img" src="{{ asset('storage/'.$note->user->avatar) }}" alt="{{ $note->user->name }}">
                                                    @else
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M21.6486 19.8751C20.2208 17.4067 18.0205 15.6367 15.4527 14.7976C16.7229 14.0415 17.7097 12.8893 18.2617 11.518C18.8136 10.1468 18.9002 8.63224 18.5081 7.20701C18.116 5.78178 17.2668 4.52467 16.0911 3.62873C14.9154 2.73279 13.4781 2.24756 11.9999 2.24756C10.5217 2.24756 9.08438 2.73279 7.90866 3.62873C6.73294 4.52467 5.88382 5.78178 5.49171 7.20701C5.09959 8.63224 5.18616 10.1468 5.73813 11.518C6.29009 12.8893 7.27692 14.0415 8.54708 14.7976C5.97926 15.6357 3.77895 17.4057 2.35114 19.8751C2.29878 19.9605 2.26405 20.0555 2.249 20.1545C2.23394 20.2535 2.23888 20.3545 2.2635 20.4516C2.28813 20.5487 2.33195 20.6399 2.39238 20.7197C2.45281 20.7996 2.52862 20.8666 2.61535 20.9167C2.70207 20.9667 2.79795 20.999 2.89733 21.0114C2.99671 21.0238 3.09757 21.0163 3.19397 20.9891C3.29037 20.9619 3.38034 20.9157 3.45859 20.8532C3.53684 20.7907 3.60178 20.7131 3.64958 20.6251C5.41583 17.5726 8.5377 15.7501 11.9999 15.7501C15.4621 15.7501 18.584 17.5726 20.3502 20.6251C20.398 20.7131 20.4629 20.7907 20.5412 20.8532C20.6194 20.9157 20.7094 20.9619 20.8058 20.9891C20.9022 21.0163 21.0031 21.0238 21.1024 21.0114C21.2018 20.999 21.2977 20.9667 21.3844 20.9167C21.4712 20.8666 21.547 20.7996 21.6074 20.7197C21.6678 20.6399 21.7116 20.5487 21.7363 20.4516C21.7609 20.3545 21.7658 20.2535 21.7508 20.1545C21.7357 20.0555 21.701 19.9605 21.6486 19.8751ZM6.74989 9.00011C6.74989 7.96176 7.05779 6.94672 7.63467 6.08337C8.21155 5.22001 9.03149 4.5471 9.9908 4.14974C10.9501 3.75238 12.0057 3.64841 13.0241 3.85099C14.0425 4.05356 14.978 4.55357 15.7122 5.2878C16.4464 6.02202 16.9464 6.95748 17.149 7.97589C17.3516 8.99429 17.2476 10.0499 16.8503 11.0092C16.4529 11.9685 15.78 12.7884 14.9166 13.3653C14.0533 13.9422 13.0382 14.2501 11.9999 14.2501C10.608 14.2486 9.27347 13.695 8.28922 12.7108C7.30498 11.7265 6.75138 10.392 6.74989 9.00011Z" fill="#242424"></path>
                                                        </svg>
                                                    @endif
                                                </div>
                                                <div class="note-info">
                                                    <p class="note-author-name title">{{ $note->user->name }}</p>
                                                    <p class="note-date description">
                                                        {{ \Carbon\Carbon::parse($note->created_at)->format('d M Y') }}
                                                    </p>
                                                </div>
                                            </div>
                                            <p class="description">{{ $note->note }}</p>
                                            @if (!empty($note->attachments))
                                                <div class="note-attachments">
                                                    @foreach ($note->attachments as $attachment)
                                                        <a href="/{{ $note->id }}/{{ $attachment['path'] }}" target="_blank"
                                                            class="attachment-link">
                                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                                xmlns="http://www.w3.org/2000/svg">
                                                                <g clip-path="url(#clip0_3819_4313)">
                                                                    <path
                                                                        d="M18.75 21H5.25C5.05109 21 4.86032 20.921 4.71967 20.7803C4.57902 20.6397 4.5 20.4489 4.5 20.25V3.75C4.5 3.55109 4.57902 3.36032 4.71967 3.21967C4.86032 3.07902 5.05109 3 5.25 3H14.25L19.5 8.25V20.25C19.5 20.4489 19.421 20.6397 19.2803 20.7803C19.1397 20.921 18.9489 21 18.75 21Z"
                                                                        stroke="#242424" stroke-width="1.5" stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                    <path d="M14.25 3V8.25H19.5" stroke="#242424" stroke-width="1.5"
                                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                                    <path d="M9 12.75H15" stroke="#242424" stroke-width="1.5"
                                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                                    <path d="M9 15.75H15" stroke="#242424" stroke-width="1.5"
                                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                                </g>
                                                                <defs>
                                                                    <clipPath id="clip0_3819_4313">
                                                                        <rect width="24" height="24" fill="white" />
                                                                    </clipPath>
                                                                </defs>
                                                            </svg>
                                                            <span>{{ $attachment['name'] }}</span>
                                                        </a>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    @empty
                                        <div class="no-data-message">
                                            <p>No notes for this completed meeting yet.</p>
                                        </div>
                                    @endforelse
                                </div>
                                <div class="modal-footer">
                                    <button class="cta-btn add-note-btn btn-primary" data-purchase-id="{{ $purchase->id }}">Add
                                        Notes</button>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Modal for adding a new note with attachments -->
        <div class="modal" id="add-note-modal">
            <div class="modal-content">
                <span class="close-modal" role="button" aria-label="Close modal">&times;</span>
                <h2 class="modal-title">Add New Notes</h2>
                <form id="add-note-form" action="{{ route('auth.add.note') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="purchase_id" id="note_purchase_id">

                    <!-- Note input and attachment container -->
                    <div class="form-group note-input-wrapper">
                        <textarea name="note" id="note_content" placeholder="Write your note here" required></textarea>
                        <div id="attachments-list-container">
                            <!-- Dynamically added attachments will appear here -->
                        </div>
                        <button type="button" id="add-attachment-button" class="add-attachment-button"
                            title="Add attachment">
                            <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_3816_1866)">
                                    <path
                                        d="M18.75 21.5H5.25C5.05109 21.5 4.86032 21.421 4.71967 21.2803C4.57902 21.1397 4.5 20.9489 4.5 20.75V4.25C4.5 4.05109 4.57902 3.86032 4.71967 3.71967C4.86032 3.57902 5.05109 3.5 5.25 3.5H14.25L19.5 8.75V20.75C19.5 20.9489 19.421 21.1397 19.2803 21.2803C19.1397 21.421 18.9489 21.5 18.75 21.5Z"
                                        stroke="#242424" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M14.25 3.5V8.75H19.5" stroke="#242424" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M9.75 14.75H14.25" stroke="#242424" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M12 12.5V17" stroke="#242424" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </g>
                                <defs>
                                    <clipPath id="clip0_3816_1866">
                                        <rect width="24" height="24" fill="white" transform="translate(0 0.5)" />
                                    </clipPath>
                                </defs>
                            </svg>
                        </button>
                    </div>

                    <!-- Hidden file input -->
                    <input type="file" name="attachments[]" id="note_attachments" multiple style="display: none;">

                    <div class="modal-footer">
                        <button type="submit" class="cta-btn submit-link btn-primary">Save notes</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    @push('styles')
        <style>
            .tag {
                padding: 5px 14px;
                display: inline;
                @extend .mobile-common-link-text;
                color: $black;
                border: none;
                border-radius: 100px;
                max-width: fit-content;
                background-color: $black-100;
            }
            .modal {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.6);
                display: none;
                align-items: center;
                justify-content: center;
                z-index: 99999;
                opacity: 0;
                transition: opacity 0.3s ease-in-out;
            }

            .modal.show {
                display: flex;
                opacity: 1;
            }

            .modal-content {
                background: #ffffff;
                padding: 24px;
                border-radius: 12px;
                width: 90%;
                max-width: 480px;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
                transform: translateY(-20px);
                transition: transform 0.3s ease-in-out;
                position: relative;
            }

            .modal.show .modal-content {
                transform: translateY(0);
            }

            .close-modal {
                position: absolute;
                top: 16px;
                right: 20px;
                font-size: 28px;
                font-weight: 300;
                color: #4B5563;
                cursor: pointer;
                transition: color 0.2s ease;
            }

            .close-modal:hover {
                color: #1F2937;
            }

            .modal-title {
                font-size: 1.5rem;
                font-weight: 500;
                color: #1F2937;
                margin: 0 0 20px;
                padding-bottom: 10px;
                border-bottom: 1px solid #E5E7EB;
            }

            .form-group {
                margin-bottom: 20px;
            }

            .form-label {
                display: block;
                font-size: 0.875rem;
                font-weight: 500;
                color: #374151;
                margin-bottom: 8px;
            }

            .form-control {
                width: 100%;
                padding: 10px 12px;
                border: 1px solid #D1D5DB;
                border-radius: 6px;
                font-size: 0.875rem;
                color: #1F2937;
                transition: border-color 0.2s ease, box-shadow 0.2s ease;
            }

            .form-control:focus {
                outline: none;
                border-color: #3B82F6;
                box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            }

            .form-help {
                display: block;
                font-size: 0.75rem;
                color: #6B7280;
                margin-top: 4px;
            }

            .modal-footer {
                display: flex;
                justify-content: flex-end;
                gap: 12px;
                margin-top: 24px;
            }

            .modal-footer .cta-btn {
                width: 100%;
                padding: 12px;
                font-size: 1rem;
            }

            /* Styles for new attachment feature */
            .note-input-wrapper {
                position: relative;
                border: 1px solid #D1D5DB;
                border-radius: 12px;
                padding: 12px;
                min-height: 160px;
                display: flex;
                flex-direction: column;
                transition: border-color 0.2s ease, box-shadow 0.2s ease;
            }

            .note-input-wrapper:focus-within {
                border-color: #3B82F6;
                box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            }

            .note-input-wrapper textarea {
                border: none;
                outline: none;
                resize: none;
                width: 100%;
                font-size: 1rem;
                color: #1F2937;
                background-color: transparent;
                padding: 5px;
                margin: 0;
                flex-grow: 1;
                min-height: 60px;
            }

            .note-input-wrapper textarea::placeholder {
                color: #9CA3AF;
            }

            .add-attachment-button {
                position: absolute;
                bottom: 12px;
                right: 12px;
                background: #F9FAFB;
                border: 1px solid #E5E7EB;
                border-radius: 100px;
                width: 64px;
                height: 48px;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                transition: background-color 0.2s ease;
            }

            .add-attachment-button:hover {
                background-color: #F3F4F6;
            }

            #attachments-list-container {
                margin-top: 10px;
                padding-top: 10px;
                display: flex;
                flex-direction: column;
                gap: 8px;
            }

            .attachment-item {
                display: flex;
                align-items: center;
                gap: 8px;
                padding: 6px 0px;
                font-size: 0.875rem;
                color: #374151;
            }

            .attachment-details {
                display: flex;
                align-items: center;
                gap: 8px;
                overflow: hidden;
                min-width: 0;
            }

            .attachment-details span {
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .delete-attachment-btn {
                background: none;
                border: none;
                cursor: pointer;
                padding: 4px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #6B7280;
                border-radius: 100px;
                flex-shrink: 0;
            }

            .delete-attachment-btn:hover {
                color: #1F2937;
                background-color: #F3F4F6;
            }

            @media (prefers-reduced-motion: reduce) {

                .modal,
                .modal-content {
                    transition: none;
                }
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // Script for "Add New Notes" modal and file attachments
                const addNoteModal = document.getElementById('add-note-modal');
                if (!addNoteModal) return;

                const addAttachmentBtn = document.getElementById('add-attachment-button');
                const fileInput = document.getElementById('note_attachments');
                const attachmentsListContainer = document.getElementById('attachments-list-container');
                const addNoteForm = document.getElementById('add-note-form');
                const notePurchaseIdInput = document.getElementById('note_purchase_id');
                const closeNoteModalButton = addNoteModal.querySelector('.close-modal');

                // Store files in a simple array
                let selectedFiles = [];

                // Handle add note button clicks
                document.querySelectorAll('.add-note-btn').forEach(btn => {
                    btn.addEventListener('click', () => {
                        const purchaseId = btn.dataset.purchaseId;
                        notePurchaseIdInput.value = purchaseId;
                        addNoteModal.classList.add('show');
                    });
                });

                // Handle notes panel functionality
                const notesPanel = document.querySelector('.notes-history');
                if (notesPanel) {
                    const closeBtn = notesPanel.querySelector('.close-cta');
                    const notesButtons = document.querySelectorAll('.notes-btn');

                    if (closeBtn) {
                        closeBtn.addEventListener('click', () => {
                            notesPanel.classList.remove('active');
                        });
                    }

                    notesButtons.forEach(button => {
                        button.addEventListener('click', (event) => {
                            event.preventDefault();
                            const purchaseId = button.dataset.purchaseId;
                            const meetingType = button.dataset.meetingType; // upcoming or completed
                            
                            // Hide all notes sections
                            document.querySelectorAll('.history-status').forEach(item => item.style.display = 'none');
                            
                            // Show the specific notes section
                            const targetNotes = document.getElementById(`notes-${purchaseId}-${meetingType}`);
                            if (targetNotes) {
                                targetNotes.style.display = 'flex';
                            }
                            
                            notesPanel.classList.add('active');
                        });
                    });
                }

                const closeModalHandler = () => {
                    addNoteModal.classList.remove('show');
                    addNoteForm.reset();
                    selectedFiles = []; // Clear selected files
                    renderAttachments(); // Clear the attachments display
                };

                closeNoteModalButton.addEventListener('click', closeModalHandler);
                window.addEventListener('click', (event) => {
                    if (event.target === addNoteModal) {
                        closeModalHandler();
                    }
                });

                addAttachmentBtn.addEventListener('click', () => {
                    fileInput.click();
                });

                fileInput.addEventListener('change', (e) => {
                    // Add new files to our selected files array
                    for (const file of e.target.files) {
                        selectedFiles.push(file);
                    }
                    renderAttachments();
                    // Reset the input so the same file can be selected again
                    e.target.value = '';
                });

                function renderAttachments() {
                    attachmentsListContainer.innerHTML = '';
                    if (selectedFiles.length > 0) {
                        attachmentsListContainer.style.borderTop = '1px solid #E5E7EB';
                    } else {
                        attachmentsListContainer.style.borderTop = 'none';
                    }

                    selectedFiles.forEach((file, index) => {
                        const attachmentItem = document.createElement('div');
                        attachmentItem.className = 'attachment-item';
                        attachmentItem.innerHTML = `
                                <div class="attachment-details">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.5 2H6C5.20435 2 4.44129 2.31607 3.87868 2.87868C3.31607 3.44129 3 4.20435 3 5V19C3 19.7956 3.31607 20.5587 3.87868 21.1213C4.44129 21.6839 5.20435 22 6 22H18C18.7956 22 19.5587 21.6839 20.1213 21.1213C20.6839 20.5587 21 19.7956 21 19V7.5L14.5 2Z" stroke="#6B7280" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M14 2V8H20" stroke="#6B7280" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    <span>${escapeHTML(file.name)}</span>
                                </div>
                                <button type="button" class="delete-attachment-btn" data-index="${index}" title="Remove file">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3 6H5H21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M8 6V4C8 3.46957 8.21071 2.96086 8.58579 2.58579C8.96086 2.21071 9.46957 2 10 2H14C14.5304 2 15.0391 2.21071 15.4142 2.58579C15.7893 2.96086 16 3.46957 16 4V6M19 6V20C19 20.5304 18.7893 21.0391 18.4142 21.4142C18.0391 21.7893 17.5304 22 17 22H7C6.46957 22 5.96086 21.7893 5.58579 21.4142C5.21071 21.0391 5 20.5304 5 20V6H19Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </button>
                            `;
                        attachmentsListContainer.appendChild(attachmentItem);
                    });
                }

                attachmentsListContainer.addEventListener('click', (e) => {
                    const deleteButton = e.target.closest('.delete-attachment-btn');
                    if (deleteButton) {
                        const indexToRemove = parseInt(deleteButton.dataset.index, 10);
                        selectedFiles.splice(indexToRemove, 1); // Remove file from array
                        renderAttachments();
                    }
                });

                function escapeHTML(str) {
                    const p = document.createElement('p');
                    p.appendChild(document.createTextNode(str));
                    return p.innerHTML;
                }

                // Form submission handler
                addNoteForm.addEventListener('submit', async (event) => {
                    event.preventDefault();

                    // Create FormData and add form fields
                    const formData = new FormData();
                    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
                    formData.append('purchase_id', notePurchaseIdInput.value);
                    formData.append('note', document.getElementById('note_content').value);

                    // Add files from our selectedFiles array
                    selectedFiles.forEach((file, index) => {
                        formData.append('attachments[]', file);
                    });

                    try {
                        const response = await fetch(addNoteForm.action, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json',
                            }
                        });

                        const data = await response.json();

                        if (response.ok && data.success) {
                            // Clear the form fields
                            addNoteForm.reset();
                            selectedFiles = [];
                            renderAttachments();
                            $('#add-note-modal').removeClass('show');
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: data.message || 'Note and files added successfully.',
                                zIndex: 99999
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            $('#add-note-modal').removeClass('show');
                            let errorMessage = data.message || 'An error occurred.';
                            if (data.errors) {
                                errorMessage += '\n\n' + Object.values(data.errors).flat().join('\n');
                            }
                            Swal.fire({
                                icon: 'error',
                                title: 'Submission Failed',
                                text: errorMessage,
                                zIndex: 99999
                            }).then(() => {
                                $('#add-note-modal').removeClass('show');
                            })
                        }
                    } catch (error) {
                        $('#add-note-modal').removeClass('show');
                        // console.error('Submission Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Submission Failed',
                            text: error.message || 'An unexpected error occurred. Please try again.',
                            zIndex: 99999
                        }).then(() => {
                            $('#add-note-modal').removeClass('show');
                        })
                    }
                });
            });
        </script>
    @endpush
@endsection