<style>
    #payment-message {
        color: rgb(105, 115, 134);
        font-size: 16px;
        line-height: 20px;
        padding-top: 12px;
        text-align: center;
    }

    #coupon-message {
        margin-top: 10px;
        font-size: 14px;
    }

    .back-button-container {
        margin-bottom: 20px;
    }

    .back-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 16px;
        font-size: 16px;
        font-weight: 500;
        color: #333;
        background-color: #fff;
        border: 1px solid #e0e0e0;
        border-radius: 999px;
        cursor: pointer;
        text-decoration: none;
        transition: background-color 0.2s ease, border-color 0.2s ease;
    }

    .back-btn:hover {
        background-color: #f5f5f5;
        border-color: #d1d1d1;
    }


    /* Time Picker Styles */
    .time-picker-container {
        position: relative;
        width: 100%;
    }

    .time-picker-input {
        width: 100%;
        /* padding: 8px 12px; */
        border: 1px solid #e0e0e0;
        /* border-radius: 4px; */
        background-color: #fff;
        cursor: pointer;
        font-size: 14px;
    }

    .time-picker-input:focus {
        outline: none;
        border-color: #283AFF;
        box-shadow: 0 0 0 2px rgba(40, 58, 255, 0.1);
    }

    .time-picker-dropdown {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: #fff;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        z-index: 1000;
        margin-top: 4px;
    }

    .time-picker-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 16px;
        border-bottom: 1px solid #e0e0e0;
        background-color: #f8f9fa;
        border-radius: 8px 8px 0 0;
    }

    .time-picker-title {
        font-weight: 600;
        color: #333;
        font-size: 14px;
    }

    .time-picker-close {
        background: none;
        border: none;
        font-size: 18px;
        color: #666;
        cursor: pointer;
        padding: 0;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 4px;
    }

    .time-picker-close:hover {
        background-color: #e9ecef;
        color: #333;
    }

    .time-picker-body {
        display: flex;
        padding: 16px;
        gap: 16px;
    }

    .time-picker-hours,
    .time-picker-minutes {
        flex: 1;
    }

    .time-picker-section-title {
        font-weight: 500;
        color: #666;
        margin-bottom: 8px;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .time-picker-options {
        max-height: 200px;
        overflow-y: auto;
        border: 1px solid #e0e0e0;
        border-radius: 4px;
        background-color: #f8f9fa;
    }

    .time-picker-option {
        padding: 8px 12px;
        cursor: pointer;
        text-align: center;
        font-size: 14px;
        border-bottom: 1px solid #e0e0e0;
        transition: background-color 0.2s ease;
    }

    .time-picker-option:last-child {
        border-bottom: none;
    }

    .time-picker-option:hover {
        background-color: #e3f2fd;
    }

    .time-picker-option.selected {
        background-color: #283AFF;
        color: #fff;
    }

    .time-picker-footer {
        display: flex;
        justify-content: space-between;
        padding: 12px 16px;
        border-top: 1px solid #e0e0e0;
        background-color: #f8f9fa;
        border-radius: 0 0 8px 8px;
    }

    .time-picker-now,
    .time-picker-clear {
        padding: 6px 12px;
        border: 1px solid #e0e0e0;
        border-radius: 4px;
        background-color: #fff;
        color: #333;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .time-picker-now:hover,
    .time-picker-clear:hover {
        background-color: #f8f9fa;
        border-color: #283AFF;
        color: #283AFF;
    }

    .time-picker-now {
        background-color: #283AFF;
        color: #fff;
        border-color: #283AFF;
    }

    .time-picker-now:hover {
        background-color: #1a2bb8;
        border-color: #1a2bb8;
        color: #fff;
    }



    .input-field {
        position: relative;
        user-select: none;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .input-field select,
    .input-field input,
    .input-field textarea {
        user-select: auto;
        pointer-events: auto;
    }

    .file-upload-section {
        margin-inline: auto;
        margin-top: 20px;
        padding: 20px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background-color: #f7fafc;
    }

    .file-upload-section h3 {
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .file-upload-section p {
        color: #6c757d;
        margin-bottom: 15px;
    }

    .upload-area {
        border: 2px dashed #dee2e6;
        padding: 20px;
        text-align: center;
        border-radius: 8px;
        background-color: #fff;
    }

    .upload-area h4 {
        font-size: 1.2rem;
        margin: 10px 0;
    }

    .upload-area p {
        font-size: 0.9rem;
        color: #6c757d;
    }

    .file-preview-container {
        margin-top: 20px;
    }

    .file-preview {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px;
        border: 1px solid #e2e8f0;
        border-radius: 4px;
        margin-bottom: 10px;
    }

    .file-preview span {
        font-size: 0.9rem;
    }

    .file-preview .delete-file-btn {
        background-color: #dc3545;
        color: #fff;
        border: none;
        padding: 5px 10px;
        border-radius: 4px;
        cursor: pointer;
        font-size: 0.8rem;
    }

    .file-preview .delete-file-btn:hover {
        background-color: #c82333;
    }

    .confirm-upload-btn {
        margin-top: 20px;
        background-color: #283AFF;
        color: #fff;
        padding: 10px 20px;
        border-radius: 8px;
        border: none;
        font-size: 1rem;
        cursor: pointer;
        transition: background-color 0.2s ease;
    }

    .confirm-upload-btn:disabled {
        background-color: #6c757d;
        cursor: not-allowed;
        color: #fff;
    }

    .confirm-upload-btn:hover:not(:disabled) {
        background-color: #1a2bb8;
    }

    /* Member Details Modal Styles */
    .member-details-modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(10, 10, 10, 0.75);
        -webkit-backdrop-filter: blur(4px);
        backdrop-filter: blur(4px);
        z-index: 1050;
        display: none;
        align-items: center;
        justify-content: center;



    }

    .member-details-modal-content {
        width: 90%;
        height: 90%;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        padding: 40px;
        position: relative;
        overflow-y: auto;
    }



    .member-details-modal .close-modal-btn {
        position: absolute;
        top: 20px;
        right: 20px;
        background: #f1f1f1;
        border: none;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background-color 0.2s ease, transform 0.2s ease;
        opacity: 0.8;
        z-index: 10;
    }

    .member-details-modal .close-modal-btn:hover {
        background: #e0e0e0;
        opacity: 1;
        transform: rotate(90deg);
    }

    .member-details-modal .close-modal-btn svg {
        width: 24px;
        height: 24px;
        color: #333;
    }

    .modal-member-photo {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        margin: 0 auto 20px;
        display: block;
    }

    .modal-member-name {
        font-size: 2rem;
        font-weight: 600;
        text-align: center;
        margin-bottom: 20px;
    }

    .modal-member-details p {
        font-size: 1.1rem;
        line-height: 1.6;
        margin-bottom: 5px;
    }

    .modal-member-details strong {
        font-weight: 600;
    }

    .modal-member-details .detail-content {
        white-space: pre-wrap;
        font-size: 1.1rem;
        line-height: 1.6;
        margin-bottom: 15px;
        word-wrap: break-word;
    }

    .modal-profile-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 30px;
        align-items: start;
    }

    .modal-profile-grid .right img {
        width: 100%;
        border-radius: 8px;
    }

    .modal-profile-details .name {
        font-size: 2rem;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .modal-profile-details .position {
        font-size: 1.2rem;
        color: #555;
        margin-bottom: 20px;
    }

    .modal-profile-details .description {
        margin-bottom: 20px;
        white-space: pre-wrap;
    }

    .modal-profile-details ul {
        list-style: none;
        padding: 0;
        margin-bottom: 20px;
    }

    .modal-profile-details ul li {
        margin-bottom: 10px;
        white-space: pre-wrap;
    }

    .modal-more-about,
    .modal-expertise {
        margin-top: 40px;
        padding-top: 40px;
        border-top: 1px solid #eee;
    }

    .modal-more-about .section-title,
    .modal-expertise .section-title {
        font-size: 1.8rem;
        font-weight: bold;
        margin-bottom: 20px;
    }

    .modal-more-about-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
        align-items: start;
    }

    .modal-more-about-grid .right img {
        width: 100%;
        border-radius: 8px;
    }

    .modal-more-about p,
    .modal-expertise p {
        white-space: pre-wrap;
    }

    .expertise-card-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }

    .expertise-card {
        border: 1px solid #eee;
        padding: 20px;
        border-radius: 8px;
    }

    .expertise-card .card-title {
        font-weight: bold;
        margin-bottom: 10px;
    }

    .modal-open {
        height: 100vh;
        overflow: hidden;
    }

    .upload-box {
        border: 1px dashed #f87171;
        /* red-400 */
        padding: 15px;
        border-radius: 10px;
        /* max-width: 400px; */
        font-family: General Sans, sans-serif;
    }

    .upload-label {
        display: block;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .upload-container {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .upload-btn {
        background-color: #fee2e2;
        /* light red */
        color: #ef4444;
        /* red */
        font-weight: bold;
        padding: 8px 16px;
        border-radius: 8px;
        cursor: pointer;
        border: 1px solid #fca5a5;
        transition: background 0.2s;
        margin-bottom: 0 !important;
    }

    .upload-btn:hover {
        background-color: #fecaca;
    }

    .file-name {
        color: #374151;
        /* gray-700 */
    }

    .upload-note {
        display: block;
        margin-top: 8px;
        font-size: 13px;
        color: #6b7280;
        padding-bottom: 20px;
        /* gray-500 */
    }

    .radio-group {
        border: 1px solid #d1d5db;
        border-radius: 12px;
        overflow: hidden;
    }

    .radio-option {
        display: flex !important;
        align-items: flex-start;
        padding: 14px;
        cursor: pointer;
        border-bottom: 1px solid #e5e7eb;
        transition: background 0.2s, border-left 0.2s;
    }

    .radio-option:last-child {
        border-bottom: none;
    }

    .radio-option input[type="radio"] {
        margin-right: 12px;
        margin-top: 4px;
        accent-color: #4f46e5;
        /* Indigo color */
    }

    .radio-option .text {
        display: flex;
        flex-direction: column;
    }

    .radio-option .title {
        font-weight: 600;
        font-size: 15px;
    }

    .radio-option .desc {
        font-size: 14px;
        color: #6b7280;
    }

    /* Highlight selected */
    .radio-option input[type="radio"]:checked+.text {
        font-weight: 600;
    }

    .radio-option input[type="radio"]:checked:focus-visible {
        outline: 2px solid #4f46e5;
        outline-offset: 2px;
    }

    /* Background highlight */
    .radio-option input[type="radio"]:checked~.text .title {
        color: #111827;
    }

    .radio-option input[type="radio"]:checked~.text .desc {
        color: #374151;
    }

    .radio-option input[type="radio"]:checked {
        box-shadow: 0 0 0 3px #e0e7ff;
        border-radius: 50%;
    }

    .radio-option:has(input[type="radio"]:checked) {
        background: #eef2ff;
        border-left: 4px solid #4f46e5;
    }
</style>


<section class="section select-service-section">
    <div class="container">
        <div class="back-button-container" style="display: none;">
            <button id="step-back-btn" class="back-btn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
                Back
            </button>
        </div>

        <div class="select-service-container">
            <div data-tab="1"
                class="service-content service-tab {{ $selectedServices->contains(82) ? '' : 'active' }}">
                <div class="row">
                    <h3 class="service-content-title">Selected Service</h3>
                    @if (!$selectedServices->isEmpty())
                        <a href="{{ route('service_purchase.remove') }}" class="btn btn-outline danger">
                            Remove from cart
                        </a>
                    @endif
                </div>
                <div class="selected-service-container {{ $selectedServices->isNotEmpty() ? 'active' : '' }}">
                    @include('blocks.service_purchase.partials.selected_services', [
                        'services' => $selectedServices,
                    ])
                </div>
                {{-- Sub-services container moved to Tab 1 --}}
                <div class="sub-service-items-tab1">
                    @if ($selectedServices->isNotEmpty() && $selectedServices->first()->type == 'sub-service')
                        <h3 class="service-content-title mb-10 mt-5">Select Your Sub-Service</h3>
                        <div id="sub-services-container" class="child-services-container">
                            @foreach ($selectedServices as $service)
                                @if ($service->children && $service->children->isNotEmpty())
                                    <div class="service-group">
                                        <div class="child-services-list">
                                            @foreach ($service->children as $childService)
                                                <div class="child-service-item {{ isset($purchaseState['child_service']) && $purchaseState['child_service'] == $childService->id ? 'selected' : '' }}"
                                                    data-service-key="{{ $childService->id }}"
                                                    data-service-id="{{ $childService->id }}"
                                                    data-member-id="{{ is_array(GetTeamId($childService->id)) ? json_encode(GetTeamId($childService->id)) : GetTeamId($childService->id) }}"
                                                    data-parent-service-id="{{ $service->id }}">
                                                    <div class="service-details">
                                                        <span class="service-name">{{ $childService->name }}</span>

                                                    </div>
                                                    @if ($childService->description)
                                                        <p class="service-description">{{ $childService->description }}
                                                        </p>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endif
                </div>
                @if ($selectedServices->isNotEmpty())
                    <button class="btn-primary continue-btn">Continue</button>
                @else
                    <p class="empty-state">Please select a service to continue</p>
                    <a href="/immigration-services" class="btn-primary">Browse Services</a>
                @endif
            </div>

            <div data-tab="2"
                class="select-your-rcic service-tab {{ $selectedServices->contains(82) ? 'active' : '' }}">
                <div
                    class="service-tab-wrapper {{ $selectedServices->isNotEmpty() && !in_array($selectedServices->first()->id, [13, 14, 93, 97, 84, 94]) ? '' : 'no-sub-items' }}">
                    <div class="services-items">
                        <div class="">
                            <h3 class="service-content-title">Select Your
                                {{ $selectedServices->first()->title ?? 'RCIC Consultant' }}
                            </h3>
                            <div class="rcic-consultant-cards mt-10">
                                @foreach ($rcicMembers as $member)
                                    <div data-consultant-key="{{ $member->id }}"
                                        data-consultant-name="{{ $member->name }}" data-requires-meeting="true"
                                        data-service-id="{{ $member->service_id }}"
                                        class="rcic-consultant-card {{ ($purchaseState['consultants'] ?? null) == $member->id ? 'selected' : '' }} {{ $selectedServices->contains(82) && !$selectedServices->pluck('id')->contains($member->service_id) ? 'hidden' : '' }}">
                                        <div class="left"><img src="{{ $member->photo }}" alt="{{ $member->name }}">
                                        </div>
                                        <div class="right">
                                            <p class="user-name">{{ $member->name }}</p>
                                            @if ($member->experience)
                                                <p class="user-title">Experience:
                                                    {!! nl2br(Str::limit($member->experience, 300, '...')) !!}
                                                </p>
                                            @endif
                                            <p class="language">{!! nl2br($member->language) !!}</p>
                                            <p class="description">
                                                {!! nl2br(Str::limit($member->message, 300, '...')) !!}
                                                <button type="button" class="view-details-btn read-more-btn"
                                                    data-member-details='@json($member)'>
                                                    @if($member->id != 34)
                                                    View Details
                                                    <svg width="16px" height="16px" viewBox="0 0 24 24"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                            stroke-linejoin="round"></g>
                                                        <g id="SVGRepo_iconCarrier">
                                                            <path
                                                                d="M20 4L12 12M20 4V8.5M20 4H15.5M19 12.5V16.8C19 17.9201 19 18.4802 18.782 18.908C18.5903 19.2843 18.2843 19.5903 17.908 19.782C17.4802 20 16.9201 20 15.8 20H7.2C6.0799 20 5.51984 20 5.09202 19.782C4.71569 19.5903 4.40973 19.2843 4.21799 18.908C4 18.4802 4 17.9201 4 16.8V8.2C4 7.0799 4 6.51984 4.21799 6.09202C4.40973 5.71569 4.71569 5.40973 5.09202 5.21799C5.51984 5 6.07989 5 7.2 5H11.5"
                                                                stroke="#283AFF" stroke-width="2" stroke-linecap="round"
                                                                stroke-linejoin="round"></path>
                                                        </g>
                                                    </svg>
                                                    @endif
                                                </button>
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="sub-service-items">
                        @if ($selectedServices->isNotEmpty() && !in_array($selectedServices->first()->id, [13, 14, 93, 97, 84, 94]))

                            <h3 class="service-content-title mb-10">
                                {{ $selectedServices->isNotEmpty() && in_array($selectedServices->first()->id, [15, 16, 17, 74, 76]) ? 'Select Preferred Time Slot' : 'Select Your Sub-Service' }}
                            </h3>
                            <div class="empty-state-for-service">
                                @if ($selectedServices->isNotEmpty() && in_array($selectedServices->first()->id, [15, 16, 17, 74, 76]))
                                    <div id="calendar-container"
                                        class="calendar-wrapper {{ isset($purchaseState['consultants']) && !empty($purchaseState['consultants']) ? '' : 'hidden' }}">
                                        <!-- Calendar will be dynamically inserted here -->
                                    </div>
                                    <div id="selected-times-container"
                                        class="mt-4 {{ isset($purchaseState['meeting_times']) && !empty($purchaseState['meeting_times']) ? '' : 'hidden' }}">
                                        <h4 class="font-medium mb-2">Selected Times</h4>
                                        <div id="selected-times-list">
                                            @if (isset($purchaseState['meeting_times']) && !empty($purchaseState['meeting_times']))
                                                @foreach ($purchaseState['meeting_times'] as $consultantId => $meetingData)
                                                    <div class="meeting-confirmation"
                                                        data-consultant-id="{{ $consultantId }}"
                                                        data-consultant-time="{{ $meetingData['timeConsultant'] ?? '' }}">
                                                        <div class="meeting-confirmation-inner">
                                                            <div>
                                                                <p class="confirmation-title">Meeting Scheduled!</p>
                                                                <p class="confirmation-description">With
                                                                    <span>{{ $meetingData['name'] }}</span>
                                                                    <br>
                                                                    {{ $meetingData['time'] }} (your local
                                                                    time)
                                                                    <br>
                                                                    Consultant's time:
                                                                    {{ \Carbon\Carbon::parse($meetingData['timeConsultant'])->format('l, F j, Y \a\t h:i A T') }}
                                                                </p>

                                                            </div>
                                                            {{-- <button class="edit-meeting-btn">
                                                                Change time
                                                            </button> --}}
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @else
                                                <p class="empty-state">No meeting times selected yet.</p>
                                            @endif
                                        </div>
                                    </div>
                                @elseif ($selectedServices->isNotEmpty() && !in_array($selectedServices->first()->id, [15, 16, 17, 74, 76]))
                                    <div id="sub-services-container"
                                        class="child-services-container {{ $selectedServices->isNotEmpty() && isset($purchaseState['consultants']) ? '' : 'hidden' }}">

                                        @if ($selectedServices->isNotEmpty())
                                            @foreach ($selectedServices as $service)
                                                @if ($service->children && $service->children->isNotEmpty())
                                                    <div class="service-group">
                                                        <div class="child-services-list">
                                                            @foreach ($service->children as $childService)
                                                                <div class="child-service-item {{ isset($purchaseState['child_service']) && $purchaseState['child_service'] == $childService->id ? 'selected' : '' }}"
                                                                    data-service-key="{{ $childService->id }}"
                                                                    data-service-id="{{ $childService->id }}"
                                                                    data-member-id="{{ is_array(GetTeamId($childService->id)) ? json_encode(GetTeamId($childService->id)) : GetTeamId($childService->id) }}"
                                                                    data-parent-service-id="{{ $service->id }}"
                                                                    @if ($service->id != 26 && $service->id != 28 && $service->id != 13 && $service->id != 14) data-require-calender="true" @endif>
                                                                    <div class="service-details">
                                                                        <span
                                                                            class="service-name">{{ $childService->name }}</span>
                                                                        <span
                                                                            class="service-price">${{ number_format($childService->price, 2) }}</span>
                                                                    </div>
                                                                    @if ($childService->description)
                                                                        <p class="service-description">
                                                                            {{ $childService->description }}</p>
                                                                    @endif
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @endif
                                            @endforeach
                                        @else
                                            <p class="empty-state">Select a consultant to view available sub-services.
                                            </p>
                                        @endif
                                    </div>
                                @endif
                                <div class="empty-text">Please select a RCIC first to continue.</div>
                            </div>
                        @endif

                        {{-- @if ($selectedServices->isNotEmpty() && in_array($selectedServices->first()->id, [84,93,97])) --}}
                            <a href="/immigration-services" class="btn-primary others-btn hidden">Check Other Services</a>
                        {{-- @else --}}
                            <button disabled
                                class="btn-primary continue-btn {{ $selectedServices->isNotEmpty() && in_array($selectedServices->first()->id, [15, 16, 17, 74, 76]) ? 'hidden' : '' }}">Continue</button>
                        {{-- @endif --}}


                        <button
                            class="btn-primary save-time-btn  {{ $selectedServices->isNotEmpty() && in_array($selectedServices->first()->id, [15, 16, 17, 74, 76]) ? '' : 'hidden' }}"
                            id="save-slot-btn-tab2" disabled>Save time slot</button>
                    </div>
                </div>
            </div>

            <div data-tab="3" class="time-availability service-tab">
                <div class="flex justify-center gap-4">
                    <div
                        class="{{ $selectedServices->isNotEmpty() && $selectedServices->first()->id != 26 ? 'w-50' : 'w-70' }}">
                        <h3 class="service-content-title mb-10">Selected Consultant & Services</h3>
                        <div class="selected-services">
                            <div
                                class="selected-rcic-info {{ isset($purchaseState['consultants']) ? '' : 'hidden' }}">
                                <p class="font-semibold">Consultant: <span
                                        class="consultant-name">{{ $purchaseState['consultantsname'] ?? 'Not selected' }}</span>
                                </p>
                            </div>
                            <div class="child-services-container">
                                @if ($selectedServices->isNotEmpty())
                                    @foreach ($selectedServices as $service)
                                        @if ($service->children && $service->children->isNotEmpty())
                                            <div class="service-group">
                                                <div class="child-services-list">
                                                    @foreach ($service->children as $childService)
                                                        <div class="child-service-item {{ isset($purchaseState['child_service']) && $purchaseState['child_service'] == $childService->id ? 'selected' : '' }}"
                                                            data-service-key="{{ $childService->id }}"
                                                            data-service-id="{{ $childService->id }}">
                                                            <div class="service-details">
                                                                <span
                                                                    class="service-name">{{ $childService->name }}</span>
                                                                <span
                                                                    class="service-price">${{ number_format($childService->price, 2) }}</span>
                                                            </div>
                                                            @if ($childService->description)
                                                                <p class="service-description">
                                                                    {{ $childService->description }}</p>
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                @else
                                    <div class="empty-state">
                                        <p>No services selected. Please go back and choose a service to continue.</p>
                                        <button class="btn-primary"
                                            onclick="document.querySelector('#step-back-btn').click()">Go Back</button>
                                    </div>
                                @endif
                            </div>
                        </div>
                        @if ($selectedServices->isNotEmpty() && $selectedServices->first()->id == 26)
                            <button class="btn-primary continue-btn ">Continue</button>
                        @endif

                    </div>
                    @if ($selectedServices->isNotEmpty() && $selectedServices->first()->id != 26)
                        <div class="w-50">

                            @if (in_array($selectedServices->first()->id, [13, 14, 93, 97, 15, 16, 17, 28, 74, 76]))
                                <h3 class="service-content-title mb-10">
                                    {{ $selectedServices->first()->name }} Details
                                </h3>
                            @endif

                            @if ($selectedServices->first()->id == 13)
                                <div id="dependency-field-13" class="dependency-field">
                                    <h5 class="mt-4 mb-2">Personal Information</h5>
                                    <div>
                                        <label>First Name <span class="required-asterisk">*</span></label>
                                        <input type="text" class="form-control" name="service_13_first_name"
                                            value="{{ $purchaseState['service_13']['first_name'] ?? '' }}" required>
                                    </div>
                                    <div>
                                        <label>Last Name <span class="required-asterisk">*</span></label>
                                        <input type="text" class="form-control" name="service_13_last_name"
                                            value="{{ $purchaseState['service_13']['last_name'] ?? '' }}" required>
                                    </div>

                                    <div>
                                        <label>Email Address <span class="required-asterisk">*</span></label>
                                        <input type="email" class="form-control" name="service_13_email"
                                            value="{{ $purchaseState['email'] ?? '' }}"
                                            placeholder="Enter your email address" required>
                                    </div>

                                    <div class="input-field">
                                        <label for="selected-code">Contact Number</label>
                                        <div class="phone-input-container">
                                            <div class="flag-dropdown" id="flag-dropdown">
                                                <div id="selected-flag" class="flag"
                                                    style="background-image: url('https://flagcdn.com/w40/ca.png');">
                                                </div>
                                                <div class="arrow">
                                                    <svg width="20" height="20" viewBox="0 0 20 20"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <g clip-path="url(#clip0_1379_14284)">
                                                            <path d="M16.25 7.5L10 13.75L3.75 7.5" stroke="#1F2937"
                                                                stroke-width="1.5" stroke-linecap="round"
                                                                stroke-linejoin="round"></path>
                                                        </g>
                                                        <defs>
                                                            <clipPath id="clip0_1379_14284">
                                                                <rect width="20" height="20" fill="white">
                                                                </rect>
                                                            </clipPath>
                                                        </defs>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div id="selected-code" class="country-code">+1</div>
                                            <input autocomplete="off" class="phone-input" name="service_13_phone"
                                                type="number" min="0"
                                                value="{{ $purchaseState['service_13']['phone'] ?? '' }}"
                                                placeholder="Your phone number" required>
                                            <div id="country-dropdown" class="country-dropdown-menu"></div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="input-field">
                                        <label for="service_13_date">Date of Arrival </label>
                                        <input class="form-control" type="text" placeholder="Select date"
                                            autocomplete="off" name="service_13_date"
                                            value="{{ $purchaseState['service_13']['date'] ?? '' }}">
                                        <svg class="date-icon" width="21" height="20" viewBox="0 0 21 20"
                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#clip0_1433_23590)">
                                                <path
                                                    d="M16.75 3.125H4.25C3.90482 3.125 3.625 3.40482 3.625 3.75V16.25C3.625 16.5952 3.90482 16.875 4.25 16.875H16.75C17.0952 16.875 17.375 16.5952 17.375 16.25V3.75C17.375 3.40482 17.0952 3.125 16.75 3.125Z"
                                                    stroke="#242424" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path d="M14.25 1.875V4.375" stroke="#242424" stroke-width="1.5"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M6.75 1.875V4.375" stroke="#242424" stroke-width="1.5"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M3.625 6.875H17.375" stroke="#242424" stroke-width="1.5"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_1433_23590">
                                                    <rect width="20" height="20" fill="white"
                                                        transform="translate(0.5)" />
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </div>
                                    <div>
                                        <label>Number of passengers</label>
                                        <input type="number" class="form-control" name="service_13_passengers"
                                            value="{{ $purchaseState['service_13']['passengers'] ?? '' }}">
                                    </div>
                                    <div>
                                        <label>Number of main luggage</label>
                                        <input type="number" class="form-control" name="service_13_main_luggage"
                                            value="{{ $purchaseState['service_13']['main_luggage'] ?? '' }}">
                                    </div>
                                    <div>
                                        <label>Number of cabin luggage</label>
                                        <input type="number" class="form-control" name="service_13_cabin_luggage"
                                            value="{{ $purchaseState['service_13']['cabin_luggage'] ?? '' }}">
                                    </div>
                                    <div class="input-field form-group select-wrapper">
                                        <label>Any minor needs car seat</label>
                                        <select class="form-control form-select" name="service_13_minor_car_seat"
                                            onchange="toggleConditionalInput(this, 'service_13_minor_car_seat_number_container')">
                                            <option value="no"
                                                {{ isset($purchaseState['service_13']['minor_car_seat']) && $purchaseState['service_13']['minor_car_seat'] == 'no' ? 'selected' : '' }}>
                                                No
                                            </option>
                                            <option value="yes"
                                                {{ isset($purchaseState['service_13']['minor_car_seat']) && $purchaseState['service_13']['minor_car_seat'] == 'yes' ? 'selected' : '' }}>
                                                Yes
                                            </option>
                                        </select>
                                    </div>
                                    <div id="service_13_minor_car_seat_number_container"
                                        style="display: {{ isset($purchaseState['service_13']['minor_car_seat']) && $purchaseState['service_13']['minor_car_seat'] == 'yes' ? 'block' : 'none' }};">
                                        <label>Number of car seats</label>
                                        <input type="number" class="form-control"
                                            name="service_13_minor_car_seat_number"
                                            value="{{ $purchaseState['service_13']['minor_car_seat_number'] ?? '' }}">
                                    </div>
                                    <div class="input-field form-group select-wrapper">
                                        <label>Any passenger disability</label>
                                        <select class="form-control form-select"
                                            name="service_13_passenger_disability"
                                            onchange="toggleConditionalInput(this, 'service_13_passenger_disability_number_container')">
                                            <option value="no"
                                                {{ isset($purchaseState['service_13']['passenger_disability']) && $purchaseState['service_13']['passenger_disability'] == 'no' ? 'selected' : '' }}>
                                                No</option>
                                            <option value="yes"
                                                {{ isset($purchaseState['service_13']['passenger_disability']) && $purchaseState['service_13']['passenger_disability'] == 'yes' ? 'selected' : '' }}>
                                                Yes</option>
                                        </select>
                                    </div>
                                    <div id="service_13_passenger_disability_number_container"
                                        style="display: {{ isset($purchaseState['service_13']['passenger_disability']) && $purchaseState['service_13']['passenger_disability'] == 'yes' ? 'block' : 'none' }};">
                                        <label>Number of passengers with disability</label>
                                        <input type="number" class="form-control"
                                            name="service_13_passenger_disability_number"
                                            value="{{ $purchaseState['service_13']['passenger_disability_number'] ?? '' }}">
                                    </div>
                                    <div class="input-field form-group select-wrapper">
                                        <label>Arrival or Departure</label>
                                        <select class="form-control form-select" name="service_13_arrival_departure">
                                            <option value="arrival"
                                                {{ isset($purchaseState['service_13']['arrival_departure']) && $purchaseState['service_13']['arrival_departure'] == 'arrival' ? 'selected' : '' }}>
                                                Arrival</option>
                                            <option value="departure"
                                                {{ isset($purchaseState['service_13']['arrival_departure']) && $purchaseState['service_13']['arrival_departure'] == 'departure' ? 'selected' : '' }}>
                                                Departure</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label>Airlines</label>
                                        <input type="text" class="form-control" name="service_13_airlines"
                                            value="{{ $purchaseState['service_13']['airlines'] ?? '' }}">
                                    </div>
                                    <div>
                                        <label>Flight number</label>
                                        <input type="text" class="form-control" name="service_13_flight_number"
                                            value="{{ $purchaseState['service_13']['flight_number'] ?? '' }}">
                                    </div>
                                    <div class="input-field form-group select-wrapper">
                                        <label>Will the passenger have mobile access</label>
                                        <select class="form-control form-select" name="service_13_mobile_access"
                                            onchange="toggleConditionalInput(this, 'service_13_mobile_access_number_container')">
                                            <option value="no"
                                                {{ isset($purchaseState['service_13']['mobile_access']) && $purchaseState['service_13']['mobile_access'] == 'no' ? 'selected' : '' }}>
                                                No
                                            </option>
                                            <option value="yes"
                                                {{ isset($purchaseState['service_13']['mobile_access']) && $purchaseState['service_13']['mobile_access'] == 'yes' ? 'selected' : '' }}>
                                                Yes
                                            </option>
                                        </select>
                                    </div>
                                    <div id="service_13_mobile_access_number_container"
                                        style="display: {{ isset($purchaseState['service_13']['mobile_access']) && $purchaseState['service_13']['mobile_access'] == 'yes' ? 'block' : 'none' }};">
                                        <label>Passenger's mobile number</label>
                                        <input type="text" class="form-control"
                                            name="service_13_mobile_access_number"
                                            value="{{ $purchaseState['service_13']['mobile_access_number'] ?? '' }}">
                                    </div>
                                    <div class="upload-box">
                                        <label class="upload-label">Attachment</label>

                                        <div class="upload-container">
                                            <label for="file-upload" class="upload-btn">Upload</label>
                                            <input id="file-upload" class="custom-file-input" type="file"
                                                name="service_13_attachment" accept=".jpg,.png" hidden>
                                            <span class="file-name">No file chosen</span>
                                        </div>

                                        <small class="upload-note">Maximum File Size: 2 Mb (Jpg, Png)</small>
                                    </div>

                                    <div>
                                        <label>Additional Information</label>
                                        <textarea class="form-control word-limit" name="service_13_additional_info"
                                            placeholder="Brief additional info (max 50 words)">{{ $purchaseState['service_13']['additional_info'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            @elseif ($selectedServices->first()->id == 15)
                                <div id="dependency-field-15" class="dependency-field">
                                    <div>
                                        <label>First Name <span class="required-asterisk">*</span></label>
                                        <input type="text" class="form-control" name="service_15_first_name"
                                            value="{{ $purchaseState['service_15']['first_name'] ?? '' }}" required>
                                    </div>
                                    <div>
                                        <label>Last Name <span class="required-asterisk">*</span></label>
                                        <input type="text" class="form-control" name="service_15_last_name"
                                            value="{{ $purchaseState['service_15']['last_name'] ?? '' }}" required>
                                    </div>

                                    <div>
                                        <label>Current Address <span class="required-asterisk">*</span></label>
                                        <textarea class="form-control" name="service_15_address" required>{{ $purchaseState['service_15']['address'] ?? '' }}</textarea>
                                    </div>
                                    <div class="input-field">
                                        <label for="selected-code">Contact Number <span
                                                class="required-asterisk">*</span></label>
                                        <div class="phone-input-container">
                                            <div class="flag-dropdown" id="flag-dropdown">
                                                <div id="selected-flag" class="flag"
                                                    style="background-image: url('https://flagcdn.com/w40/ca.png');">
                                                </div>
                                                <div class="arrow">
                                                    <svg width="20" height="20" viewBox="0 0 20 20"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <g clip-path="url(#clip0_1379_14284)">
                                                            <path d="M16.25 7.5L10 13.75L3.75 7.5" stroke="#1F2937"
                                                                stroke-width="1.5" stroke-linecap="round"
                                                                stroke-linejoin="round"></path>
                                                        </g>
                                                        <defs>
                                                            <clipPath id="clip0_1379_14284">
                                                                <rect width="20" height="20" fill="white">
                                                                </rect>
                                                            </clipPath>
                                                        </defs>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div id="selected-code" class="country-code">+1</div>
                                            <input autocomplete="off" class="phone-input" name="service_15_phone"
                                                type="number" min="0"
                                                value="{{ $purchaseState['service_15']['phone'] ?? '' }}"
                                                placeholder="Your phone number" required>
                                            <div id="country-dropdown" class="country-dropdown-menu"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <label>Email Address <span class="required-asterisk">*</span></label>
                                        <input type="email" class="form-control" name="service_15_email"
                                            value="{{ $purchaseState['service_15']['email'] ?? '' }}" required>
                                    </div>
                                    <div class="input-field form-group select-wrapper">
                                        <label>Current Immigration Status </label>
                                        <div class="form-group select-wrapper ">
                                            <select class="form-control form-select"
                                                name="service_15_immigration_status" required>
                                                <option value="" disabled
                                                    {{ !isset($purchaseState['service_15']['immigration_status']) ? 'selected' : '' }}>
                                                    Select Status
                                                </option>
                                                <option value="student"
                                                    {{ ($purchaseState['service_15']['immigration_status'] ?? '') === 'student' ? 'selected' : '' }}>
                                                    Student</option>
                                                <option value="worker"
                                                    {{ ($purchaseState['service_15']['immigration_status'] ?? '') === 'worker' ? 'selected' : '' }}>
                                                    Worker</option>
                                                <option value="visitor"
                                                    {{ ($purchaseState['service_15']['immigration_status'] ?? '') === 'visitor' ? 'selected' : '' }}>
                                                    Visitor</option>
                                                <option value="permanent_resident"
                                                    {{ ($purchaseState['service_15']['immigration_status'] ?? '') === 'permanent_resident' ? 'selected' : '' }}>
                                                    Permanent Resident</option>
                                                <option value="citizen"
                                                    {{ ($purchaseState['service_15']['immigration_status'] ?? '') === 'citizen' ? 'selected' : '' }}>
                                                    Citizen</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div>
                                        <label>Additional Information </label>
                                        <textarea class="form-control" name="service_15_additional_info" placeholder="Brief additional info (max 50 words)">{{ $purchaseState['service_15']['additional_info'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            @elseif ($selectedServices->first()->id == 74 || $selectedServices->first()->id == 76)
                                <div id="dependency-field-{{ $selectedServices->first()->id }}"
                                    class="dependency-field">
                                    <div>
                                        <label>Select a Service <span class="required-asterisk">*</span></label>
                                        {{-- <div class="form-group select-wrapper">
                                            <select class="form-control form-select"
                                                name="service_{{ $selectedServices->first()->id }}_child" required>
                                                <option value="" disabled {{ !isset($purchaseState['service_' . $selectedServices->first()->id]['child']) ? 'selected' : '' }}>
                                                    Select Service
                                                </option>
                                                @foreach (SubServices($selectedServices->first()->id) as $sub_service)
                                                    <option value="{{ $sub_service }}" {{ ($purchaseState['service_' . $selectedServices->first()->id]['child'] ?? '') === (string) $sub_service ? 'selected' : '' }}>
                                                        {{ \App\Models\Service::find($sub_service)->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div> --}}
                                        <div class="radio-group">
                                            @foreach (SubServices($selectedServices->first()->id) as $sub_service)
                                                <label class="radio-option">
                                                    <input type="radio"
                                                        name="service_{{ $selectedServices->first()->id }}_service"
                                                        value="{{ \App\Models\Service::find($sub_service)->name }}"
                                                        {{ $loop->first ? 'checked' : '' }} required>
                                                    <div class="text">
                                                        <span
                                                            class="title">{{ \App\Models\Service::find($sub_service)->name }}</span>
                                                        <span
                                                            class="desc">{{ \App\Models\Service::find($sub_service)->description }}</span>
                                                    </div>
                                                </label>
                                            @endforeach
                                        </div>
                                        <label>First Name <span class="required-asterisk">*</span></label>
                                        <input type="text" class="form-control"
                                            name="service_{{ $selectedServices->first()->id }}_first_name"
                                            value="{{ $purchaseState['service_' . $selectedServices->first()->id]['first_name'] ?? '' }}"
                                            required>
                                    </div>
                                    <div>
                                        <label>Last Name <span class="required-asterisk">*</span></label>
                                        <input type="text" class="form-control"
                                            name="service_{{ $selectedServices->first()->id }}_last_name"
                                            value="{{ $purchaseState['service_' . $selectedServices->first()->id]['last_name'] ?? '' }}"
                                            required>
                                    </div>


                                    <div class="input-field">
                                        <label for="selected-code">Contact Number <span
                                                class="required-asterisk">*</span></label>
                                        <div class="phone-input-container">
                                            <div class="flag-dropdown" id="flag-dropdown">
                                                <div id="selected-flag" class="flag"
                                                    style="background-image: url('https://flagcdn.com/w40/ca.png');">
                                                </div>
                                                <div class="arrow">
                                                    <svg width="20" height="20" viewBox="0 0 20 20"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <g clip-path="url(#clip0_1379_14284)">
                                                            <path d="M16.25 7.5L10 13.75L3.75 7.5" stroke="#1F2937"
                                                                stroke-width="1.5" stroke-linecap="round"
                                                                stroke-linejoin="round"></path>
                                                        </g>
                                                        <defs>
                                                            <clipPath id="clip0_1379_14284">
                                                                <rect width="20" height="20" fill="white">
                                                                </rect>
                                                            </clipPath>
                                                        </defs>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div id="selected-code" class="country-code">+1</div>
                                            <input autocomplete="off" class="phone-input"
                                                name="service_{{ $selectedServices->first()->id }}_phone"
                                                type="number" min="0"
                                                value="{{ $purchaseState['service_' . $selectedServices->first()->id]['phone'] ?? '' }}"
                                                placeholder="Your phone number" required>
                                            <div id="country-dropdown" class="country-dropdown-menu"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <label>Email Address <span class="required-asterisk">*</span></label>
                                        <input type="email" class="form-control"
                                            name="service_{{ $selectedServices->first()->id }}_email"
                                            value="{{ $purchaseState['service_' . $selectedServices->first()->id]['email'] ?? '' }}"
                                            required>
                                    </div>

                                    <div>
                                        <label>Additional Information </label>
                                        <textarea class="form-control" name="service_{{ $selectedServices->first()->id }}_additional_info"
                                            placeholder="Brief additional info (max 50 words)">{{ $purchaseState['service_' . $selectedServices->first()->id]['additional_info'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            @elseif ($selectedServices->first()->id == 16)
                                <div id="dependency-field-16" class="dependency-field">

                                    <h5 class="mt-4 mb-3">Personal Information</h5>

                                    <div>
                                        <label>First Name <span class="required-asterisk">*</span></label>
                                        <input type="text" class="form-control" name="service_16_first_name"
                                            value="{{ $purchaseState['service_16']['first_name'] ?? '' }}" required>
                                    </div>

                                    <div>
                                        <label>Last Name <span class="required-asterisk">*</span></label>
                                        <input type="text" class="form-control" name="service_16_last_name"
                                            value="{{ $purchaseState['service_16']['last_name'] ?? '' }}" required>
                                    </div>
                                    <div class="input-field">
                                        <label for="service_16_dob">Date of Birth</label>
                                        <input class="form-control" type="text" placeholder="Select date"
                                            autocomplete="off" name="service_16_dob"
                                            value="{{ $purchaseState['service_16']['dob'] ?? '' }}">
                                        <svg class="date-icon" width="21" height="20" viewBox="0 0 21 20"
                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#clip0_1433_23590)">
                                                <path
                                                    d="M16.75 3.125H4.25C3.90482 3.125 3.625 3.40482 3.625 3.75V16.25C3.625 16.5952 3.90482 16.875 4.25 16.875H16.75C17.0952 16.875 17.375 16.5952 17.375 16.25V3.75C17.375 3.40482 17.0952 3.125 16.75 3.125Z"
                                                    stroke="#242424" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round"></path>
                                                <path d="M14.25 1.875V4.375" stroke="#242424" stroke-width="1.5"
                                                    stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M6.75 1.875V4.375" stroke="#242424" stroke-width="1.5"
                                                    stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M3.625 6.875H17.375" stroke="#242424" stroke-width="1.5"
                                                    stroke-linecap="round" stroke-linejoin="round"></path>
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_1433_23590">
                                                    <rect width="20" height="20" fill="white"
                                                        transform="translate(0.5)"></rect>
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </div>
                                    <div class="input-field form-group select-wrapper">
                                        <label>Gender</label>
                                        <select class="form-control form-select" name="service_16_gender">
                                            <option value="male"
                                                {{ isset($purchaseState['service_16']['gender']) && $purchaseState['service_16']['gender'] == 'male' ? 'selected' : '' }}>
                                                Male
                                            </option>
                                            <option value="female"
                                                {{ isset($purchaseState['service_16']['gender']) && $purchaseState['service_16']['gender'] == 'female' ? 'selected' : '' }}>
                                                Female
                                            </option>
                                            <option value="other"
                                                {{ isset($purchaseState['service_16']['gender']) && $purchaseState['service_16']['gender'] == 'other' ? 'selected' : '' }}>
                                                Other
                                            </option>
                                        </select>
                                    </div>

                                    <div>
                                        <label>Current Address <span class="required-asterisk">*</span></label>
                                        <textarea class="form-control" name="service_16_address" required>{{ $purchaseState['service_16']['address'] ?? '' }}</textarea>
                                    </div>

                                    <div class="input-field">
                                        <label for="selected-code">Contact Number</label>
                                        <div class="phone-input-container">
                                            <div class="flag-dropdown" id="flag-dropdown">
                                                <div id="selected-flag" class="flag"
                                                    style="background-image: url('https://flagcdn.com/w40/ca.png');">
                                                </div>
                                                <div class="arrow">
                                                    <svg width="20" height="20" viewBox="0 0 20 20"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <g clip-path="url(#clip0_1379_14284)">
                                                            <path d="M16.25 7.5L10 13.75L3.75 7.5" stroke="#1F2937"
                                                                stroke-width="1.5" stroke-linecap="round"
                                                                stroke-linejoin="round"></path>
                                                        </g>
                                                        <defs>
                                                            <clipPath id="clip0_1379_14284">
                                                                <rect width="20" height="20" fill="white">
                                                                </rect>
                                                            </clipPath>
                                                        </defs>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div id="selected-code" class="country-code">+1</div>
                                            <input autocomplete="off" class="phone-input" name="service_16_phone"
                                                type="number" min="0"
                                                value="{{ $purchaseState['service_16']['phone'] ?? '' }}"
                                                placeholder="Your phone number" required>
                                            <div id="country-dropdown" class="country-dropdown-menu"></div>
                                        </div>
                                    </div>

                                    <div>
                                        <label>Email Address <span class="required-asterisk">*</span></label>
                                        <input type="email" class="form-control" name="service_16_email"
                                            value="{{ $purchaseState['service_16']['email'] ?? '' }}" required>
                                    </div>


                                    <h5 class="mt-4 mb-3">Insurance Requirements</h5>

                                    <div class="input-field form-group select-wrapper">
                                        <label>Insurance Type Required</label>
                                        <div class="form-group select-wrapper ">
                                            <select class="form-control form-select" name="service_16_insurance_type"
                                                required>
                                                <option value="" disabled
                                                    {{ !isset($purchaseState['service_16']['insurance_type']) ? 'selected' : '' }}>
                                                    Select Insurance Type</option>
                                                <option value="home"
                                                    {{ ($purchaseState['service_16']['insurance_type'] ?? '') === 'home' ? 'selected' : '' }}>
                                                    Home</option>
                                                <option value="tenant"
                                                    {{ ($purchaseState['service_16']['insurance_type'] ?? '') === 'tenant' ? 'selected' : '' }}>
                                                    Tenant</option>
                                                <option value="auto"
                                                    {{ ($purchaseState['service_16']['insurance_type'] ?? '') === 'auto' ? 'selected' : '' }}>
                                                    Auto</option>
                                                <option value="life"
                                                    {{ ($purchaseState['service_16']['insurance_type'] ?? '') === 'life' ? 'selected' : '' }}>
                                                    Life</option>
                                                <option value="travel"
                                                    {{ ($purchaseState['service_16']['insurance_type'] ?? '') === 'travel' ? 'selected' : '' }}>
                                                    Travel</option>
                                                <option value="super_visa_parents"
                                                    {{ ($purchaseState['service_16']['insurance_type'] ?? '') === 'super_visa_parents' ? 'selected' : '' }}>
                                                    Super visa parents</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="input-field">
                                        <label for="service_16_date_of_requirement">Date of requirement</label>
                                        <input class="form-control" type="text" placeholder="Select date"
                                            autocomplete="off" name="service_16_date_of_requirement"
                                            value="{{ $purchaseState['service_16']['date_of_requirement'] ?? '' }}">
                                        <svg class="date-icon" width="21" height="20" viewBox="0 0 21 20"
                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <g clip-path="url(#clip0_1433_23590)">
                                                <path
                                                    d="M16.75 3.125H4.25C3.90482 3.125 3.625 3.40482 3.625 3.75V16.25C3.625 16.5952 3.90482 16.875 4.25 16.875H16.75C17.0952 16.875 17.375 16.5952 17.375 16.25V3.75C17.375 3.40482 17.0952 3.125 16.75 3.125Z"
                                                    stroke="#242424" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round"></path>
                                                <path d="M14.25 1.875V4.375" stroke="#242424" stroke-width="1.5"
                                                    stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M6.75 1.875V4.375" stroke="#242424" stroke-width="1.5"
                                                    stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M3.625 6.875H17.375" stroke="#242424" stroke-width="1.5"
                                                    stroke-linecap="round" stroke-linejoin="round"></path>
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_1433_23590">
                                                    <rect width="20" height="20" fill="white"
                                                        transform="translate(0.5)"></rect>
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </div>
                                    <div class="input-field form-group select-wrapper">
                                        <label>Immigration status</label>
                                        <select class="form-control form-select" name="service_16_immigration_status">
                                            <option value="canadian_citizen"
                                                {{ isset($purchaseState['service_16']['immigration_status']) && $purchaseState['service_16']['immigration_status'] == 'canadian_citizen' ? 'selected' : '' }}>
                                                Canadian Citizen</option>
                                            <option value="pr"
                                                {{ isset($purchaseState['service_16']['immigration_status']) && $purchaseState['service_16']['immigration_status'] == 'pr' ? 'selected' : '' }}>
                                                PR</option>
                                            <option value="work_permit"
                                                {{ isset($purchaseState['service_16']['immigration_status']) && $purchaseState['service_16']['immigration_status'] == 'work_permit' ? 'selected' : '' }}>
                                                Work permit</option>
                                            <option value="student"
                                                {{ isset($purchaseState['service_16']['immigration_status']) && $purchaseState['service_16']['immigration_status'] == 'student' ? 'selected' : '' }}>
                                                Student</option>
                                            <option value="tourist"
                                                {{ isset($purchaseState['service_16']['immigration_status']) && $purchaseState['service_16']['immigration_status'] == 'tourist' ? 'selected' : '' }}>
                                                Tourist</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label>Additional Information</label>
                                        <textarea class="form-control word-limit" name="service_16_additional_info"
                                            placeholder="Brief additional info (max 50 words)">{{ $purchaseState['service_16']['additional_info'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            @elseif ($selectedServices->first()->id == 17)
                                <div id="dependency-field-17" class="dependency-field">

                                    <h5 class="mt-4 mb-3">Personal Information</h5>

                                    <div>
                                        <label>First Name <span class="required-asterisk">*</span></label>
                                        <input type="text" class="form-control" name="service_17_first_name"
                                            value="{{ $purchaseState['service_17']['first_name'] ?? '' }}" required>
                                    </div>

                                    <div>
                                        <label>Last Name <span class="required-asterisk">*</span></label>
                                        <input type="text" class="form-control" name="service_17_last_name"
                                            value="{{ $purchaseState['service_17']['last_name'] ?? '' }}" required>
                                    </div>

                                    <div class="input-field">
                                        <label for="selected-code">Contact Number</label>
                                        <div class="phone-input-container">
                                            <div class="flag-dropdown" id="flag-dropdown">
                                                <div id="selected-flag" class="flag"
                                                    style="background-image: url('https://flagcdn.com/w40/ca.png');">
                                                </div>
                                                <div class="arrow">
                                                    <svg width="20" height="20" viewBox="0 0 20 20"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <g clip-path="url(#clip0_1379_14284)">
                                                            <path d="M16.25 7.5L10 13.75L3.75 7.5" stroke="#1F2937"
                                                                stroke-width="1.5" stroke-linecap="round"
                                                                stroke-linejoin="round"></path>
                                                        </g>
                                                        <defs>
                                                            <clipPath id="clip0_1379_14284">
                                                                <rect width="20" height="20" fill="white">
                                                                </rect>
                                                            </clipPath>
                                                        </defs>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div id="selected-code" class="country-code">+1</div>
                                            <input autocomplete="off" class="phone-input" name="service_17_phone"
                                                type="number"
                                                value="{{ $purchaseState['service_17']['phone'] ?? '' }}"
                                                min="0" placeholder="Your phone number" required>
                                            <div id="country-dropdown" class="country-dropdown-menu"></div>
                                        </div>
                                    </div>

                                    <div>
                                        <label>Email Address <span class="required-asterisk">*</span></label>
                                        <input type="email" class="form-control" name="service_17_email"
                                            value="{{ $purchaseState['service_17']['email'] ?? '' }}" required>
                                    </div>

                                    <h5 class="mt-4 mb-3">Location & Property Details</h5>

                                    <div>
                                        <label for="service_17_property_type">Type of service <span
                                                class="required-asterisk">*</span></label>
                                        <div class="form-group select-wrapper ">
                                            <select class="form-control form-select" name="service_17_property_type"
                                                id="service_17_property_type" required>
                                                <option value="" disabled
                                                    {{ !isset($purchaseState['service_17']['property_type']) ? 'selected' : '' }}>
                                                    Select Property Type</option>
                                                <option value="rent"
                                                    {{ ($purchaseState['service_17']['property_type'] ?? '') === 'rent' ? 'selected' : '' }}>
                                                    Rent</option>
                                                <option value="buy"
                                                    {{ ($purchaseState['service_17']['property_type'] ?? '') === 'buy' ? 'selected' : '' }}>
                                                    Buy</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div id="rent-fields"
                                        style="display: {{ ($purchaseState['service_17']['property_type'] ?? '') === 'rent' ? 'block' : 'none' }};">
                                        <div>
                                            <label>Number of bedrooms</label>
                                            <select class="form-control form-select" name="service_17_rent_bedrooms">
                                                <option value="1">1</option>
                                                <option value="2">2</option>
                                                <option value="3">3</option>
                                                <option value="4">4</option>
                                                <option value="5+">5+</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label>Number of family members</label>
                                            <input type="number" class="form-control"
                                                name="service_17_rent_family_members"
                                                value="{{ $purchaseState['service_17']['rent_family_members'] ?? '' }}">
                                        </div>
                                        <div class="input-field select-wrapper">
                                            <label>Occupations</label>
                                            <select class="form-control form-select"
                                                name="service_17_rent_occupations">
                                                <option value="employed">Employed</option>
                                                <option value="unemployed">Unemployed</option>
                                                <option value="self_employed">Self employed</option>
                                            </select>
                                        </div>
                                        <div class="input-field select-wrapper">
                                            <label>Immigration status</label>
                                            <select class="form-control form-select"
                                                name="service_17_rent_immigration_status">
                                                <option value="citizen">Citizen</option>
                                                <option value="pr">PR</option>
                                                <option value="work_permit">Work permit</option>
                                                <option value="student">Student</option>
                                                <option value="others">Others</option>
                                            </select>
                                        </div>
                                        <div class="input-field select-wrapper">
                                            <label>Number of bathrooms</label>
                                            <select class="form-control form-select" name="service_17_rent_bathrooms">
                                                <option value="1">1</option>
                                                <option value="2">2</option>
                                                <option value="3">3</option>
                                                <option value="4+">4+</option>
                                            </select>
                                        </div>
                                        <div class="input-field select-wrapper">
                                            <label>Garage</label>
                                            <select class="form-control form-select" name="service_17_rent_garage">
                                                <option value="yes">Yes</option>
                                                <option value="no">No</option>
                                            </select>
                                        </div>
                                        <div class="input-field select-wrapper">
                                            <label>Building type</label>
                                            <select class="form-control form-select"
                                                name="service_17_rent_building_type">
                                                <option value="condo">Condo</option>
                                                <option value="semi_detached">Semi Detached</option>
                                                <option value="detached">Detached</option>
                                                <option value="town_house">Town house</option>
                                            </select>
                                        </div>
                                        <div class="input-field">
                                            <label>Province</label>
                                            <input type="text" class="form-control"
                                                name="service_17_rent_province"
                                                value="{{ $purchaseState['service_17']['rent_province'] ?? '' }}">
                                        </div>
                                        <div class="input-field">
                                            <label>City</label>
                                            <input type="text" class="form-control" name="service_17_rent_city"
                                                value="{{ $purchaseState['service_17']['rent_city'] ?? '' }}">
                                        </div>
                                        <div class="input-field select-wrapper">
                                            <label>Price range</label>
                                            <select class="form-control form-select"
                                                name="service_17_rent_price_range">
                                                <option value="1500-2500">1500-2500</option>
                                                <option value="2600-3500">2600-3500</option>
                                                <option value="3600+">3600 and above</option>
                                            </select>
                                        </div>
                                        <div class="input-field">
                                            <label>Date (Year/Month)</label>
                                            <input type="text" class="form-control" name="service_17_rent_date"
                                                placeholder="YYYY-MM"
                                                value="{{ $purchaseState['service_17']['rent_date'] ?? '' }}">
                                        </div>
                                    </div>

                                    <div id="buy-fields"
                                        style="display: {{ ($purchaseState['service_17']['property_type'] ?? '') === 'buy' ? 'block' : 'none' }};">
                                        <div class="input-field select-wrapper">
                                            <label>Number of bedrooms</label>
                                            <select class="form-control form-select" name="service_17_buy_bedrooms">
                                                <option value="1">1</option>
                                                <option value="2">2</option>
                                                <option value="3">3</option>
                                                <option value="4">4</option>
                                                <option value="5+">5+</option>
                                            </select>
                                        </div>
                                        <div class="input-field">
                                            <label>Number of family members</label>
                                            <input type="number" class="form-control"
                                                name="service_17_buy_family_members"
                                                value="{{ $purchaseState['service_17']['buy_family_members'] ?? '' }}">
                                        </div>
                                        <div class="input-field select-wrapper">
                                            <label>Occupations</label>
                                            <select class="form-control form-select"
                                                name="service_17_buy_occupations">
                                                <option value="employed">Employed</option>
                                                <option value="unemployed">Unemployed</option>
                                                <option value="self_employed">Self employed</option>
                                            </select>
                                        </div>
                                        <div class="input-field select-wrapper">
                                            <label>Immigration status</label>
                                            <select class="form-control form-select"
                                                name="service_17_buy_immigration_status">
                                                <option value="citizen">Citizen</option>
                                                <option value="pr">PR</option>
                                                <option value="work_permit">Work permit</option>
                                                <option value="student">Student</option>
                                                <option value="others">Others</option>
                                            </select>
                                        </div>
                                        <div class="input-field select-wrapper">
                                            <label>Number of bathrooms</label>
                                            <select class="form-control form-select" name="service_17_buy_bathrooms">
                                                <option value="1">1</option>
                                                <option value="2">2</option>
                                                <option value="3">3</option>
                                                <option value="4+">4+</option>
                                            </select>
                                        </div>
                                        <div class="input-field select-wrapper">
                                            <label>Garage</label>
                                            <select class="form-control form-select" name="service_17_buy_garage">
                                                <option value="yes">Yes</option>
                                                <option value="no">No</option>
                                            </select>
                                        </div>
                                        <div class="input-field select-wrapper">
                                            <label>Building type</label>
                                            <select class="form-control form-select"
                                                name="service_17_buy_building_type">
                                                <option value="condo">Condo</option>
                                                <option value="semi_detached">Semi Detached</option>
                                                <option value="detached">Detached</option>
                                                <option value="town_house">Town house</option>
                                            </select>
                                        </div>
                                        <div class="input-field">
                                            <label>Province</label>
                                            <input type="text" class="form-control" name="service_17_buy_province"
                                                value="{{ $purchaseState['service_17']['buy_province'] ?? '' }}">
                                        </div>
                                        <div class="input-field">
                                            <label>City</label>
                                            <input type="text" class="form-control" name="service_17_buy_city"
                                                value="{{ $purchaseState['service_17']['buy_city'] ?? '' }}">
                                        </div>
                                        <div class="input-field select-wrapper">
                                            <label>Price range</label>
                                            <select class="form-control form-select"
                                                name="service_17_buy_price_range">
                                                <option value="<500k">Below 500k</option>
                                                <option value="500k-1mil">500k-1 mil</option>
                                                <option value="1mil-2mil">1 mil-2 mil</option>
                                                <option value="2mil+">2 mil above</option>
                                            </select>
                                        </div>
                                        <div class="input-field">
                                            <label>Date (Year/Month)</label>
                                            <input type="text" class="form-control" name="service_17_buy_date"
                                                placeholder="YYYY-MM"
                                                value="{{ $purchaseState['service_17']['buy_date'] ?? '' }}">
                                        </div>
                                    </div>

                                    <div>
                                        <label>Additional Information</label>
                                        <textarea class="form-control word-limit" name="service_17_additional_info"
                                            placeholder="Brief additional info (max 50 words)">{{ $purchaseState['service_17']['additional_info'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            @elseif ($selectedServices->first()->id == 14)
                                <div id="dependency-field-14" class="dependency-field">

                                    <div>
                                        <label>First Name <span class="required-asterisk">*</span></label>
                                        <input type="text" class="form-control" name="service_14_first_name"
                                            value="{{ $purchaseState['service_14']['first_name'] ?? '' }}" required>
                                    </div>
                                    <div>
                                        <label>Last Name <span class="required-asterisk">*</span></label>
                                        <input type="text" class="form-control" name="service_14_last_name"
                                            value="{{ $purchaseState['service_14']['last_name'] ?? '' }}" required>
                                    </div>
                                    <div class="input-field form-group select-wrapper">
                                        <label>Gender</label>
                                        <select class="form-control form-select" name="service_14_gender">
                                            <option value="male"
                                                {{ isset($purchaseState['service_14']['gender']) && $purchaseState['service_14']['gender'] == 'male' ? 'selected' : '' }}>
                                                Male
                                            </option>
                                            <option value="female"
                                                {{ isset($purchaseState['service_14']['gender']) && $purchaseState['service_14']['gender'] == 'female' ? 'selected' : '' }}>
                                                Female
                                            </option>
                                            <option value="other"
                                                {{ isset($purchaseState['service_14']['gender']) && $purchaseState['service_14']['gender'] == 'other' ? 'selected' : '' }}>
                                                Other
                                            </option>
                                        </select>
                                    </div>
                                    <div>
                                        <label>Age</label>
                                        <input type="number" class="form-control" name="service_14_age"
                                            value="{{ $purchaseState['service_14']['age'] ?? '' }}">
                                    </div>

                                    <div>
                                        <label>Email <span class="required-asterisk">*</span></label>
                                        <input type="email" class="form-control" name="service_14_email"
                                            value="{{ $purchaseState['service_14']['email'] ?? '' }}" required>
                                    </div>
                                    <div class="input-field">
                                        <label for="selected-code">Contact Number</label>
                                        <div class="phone-input-container">
                                            <div class="flag-dropdown" id="flag-dropdown">
                                                <div id="selected-flag" class="flag"
                                                    style="background-image: url('https://flagcdn.com/w40/ca.png');">
                                                </div>
                                                <div class="arrow">
                                                    <svg width="20" height="20" viewBox="0 0 20 20"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <g clip-path="url(#clip0_1379_14284)">
                                                            <path d="M16.25 7.5L10 13.75L3.75 7.5" stroke="#1F2937"
                                                                stroke-width="1.5" stroke-linecap="round"
                                                                stroke-linejoin="round"></path>
                                                        </g>
                                                        <defs>
                                                            <clipPath id="clip0_1379_14284">
                                                                <rect width="20" height="20" fill="white">
                                                                </rect>
                                                            </clipPath>
                                                        </defs>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div id="selected-code" class="country-code">+1</div>
                                            <input autocomplete="off" class="phone-input" name="service_14_phone"
                                                type="number"
                                                value="{{ $purchaseState['service_14']['phone'] ?? '' }}"
                                                min="0" placeholder="Your phone number" required>
                                            <div id="country-dropdown" class="country-dropdown-menu"></div>
                                        </div>
                                    </div>
                                    <div class="input-field form-group select-wrapper">
                                        <label>Previous driving experience</label>
                                        <select class="form-control form-select" name="service_14_driving_experience"
                                            onchange="toggleConditionalInput(this, 'service_14_driving_experience_years_container')">
                                            <option value="no"
                                                {{ isset($purchaseState['service_14']['driving_experience']) && $purchaseState['service_14']['driving_experience'] == 'no' ? 'selected' : '' }}>
                                                No</option>
                                            <option value="yes"
                                                {{ isset($purchaseState['service_14']['driving_experience']) && $purchaseState['service_14']['driving_experience'] == 'yes' ? 'selected' : '' }}>
                                                Yes</option>
                                        </select>
                                    </div>
                                    <div id="service_14_driving_experience_years_container"
                                        style="display: {{ isset($purchaseState['service_14']['driving_experience']) && $purchaseState['service_14']['driving_experience'] == 'yes' ? 'block' : 'none' }};">
                                        <label>Years of license from home country</label>
                                        <input type="number" class="form-control"
                                            name="service_14_driving_experience_years"
                                            value="{{ $purchaseState['service_14']['driving_experience_years'] ?? '' }}">
                                    </div>
                                    <div>
                                        <label>Current Address <span class="required-asterisk">*</span></label>
                                        <textarea class="form-control" name="service_14_address" required>{{ $purchaseState['service_14']['address'] ?? '' }}</textarea>
                                    </div>
                                    <div>
                                        <label>Province</label>
                                        <input type="text" class="form-control" name="service_14_province"
                                            value="{{ $purchaseState['service_14']['province'] ?? '' }}">
                                    </div>
                                    <div>
                                        <label>City</label>
                                        <input type="text" class="form-control" name="service_14_city"
                                            value="{{ $purchaseState['service_14']['city'] ?? '' }}">
                                    </div>
                                    <div>
                                        <label>Any medical condition want to disclose</label>
                                        <textarea class="form-control word-limit" placeholder="Brief medical info (max 50 words)"
                                            name="service_14_medical_condition">{{ $purchaseState['service_14']['medical_condition'] ?? '' }}</textarea>
                                    </div>
                                    <div class="input-field">
                                        <label for="service_14_date">Start Date (Year/Month) </label>
                                        <input class="form-control" type="text" placeholder="YYYY-MM"
                                            autocomplete="off" name="service_14_start_date"
                                            value="{{ $purchaseState['service_14']['start_date'] ?? '' }}" required>
                                    </div>
                                    <div>
                                        <label>Additional Information</label>
                                        <textarea class="form-control word-limit" name="service_14_additional_info"
                                            placeholder="Brief additional info (max 50 words)">{{ $purchaseState['service_14']['additional_info'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            @elseif ($selectedServices->first()->id == 93)
                                <div id="dependency-field-93" class="dependency-field">

                                    <div>
                                        <label>First Name <span class="required-asterisk">*</span></label>
                                        <input type="text" class="form-control" name="service_93_first_name"
                                            value="{{ $purchaseState['service_93']['first_name'] ?? '' }}" required>
                                    </div>
                                    <div>
                                        <label>Last Name <span class="required-asterisk">*</span></label>
                                        <input type="text" class="form-control" name="service_93_last_name"
                                            value="{{ $purchaseState['service_93']['last_name'] ?? '' }}" required>
                                    </div>
                                    <div class="input-field form-group select-wrapper">
                                        <label>Gender</label>
                                        <select class="form-control form-select" name="service_93_gender">
                                            <option value="male"
                                                {{ isset($purchaseState['service_93']['gender']) && $purchaseState['service_93']['gender'] == 'male' ? 'selected' : '' }}>
                                                Male
                                            </option>
                                            <option value="female"
                                                {{ isset($purchaseState['service_93']['gender']) && $purchaseState['service_93']['gender'] == 'female' ? 'selected' : '' }}>
                                                Female
                                            </option>
                                            <option value="other"
                                                {{ isset($purchaseState['service_93']['gender']) && $purchaseState['service_93']['gender'] == 'other' ? 'selected' : '' }}>
                                                Other
                                            </option>
                                        </select>
                                    </div>
                                    <div>
                                        <label>Age</label>
                                        <input type="number" class="form-control" name="service_93_age"
                                            value="{{ $purchaseState['service_93']['age'] ?? '' }}">
                                    </div>

                                    <div>
                                        <label>Email <span class="required-asterisk">*</span></label>
                                        <input type="email" class="form-control" name="service_93_email"
                                            value="{{ $purchaseState['service_93']['email'] ?? '' }}" required>
                                    </div>
                                    <div class="input-field">
                                        <label for="selected-code">Contact Number</label>
                                        <div class="phone-input-container">
                                            <div class="flag-dropdown" id="flag-dropdown">
                                                <div id="selected-flag" class="flag"
                                                    style="background-image: url('https://flagcdn.com/w40/ca.png');">
                                                </div>
                                                <div class="arrow">
                                                    <svg width="20" height="20" viewBox="0 0 20 20"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <g clip-path="url(#clip0_1379_14284)">
                                                            <path d="M16.25 7.5L10 13.75L3.75 7.5" stroke="#1F2937"
                                                                stroke-width="1.5" stroke-linecap="round"
                                                                stroke-linejoin="round"></path>
                                                        </g>
                                                        <defs>
                                                            <clipPath id="clip0_1379_14284">
                                                                <rect width="20" height="20" fill="white">
                                                                </rect>
                                                            </clipPath>
                                                        </defs>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div id="selected-code" class="country-code">+1</div>
                                            <input autocomplete="off" class="phone-input" name="service_93_phone"
                                                type="number"
                                                value="{{ $purchaseState['service_93']['phone'] ?? '' }}"
                                                min="0" placeholder="Your phone number" required>
                                            <div id="country-dropdown" class="country-dropdown-menu"></div>
                                        </div>
                                    </div>
                                    <div class="input-field form-group select-wrapper">
                                        <label>Previous driving experience</label>
                                        <select class="form-control form-select" name="service_93_driving_experience"
                                            onchange="toggleConditionalInput(this, 'service_93_driving_experience_years_container')">
                                            <option value="no"
                                                {{ isset($purchaseState['service_93']['driving_experience']) && $purchaseState['service_93']['driving_experience'] == 'no' ? 'selected' : '' }}>
                                                No</option>
                                            <option value="yes"
                                                {{ isset($purchaseState['service_93']['driving_experience']) && $purchaseState['service_93']['driving_experience'] == 'yes' ? 'selected' : '' }}>
                                                Yes</option>
                                        </select>
                                    </div>
                                    <div id="service_93_driving_experience_years_container"
                                        style="display: {{ isset($purchaseState['service_93']['driving_experience']) && $purchaseState['service_93']['driving_experience'] == 'yes' ? 'block' : 'none' }};">
                                        <label>Years of license from home country</label>
                                        <input type="number" class="form-control"
                                            name="service_93_driving_experience_years"
                                            value="{{ $purchaseState['service_93']['driving_experience_years'] ?? '' }}">
                                    </div>
                                    <div>
                                        <label>Current Address <span class="required-asterisk">*</span></label>
                                        <textarea class="form-control" name="service_93_address" required>{{ $purchaseState['service_93']['address'] ?? '' }}</textarea>
                                    </div>
                                    <div>
                                        <label>Province</label>
                                        <input type="text" class="form-control" name="service_93_province"
                                            value="{{ $purchaseState['service_93']['province'] ?? '' }}">
                                    </div>
                                    <div>
                                        <label>City</label>
                                        <input type="text" class="form-control" name="service_93_city"
                                            value="{{ $purchaseState['service_93']['city'] ?? '' }}">
                                    </div>
                                    <div>
                                        <label>Any medical condition want to disclose</label>
                                        <textarea class="form-control word-limit" placeholder="Brief medical info (max 50 words)"
                                            name="service_93_medical_condition">{{ $purchaseState['service_93']['medical_condition'] ?? '' }}</textarea>
                                    </div>
                                    <div class="input-field">
                                        <label for="service_93_date">Start Date (Year/Month) </label>
                                        <input class="form-control" type="text" placeholder="YYYY-MM"
                                            autocomplete="off" name="service_93_start_date"
                                            value="{{ $purchaseState['service_93']['start_date'] ?? '' }}" required>
                                    </div>
                                    <div>
                                        <label>Additional Information</label>
                                        <textarea class="form-control word-limit" name="service_93_additional_info"
                                            placeholder="Brief additional info (max 50 words)">{{ $purchaseState['service_93']['additional_info'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            @elseif ($selectedServices->first()->id == 97)
                                <div id="dependency-field-97" class="dependency-field">
                                    <div>
                                        <label>First Name <span class="required-asterisk">*</span></label>
                                        <input type="text" class="form-control" name="service_97_first_name"
                                            value="{{ $purchaseState['service_97']['first_name'] ?? '' }}" required>
                                    </div>
                                    <div>
                                        <label>Last Name <span class="required-asterisk">*</span></label>
                                        <input type="text" class="form-control" name="service_97_last_name"
                                            value="{{ $purchaseState['service_97']['last_name'] ?? '' }}" required>
                                    </div>
                                    <div class="input-field form-group select-wrapper">
                                        <label>Gender</label>
                                        <select class="form-control form-select" name="service_97_gender">
                                            <option value="male"
                                                {{ isset($purchaseState['service_97']['gender']) && $purchaseState['service_97']['gender'] == 'male' ? 'selected' : '' }}>
                                                Male
                                            </option>
                                            <option value="female"
                                                {{ isset($purchaseState['service_97']['gender']) && $purchaseState['service_97']['gender'] == 'female' ? 'selected' : '' }}>
                                                Female
                                            </option>
                                            <option value="other"
                                                {{ isset($purchaseState['service_97']['gender']) && $purchaseState['service_97']['gender'] == 'other' ? 'selected' : '' }}>
                                                Other
                                            </option>
                                        </select>
                                    </div>
                                    <div>
                                        <label>Age</label>
                                        <input type="number" class="form-control" name="service_97_age"
                                            value="{{ $purchaseState['service_97']['age'] ?? '' }}">
                                    </div>
                                    <div>
                                        <label>Email <span class="required-asterisk">*</span></label>
                                        <input type="email" class="form-control" name="service_97_email"
                                            value="{{ $purchaseState['service_97']['email'] ?? '' }}" required>
                                    </div>
                                    <div class="input-field">
                                        <label for="selected-code">Contact Number</label>
                                        <div class="phone-input-container">
                                            <div class="flag-dropdown" id="flag-dropdown">
                                                <div id="selected-flag" class="flag"
                                                    style="background-image: url('https://flagcdn.com/w40/ca.png');">
                                                </div>
                                                <div class="arrow">
                                                    <svg width="20" height="20" viewBox="0 0 20 20"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <g clip-path="url(#clip0_1379_14284)">
                                                            <path d="M16.25 7.5L10 13.75L3.75 7.5" stroke="#1F2937"
                                                                stroke-width="1.5" stroke-linecap="round"
                                                                stroke-linejoin="round"></path>
                                                        </g>
                                                        <defs>
                                                            <clipPath id="clip0_1379_14284">
                                                                <rect width="20" height="20"
                                                                    fill="white">
                                                                </rect>
                                                            </clipPath>
                                                        </defs>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div id="selected-code" class="country-code">+1</div>
                                            <input autocomplete="off" class="phone-input" name="service_97_phone"
                                                type="number"
                                                value="{{ $purchaseState['service_97']['phone'] ?? '' }}"
                                                min="0" placeholder="Your phone number" required>
                                            <div id="country-dropdown" class="country-dropdown-menu"></div>
                                        </div>
                                    </div>
                                    <div class="input-field form-group select-wrapper">
                                        <label>Consulting Type <span class="required-asterisk">*</span></label>
                                        <select class="form-control form-select" name="service_97_type" required>
                                            <option value="" disabled
                                                {{ !isset($purchaseState['service_97']['type']) ? 'selected' : '' }}>
                                                Select Type</option>
                                            <option value="startup_planning"
                                                {{ ($purchaseState['service_97']['type'] ?? '') === 'startup_planning' ? 'selected' : '' }}>
                                                Startup Planning</option>
                                            <option value="business_growth"
                                                {{ ($purchaseState['service_97']['type'] ?? '') === 'business_growth' ? 'selected' : '' }}>
                                                Business Growth</option>
                                            <option value="process_optimization"
                                                {{ ($purchaseState['service_97']['type'] ?? '') === 'process_optimization' ? 'selected' : '' }}>
                                                Process Optimization</option>
                                            <option value="financial_strategy"
                                                {{ ($purchaseState['service_97']['type'] ?? '') === 'financial_strategy' ? 'selected' : '' }}>
                                                Financial Strategy</option>
                                        </select>
                                    </div>
                                    <div class="input-field form-group select-wrapper">
                                        <label>Company Size <span class="required-asterisk">*</span></label>
                                        <select class="form-control form-select" name="service_97_size" required>
                                            <option value="" disabled
                                                {{ !isset($purchaseState['service_97']['size']) ? 'selected' : '' }}>
                                                Select Size</option>
                                            <option value="solo_founder"
                                                {{ ($purchaseState['service_97']['size'] ?? '') === 'solo_founder' ? 'selected' : '' }}>
                                                Solo Founder</option>
                                            <option value="small_team"
                                                {{ ($purchaseState['service_97']['size'] ?? '') === 'small_team' ? 'selected' : '' }}>
                                                Small Team (2–10)</option>
                                            <option value="medium_business"
                                                {{ ($purchaseState['service_97']['size'] ?? '') === 'medium_business' ? 'selected' : '' }}>
                                                Medium Business (10–50)</option>
                                            <option value="large_organization"
                                                {{ ($purchaseState['service_97']['size'] ?? '') === 'large_organization' ? 'selected' : '' }}>
                                                Large Organization</option>
                                        </select>
                                    </div>
                                    <div class="input-field form-group select-wrapper">
                                        <label>Main Business Challenge <span
                                                class="required-asterisk">*</span></label>
                                        <select class="form-control form-select" name="service_97_challenge"
                                            required>
                                            <option value="" disabled
                                                {{ !isset($purchaseState['service_97']['challenge']) ? 'selected' : '' }}>
                                                Select Challenge</option>
                                            <option value="low_sales"
                                                {{ ($purchaseState['service_97']['challenge'] ?? '') === 'low_sales' ? 'selected' : '' }}>
                                                Low Sales</option>
                                            <option value="high_costs"
                                                {{ ($purchaseState['service_97']['challenge'] ?? '') === 'high_costs' ? 'selected' : '' }}>
                                                High Costs</option>
                                            <option value="poor_workflow"
                                                {{ ($purchaseState['service_97']['challenge'] ?? '') === 'poor_workflow' ? 'selected' : '' }}>
                                                Poor Workflow</option>
                                            <option value="market_expansion"
                                                {{ ($purchaseState['service_97']['challenge'] ?? '') === 'market_expansion' ? 'selected' : '' }}>
                                                Market Expansion</option>
                                            <option value="not_sure"
                                                {{ ($purchaseState['service_97']['challenge'] ?? '') === 'not_sure' ? 'selected' : '' }}>
                                                Not Sure</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label>Current Address <span class="required-asterisk">*</span></label>
                                        <textarea class="form-control" name="service_97_address" required>{{ $purchaseState['service_97']['address'] ?? '' }}</textarea>
                                    </div>
                                    <div>
                                        <label>Province</label>
                                        <input type="text" class="form-control" name="service_97_province"
                                            value="{{ $purchaseState['service_97']['province'] ?? '' }}">
                                    </div>
                                    <div>
                                        <label>City</label>
                                        <input type="text" class="form-control" name="service_97_city"
                                            value="{{ $purchaseState['service_97']['city'] ?? '' }}">
                                    </div>
                                    <div class="input-field">
                                        <label for="service_97_date">Start Date (Year/Month) </label>
                                        <input class="form-control" type="text" placeholder="YYYY-MM"
                                            autocomplete="off" name="service_97_start_date"
                                            value="{{ $purchaseState['service_97']['start_date'] ?? '' }}" required>
                                    </div>
                                    <div>
                                        <label>Additional Information</label>
                                        <textarea class="form-control word-limit" name="service_97_additional_info"
                                            placeholder="Brief additional info (max 50 words)">{{ $purchaseState['service_97']['additional_info'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            @elseif ($selectedServices->first()->id == 28)
                                <div id="dependency-field-28" class="dependency-field">

                                    <div class="input-field form-group select-wrapper">
                                        <label>Select Your Form <span class="required-asterisk">*</span></label>
                                        <div class="form-group select-wrapper ">
                                            <select class="form-control form-select" name="service_28_form">
                                                <option value="" disabled
                                                    {{ !isset($purchaseState['service_28']['form']) ? 'selected' : '' }}>
                                                    Select Form</option>
                                                <option value="1"
                                                    {{ ($purchaseState['service_28']['form'] ?? '') === 'student-visa-application' ? 'selected' : '' }}>
                                                    Student Visa
                                                    Application
                                                    Form</option>
                                                <option value="7"
                                                    {{ ($purchaseState['service_28']['form'] ?? '') === 'tourist-visa-application' ? 'selected' : '' }}>
                                                    Tourist Visa
                                                    Application
                                                </option>
                                                <option value="8"
                                                    {{ ($purchaseState['service_28']['form'] ?? '') === 'super-visa' ? 'selected' : '' }}>
                                                    Super Visa</option>
                                                <option value="9"
                                                    {{ ($purchaseState['service_28']['form'] ?? '') === 'pr-application' ? 'selected' : '' }}>
                                                    PR Application</option>
                                                <option value="10"
                                                    {{ ($purchaseState['service_28']['form'] ?? '') === 'work-permit-application' ? 'selected' : '' }}>
                                                    Work Permit Application
                                                </option>
                                                <option value="11"
                                                    {{ ($purchaseState['service_28']['form'] ?? '') === 'pgwp-application' ? 'selected' : '' }}>
                                                    PGWP Post Graduate Work Permit
                                                    Application</option>
                                                <option value="12"
                                                    {{ ($purchaseState['service_28']['form'] ?? '') === 'student-to-work-permit' ? 'selected' : '' }}>
                                                    Student to Work Permit
                                                </option>
                                                <option value="13"
                                                    {{ ($purchaseState['service_28']['form'] ?? '') === 'student-visa-extension' ? 'selected' : '' }}>
                                                    Student Visa Extension
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            @elseif ($selectedServices->first()->type == 'sub-service')
                                <div id="dependency-field-{{ $selectedServices->first()->id }}"
                                    class="dependency-field">
                                    @foreach ($selectedServices->first()->children as $child)
                                        @if (in_array($child->id, [85, 86, 87, 88, 89, 90, 91, 92, 95, 96]))
                                            <div id="sub-service-form-{{ $child->id }}"
                                                class="sub-service-specific-form hidden">
                                                <h5 class="mt-4 mb-3">Information for {{ $child->name }}</h5>
                                                <div>
                                                    <label>First Name <span class="required-asterisk">*</span></label>
                                                    <input type="text" class="form-control"
                                                        name="service_{{ $child->id }}_first_name"
                                                        value="{{ $purchaseState['service_' . $child->id]['first_name'] ?? '' }}"
                                                        required>
                                                </div>
                                                <div>
                                                    <label>Last Name <span class="required-asterisk">*</span></label>
                                                    <input type="text" class="form-control"
                                                        name="service_{{ $child->id }}_last_name"
                                                        value="{{ $purchaseState['service_' . $child->id]['last_name'] ?? '' }}"
                                                        required>
                                                </div>
                                                <div>
                                                    <label>Email Address <span
                                                            class="required-asterisk">*</span></label>
                                                    <input type="email" class="form-control"
                                                        name="service_{{ $child->id }}_email"
                                                        value="{{ $purchaseState['service_' . $child->id]['email'] ?? '' }}"
                                                        required>
                                                </div>

                                                <div class="input-field">
                                                    <label for="selected-code">Contact Number <span
                                                            class="required-asterisk">*</span></label>
                                                    <div class="phone-input-container">
                                                        <div class="flag-dropdown" id="flag-dropdown">
                                                            <div id="selected-flag" class="flag"
                                                                style="background-image: url('https://flagcdn.com/w40/ca.png');">
                                                            </div>
                                                            <div class="arrow">
                                                                <svg width="20" height="20"
                                                                    viewBox="0 0 20 20" fill="none"
                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                    <g clip-path="url(#clip0_1379_14284)">
                                                                        <path d="M16.25 7.5L10 13.75L3.75 7.5"
                                                                            stroke="#1F2937" stroke-width="1.5"
                                                                            stroke-linecap="round"
                                                                            stroke-linejoin="round">
                                                                        </path>
                                                                    </g>
                                                                    <defs>
                                                                        <clipPath id="clip0_1379_14284">
                                                                            <rect width="20" height="20"
                                                                                fill="white"></rect>
                                                                        </clipPath>
                                                                    </defs>
                                                                </svg>
                                                            </div>
                                                        </div>
                                                        <div id="selected-code" class="country-code">+1</div>
                                                        <input autocomplete="off" class="phone-input"
                                                            name="service_{{ $child->id }}_phone"
                                                            type="number" min="0"
                                                            value="{{ $purchaseState['service_' . $child->id]['phone'] ?? '' }}"
                                                            placeholder="Your phone number" required>
                                                        <div id="country-dropdown" class="country-dropdown-menu">
                                                        </div>
                                                    </div>
                                                </div>

                                                {{-- Specific Fields for Home Maintenance Sub-Services --}}
                                                @if ($child->id == 85)
                                                    {{-- Plumber --}}
                                                    <div class="input-field select-wrapper">
                                                        <label>Plumbing Problem Type</label>
                                                        <select class="form-control form-select"
                                                            name="service_85_problem_type">
                                                            <option value="leakage">Leakage</option>
                                                            <option value="blocked_drain">Blocked Drain</option>
                                                            <option value="pipe_burst">Pipe Burst</option>
                                                            <option value="tap_fixture_issue">Tap or Fixture Issue
                                                            </option>
                                                        </select>
                                                    </div>
                                                    <div class="input-field select-wrapper">
                                                        <label>Affected Area</label>
                                                        <select class="form-control form-select"
                                                            name="service_85_affected_area">
                                                            <option value="kitchen">Kitchen</option>
                                                            <option value="bathroom">Bathroom</option>
                                                            <option value="toilet">Toilet</option>
                                                            <option value="outdoor">Outdoor</option>
                                                            <option value="whole_house">Whole House</option>
                                                        </select>
                                                    </div>
                                                    <div class="input-field select-wrapper">
                                                        <label>Urgency Level</label>
                                                        <select class="form-control form-select"
                                                            name="service_85_urgency">
                                                            <option value="normal">Normal</option>
                                                            <option value="urgent">Urgent – Active Water Leak</option>
                                                        </select>
                                                    </div>
                                                @elseif ($child->id == 86)
                                                    {{-- Interior Painting --}}
                                                    <div class="input-field select-wrapper">
                                                        <label>Painting Area Size</label>
                                                        <select class="form-control form-select"
                                                            name="service_86_area_size">
                                                            <option value="single_room">Single Room</option>
                                                            <option value="multiple_rooms">Multiple Rooms</option>
                                                            <option value="full_house">Full House</option>
                                                        </select>
                                                    </div>
                                                    <div class="input-field select-wrapper">
                                                        <label>Wall Condition</label>
                                                        <select class="form-control form-select"
                                                            name="service_86_wall_condition">
                                                            <option value="smooth">Smooth</option>
                                                            <option value="minor_cracks">Minor Cracks</option>
                                                            <option value="damp_damaged">Damp or Damaged</option>
                                                        </select>
                                                    </div>
                                                    <div class="input-field select-wrapper">
                                                        <label>Paint Finish Preference</label>
                                                        <select class="form-control form-select"
                                                            name="service_86_paint_finish">
                                                            <option value="matte">Matte</option>
                                                            <option value="satin">Satin</option>
                                                            <option value="glossy">Glossy</option>
                                                            <option value="not_sure">Not Sure</option>
                                                        </select>
                                                    </div>
                                                @elseif ($child->id == 87)
                                                    {{-- Home Appliances Repair --}}
                                                    <div class="input-field select-wrapper">
                                                        <label>Appliance Type</label>
                                                        <select class="form-control form-select"
                                                            name="service_87_appliance_type">
                                                            <option value="ac">AC</option>
                                                            <option value="refrigerator">Refrigerator</option>
                                                            <option value="washing_machine">Washing Machine</option>
                                                            <option value="microwave">Microwave</option>
                                                            <option value="tv">TV</option>
                                                            <option value="other">Other</option>
                                                        </select>
                                                    </div>
                                                    <div class="input-field select-wrapper">
                                                        <label>Issue Type</label>
                                                        <select class="form-control form-select"
                                                            name="service_87_issue_type">
                                                            <option value="not_powering_on">Not Powering On</option>
                                                            <option value="not_cooling_heating">Not Cooling or Heating
                                                            </option>
                                                            <option value="water_leakage">Water Leakage</option>
                                                            <option value="noise">Noise</option>
                                                        </select>
                                                    </div>
                                                    <div class="input-field select-wrapper">
                                                        <label>Approximate Appliance Age</label>
                                                        <select class="form-control form-select"
                                                            name="service_87_appliance_age">
                                                            <option value="under_2_years">Under 2 Years</option>
                                                            <option value="2_5_years">2–5 Years</option>
                                                            <option value="over_5_years">Over 5 Years</option>
                                                        </select>
                                                    </div>
                                                @elseif ($child->id == 88)
                                                    {{-- Locksmith --}}
                                                    <div class="input-field select-wrapper">
                                                        <label>Lock Service Needed</label>
                                                        <select class="form-control form-select"
                                                            name="service_88_service_needed">
                                                            <option value="locked_out">Locked Out</option>
                                                            <option value="key_broken">Key Broken</option>
                                                            <option value="lock_repair">Lock Repair</option>
                                                            <option value="new_lock_installation">New Lock
                                                                Installation</option>
                                                        </select>
                                                    </div>
                                                    <div class="input-field select-wrapper">
                                                        <label>Lock Location</label>
                                                        <select class="form-control form-select"
                                                            name="service_88_lock_location">
                                                            <option value="main_door">Main Door</option>
                                                            <option value="bedroom">Bedroom</option>
                                                            <option value="gate">Gate</option>
                                                            <option value="office">Office</option>
                                                            <option value="vehicle">Vehicle</option>
                                                        </select>
                                                    </div>
                                                    <div class="input-field select-wrapper">
                                                        <label>Security Upgrade Required</label>
                                                        <select class="form-control form-select"
                                                            name="service_88_security_upgrade">
                                                            <option value="standard_lock">Standard Lock</option>
                                                            <option value="high_security_lock">High-Security Lock
                                                            </option>
                                                        </select>
                                                    </div>
                                                @elseif ($child->id == 89)
                                                    {{-- Landscaping --}}
                                                    <div class="input-field select-wrapper">
                                                        <label>Landscaping Service</label>
                                                        <select class="form-control form-select"
                                                            name="service_89_service_type">
                                                            <option value="lawn_mowing">Lawn Mowing</option>
                                                            <option value="garden_setup">Garden Setup</option>
                                                            <option value="tree_trimming">Tree Trimming</option>
                                                            <option value="weed_cleaning">Weed Cleaning</option>
                                                        </select>
                                                    </div>
                                                    <div class="input-field select-wrapper">
                                                        <label>Property Size</label>
                                                        <select class="form-control form-select"
                                                            name="service_89_property_size">
                                                            <option value="small_yard">Small Yard</option>
                                                            <option value="medium_yard">Medium Yard</option>
                                                            <option value="large_garden">Large Garden</option>
                                                        </select>
                                                    </div>
                                                    <div class="input-field select-wrapper">
                                                        <label>Current Condition</label>
                                                        <select class="form-control form-select"
                                                            name="service_89_current_condition">
                                                            <option value="maintained">Maintained</option>
                                                            <option value="overgrown">Overgrown</option>
                                                            <option value="needs_full_redesign">Needs Full Redesign
                                                            </option>
                                                        </select>
                                                    </div>
                                                @elseif ($child->id == 90)
                                                    {{-- Snow Removal --}}
                                                    <div class="input-field select-wrapper">
                                                        <label>Snow Removal Area</label>
                                                        <select class="form-control form-select"
                                                            name="service_90_removal_area">
                                                            <option value="driveway">Driveway</option>
                                                            <option value="walkway">Walkway</option>
                                                            <option value="parking_area">Parking Area</option>
                                                            <option value="roof">Roof</option>
                                                        </select>
                                                    </div>
                                                    <div class="input-field select-wrapper">
                                                        <label>Estimated Snow Level</label>
                                                        <select class="form-control form-select"
                                                            name="service_90_snow_level">
                                                            <option value="light">Light</option>
                                                            <option value="moderate">Moderate</option>
                                                            <option value="heavy">Heavy</option>
                                                        </select>
                                                    </div>
                                                    <div class="input-field select-wrapper">
                                                        <label>Surface Type</label>
                                                        <select class="form-control form-select"
                                                            name="service_90_surface_type">
                                                            <option value="concrete">Concrete</option>
                                                            <option value="asphalt">Asphalt</option>
                                                            <option value="tiles">Tiles</option>
                                                            <option value="mixed">Mixed</option>
                                                        </select>
                                                    </div>
                                                @elseif ($child->id == 91)
                                                    {{-- Movers --}}
                                                    <div class="input-field select-wrapper">
                                                        <label>Moving Type</label>
                                                        <select class="form-control form-select"
                                                            name="service_91_moving_type">
                                                            <option value="full_house_move">Full House Move</option>
                                                            <option value="office_move">Office Move</option>
                                                            <option value="few_items_only">Few Items Only</option>
                                                        </select>
                                                    </div>
                                                    <div class="input-field select-wrapper">
                                                        <label>Property Size</label>
                                                        <select class="form-control form-select"
                                                            name="service_91_property_size">
                                                            <option value="studio">Studio</option>
                                                            <option value="1_2_bedrooms">1–2 Bedrooms</option>
                                                            <option value="3_plus_bedrooms">3+ Bedrooms</option>
                                                            <option value="office_space">Office Space</option>
                                                        </select>
                                                    </div>
                                                    <div class="input-field select-wrapper">
                                                        <label>Floor Details</label>
                                                        <select class="form-control form-select"
                                                            name="service_91_floor_details">
                                                            <option value="ground_floor">Ground Floor</option>
                                                            <option value="upper_floor_with_elevator">Upper Floor with
                                                                Elevator</option>
                                                            <option value="stairs_only">Stairs Only</option>
                                                        </select>
                                                    </div>
                                                @elseif ($child->id == 92)
                                                    {{-- General Handyman --}}
                                                    <div class="input-field select-wrapper">
                                                        <label>Type of Work Needed</label>
                                                        <select class="form-control form-select"
                                                            name="service_92_work_type">
                                                            <option value="furniture_repair">Furniture Repair</option>
                                                            <option value="fixture_installation">Fixture Installation
                                                            </option>
                                                            <option value="wall_mounting">Wall Mounting</option>
                                                            <option value="minor_repairs">Minor Repairs</option>
                                                        </select>
                                                    </div>
                                                    <div class="input-field select-wrapper">
                                                        <label>Number of Tasks</label>
                                                        <select class="form-control form-select"
                                                            name="service_92_task_count">
                                                            <option value="single_task">Single Task</option>
                                                            <option value="multiple_small_tasks">Multiple Small Tasks
                                                            </option>
                                                        </select>
                                                    </div>
                                                    <div class="input-field select-wrapper">
                                                        <label>Materials Available?</label>
                                                        <select class="form-control form-select"
                                                            name="service_92_materials_available">
                                                            <option value="yes">Yes – Ready</option>
                                                            <option value="no">No – Need Technician to Bring
                                                            </option>
                                                        </select>
                                                    </div>
                                                @elseif ($child->id == 95)
                                                    <div class="input-field form-group select-wrapper">
                                                        <label>Service Focus <span
                                                                class="required-asterisk">*</span></label>
                                                        <select class="form-control form-select"
                                                            name="service_95_focus" required>
                                                            <option value="" disabled
                                                                {{ !isset($purchaseState['service_95']['focus']) ? 'selected' : '' }}>
                                                                Select Focus</option>
                                                            <option value="seo"
                                                                {{ ($purchaseState['service_95']['focus'] ?? '') === 'seo' ? 'selected' : '' }}>
                                                                SEO</option>
                                                            <option value="social_media"
                                                                {{ ($purchaseState['service_95']['focus'] ?? '') === 'social_media' ? 'selected' : '' }}>
                                                                Social Media Management</option>
                                                            <option value="paid_advertising"
                                                                {{ ($purchaseState['service_95']['focus'] ?? '') === 'paid_advertising' ? 'selected' : '' }}>
                                                                Paid Advertising</option>
                                                            <option value="content_marketing"
                                                                {{ ($purchaseState['service_95']['focus'] ?? '') === 'content_marketing' ? 'selected' : '' }}>
                                                                Content Marketing</option>
                                                            <option value="full_strategy"
                                                                {{ ($purchaseState['service_95']['focus'] ?? '') === 'full_strategy' ? 'selected' : '' }}>
                                                                Full Digital Strategy</option>
                                                        </select>
                                                    </div>
                                                    <div class="input-field form-group select-wrapper">
                                                        <label>Target Audience Location <span
                                                                class="required-asterisk">*</span></label>
                                                        <select class="form-control form-select"
                                                            name="service_95_location" required>
                                                            <option value="" disabled
                                                                {{ !isset($purchaseState['service_95']['location']) ? 'selected' : '' }}>
                                                                Select Location</option>
                                                            <option value="local"
                                                                {{ ($purchaseState['service_95']['location'] ?? '') === 'local' ? 'selected' : '' }}>
                                                                Local</option>
                                                            <option value="national"
                                                                {{ ($purchaseState['service_95']['location'] ?? '') === 'national' ? 'selected' : '' }}>
                                                                National</option>
                                                            <option value="international"
                                                                {{ ($purchaseState['service_95']['location'] ?? '') === 'international' ? 'selected' : '' }}>
                                                                International</option>
                                                        </select>
                                                    </div>
                                                    <div class="input-field form-group select-wrapper">
                                                        <label>Current Online Presence <span
                                                                class="required-asterisk">*</span></label>
                                                        <select class="form-control form-select"
                                                            name="service_95_presence" required>
                                                            <option value="" disabled
                                                                {{ !isset($purchaseState['service_95']['presence']) ? 'selected' : '' }}>
                                                                Select Presence</option>
                                                            <option value="no_website"
                                                                {{ ($purchaseState['service_95']['presence'] ?? '') === 'no_website' ? 'selected' : '' }}>
                                                                No Website</option>
                                                            <option value="website_only"
                                                                {{ ($purchaseState['service_95']['presence'] ?? '') === 'website_only' ? 'selected' : '' }}>
                                                                Website Only</option>
                                                            <option value="active_social_media"
                                                                {{ ($purchaseState['service_95']['presence'] ?? '') === 'active_social_media' ? 'selected' : '' }}>
                                                                Active Social Media</option>
                                                            <option value="running_ads"
                                                                {{ ($purchaseState['service_95']['presence'] ?? '') === 'running_ads' ? 'selected' : '' }}>
                                                                Running Ads Already</option>
                                                        </select>
                                                    </div>
                                                @elseif ($child->id == 96)
                                                    <div class="input-field form-group select-wrapper">
                                                        <label>Platform Needed <span
                                                                class="required-asterisk">*</span></label>
                                                        <select class="form-control form-select"
                                                            name="service_96_platform" required>
                                                            <option value="" disabled
                                                                {{ !isset($purchaseState['service_96']['platform']) ? 'selected' : '' }}>
                                                                Select Platform</option>
                                                            <option value="website"
                                                                {{ ($purchaseState['service_96']['platform'] ?? '') === 'website' ? 'selected' : '' }}>
                                                                Website</option>
                                                            <option value="web_application"
                                                                {{ ($purchaseState['service_96']['platform'] ?? '') === 'web_application' ? 'selected' : '' }}>
                                                                Web Application</option>
                                                            <option value="android_app"
                                                                {{ ($purchaseState['service_96']['platform'] ?? '') === 'android_app' ? 'selected' : '' }}>
                                                                Android App</option>
                                                            <option value="ios_app"
                                                                {{ ($purchaseState['service_96']['platform'] ?? '') === 'ios_app' ? 'selected' : '' }}>
                                                                iOS App</option>
                                                            <option value="cross_platform"
                                                                {{ ($purchaseState['service_96']['platform'] ?? '') === 'cross_platform' ? 'selected' : '' }}>
                                                                Cross-Platform App</option>
                                                        </select>
                                                    </div>
                                                    <div class="input-field form-group select-wrapper">
                                                        <label>Core Functionality <span
                                                                class="required-asterisk">*</span></label>
                                                        <select class="form-control form-select"
                                                            name="service_96_functionality" required>
                                                            <option value="" disabled
                                                                {{ !isset($purchaseState['service_96']['functionality']) ? 'selected' : '' }}>
                                                                Select Functionality</option>
                                                            <option value="ecommerce"
                                                                {{ ($purchaseState['service_96']['functionality'] ?? '') === 'ecommerce' ? 'selected' : '' }}>
                                                                E-commerce</option>
                                                            <option value="booking_system"
                                                                {{ ($purchaseState['service_96']['functionality'] ?? '') === 'booking_system' ? 'selected' : '' }}>
                                                                Booking System</option>
                                                            <option value="portfolio"
                                                                {{ ($purchaseState['service_96']['functionality'] ?? '') === 'portfolio' ? 'selected' : '' }}>
                                                                Portfolio</option>
                                                            <option value="dashboard"
                                                                {{ ($purchaseState['service_96']['functionality'] ?? '') === 'dashboard' ? 'selected' : '' }}>
                                                                Dashboard</option>
                                                            <option value="custom_system"
                                                                {{ ($purchaseState['service_96']['functionality'] ?? '') === 'custom_system' ? 'selected' : '' }}>
                                                                Custom System</option>
                                                        </select>
                                                    </div>
                                                    <div class="input-field form-group select-wrapper">
                                                        <label>Timeline Expectation <span
                                                                class="required-asterisk">*</span></label>
                                                        <select class="form-control form-select"
                                                            name="service_96_timeline" required>
                                                            <option value="" disabled
                                                                {{ !isset($purchaseState['service_96']['timeline']) ? 'selected' : '' }}>
                                                                Select Timeline</option>
                                                            <option value="less_1_month"
                                                                {{ ($purchaseState['service_96']['timeline'] ?? '') === 'less_1_month' ? 'selected' : '' }}>
                                                                Less than 1 Month</option>
                                                            <option value="1_3_months"
                                                                {{ ($purchaseState['service_96']['timeline'] ?? '') === '1_3_months' ? 'selected' : '' }}>
                                                                1–3 Months</option>
                                                            <option value="3_plus_months"
                                                                {{ ($purchaseState['service_96']['timeline'] ?? '') === '3_plus_months' ? 'selected' : '' }}>
                                                                3+ Months</option>
                                                            <option value="flexible"
                                                                {{ ($purchaseState['service_96']['timeline'] ?? '') === 'flexible' ? 'selected' : '' }}>
                                                                Flexible</option>
                                                        </select>
                                                    </div>
                                                @endif

                                                <div class="upload-box mt-6">
                                                    <label class="upload-label">Attachment</label>
                                                    <div class="upload-container">
                                                        <label for="file-upload-{{ $child->id }}"
                                                            class="upload-btn">Upload</label>
                                                        <input id="file-upload-{{ $child->id }}"
                                                            class="custom-file-input" type="file"
                                                            name="service_{{ $child->id }}_attachment"
                                                            accept=".jpg,.png" hidden>
                                                        <span class="file-name">No file chosen</span>
                                                    </div>
                                                    <small class="upload-note">Maximum File Size: 2 Mb (Jpg,
                                                        Png)</small>
                                                </div>

                                                <div>
                                                    <label>Additional Information</label>
                                                    <textarea class="form-control word-limit" name="service_{{ $child->id }}_additional_info"
                                                        placeholder="Brief additional info (max 50 words)">{{ $purchaseState['service_' . $child->id]['additional_info'] ?? '' }}</textarea>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach

                                    <div id="sub-service-form-generic" class="sub-service-specific-form">
                                        <h5 class="mt-4 mb-3">Personal Information</h5>
                                        <div>
                                            <label>First Name <span class="required-asterisk">*</span></label>
                                            <input type="text" class="form-control"
                                                name="service_{{ $selectedServices->first()->id }}_first_name"
                                                value="{{ $purchaseState['service_' . $selectedServices->first()->id]['first_name'] ?? '' }}"
                                                required>
                                        </div>
                                        <div>
                                            <label>Last Name <span class="required-asterisk">*</span></label>
                                            <input type="text" class="form-control"
                                                name="service_{{ $selectedServices->first()->id }}_last_name"
                                                value="{{ $purchaseState['service_' . $selectedServices->first()->id]['last_name'] ?? '' }}"
                                                required>
                                        </div>
                                        <div>
                                            <label>Email Address <span class="required-asterisk">*</span></label>
                                            <input type="email" class="form-control"
                                                name="service_{{ $selectedServices->first()->id }}_email"
                                                value="{{ $purchaseState['service_' . $selectedServices->first()->id]['email'] ?? '' }}"
                                                required>
                                        </div>

                                        <div class="input-field">
                                            <label for="selected-code">Contact Number <span
                                                    class="required-asterisk">*</span></label>
                                            <div class="phone-input-container">
                                                <div class="flag-dropdown" id="flag-dropdown">
                                                    <div id="selected-flag" class="flag"
                                                        style="background-image: url('https://flagcdn.com/w40/ca.png');">
                                                    </div>
                                                    <div class="arrow">
                                                        <svg width="20" height="20" viewBox="0 0 20 20"
                                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <g clip-path="url(#clip0_1379_14284)">
                                                                <path d="M16.25 7.5L10 13.75L3.75 7.5"
                                                                    stroke="#1F2937" stroke-width="1.5"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                </path>
                                                            </g>
                                                            <defs>
                                                                <clipPath id="clip0_1379_14284">
                                                                    <rect width="20" height="20"
                                                                        fill="white"></rect>
                                                                </clipPath>
                                                            </defs>
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div id="selected-code" class="country-code">+1</div>
                                                <input autocomplete="off" class="phone-input"
                                                    name="service_{{ $selectedServices->first()->id }}_phone"
                                                    type="number" min="0"
                                                    value="{{ $purchaseState['service_' . $selectedServices->first()->id]['phone'] ?? '' }}"
                                                    placeholder="Your phone number" required>
                                                <div id="country-dropdown" class="country-dropdown-menu"></div>
                                            </div>
                                        </div>

                                        <div>
                                            <label>Additional Information</label>
                                            <textarea class="form-control word-limit" name="service_{{ $selectedServices->first()->id }}_additional_info"
                                                placeholder="Brief additional info (max 50 words)">{{ $purchaseState['service_' . $selectedServices->first()->id]['additional_info'] ?? '' }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <h3 class="service-content-title mb-10">
                                    {{ $selectedServices->first()->id != 28 ? 'Select Preferred Time Slot' : '' }}
                                </h3>
                                <div class="empty-state-for-service">
                                    <div id="calendar-container"
                                        class="calendar-wrapper {{ isset($purchaseState['consultants']) ? '' : 'hidden' }}">
                                        <!-- Calendar will be dynamically inserted here -->
                                    </div>
                                    <div id="selected-times-container"
                                        class="mt-4 {{ isset($purchaseState['meeting_times']) && !empty($purchaseState['meeting_times']) ? '' : 'hidden' }}">
                                        <div id="selected-times-list">
                                            @if (isset($purchaseState['meeting_times']) && !empty($purchaseState['meeting_times']))
                                                @foreach ($purchaseState['meeting_times'] as $consultantId => $meetingData)
                                                    <div class="meeting-confirmation"
                                                        data-consultant-id="{{ $consultantId }}"
                                                        data-consultant-time="{{ $meetingData['timeConsultant'] ?? '' }}">
                                                        <div class="flex justify-between items-start">
                                                            <div>
                                                                <p class="font-semibold text-green-600 mb-2">Meeting
                                                                    Scheduled!</p>
                                                                <p class="text-gray-700">With
                                                                    <strong>{{ $meetingData['name'] }}</strong>
                                                                </p>
                                                                <p class="text-gray-600">{{ $meetingData['time'] }}
                                                                    (your local time)
                                                                </p>
                                                                <p class="text-gray-500 text-sm">Consultant's time:
                                                                    {{ \Carbon\Carbon::parse($meetingData['timeConsultant'])->format('l, F j, Y \a\t h:i A T') }}
                                                                </p>
                                                            </div>
                                                            {{-- <button
                                                                class="edit-meeting-btn px-3 py-1 text-sm text-blue-600 hover:text-blue-800 border border-blue-600 rounded">
                                                                Change time
                                                            </button> --}}
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @else
                                                <p class="empty-state">No meeting times selected yet.</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if (
                                $selectedServices->isNotEmpty() &&
                                    !in_array($selectedServices->first()->id, [13, 14, 93, 97, 15, 16, 17, 74, 76, 94]) &&
                                    $selectedServices->first()->type != 'sub-service')

                                <button class="btn-primary continue-btn hidden">Continue</button>
                                @if ($selectedServices->first()->id != 28)
                                    <button class="btn-primary save-time-btn" id="save-slot-btn-tab3" disabled>Save
                                        time
                                        slot</button>
                                @endif
                            @endif
                            @if (
                                $selectedServices->isNotEmpty() &&
                                    (in_array($selectedServices->first()->id, [13, 14, 93, 97, 15, 16, 17, 74, 76, 94]) ||
                                        $selectedServices->first()->type == 'sub-service'))
                                <button class="btn-primary confirm-btn">Confirm</button>
                            @endif
                        </div>
                    @endif
                </div>

            </div>

            <div data-tab="4" data-class="needs-summary" class="contact-details service-tab">
                <h3 class="service-content-title">Personal details</h3>
                <form id="delivery-details-form" class="form-container contact-details-from">
                    <div class="form-group">
                        <div class="input-field">
                            <label for="full_name">Your Name </label>
                            <input class="form-control" type="text" name="full_name"
                                value="{{ auth()->user()->name ?? ($purchaseState['delivery_details']['full_name'] ?? '') }}"
                                placeholder="Your full name" required>
                        </div>
                        <div class="input-field">
                            <label for="email">Your Email Address </label>
                            <input class="form-control" type="email" name="email"
                                value="{{ auth()->user()->email ?? ($purchaseState['delivery_details']['email'] ?? '') }}"
                                placeholder="Your email address" required>
                        </div>
                    </div>
                    <div class="input-field">
                        <label for="phone-number">Contact Number</label>
                        <div class="phone-input-container">
                            <div class="flag-dropdown" id="flag-dropdown">
                                <div id="selected-flag" class="flag"
                                    style="background-image: url('https://flagcdn.com/w40/{{ getusercountry() }}.png');">
                                </div>
                                <div class="arrow">
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <g clip-path="url(#clip0_1379_14284)">
                                            <path d="M16.25 7.5L10 13.75L3.75 7.5" stroke="#1F2937"
                                                stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_1379_14284">
                                                <rect width="20" height="20" fill="white" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </div>
                            </div>
                            <div id="selected-code" class="country-code">{{ getusercountrycode() }}</div>
                            <input autocomplete="off" class="phone-input" name="phone-number" type="number"
                                min="0"
                                value="{{ auth()->check() ? auth()->user()->phone_number ?? ($purchaseState['delivery_details']['phone-number'] ?? '') : $purchaseState['delivery_details']['phone-number'] ?? '' }}"
                                placeholder="Your phone number" required />
                            <div id="country-dropdown" class="country-dropdown-menu"></div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="input-field">
                            <label for="city">City</label>
                            <input class="form-control" type="text" name="city"
                                value="{{ auth()->check() ? auth()->user()->city ?? ($purchaseState['delivery_details']['city'] ?? '') : $purchaseState['delivery_details']['city'] ?? '' }}"
                                required>
                        </div>
                        <div class="input-field">
                            <label for="zip_code">Zip / Postal Code</label>
                            <input class="form-control" type="text" name="zip_code"
                                value="{{ auth()->check() ? auth()->user()->zip ?? ($purchaseState['delivery_details']['zip_code'] ?? '') : $purchaseState['delivery_details']['zip_code'] ?? '' }}"
                                required>
                        </div>
                    </div>
                    <div class="input-field">
                        <label for="street_address">Street address </label>
                        <input class="form-control" type="text" name="street_address"
                            value="{{ auth()->check() ? auth()->user()->address_1 ?? (auth()->user()->address_2 ?? ($purchaseState['delivery_details']['street_address'] ?? '')) : $purchaseState['delivery_details']['street_address'] ?? '' }}"
                            required>
                    </div>
                    <div class="input-field">
                        <label for="notes">Notes (optional)</label>
                        <textarea name="notes" id="notes">{{ $purchaseState['delivery_details']['notes'] ?? '' }}</textarea>
                    </div>
                </form>
                {{-- <div class="file-preview-container"
                    style="margin-top: 20px; display: {{ isset($purchaseState['uploaded_files']) && !empty($purchaseState['uploaded_files']) ? 'block' : 'none' }};">
                    @if (isset($purchaseState['uploaded_files']) && is_array($purchaseState['uploaded_files']))
                    @foreach ($purchaseState['uploaded_files'] as $file)
                    @if (isset($file['name']) && isset($file['size']))
                    <div class="file-preview">
                        <span>{{ $file['name'] }} ({{ number_format($file['size'] / 1024, 2) }} KB)</span>
                        <button class="delete-file-btn" data-name="{{ $file['name'] }}"
                            data-size="{{ $file['size'] }}">Delete</button>
                    </div>
                    @endif
                    @endforeach
                    @endif
                </div> --}}
            </div>

            <div data-tab="5" data-class="needs-summary" class="payment-details service-tab">
                <h3 class="service-content-title">Payment Information</h3>
                <div id="payment-element" class="mt-4"></div>
                <div id="payment-message" class="hidden"></div>
            </div>

            <div class="service-summary hidden">
                <div id="calendar-container" style="display: none;">
                    <!-- Content generated by JS -->
                </div>
                <div id="meetings-summary-container" style="display: none;">
                    <h4 class="time-summary-title">Your Scheduled Meetings</h4>
                    <div id="meetings-summary-list">
                        <!-- List of meetings will be injected here by JS -->
                    </div>
                </div>
                <p class="summary-title">Service Summary</p>
                <div class="price-table">
                    @include('blocks.service_purchase.partials.summary', [
                        'services' => $selectedServices,
                        'total' => $total,
                        'purchaseState' => $purchaseState,
                    ])
                </div>
                <button id="summary-btn" class="btn-primary">Continue Purchase</button>
            </div>
            @if (isset($selectedServices) && $selectedServices->isNotEmpty() && $selectedServices->first()->id == 26)
                <div class="file-upload-section hidden">
                    <div class="input-field upload-section">
                        <h3>Document Upload Portal</h3>
                        <p>Securely upload your forms and supporting documents for expert review. At least one document
                            is
                            required to proceed.</p>
                        <div class="upload-area">
                            <div style="font-size: 24px;">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12" cy="12" r="10" stroke="#1e40af"
                                        stroke-width="2" fill="none" />
                                    <line x1="12" y1="8" x2="12" y2="16"
                                        stroke="#1e40af" stroke-width="2" />
                                    <line x1="8" y1="12" x2="16" y2="12"
                                        stroke="#1e40af" stroke-width="2" />
                                </svg>
                            </div>
                            <h4>Upload Documents</h4>
                            <p>Click choose files to browse (Max file size 2MB)</p>
                            <input type="file" id="document-upload" name="documents" multiple
                                style="display: none;">
                            <button type="button" onclick="document.getElementById('document-upload').click();"
                                style="background-color: #e0e7ff; border: none; padding: 10px 20px; border-radius: 5px; color: #1e40af; font-weight: 500;">Choose
                                Files
                            </button>
                        </div>
                    </div>

                    <div class="file-preview-container">
                        <!-- File previews will be rendered here by JavaScript after upload. -->
                    </div>
                    <button class="btn-primary confirm-upload-btn" disabled>Confirm</button>
                </div>
            @endif
        </div>
    </div>
    <!-- Member Details Modal -->
    <div id="member-details-modal" class="member-details-modal">
        <button type="button" class="close-modal-btn" aria-label="Close">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
        <div class="member-details-modal-content">
            <div id="modal-body">
                <!-- Dynamic content here -->
            </div>
        </div>
    </div>
</section>

<script src="https://js.stripe.com/v3/"></script>

<script>
    window.visaVerseConfig = {
        stripePublicKey: "{{ env('STRIPE_KEY') }}",
        csrfToken: "{{ csrf_token() }}",
        isUserLoggedIn: {{ Auth::check() && Auth::user()->type === 'user' ? 'true' : 'false' }},
        routes: {
            submitPurchase: "{{ route('submit.purchase') }}",
            createPaymentIntent: "{{ route('create.payment.intent') }}",
            applyCoupon: "{{ route('coupons.validate') }}",
            saveState: "{{ route('purchase.save_state') }}",
            loginPage: "{{ route('auth.loginpage') }}",
            submitFreePurchase: "{{ route('submit.free.purchase') }}",
            guestPurchase: "{{ route('guest.purchase') }}",
            uploadDocument: "{{ route('purchase.upload_document') }}",
            deleteDocument: "{{ route('purchase.delete_document') }}",
            storeDocumentPaths: "{{ route('purchase.storedocumentpaths') }}",


        },
        startTab: {{ $purchaseState['current_tab'] ?? 2 }},
        purchaseState: @json($purchaseState)
    };

    function toggleConditionalInput(selectElement, targetId) {
        const target = document.getElementById(targetId);
        if (!target) return;
        if (selectElement.value === 'yes') {
            target.style.display = 'block';
        } else {
            target.style.display = 'none';
        }
    }

    window.toggleConditionalInput = toggleConditionalInput;

    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('member-details-modal');
        if (modal) {
            const modalBody = document.getElementById('modal-body');
            const closeModalBtn = modal.querySelector('.close-modal-btn');

            // Add event delegation to handle dynamically added buttons
            document.addEventListener('click', function(event) {
                if (event.target.matches('.view-details-btn.read-more-btn') ||
                    event.target.closest('.view-details-btn.read-more-btn')) {

                    event.preventDefault();
                    // console.log('View Details button clicked');

                    const button = event.target.matches('.view-details-btn.read-more-btn') ?
                        event.target :
                        event.target.closest('.view-details-btn.read-more-btn');

                    const memberDetails = JSON.parse(button.getAttribute('data-member-details'));

                    const nl2br = (str) => (str || '').replace(/\n/g, '<br>');

                    let servicesHtml = '';
                    if (memberDetails.services) {
                        try {
                            const services = JSON.parse(memberDetails.services);
                            if (Array.isArray(services)) {
                                services.forEach(service => {
                                    servicesHtml += `
                                        <div class="expertise-card">
                                            <h4 class="card-title">${service.title || ''}</h4>
                                            <p class="card-description">${service.details || ''}</p>
                                        </div>
                                    `;
                                });
                            }
                        } catch (e) {
                            console.error("Could not parse member services:", e);
                        }
                    }

                    modalBody.innerHTML = `
                        <div class="modal-profile-grid">
                            <div class="left modal-profile-details">
                                <p class="name">${memberDetails.name || ''}</p>
                                <p class="position">${memberDetails.position || ''}</p>
                                <p class="description">${nl2br(memberDetails.message)}</p>
                                <ul>
                                    ${memberDetails.experience ? `<li><strong>Experience :</strong> ${nl2br(memberDetails.experience)}</li>` : ''}
                                    ${memberDetails.specialization ? `<li><strong>Specialization :</strong> ${nl2br(memberDetails.specialization)}</li>` : ''}
                                    ${memberDetails.reg_no ? `<li><strong>RCIC Registration Number :</strong> ${nl2br(memberDetails.reg_no)}</li>` : ''}
                                    ${memberDetails.language ? `<li><strong>Languages Spoken :</strong> ${nl2br(memberDetails.language)}</li>` : ''}
                                </ul>
                            </div>
                            <div class="right">
                                ${memberDetails.photo ? `<img src="${memberDetails.photo}" alt="${memberDetails.name || ''}">` : ''}
                            </div>
                        </div>

                        ${memberDetails.about ? `
                        <div class="modal-more-about">
                            <h2 class="section-title">More About ${memberDetails.name || ''}</h2>
                            <div class="modal-more-about-grid">
                                <div class="left">
                                    <p>${nl2br(memberDetails.about)}</p>
                                </div>
                                <div class="right">
                                    ${memberDetails.about_image ? `<img src="/${memberDetails.about_image}" alt="About ${memberDetails.name || ''}">` : ''}
                                </div>
                            </div>
                        </div>` : ''}

                        ${memberDetails.expertise || servicesHtml ? `
                        <div class="modal-expertise">
                            <h2 class="section-title">Areas of Expertise</h2>
                            ${memberDetails.expertise ? `<p>${nl2br(memberDetails.expertise)}</p>` : ''}
                            <div class="expertise-card-container">
                                ${servicesHtml}
                            </div>
                        </div>` : ''}
                    `;

                    modal.style.display = 'flex';
                    document.body.classList.add('modal-open');
                }
            });


            // Close modal on ESC key press
            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    const modal = document.querySelector('.member-details-modal');
                    if (modal && modal.style.display === 'flex') {
                        modal.style.display = 'none';
                        document.body.classList.remove('modal-open');
                    }
                }
            });

            closeModalBtn.addEventListener('click', function() {
                modal.style.display = 'none';
                document.body.classList.remove('modal-open');
            });
        }

    });


    const propertyTypeSelect = document.getElementById('service_17_property_type');
    if (propertyTypeSelect) {
        const rentFields = document.getElementById('rent-fields');
        const buyFields = document.getElementById('buy-fields');

        function togglePropertyFields() {
            if (propertyTypeSelect.value === 'rent') {
                rentFields.style.display = 'block';
                buyFields.style.display = 'none';
            } else if (propertyTypeSelect.value === 'buy') {
                rentFields.style.display = 'none';
                buyFields.style.display = 'block';
            } else {
                rentFields.style.display = 'none';
                buyFields.style.display = 'none';
            }
        }
        propertyTypeSelect.addEventListener('change', togglePropertyFields);
        togglePropertyFields();
    }
</script>

<script>
    const textareas = document.querySelectorAll(".word-limit");
    //   const wordCount = document.getElementById("wordCount");
    const limit = 50;

    textareas.forEach((textarea, index) => {
        textarea.addEventListener("input", () => {
            let words = textarea.value.trim().split(/\s+/);
            if (words[0] === "") words = []; // handle empty input
            if (words.length > limit) {
                textarea.value = words.slice(0, limit).join(" ");
                words = words.slice(0, limit);
            }
        });
    });
</script>

<script>
    document.addEventListener('change', function(event) {
        if (event.target.classList.contains('custom-file-input') || event.target.id === 'file-upload') {
            const fileInput = event.target;
            const container = fileInput.closest('.upload-container');
            const fileName = container.querySelector('.file-name');
            const file = fileInput.files[0];

            if (file) {
                // Check file size (max 2MB)
                if (file.size > 2 * 1024 * 1024) {
                    alert('File size must be less than 2MB');
                    fileInput.value = '';
                    fileName.textContent = 'No file chosen';
                    return;
                }

                // Check file type
                const allowedTypes = ['image/jpeg', 'image/png'];
                if (!allowedTypes.includes(file.type)) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid File Type',
                        text: 'Only JPEG and PNG files are allowed'
                    });
                    fileInput.value = '';
                    fileName.textContent = 'No file chosen';
                    return;
                }

                fileName.textContent = file.name;

            } else {
                fileName.textContent = 'No file chosen';
            }
        }
    });
</script>
