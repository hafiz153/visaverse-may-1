@extends('layouts.user') {{-- Your main layout file --}}

@section('content')
<section class="section dashboard-section">
    <div class="container">
        @include('user.dashboard-sidebar') {{-- Your sidebar partial --}}

        <div class="dashboard-content">
            <!-- SECTION HEAD -->
            <div class="dashboard-head-section">
                <div class="text-content">
                    <h1 class="dashboard-head-title">My Account</h1>
                    <h3 class="dashboard-head-description">Here's an overview of your Account.</h3>
                </div>
            </div>

            {{-- Display Success Message & Validation Errors --}}
            @if (session('status'))
                <div class="alert alert-success" role="alert" style="background-color: #d4edda; color: #155724; padding: 1rem; border-radius: 5px; margin-bottom: 1rem;">
                    {{ session('status') }}
                </div>
            @endif
            @if ($errors->any())
                 <div class="alert alert-danger" style="background-color: #f8d7da; color: #721c24; padding: 1rem; border-radius: 5px; margin-bottom: 1rem;">
                     <ul>
                         @foreach ($errors->all() as $error)
                             <li>{{ $error }}</li>
                         @endforeach
                     </ul>
                 </div>
            @endif

            <form method="POST" action="{{ route('auth.profile.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <div class="update-info-form-container">
                    <!-- Personal Information -->
                    <div class="update-info-section update-personal-info">
                        <div class="form-section-title">Personal Information</div>
                        
                        <div class="profile-picture-container">
                            <div class="profile-picture">
                                <img id="profile-picture-preview" src="{{ auth()->user()->profile_photo ? asset('storage/' . auth()->user()->profile_photo) : 'https://i.imgur.com/S5d5C1q.jpg' }}" alt="Profile Picture">
                            </div>
                            <div class="profile-picture-upload">
                                <label for="profile_photo" class="change-image-btn">Change Image</label>
                                <input type="file" id="profile_photo" name="profile_photo" class="hidden" accept="image/png, image/jpeg">
                                <p class="upload-hint">Png, jpeg: 500x500 px</p>
                            </div>
                        </div>

                        <div class="form-builder-group grid-cols-2">
                            <div class="form-builder-input">
                                <label for="name">Name</label>
                                <input class="input-field" id="name" type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required>
                            </div>
                            <div class="form-builder-input">
                                <label for="email">Email</label>
                                <input class="input-field" id="email" type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required>
                            </div>
                        </div>

                        <div class="form-builder-group grid-cols-3">
                             <div class="form-builder-input">
                                <label for="phone_number">Contact Number</label>
                                <div class="phone-input-container">
                                    <span class="country-code-display">+880</span> {{-- This is static, for a dynamic one you'd need a JS library --}}
                                    <input class="phone-input" id="phone_number" name="phone_number" type="text" value="{{ old('phone_number', auth()->user()->phone_number) }}" placeholder="1234-56789">
                                </div>
                            </div>
                            <div class="form-builder-input">
                                <label for="gender">Gender</label>
                                <select id="gender" name="gender" class="form-builder-select">
                                    <option value="">Select Gender</option>
                                    <option value="Male" @selected(old('gender', auth()->user()->gender) == 'Male')>Male</option>
                                    <option value="Female" @selected(old('gender', auth()->user()->gender) == 'Female')>Female</option>
                                    <option value="Other" @selected(old('gender', auth()->user()->gender) == 'Other')>Other</option>
                                </select>
                            </div>
                            <div class="form-builder-input">
                                <label for="birth_date">Date of Birth</label>
                                <input class="input-field" id="birth_date" type="date" name="birth_date" value="{{ old('birth_date', auth()->user()->birth_date) }}">
                            </div>
                        </div>
                    </div>

                    <!-- Location Information -->
                    <div class="update-info-section update-location-info">
                        <div class="form-section-title">Location Information</div>
                        <div class="form-builder-group grid-cols-2">
                            <div class="form-builder-input">
                                <label for="address_line_1">Address Line 1</label>
                                <input class="input-field" id="address_line_1" type="text" name="address_line_1" value="{{ old('address_line_1', auth()->user()->address_line_1) }}">
                            </div>
                            <div class="form-builder-input">
                                <label for="address_line_2">Address Line 2 (optional)</label>
                                <input class="input-field" id="address_line_2" type="text" name="address_line_2" value="{{ old('address_line_2', auth()->user()->address_line_2) }}">
                            </div>
                        </div>
                        <div class="form-builder-group grid-cols-3">
                            <div class="form-builder-input">
                                <label for="country">Country</label>
                                <select id="country" class="form-builder-select" name="country">
                                    <option value="">Select a country</option>
                                    <option value="Bangladesh" @selected(old('country', auth()->user()->country) == 'Bangladesh')>Bangladesh</option>
                                    <option value="United States" @selected(old('country', auth()->user()->country) == 'United States')>United States</option>
                                    {{-- Add other countries as needed --}}
                                </select>
                            </div>
                            <div class="form-builder-input">
                                <label for="city">City</label>
                                <input class="input-field" id="city" type="text" name="city" value="{{ old('city', auth()->user()->city) }}">
                            </div>
                            <div class="form-builder-input">
                                <label for="zip_code">Zip / Postal Code</label>
                                <input class="input-field" id="zip_code" type="text" name="zip_code" value="{{ old('zip_code', auth()->user()->zip_code) }}">
                            </div>
                        </div>
                    </div>

                    <!-- Change Password -->
                    <div class="update-info-section update-password-info">
                        <div class="form-section-title">Change Password</div>
                        <div class="form-builder-group grid-cols-3">
                            <div class="form-builder-input">
                                <label for="current_password">Current Password</label>
                                <input class="input-field" id="current_password" type="password" name="current_password" placeholder="Your current password">
                            </div>
                            <div class="form-builder-input">
                                <label for="new_password">New Password</label>
                                <input class="input-field" id="new_password" type="password" name="new_password" placeholder="New password">
                            </div>
                            <div class="form-builder-input">
                                <label for="new_password_confirmation">Confirm New Password</label>
                                <input class="input-field" id="new_password_confirmation" type="password" name="new_password_confirmation" placeholder="Confirm new password">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="form-submit-button-container">
                    <button type="submit" class="btn btn-primary">Update Information</button>
                </div>
            </form>
        </div>
    </div>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const profilePhotoInput = document.getElementById('profile_photo');
    const profilePicturePreview = document.getElementById('profile-picture-preview');

    if (profilePhotoInput && profilePicturePreview) {
        profilePhotoInput.addEventListener('change', function (event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    profilePicturePreview.src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
    }
});
</script>
@endpush