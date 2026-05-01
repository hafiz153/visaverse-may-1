@extends('themes.layouts.app')
@section('title', 'Login')
@section('content')

<section class="section login-page-section">
    <div class="container">
        <div class="auth-from-section">
            <div class="form-head">
                <h2 class="title">Welcome to VisaVerse</h2>
                <p class="description">New to Visaverse? <a href="{{ route('auth.register') }}">Create an Account.</a></p>
            </div>
            <form id="loginForm" class="form-container auth-form-container" action="{{ route('auth.login') }}" method="POST">
                @csrf
                <div class="input-field">
                    <input class="form-control" autocomplete="off" type="email" name="email"
                        placeholder="Enter your email address" required>
                </div>

                <div class="input-field">
                    <input class="form-control" autocomplete="off" type="password" name="password"
                        placeholder="Enter your password" required>
                    <svg class="icon toggle-password" width="20" height="20" viewBox="0 0 20 20" fill="none"
                        xmlns="http://www.w3.org/2000/svg" style="cursor: pointer;">
                        <!-- Eye closed icon (default) -->
                        <g class="eye-closed" clip-path="url(#clip0_1379_12135)">
                            <path d="M3.75 3.125L16.25 16.875" stroke="#9CA3AF" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M12.1012 12.3125C11.5277 12.8379 10.7774 13.128 9.99967 13.125C9.36894 13.1249 8.75299 12.934 8.23279 12.5773C7.7126 12.2206 7.31252 11.7149 7.08513 11.1266C6.85775 10.5383 6.81372 9.8949 6.95882 9.28109C7.10392 8.66728 7.43136 8.11173 7.8981 7.6875"
                                stroke="#9CA3AF" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path
                                d="M5.78125 5.35938C2.59375 6.96875 1.25 10 1.25 10C1.25 10 3.75 15.625 10 15.625C11.4645 15.6369 12.9108 15.2995 14.2188 14.6406"
                                stroke="#9CA3AF" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path
                                d="M16.2969 13.211C18 11.6875 18.75 10 18.75 10C18.75 10 16.25 4.37502 10 4.37502C9.45817 4.37395 8.91721 4.41838 8.38281 4.50783"
                                stroke="#9CA3AF" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path
                                d="M10.5859 6.92969C11.2505 7.05561 11.8561 7.39427 12.3113 7.89457C12.7665 8.39487 13.0466 9.02965 13.1094 9.70312"
                                stroke="#9CA3AF" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </g>
                        <!-- Eye open icon (hidden by default) -->
                        <g class="eye-open" style="display: none;">
                            <path d="M1.25 10S3.75 4.375 10 4.375S18.75 10 18.75 10S16.25 15.625 10 15.625S1.25 10 1.25 10Z" 
                                stroke="#9CA3AF" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="10" cy="10" r="3.125" stroke="#9CA3AF" stroke-width="1.5" 
                                stroke-linecap="round" stroke-linejoin="round"/>
                        </g>
                        <defs>
                            <clipPath id="clip0_1379_12135">
                                <rect width="20" height="20" fill="white" />
                            </clipPath>
                        </defs>
                    </svg>
                </div>
                
                <a class="forget-password" href="{{ route('auth.password.forgot') }}">Forgot Password?</a>

                <div class="form-cta">
                    <button type="submit" class="btn-primary">Login to my account</button>
                </div>
            </form>
            <div class="divider">
                <span class="line"></span>
                <span class="text">or</span>
                <span class="line"></span>
            </div>
            <div class="google-login">
                <a href="{{ route('auth.google') }}" class="nav-link">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_1379_12166)">
                            <path
                                d="M5.31891 14.5027L4.4835 17.6213L1.43011 17.6859C0.517594 15.9934 0 14.057 0 11.9992C0 10.0093 0.483938 8.13277 1.34175 6.48047H1.34241L4.06078 6.97884L5.25159 9.68091C5.00236 10.4075 4.86652 11.1875 4.86652 11.9992C4.86661 12.88 5.02617 13.724 5.31891 14.5027Z"
                                fill="#FBBB00" />
                            <path
                                d="M23.7921 9.75781C23.93 10.4837 24.0018 11.2334 24.0018 11.9996C24.0018 12.8587 23.9115 13.6967 23.7394 14.5051C23.1553 17.2558 21.6289 19.6578 19.5144 21.3576L19.5137 21.3569L16.0898 21.1822L15.6052 18.1572C17.0083 17.3343 18.1048 16.0466 18.6823 14.5051H12.2656V9.75781H18.776H23.7921Z"
                                fill="#518EF8" />
                            <path
                                d="M19.5114 21.3577L19.5121 21.3584C17.4556 23.0113 14.8433 24.0004 11.9996 24.0004C7.42969 24.0004 3.45652 21.4461 1.42969 17.6872L5.31848 14.5039C6.33187 17.2085 8.94089 19.1338 11.9996 19.1338C13.3143 19.1338 14.546 18.7784 15.6029 18.158L19.5114 21.3577Z"
                                fill="#28B446" />
                            <path
                                d="M19.6577 2.76262L15.7702 5.94525C14.6763 5.26153 13.3833 4.86656 11.9981 4.86656C8.87017 4.86656 6.21236 6.88017 5.24973 9.68175L1.3405 6.48131H1.33984C3.337 2.63077 7.36028 0 11.9981 0C14.9097 0 17.5794 1.03716 19.6577 2.76262Z"
                                fill="#F14336" />
                        </g>
                        <defs>
                            <clipPath id="clip0_1379_12166">
                                <rect width="24" height="24" fill="white" />
                            </clipPath>
                        </defs>
                    </svg>
                    <span>Login with Google</span>
                </a>
            </div>
        </div>
    </div>
</section>

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#loginForm').on('submit', function(e) {
                e.preventDefault();
                
                $.ajax({
                    url: "{{ route('auth.login') }}",
                    type: "POST",
                    data: $(this).serialize(),
                    success: function(response) {
                        if(response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: 'Login successful.',
                                showConfirmButton: false,
                                timer: 1500
                            }).then(() => {
                                window.location.href = response.redirect;
                            });
                        }
                    },
                    error: function(xhr) {
                        // console.log(xhr);
                        let errorMessage = xhr.responseJSON.message || 'Invalid credentials';
                        if(xhr.responseJSON && xhr.responseJSON.errors) {
                            errorMessage = '';
                            $.each(xhr.responseJSON.errors, function(key, value) {
                                errorMessage += value[0] + '<br>';
                            });
                        }
                        
                        Swal.fire({
                            icon: 'error',
                            title: 'Login Failed',
                            html: errorMessage,
                            confirmButtonText: 'OK'
                        });
                    }
                });
            });

            // Password toggle functionality
            $('.toggle-password').click(function() {
                let passwordField = $(this).siblings('input[type="password"], input[type="text"]');
                let eyeClosedIcon = $(this).find('.eye-closed');
                let eyeOpenIcon = $(this).find('.eye-open');
                
                if (passwordField.attr('type') === 'password') {
                    // Show password
                    passwordField.attr('type', 'text');
                    eyeClosedIcon.hide();
                    eyeOpenIcon.show();
                } else {
                    // Hide password
                    passwordField.attr('type', 'password');
                    eyeClosedIcon.show();
                    eyeOpenIcon.hide();
                }
            });
        });
    </script>
@endpush
@endsection