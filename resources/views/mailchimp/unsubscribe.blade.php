@extends('themes.layouts.app')

@section('title', 'Unsubscribe Confirmation')

@section('styles')
<style>
    .unsubscribe-container {
        max-width: 500px;
        width: 100%;
        background: white;
        border-radius: 16px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        overflow: hidden;
        animation: slideIn 0.6s ease-out;
        margin: 40px auto;
    }
    
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .unsubscribe-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 40px 30px;
        text-align: center;
        position: relative;
    }
    
    .unsubscribe-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }
    
    .unsubscribe-icon {
        width: 80px;
        height: 80px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        backdrop-filter: blur(10px);
    }
    
    .unsubscribe-icon svg {
        width: 40px;
        height: 40px;
        fill: white;
    }
    
    .unsubscribe-title {
        color: white;
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 10px;
        position: relative;
        z-index: 1;
    }
    
    .unsubscribe-subtitle {
        color: rgba(255,255,255,0.9);
        font-size: 16px;
        font-weight: 400;
        position: relative;
        z-index: 1;
    }
    
    .unsubscribe-content {
        padding: 40px 30px;
        text-align: center;
    }
    
    .unsubscribe-message {
        color: #4a5568;
        font-size: 16px;
        margin-bottom: 30px;
        line-height: 1.7;
    }
    
    .success-message {
        color: #48bb78;
        font-weight: 600;
        display: block;
        margin-bottom: 10px;
        font-size: 18px;
    }
    
    .error-message {
        color: #f56565;
        font-weight: 600;
        display: block;
        margin-bottom: 10px;
        font-size: 18px;
    }
    
    .unsubscribe-btn {
        display: inline-block;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        text-decoration: none;
        padding: 14px 32px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 16px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }
    
    .unsubscribe-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        text-decoration: none;
        color: white;
    }
    
    .unsubscribe-footer {
        padding: 20px 30px;
        background: #f8f9fa;
        text-align: center;
        border-top: 1px solid #e9ecef;
    }
    
    .unsubscribe-footer-text {
        color: #6c757d;
        font-size: 14px;
    }
    
    .company-name {
        font-weight: 600;
        color: #495057;
    }
    
    @media (max-width: 640px) {
        .unsubscribe-container {
            margin: 20px 10px;
            border-radius: 12px;
        }
        
        .unsubscribe-header {
            padding: 30px 20px;
        }
        
        .unsubscribe-title {
            font-size: 24px;
        }
        
        .unsubscribe-content {
            padding: 30px 20px;
        }
        
        .unsubscribe-btn {
            padding: 12px 24px;
            font-size: 14px;
        }
    }
</style>
@endsection

@section('content')
<div class="unsubscribe-container">
    <div class="unsubscribe-header">
        <div class="unsubscribe-icon">
            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M3 8L10.13 13.25C11.16 13.99 12.84 13.99 13.87 13.25L21 8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M3 8C3 6.9 3.9 6 5 6H19C20.1 6 21 6.9 21 8V16C21 17.1 20.1 18 19 18H5C3.9 18 3 17.1 3 16V8Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <h1 class="unsubscribe-title">Unsubscribe Confirmation</h1>
        <p class="unsubscribe-subtitle">We're sorry to see you go</p>
    </div>
    
    <div class="unsubscribe-content">
        @if(session('already_unsubscribed'))
            <div class="already-unsubscribed-notice">
                <div class="unsubscribe-icon" style="background: rgba(255, 193, 7, 0.2); margin-bottom: 15px;">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z" fill="#FFC107"/>
                    </svg>
                </div>
                <h3 style="color: #FFC107; font-size: 20px; margin-bottom: 10px;">Already Unsubscribed</h3>
                <p class="unsubscribe-message">
                    This email address is already unsubscribed from our mailing list. 
                    You will not receive any promotional emails from us.
                </p>
            </div>
        @else
            @if(session('success'))
                <span class="success-message">{{ session('success') }}</span>
            @endif
            
            @if(session('error'))
                <span class="error-message">{{ session('error') }}</span>
            @endif
            
            <p class="unsubscribe-message">
                You have been successfully unsubscribed from our mailing list. 
                You will no longer receive promotional emails from us.
            </p>
        @endif
        
        <a href="{{ url('/') }}" class="unsubscribe-btn">Return to Homepage</a>
    </div>
    
    <div class="unsubscribe-footer">
        <p class="unsubscribe-footer-text">
            © {{ date('Y') }} <span class="company-name">VisaVerse</span> • All rights reserved
        </p>
    </div>
</div>
@endsection
