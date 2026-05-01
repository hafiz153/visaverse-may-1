@extends('themes.layouts.app')
@section('title', 'Reset Password')
@section('content')

    <section class="section login-page-section">
        <div class="container">
            <div class="auth-from-section ">
                <div class="form-head">
                    <h2 class="title">Password Reset</h2>
                    <p class="description">Please enter the OTP we send you in your email.</p>
                </div>
                <form class="form-container auth-form-container" action="{{ route('auth.password.update') }}" method="POST"
                    >
                    @csrf
                  <input type="hidden" name="email" value="{{ session('email') }}">

                    <div class="input-field otp">
                        <div class="otp-container">
                            <input class="form-control otp-field" autocomplete="off" maxlength="1" type="text" name="key-1"
                                required>
                            <input class="form-control otp-field" autocomplete="off" maxlength="1" type="text" name="key-2"
                                required>
                            <input class="form-control otp-field" autocomplete="off" maxlength="1" type="text" name="key-3"
                                required>
                            <input class="form-control otp-field" autocomplete="off" maxlength="1" type="text" name="key-4"
                                required>
                            <input class="form-control otp-field" autocomplete="off" maxlength="1" type="text" name="key-5"
                                required>
                        </div>
                    </div>
                    <div class="input-field position-relative" style="display: flex; flex-direction: column; gap: 0.25rem;">
                        <label for="new_password">New Password</label>
                        <div style="position: relative; display: flex; align-items: center;">
                            <input type="password" class="form-control password-toggle" id="new_password" name="new_password" required style="padding-right:44px;">
                            <span class="toggle-password"
                                  toggle="#new_password"
                                  style="position:absolute; right:10px; top:50%; transform:translateY(-50%); cursor:pointer; width:36px; height:36px; display:flex; align-items:center; justify-content:center;">
                                {{-- Beautiful modern eye icon (Heroicons outline) --}}
                                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="none" viewBox="0 0 24 24" stroke="#888" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </span>
                        </div>
                    </div>
                    <div class="input-field position-relative" style="display: flex; flex-direction: column; gap: 0.25rem;">
                        <label for="confirm_password">Confirm New Password</label>
                        <div style="position: relative; display: flex; align-items: center;">
                            <input type="password" class="form-control password-toggle" id="confirm_password" name="confirm_password" required style="padding-right:44px;">
                            <span class="toggle-password"
                                  toggle="#confirm_password"
                                  style="position:absolute; right:10px; top:50%; transform:translateY(-50%); cursor:pointer; width:36px; height:36px; display:flex; align-items:center; justify-content:center;">
                                {{-- Beautiful modern eye icon (Heroicons outline) --}}
                                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="none" viewBox="0 0 24 24" stroke="#888" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </span>
                        </div>
                    </div>
                    <div class="form-cta">
                        <button type="submit" class="btn-primary">Submit</button>
                    </div>
                </form>
                {{-- <p class="footer-text">Didn’t receive the email? <a href="{{ route('auth.loginpage') }}">Click to resend.</a></p> --}}
                <p class="footer-text">Back to <a href="{{ route('auth.loginpage') }}">Login.</a></p>
            </div>
        </div>
</section>

    @push('scripts')
    <style>
        /* Center the eye icon vertically and horizontally, make it look modern */
        .toggle-password svg {
            display: block;
            margin: 0 auto;
            transition: stroke 0.2s;
        }
        .toggle-password:hover svg {
            stroke: #222;
        }
        /* Fix input and icon alignment for password fields */
        .input-field .form-control.password-toggle {
            height: 44px;
            line-height: 44px;
            box-sizing: border-box;
        }
        .input-field .toggle-password {
            /* Already handled inline, but keep for fallback */
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
    <script>
$(document).ready(function() {
    // Handle OTP input fields
    $('.otp-field').on('input', function() {
        if ($(this).val()) {
            $(this).next('.otp-field').focus();
        }
    });

    $('.otp-field').on('keydown', function(e) {
        if (e.key === 'Backspace' && !$(this).val()) {
            $(this).prev('.otp-field').focus();
        }
    });

    // SVGs for eye and eye-off (Heroicons)
    const eyeIcon = `<svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="none" viewBox="0 0 24 24" stroke="#888" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>`;
    const eyeOffIcon = `<svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="none" viewBox="0 0 24 24" stroke="#888" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a10.05 10.05 0 012.908-4.412M6.634 6.634A9.956 9.956 0 0112 5c4.477 0 8.268 2.943 9.542 7a9.956 9.956 0 01-4.338 5.045M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18"/></svg>`;

    // Password eye toggle
    $('.toggle-password').on('click', function() {
        var input = $($(this).attr('toggle'));
        var type = input.attr('type');
        if (type === 'password') {
            input.attr('type', 'text');
            // Change icon to eye-off (modern)
            $(this).html(eyeOffIcon);
        } else {
            input.attr('type', 'password');
            // Change icon back to eye (modern)
            $(this).html(eyeIcon);
        }
    });

    // Ensure initial icon is always the eye (in case of back navigation)
    $('.toggle-password').each(function() {
        $(this).html(eyeIcon);
    });

    // Handle form submission
    $('.auth-form-container').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message,
                        showConfirmButton: false,
                        timer: 1500
                    }).then(function() {
                        window.location.href = response.redirect;
                    });
                }
            },
            error: function(xhr) {
                const response = xhr.responseJSON;
                let errorMessage = 'An error occurred during password reset.';

                if (response.errors) {
                    errorMessage = Object.values(response.errors)[0][0];
                } else if (response.message) {
                    errorMessage = response.message;
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: errorMessage
                });
            }
        });
    });
});
    </script>
    @endpush
@endsection