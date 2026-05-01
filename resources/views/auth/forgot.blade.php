@extends('themes.layouts.app')
@section('title', 'Forgot Password')
@section('content')
    <section class="section login-page-section">
        <div class="container">

            <div class="auth-from-section ">
                <div class="form-head">
                    <h2 class="title">Forgot Your Password?</h2>
                    <p class="description">No worries! Enter your registered email address, and we'll send you an OTP to
                        reset your password.</p>
                </div>
                <form class="form-container auth-form-container" action="{{ route('auth.password.email') }}" method="POST">
                    @csrf
                    @if ($errors->has('email'))
                        <div class="alert alert-danger">
                            {{ $errors->first('email') }}
                        </div>
                    @endif
                    <div class="input-field">
                        <input class="form-control" autocomplete="off" type="text" name="email"
                            placeholder="Your registered email address" required>
                    </div>
                    <div class="form-cta">
                        <button type="submit" class="btn-primary">Request password reset</button>
                    </div>
                </form>
                <p class="footer-text">Back to <a href="{{ route('auth.loginpage') }}">Login.</a></p>
            </div>
        </div>
    </section>
@endsection