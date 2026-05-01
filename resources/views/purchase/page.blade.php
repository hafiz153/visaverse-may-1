@extends('themes.layouts.app')

@section('content')


<style>
    /* Style for the selected consultant card for visual feedback */
    .rcic-consultant-card.selected {
        border: 2px solid #283AFF;
        box-shadow: 0 4px 12px rgba(40, 58, 255, 0.2);
    }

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



    .child-services-container {
        margin-top: 20px;
    }



    .input-field {
        position: relative;
        user-select: none;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .file-upload-section {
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
    }

    .confirm-upload-btn:hover:not(:disabled) {
        background-color: #1a2bb8;
    }
</style>

<section class="section select-service-section">
    <div class="container">
        <div class="back-button-container" style="display: none;">
            <button id="step-back-btn" class="back-btn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
                Back
            </button>
        </div>

        <div class="select-service-container">
            <div data-tab="1" class="service-content service-tab active">
                <h3 class="service-content-title">Selected Service</h3>
                <div class="selected-service-container {{ $selectedServices->isNotEmpty() ? 'active' : '' }}">
                    @include('blocks.service_purchase.partials.selected_services', ['services' => $selectedServices])
                </div>
                @if($selectedServices->isNotEmpty())
                    <button class="btn-primary continue-btn">Continue</button>
                @else
                    <p class="empty-state">Please select a service to continue</p>
                    <a href="/immigration-services" class="btn-primary">Browse Services</a>
                @endif
            </div>

            <div data-tab="2" class="select-your-rcic service-tab">
                <div
                    class="flex {{ $selectedServices->isNotEmpty() && in_array($selectedServices->first()->id, [13, 14, 15]) ? '' : 'justify-center' }}">
                    <div
                        class="w-{{ $selectedServices->isNotEmpty() && !in_array($selectedServices->first()->id, [16, 17]) ? '50' : '70' }} pr-4">
                        <h3 class="service-content-title">Select Your RCIC Consultant</h3>
                        <div class="rcic-consultant-cards mt-10">
                            @foreach($rcicMembers as $member)
                                <div data-consultant-key="{{ $member->id }}" data-consultant-name="{{ $member->name }}"
                                    data-requires-meeting="true" data-service-id="{{ $member->service_id }}"
                                    class="rcic-consultant-card {{ ($purchaseState['consultants'] ?? null) == $member->id ? 'selected' : '' }}">
                                    <div class="left"><img src="{{ $member->photo }}" alt="{{ $member->name }}"></div>
                                    <div class="right">
                                        <p class="user-name">{{ $member->name }}</p>
                                        <p class="user-title">Experience: {{ Str::limit($member->experience, 300, '...') }}
                                        </p>
                                        <p class="language">{{ $member->language }}</p>
                                        <p class="description">{{ Str::limit($member->message, 300, '...') }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @if ($selectedServices->isNotEmpty() && !in_array($selectedServices->first()->id, [13, 14, 15, 16, 17]))
                        <div class="w-50 pl-4">
                            <div id="sub-services-container"
                                class="child-services-container {{ $selectedServices->isNotEmpty() && isset($purchaseState['consultants']) ? '' : 'hidden' }}">
                                <h3 class="service-content-title mb-8">Available Sub-Services</h3>
                                @if($selectedServices->isNotEmpty())
                                    @foreach($selectedServices as $service)
                                        @if($service->children && $service->children->isNotEmpty())
                                            <div class="service-group">
                                                <div class="child-services-list">
                                                    @foreach($service->children as $childService)
                                                        <div class="child-service-item {{ isset($purchaseState['child_service']) && $purchaseState['child_service'] == $childService->id ? 'selected' : '' }}"
                                                            data-service-key="{{ $childService->id }}"
                                                            data-service-id="{{ $childService->id }}"
                                                            data-parent-service-id="{{ $service->id }}" @if ($service->id != 26 && $service->id != 28 && $service->id != 13 && $service->id != 14)
                                                            data-require-calender="true" @endif>
                                                            <div class="service-details">
                                                                <span class="service-name">{{ $childService->name }}</span>
                                                                <span
                                                                    class="service-price">${{ number_format($childService->price, 2) }}</span>
                                                            </div>
                                                            @if($childService->description)
                                                                <p class="service-description">{{ $childService->description }}</p>
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                @else
                                    <p class="empty-state">Select a consultant to view available sub-services.</p>
                                @endif
                            </div>
                        </div>
                    @elseif ($selectedServices->isNotEmpty() && in_array($selectedServices->first()->id, [13, 14, 15]))
                        <div class="w-50">
                            <div id="calendar-container"
                                class="calendar-wrapper {{ isset($purchaseState['consultants']) && !empty($purchaseState['consultants']) ? '' : 'hidden' }}">
                                <!-- Calendar will be dynamically inserted here -->
                            </div>
                            <div id="selected-times-container"
                                class="mt-4 {{ isset($purchaseState['meeting_times']) && !empty($purchaseState['meeting_times']) ? '' : 'hidden' }}">
                                <h4 class="font-medium mb-2">Selected Times</h4>
                                <div id="selected-times-list">
                                    @if(isset($purchaseState['meeting_times']) && !empty($purchaseState['meeting_times']))
                                        @foreach($purchaseState['meeting_times'] as $consultantId => $meetingData)
                                            <div class="meeting-confirmation mb-3 p-4 bg-gray-50 rounded-lg"
                                                data-consultant-id="{{ $consultantId }}"
                                                data-consultant-time="{{ $meetingData['timeConsultant'] ?? '' }}">
                                                <div class="flex justify-between items-start">
                                                    <div>
                                                        <p class="font-semibold text-green-600 mb-2">Meeting Scheduled!</p>
                                                        <p class="text-gray-700">With
                                                            <strong>{{ $meetingData['name'] }}</strong>
                                                        </p>
                                                        <p class="text-gray-600">{{ $meetingData['time'] }} (your local time)</p>
                                                        <p class="text-gray-500 text-sm">Consultant's time:
                                                            {{ \Carbon\Carbon::parse($meetingData['timeConsultant'])->format('l, F j, Y \a\t h:i A T') }}
                                                        </p>
                                                    </div>
                                                    <button
                                                        class="edit-meeting-btn px-3 py-1 text-sm text-blue-600 hover:text-blue-800 border border-blue-600 rounded">
                                                        Change time
                                                    </button>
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
                </div>
                <button class="btn-primary continue-btn">Continue</button>
            </div>

            <div data-tab="3" class="time-availability service-tab">
                <div class="flex justify-center">
                    <div
                        class="{{ $selectedServices->isNotEmpty() && $selectedServices->first()->id != 26 ? 'w-50 pr-4' : 'w-70' }}">
                        <h3 class="service-content-title">Selected Consultant & Services</h3>
                        <div>
                            <div class="selected-rcic-info {{ isset($purchaseState['consultants']) ? '' : 'hidden' }}">
                                <p class="font-semibold">Consultant: <span
                                        class="consultant-name">{{ $purchaseState['consultantsname'] ?? 'Not selected' }}</span>
                                </p>
                            </div>
                            <div class="child-services-container">
                                @if($selectedServices->isNotEmpty())
                                    @foreach($selectedServices as $service)
                                        @if($service->children && $service->children->isNotEmpty())
                                            <div class="service-group">
                                                <div class="child-services-list">
                                                    @foreach($service->children as $childService)
                                                        <div class="child-service-item {{ isset($purchaseState['child_service']) && $purchaseState['child_service'] == $childService->id ? 'selected' : '' }}"
                                                            data-service-key="{{ $childService->id }}"
                                                            data-service-id="{{ $childService->id }}">
                                                            <div class="service-details">
                                                                <span class="service-name">{{ $childService->name }}</span>
                                                                <span
                                                                    class="service-price">${{ number_format($childService->price, 2) }}</span>
                                                            </div>
                                                            @if($childService->description)
                                                                <p class="service-description">{{ $childService->description }}</p>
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
                    </div>
                    @if ($selectedServices->isNotEmpty() && $selectedServices->first()->id != 26)
                        <div class="w-50 pl-4">
                            @if ($selectedServices->first()->id == 13)
                                <div id="dependency-field-13" class="dependency-field">
                                    <h4>Fillup {{ $selectedServices->first()->name }} Details</h4>
                                    <h5 class="mt-4 mb-2">Personal Information</h5>
                                    <div>
                                        <label>First Name</label>
                                        <input type="text" class="form-control" name="service_13_first_name"
                                            value="{{ $purchaseState['service_13']['first_name'] ?? '' }}" required>
                                    </div>
                                    <div>
                                        <label>Last Name</label>
                                        <input type="text" class="form-control" name="service_13_last_name"
                                            value="{{ $purchaseState['service_13']['last_name'] ?? '' }}" required>
                                    </div>

                                    <div class="input-field">
                                        <label for="selected-code-13">Contact Number</label>
                                        <div class="phone-input-container">
                                            <div class="flag-dropdown" id="flag-dropdown-13">
                                                <div id="selected-flag-13" class="flag"
                                                    style="background-image: url('https://flagcdn.com/w40/ca.png');"></div>
                                                <div class="arrow">
                                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <g clip-path="url(#clip0_1379_14284)">
                                                            <path d="M16.25 7.5L10 13.75L3.75 7.5" stroke="#1F2937"
                                                                stroke-width="1.5" stroke-linecap="round"
                                                                stroke-linejoin="round"></path>
                                                        </g>
                                                        <defs>
                                                            <clipPath id="clip0_1379_14284">
                                                                <rect width="20" height="20" fill="white"></rect>
                                                            </clipPath>
                                                        </defs>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div id="selected-code-13" class="country-code">+1</div>
                                            <input autocomplete="off" class="phone-input" name="service_13_phone" type="tel"
                                                value="{{ $purchaseState['service_13']['phone'] ?? '' }}"
                                                placeholder="Your phone number" required>
                                            <div id="country-dropdown-13" class="country-dropdown-menu"></div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="input-field">
                                        <label for="service_13_date">Date</label>
                                        <input class="form-control" type="text" placeholder="Select date" autocomplete="off"
                                            name="service_13_date" value="{{ $purchaseState['service_13']['date'] ?? '' }}">
                                        <svg class="date-icon" width="21" height="20" viewBox="0 0 21 20" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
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
                                                    <rect width="20" height="20" fill="white" transform="translate(0.5)" />
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </div>
                                    <div>
                                        <label>Time</label>
                                        <div class="time-picker-container">
                                            <input type="text" class="time-picker-input form-control" name="service_13_time"
                                                value="{{ $purchaseState['service_13']['time'] ?? '' }}"
                                                placeholder="Select time" readonly>
                                            <div class="time-picker-dropdown" style="display: none;">
                                                <div class="time-picker-header">
                                                    <span class="time-picker-title">Select Time</span>
                                                    <button type="button" class="time-picker-close">&times;</button>
                                                </div>
                                                <div class="time-picker-body">
                                                    <div class="time-picker-hours">
                                                        <div class="time-picker-section-title">Hour</div>
                                                        <div class="time-picker-options hours-options">
                                                            @for($i = 0; $i <= 23; $i++)
                                                                <div class="time-picker-option"
                                                                    data-value="{{ sprintf('%02d', $i) }}">{{ sprintf('%02d', $i) }}
                                                                </div>
                                                            @endfor
                                                        </div>
                                                    </div>
                                                    <div class="time-picker-minutes">
                                                        <div class="time-picker-section-title">Minute</div>
                                                        <div class="time-picker-options minutes-options">
                                                            @for($i = 0; $i <= 59; $i++)
                                                                <div class="time-picker-option"
                                                                    data-value="{{ sprintf('%02d', $i) }}">{{ sprintf('%02d', $i) }}
                                                                </div>
                                                            @endfor
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="time-picker-footer">
                                                    <button type="button" class="time-picker-now">Now</button>
                                                    <button type="button" class="time-picker-clear">Clear</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <label>Place</label>
                                        <input class="form-control" type="text" name="service_13_place"
                                            placeholder="Enter place" value="{{ $purchaseState['service_13']['place'] ?? '' }}">
                                    </div>
                                </div>
                            @elseif ($selectedServices->first()->id == 15)
                                <div id="dependency-field-15" class="dependency-field">
                                    <h4>Fillup {{ $selectedServices->first()->name }} Details</h4>
                                    <div>
                                        <label>First Name</label>
                                        <input type="text" class="form-control" name="service_15_first_name"
                                            value="{{ $purchaseState['service_15']['first_name'] ?? '' }}" required>
                                    </div>
                                    <div>
                                        <label>Last Name</label>
                                        <input type="text" class="form-control" name="service_15_last_name"
                                            value="{{ $purchaseState['service_15']['last_name'] ?? '' }}" required>
                                    </div>
                                    <div>
                                        <label>Date of Birth</label>
                                        <input class="form-control" type="text" placeholder="Select date" autocomplete="off"
                                            name="service_15_date_of_birth"
                                            value="{{ $purchaseState['service_15']['date_of_birth'] ?? '' }}" required>
                                    </div>
                                    <div>
                                        <label>Passport Number</label>
                                        <input type="text" class="form-control" name="service_15_passport_number"
                                            value="{{ $purchaseState['service_15']['passport_number'] ?? '' }}" required>
                                    </div>
                                    <div>
                                        <label>Current Address</label>
                                        <textarea class="form-control" name="service_15_address"
                                            required>{{ $purchaseState['service_15']['address'] ?? '' }}</textarea>
                                    </div>
                                    <div class="input-field">
                                        <label for="selected-code">Contact Number</label>
                                        <div class="phone-input-container">
                                            <div class="flag-dropdown" id="flag-dropdown">
                                                <div id="selected-flag" class="flag"
                                                    style="background-image: url('https://flagcdn.com/w40/ca.png');"></div>
                                                <div class="arrow">
                                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <g clip-path="url(#clip0_1379_14284)">
                                                            <path d="M16.25 7.5L10 13.75L3.75 7.5" stroke="#1F2937"
                                                                stroke-width="1.5" stroke-linecap="round"
                                                                stroke-linejoin="round"></path>
                                                        </g>
                                                        <defs>
                                                            <clipPath id="clip0_1379_14284">
                                                                <rect width="20" height="20" fill="white"></rect>
                                                            </clipPath>
                                                        </defs>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div id="selected-code" class="country-code">+1</div>
                                            <input autocomplete="off" class="phone-input" name="service_15_phone" type="tel"
                                                value="{{ $purchaseState['service_15']['phone'] ?? '' }}"
                                                placeholder="Your phone number" required>
                                            <div id="country-dropdown" class="country-dropdown-menu"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <label>Email Address</label>
                                        <input type="email" class="form-control" name="service_15_email"
                                            value="{{ $purchaseState['service_15']['email'] ?? '' }}" required>
                                    </div>
                                    <div class="input-field form-group select-wrapper">
                                        <label>Current Immigration Status</label>
                                        <select class="form-control" name="service_15_immigration_status" required>
                                            <option value="" disabled {{ !isset($purchaseState['service_15']['immigration_status']) ? 'selected' : '' }}>
                                                Select Status</option>
                                            <option value="student" {{ ($purchaseState['service_15']['immigration_status'] ?? '') === 'student' ? 'selected' : '' }}>Student</option>
                                            <option value="worker" {{ ($purchaseState['service_15']['immigration_status'] ?? '') === 'worker' ? 'selected' : '' }}>Worker</option>
                                            <option value="visitor" {{ ($purchaseState['service_15']['immigration_status'] ?? '') === 'visitor' ? 'selected' : '' }}>Visitor</option>
                                            <option value="permanent_resident" {{ ($purchaseState['service_15']['immigration_status'] ?? '') === 'permanent_resident' ? 'selected' : '' }}>Permanent Resident</option>
                                            <option value="citizen" {{ ($purchaseState['service_15']['immigration_status'] ?? '') === 'citizen' ? 'selected' : '' }}>Citizen</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label>Additional Information</label>
                                        <textarea class="form-control" name="service_15_additional_info"
                                            placeholder="Any additional information you'd like to provide">{{ $purchaseState['service_15']['additional_info'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            @elseif ($selectedServices->first()->id == 16)
                                <div id="dependency-field-16" class="dependency-field">
                                    <h4>Fillup {{ $selectedServices->first()->name }} Details</h4>

                                    <h5 class="mt-4 mb-3">Personal Information</h5>

                                    <div>
                                        <label>First Name</label>
                                        <input type="text" class="form-control" name="service_16_first_name"
                                            value="{{ $purchaseState['service_16']['first_name'] ?? '' }}" required>
                                    </div>

                                    <div>
                                        <label>Last Name</label>
                                        <input type="text" class="form-control" name="service_16_last_name"
                                            value="{{ $purchaseState['service_16']['last_name'] ?? '' }}" required>
                                    </div>

                                    <div>
                                        <label>Current Address</label>
                                        <textarea class="form-control" name="service_16_address"
                                            required>{{ $purchaseState['service_16']['address'] ?? '' }}</textarea>
                                    </div>

                                    <div class="input-field">
                                        <label for="selected-code">Contact Number</label>
                                        <div class="phone-input-container">
                                            <div class="flag-dropdown" id="flag-dropdown">
                                                <div id="selected-flag" class="flag"
                                                    style="background-image: url('https://flagcdn.com/w40/ca.png');"></div>
                                                <div class="arrow">
                                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <g clip-path="url(#clip0_1379_14284)">
                                                            <path d="M16.25 7.5L10 13.75L3.75 7.5" stroke="#1F2937"
                                                                stroke-width="1.5" stroke-linecap="round"
                                                                stroke-linejoin="round"></path>
                                                        </g>
                                                        <defs>
                                                            <clipPath id="clip0_1379_14284">
                                                                <rect width="20" height="20" fill="white"></rect>
                                                            </clipPath>
                                                        </defs>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div id="selected-code" class="country-code">+1</div>
                                            <input autocomplete="off" class="phone-input" name="service_16_phone" type="tel"
                                                value="{{ $purchaseState['service_16']['phone'] ?? '' }}"
                                                placeholder="Your phone number" required>
                                            <div id="country-dropdown" class="country-dropdown-menu"></div>
                                        </div>
                                    </div>

                                    <div>
                                        <label>Email Address</label>
                                        <input type="email" class="form-control" name="service_16_email"
                                            value="{{ $purchaseState['service_16']['email'] ?? '' }}" required>
                                    </div>


                                    <h5 class="mt-4 mb-3">Insurance Requirements</h5>

                                    <div class="input-field form-group select-wrapper">
                                        <label>Insurance Type Required</label>
                                        <select class="form-control" name="service_16_insurance_type" required>
                                            <option value="" disabled {{ !isset($purchaseState['service_16']['insurance_type']) ? 'selected' : '' }}>Select Insurance Type</option>
                                            <option value="health_insurance" {{ ($purchaseState['service_16']['insurance_type'] ?? '') === 'health_insurance' ? 'selected' : '' }}>Health Insurance</option>
                                            <option value="life_insurance" {{ ($purchaseState['service_16']['insurance_type'] ?? '') === 'life_insurance' ? 'selected' : '' }}>Life Insurance</option>
                                            <option value="travel_insurance" {{ ($purchaseState['service_16']['insurance_type'] ?? '') === 'travel_insurance' ? 'selected' : '' }}>Travel Insurance</option>
                                            <option value="auto_insurance" {{ ($purchaseState['service_16']['insurance_type'] ?? '') === 'auto_insurance' ? 'selected' : '' }}>Auto Insurance</option>
                                            <option value="home_insurance" {{ ($purchaseState['service_16']['insurance_type'] ?? '') === 'home_insurance' ? 'selected' : '' }}>Home Insurance</option>
                                            <option value="business_insurance" {{ ($purchaseState['service_16']['insurance_type'] ?? '') === 'business_insurance' ? 'selected' : '' }}>Business Insurance</option>
                                            <option value="disability_insurance" {{ ($purchaseState['service_16']['insurance_type'] ?? '') === 'disability_insurance' ? 'selected' : '' }}>Disability Insurance</option>
                                            <option value="critical_illness" {{ ($purchaseState['service_16']['insurance_type'] ?? '') === 'critical_illness' ? 'selected' : '' }}>Critical Illness Insurance
                                            </option>
                                        </select>
                                    </div>

                                    <div>
                                        <label>Additional Information</label>
                                        <textarea class="form-control" name="service_16_additional_info"
                                            placeholder="Any additional information or specific requirements">{{ $purchaseState['service_16']['additional_info'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            @elseif ($selectedServices->first()->id == 17)
                                <div id="dependency-field-17" class="dependency-field">
                                    <h4>Fillup {{ $selectedServices->first()->name }} Details</h4>

                                    <h5 class="mt-4 mb-3">Personal Information</h5>

                                    <div>
                                        <label>First Name</label>
                                        <input type="text" class="form-control" name="service_17_first_name"
                                            value="{{ $purchaseState['service_17']['first_name'] ?? '' }}" required>
                                    </div>

                                    <div>
                                        <label>Last Name</label>
                                        <input type="text" class="form-control" name="service_17_last_name"
                                            value="{{ $purchaseState['service_17']['last_name'] ?? '' }}" required>
                                    </div>

                                    <div class="input-field">
                                        <label for="selected-code">Contact Number</label>
                                        <div class="phone-input-container">
                                            <div class="flag-dropdown" id="flag-dropdown">
                                                <div id="selected-flag" class="flag"
                                                    style="background-image: url('https://flagcdn.com/w40/ca.png');"></div>
                                                <div class="arrow">
                                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <g clip-path="url(#clip0_1379_14284)">
                                                            <path d="M16.25 7.5L10 13.75L3.75 7.5" stroke="#1F2937"
                                                                stroke-width="1.5" stroke-linecap="round"
                                                                stroke-linejoin="round"></path>
                                                        </g>
                                                        <defs>
                                                            <clipPath id="clip0_1379_14284">
                                                                <rect width="20" height="20" fill="white"></rect>
                                                            </clipPath>
                                                        </defs>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div id="selected-code" class="country-code">+1</div>
                                            <input autocomplete="off" class="phone-input" name="service_17_phone" type="tel"
                                                value="{{ $purchaseState['service_17']['phone'] ?? '' }}"
                                                placeholder="Your phone number" required>
                                            <div id="country-dropdown" class="country-dropdown-menu"></div>
                                        </div>
                                    </div>

                                    <div>
                                        <label>Email Address</label>
                                        <input type="email" class="form-control" name="service_17_email"
                                            value="{{ $purchaseState['service_17']['email'] ?? '' }}" required>
                                    </div>

                                    <h5 class="mt-4 mb-3">Location & Property Details</h5>

                                    <div>
                                        <label>City</label>
                                        <input type="text" class="form-control" name="service_17_city"
                                            value="{{ $purchaseState['service_17']['city'] ?? '' }}" required>
                                    </div>

                                    <div>
                                        <label>Province</label>
                                        <input type="text" class="form-control" name="service_17_province"
                                            value="{{ $purchaseState['service_17']['province'] ?? '' }}" required
                                            placeholder="Enter Province">
                                    </div>

                                    <div>
                                        <label>Postal Code</label>
                                        <input type="text" class="form-control" name="service_17_postal_code"
                                            value="{{ $purchaseState['service_17']['postal_code'] ?? '' }}"
                                            placeholder="A1A 1A1" required>
                                    </div>

                                    <div>
                                        <label>Current Address</label>
                                        <textarea class="form-control" name="service_17_address"
                                            required>{{ $purchaseState['service_17']['address'] ?? '' }}</textarea>
                                    </div>

                                    <div>
                                        <label for="service_17_property_type">Property Type</label>
                                        <select class="form-control" name="service_17_property_type"
                                            id="service_17_property_type" required>
                                            <option value="" disabled {{ !isset($purchaseState['service_17']['property_type']) ? 'selected' : '' }}>Select Property Type</option>
                                            <option value="buy" {{ ($purchaseState['service_17']['property_type'] ?? '') === 'buy' ? 'selected' : '' }}>Buy</option>
                                            <option value="rent" {{ ($purchaseState['service_17']['property_type'] ?? '') === 'rent' ? 'selected' : '' }}>Rent</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label>Number of Rooms</label>
                                        <select class="form-control" name="service_17_rooms" required>
                                            <option value="" disabled {{ !isset($purchaseState['service_17']['rooms']) ? 'selected' : '' }}>Select Number of Rooms</option>
                                            <option value="1" {{ ($purchaseState['service_17']['rooms'] ?? '') === '1' ? 'selected' : '' }}>1 Room</option>
                                            <option value="2" {{ ($purchaseState['service_17']['rooms'] ?? '') === '2' ? 'selected' : '' }}>2 Rooms</option>
                                            <option value="3" {{ ($purchaseState['service_17']['rooms'] ?? '') === '3' ? 'selected' : '' }}>3 Rooms</option>
                                            <option value="4" {{ ($purchaseState['service_17']['rooms'] ?? '') === '4' ? 'selected' : '' }}>4 Rooms</option>
                                            <option value="5" {{ ($purchaseState['service_17']['rooms'] ?? '') === '5' ? 'selected' : '' }}>5+ Rooms</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label>Additional Information</label>
                                        <textarea class="form-control" name="service_17_additional_info"
                                            placeholder="Any additional information or specific requirements">{{ $purchaseState['service_17']['additional_info'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            @elseif ($selectedServices->first()->id == 14)
                                <div id="dependency-field-14" class="dependency-field">
                                    <h4>Fillup {{ $selectedServices->first()->name }} Details</h4>
                                    <div>
                                        <label>First Name</label>
                                        <input type="text" class="form-control" name="service_14_first_name"
                                            value="{{ $purchaseState['service_14']['first_name'] ?? '' }}" required>
                                    </div>
                                    <div>
                                        <label>Last Name</label>
                                        <input type="text" class="form-control" name="service_14_last_name"
                                            value="{{ $purchaseState['service_14']['last_name'] ?? '' }}" required>
                                    </div>
                                    <div>
                                        <label>Nationality</label>
                                        <input type="text" class="form-control" name="service_14_nationality"
                                            value="{{ $purchaseState['service_14']['nationality'] ?? '' }}" required>
                                    </div>

                                    <div class="input-field form-group select-wrapper">
                                        <label>Current Immigration Status</label>
                                        <select class="form-control" name="service_14_immigration_status" required>
                                            <option value="" disabled {{ !isset($purchaseState['service_14']['immigration_status']) ? 'selected' : '' }}>
                                                Select Status</option>
                                            <option value="student" {{ ($purchaseState['service_14']['immigration_status'] ?? '') === 'student' ? 'selected' : '' }}>Student</option>
                                            <option value="worker" {{ ($purchaseState['service_14']['immigration_status'] ?? '') === 'worker' ? 'selected' : '' }}>Worker</option>
                                            <option value="visitor" {{ ($purchaseState['service_14']['immigration_status'] ?? '') === 'visitor' ? 'selected' : '' }}>Visitor</option>
                                            <option value="permanent_resident" {{ ($purchaseState['service_14']['immigration_status'] ?? '') === 'permanent_resident' ? 'selected' : '' }}>Permanent Resident</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label>Current Address</label>
                                        <textarea class="form-control" name="service_14_address"
                                            required>{{ $purchaseState['service_14']['address'] ?? '' }}</textarea>
                                    </div>
                                    <div class="input-field">
                                        <label for="selected-code">Contact Number</label>
                                        <div class="phone-input-container">
                                            <div class="flag-dropdown" id="flag-dropdown">
                                                <div id="selected-flag" class="flag"
                                                    style="background-image: url('https://flagcdn.com/w40/ca.png');"></div>
                                                <div class="arrow">
                                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <g clip-path="url(#clip0_1379_14284)">
                                                            <path d="M16.25 7.5L10 13.75L3.75 7.5" stroke="#1F2937"
                                                                stroke-width="1.5" stroke-linecap="round"
                                                                stroke-linejoin="round"></path>
                                                        </g>
                                                        <defs>
                                                            <clipPath id="clip0_1379_14284">
                                                                <rect width="20" height="20" fill="white"></rect>
                                                            </clipPath>
                                                        </defs>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div id="selected-code" class="country-code">+1</div>
                                            <input autocomplete="off" class="phone-input" name="service_14_phone" type="tel"
                                                value="{{ $purchaseState['service_14']['phone'] ?? '' }}"
                                                placeholder="Your phone number" required>
                                            <div id="country-dropdown" class="country-dropdown-menu"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <label>Email Address</label>
                                        <input type="email" class="form-control" name="service_14_email"
                                            value="{{ $purchaseState['service_14']['email'] ?? '' }}" required>
                                    </div>
                                    <div class="input-field">
                                        <label for="service_14_date">Date</label>
                                        <input class="form-control" type="text" placeholder="Select date" autocomplete="off"
                                            name="service_14_start_date"
                                            value="{{ $purchaseState['service_14']['start_date'] ?? '' }}" required>
                                        <svg class="date-icon" width="21" height="20" viewBox="0 0 21 20" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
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
                                                    <rect width="20" height="20" fill="white" transform="translate(0.5)" />
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </div>
                                    <div class="input-field form-group select-wrapper">
                                        <label>Preferred Slot </label>
                                        <select class="form-control form-select" name="service_14_preferred_slot" required>
                                            <option value="" disabled {{ !isset($purchaseState['service_14']['preferred_slot']) ? 'selected' : '' }}>Select Slot</option>
                                            <option value="morning" {{ ($purchaseState['service_14']['preferred_slot'] ?? '') === 'morning' ? 'selected' : '' }}>Morning</option>
                                            <option value="afternoon" {{ ($purchaseState['service_14']['preferred_slot'] ?? '') === 'afternoon' ? 'selected' : '' }}>Afternoon</option>
                                        </select>
                                    </div>
                                </div>
                            @elseif ($selectedServices->first()->id == 28)
                                <div id="dependency-field-28" class="dependency-field">
                                    <h3>Additional Information for
                                        {{ $selectedServices->first()->name }}
                                    </h3>
                                    <div class="input-field form-group select-wrapper">
                                        <label>Select Your Form</label>
                                        <select class="form-control" name="service_28_form">
                                            <option value="" disabled {{ !isset($purchaseState['service_28']['form']) ? 'selected' : '' }}>Select Form</option>
                                            <option value="student-visa-application" {{ ($purchaseState['service_28']['form'] ?? '') === 'student-visa-application' ? 'selected' : '' }}>Student Visa Application
                                                Form</option>
                                            <option value="tourist-visa-application" {{ ($purchaseState['service_28']['form'] ?? '') === 'tourist-visa-application' ? 'selected' : '' }}>Tourist Visa Application
                                            </option>
                                            <option value="super-visa" {{ ($purchaseState['service_28']['form'] ?? '') === 'super-visa' ? 'selected' : '' }}>Super Visa</option>
                                            <option value="pr-application" {{ ($purchaseState['service_28']['form'] ?? '') === 'pr-application' ? 'selected' : '' }}>PR Application</option>
                                            <option value="work-permit-application" {{ ($purchaseState['service_28']['form'] ?? '') === 'work-permit-application' ? 'selected' : '' }}>Work Permit Application
                                            </option>
                                            <option value="pgwp-application" {{ ($purchaseState['service_28']['form'] ?? '') === 'pgwp-application' ? 'selected' : '' }}>PGWP Post Graduate Work Permit
                                                Application</option>
                                            <option value="student-to-work-permit" {{ ($purchaseState['service_28']['form'] ?? '') === 'student-to-work-permit' ? 'selected' : '' }}>Student to Work Permit
                                            </option>
                                            <option value="student-visa-extension" {{ ($purchaseState['service_28']['form'] ?? '') === 'student-visa-extension' ? 'selected' : '' }}>Student Visa Extension
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            @else
                                <div id="calendar-container"
                                    class="calendar-wrapper {{ isset($purchaseState['consultants']) ? '' : 'hidden' }}">
                                    <!-- Calendar will be dynamically inserted here -->
                                </div>
                                <div id="selected-times-container"
                                    class="mt-4 {{ isset($purchaseState['meeting_times']) && !empty($purchaseState['meeting_times']) ? '' : 'hidden' }}">
                                    <h4 class="font-medium mb-2">Selected Times</h4>
                                    <div id="selected-times-list">
                                        @if(isset($purchaseState['meeting_times']) && !empty($purchaseState['meeting_times']))
                                            @foreach($purchaseState['meeting_times'] as $consultantId => $meetingData)
                                                <div class="meeting-confirmation mb-3 p-4 bg-gray-50 rounded-lg"
                                                    data-consultant-id="{{ $consultantId }}"
                                                    data-consultant-time="{{ $meetingData['timeConsultant'] ?? '' }}">
                                                    <div class="flex justify-between items-start">
                                                        <div>
                                                            <p class="font-semibold text-green-600 mb-2">Meeting Scheduled!</p>
                                                            <p class="text-gray-700">With
                                                                <strong>{{ $meetingData['name'] }}</strong>
                                                            </p>
                                                            <p class="text-gray-600">{{ $meetingData['time'] }} (your local time)</p>
                                                            <p class="text-gray-500 text-sm">Consultant's time:
                                                                {{ \Carbon\Carbon::parse($meetingData['timeConsultant'])->format('l, F j, Y \a\t h:i A T') }}
                                                            </p>
                                                        </div>
                                                        <button
                                                            class="edit-meeting-btn px-3 py-1 text-sm text-blue-600 hover:text-blue-800 border border-blue-600 rounded">
                                                            Change time
                                                        </button>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @else
                                            <p class="empty-state">No meeting times selected yet.</p>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
                @if ($selectedServices->isNotEmpty() && in_array($selectedServices->first()->id, [13, 14, 15, 16, 17]))
                    <button class="btn-primary confirm-btn">Confirm</button>
                @else
                    <button class="btn-primary continue-btn">Continue</button>
                @endif
            </div>

            <div data-tab="4" data-class="needs-summary" class="contact-details service-tab">
                <h3 class="service-content-title">Delivery details</h3>
                <form id="delivery-details-form" class="form-container contact-details-from">
                    <div class="form-group">
                        <div class="input-field">
                            <label for="full_name">Your Name</label>
                            <input class="form-control" type="text" name="full_name"
                                value="{{ auth()->user()->name ?? ($purchaseState['delivery_details']['full_name'] ?? '') }}"
                                placeholder="Your full name" required>
                        </div>
                        <div class="input-field">
                            <label for="email">Your Email</label>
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
                                    style="background-image: url('https://flagcdn.com/w40/ca.png');"></div>
                                <div class="arrow">
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <g clip-path="url(#clip0_1379_14284)">
                                            <path d="M16.25 7.5L10 13.75L3.75 7.5" stroke="#1F2937" stroke-width="1.5"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_1379_14284">
                                                <rect width="20" height="20" fill="white" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </div>
                            </div>
                            <div id="selected-code" class="country-code">+1</div>
                            <input autocomplete="off" class="phone-input" name="phone-number" type="tel"
                                value="{{ $purchaseState['delivery_details']['phone-number'] ?? '' }}"
                                placeholder="Your phone number" required />
                            <div id="country-dropdown" class="country-dropdown-menu"></div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="input-field">
                            <label for="city">City</label>
                            <input class="form-control" type="text" name="city"
                                value="{{ $purchaseState['delivery_details']['city'] ?? '' }}" required>
                        </div>
                        <div class="input-field">
                            <label for="zip_code">Zip / Postal Code</label>
                            <input class="form-control" type="text" name="zip_code"
                                value="{{ $purchaseState['delivery_details']['zip_code'] ?? '' }}" required>
                        </div>
                    </div>
                    <div class="input-field">
                        <label for="street_address">Street address</label>
                        <input class="form-control" type="text" name="street_address"
                            value="{{ $purchaseState['delivery_details']['street_address'] ?? '' }}" required>
                    </div>
                    <div class="input-field">
                        <label for="notes">Notes (optional)</label>
                        <textarea name="notes"
                            id="notes">{{ $purchaseState['delivery_details']['notes'] ?? '' }}</textarea>
                    </div>
                </form>
                {{-- <div class="file-preview-container"
                    style="margin-top: 20px; display: {{ isset($purchaseState['uploaded_files']) && !empty($purchaseState['uploaded_files']) ? 'block' : 'none' }};">
                    @if(isset($purchaseState['uploaded_files']) && is_array($purchaseState['uploaded_files']))
                    @foreach ($purchaseState['uploaded_files'] as $file)
                    @if(isset($file['name']) && isset($file['size']))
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
                    @include('blocks.service_purchase.partials.summary', ['services' => $selectedServices, 'total' => $total, 'purchaseState' => $purchaseState])
                </div>
                <button id="summary-btn" class="btn-primary">Continue Purchase</button>
            </div>
            @if (isset($selectedServices) && $selectedServices->isNotEmpty() && $selectedServices->first()->id == 26)
                <div class="file-upload-section hidden">
                    <div class="input-field upload-section">
                        <h3>Document Upload Portal</h3>
                        <p>Securely upload your forms and supporting documents for expert review. At least one document is
                            required to proceed.</p>
                        <div class="upload-area">
                            <div style="font-size: 24px;">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12" cy="12" r="10" stroke="#1e40af" stroke-width="2" fill="none" />
                                    <line x1="12" y1="8" x2="12" y2="16" stroke="#1e40af" stroke-width="2" />
                                    <line x1="8" y1="12" x2="16" y2="12" stroke="#1e40af" stroke-width="2" />
                                </svg>
                            </div>
                            <h4>Upload Documents</h4>
                            <p>Click choose files to browse</p>
                            <input type="file" id="document-upload" name="documents" multiple style="display: none;">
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
</section>

<script src="https://js.stripe.com/v3/"></script>

<script>
    window.visaVerseConfig = {
        stripePublicKey: "{{ env('STRIPE_KEY') }}",
        csrfToken: "{{ csrf_token() }}",
        isUserLoggedIn: {{ Auth::check() && Auth::user()->type === "user" ? 'true' : 'false' }},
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
    startTab: {{ $purchaseState['current_tab'] ?? 1 }},
            purchaseState: @json($purchaseState)
        };

</script>

@endsection