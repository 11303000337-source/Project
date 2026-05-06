@extends('layouts.app')

@section('content')
<div class="site-shell py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-5 text-center">
                        <div style="width: 80px; height: 80px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; box-shadow: 0 8px 20px rgba(102, 126, 234, 0.2);">
                            <i class="bi bi-envelope-check" style="color: white; font-size: 40px;"></i>
                        </div>

                        <h2 style="color: #3d2c22; margin-bottom: 10px; font-weight: 700;">Check Your Email</h2>
                        <p style="color: #7a6857; font-size: 16px; margin-bottom: 20px;">
                            We've sent a verification email to your inbox. Click the link in the email to activate your account.
                        </p>

                        <div style="background-color: #f8f9fa; border-left: 4px solid #667eea; padding: 15px; border-radius: 4px; margin-bottom: 25px; text-align: left;">
                            <p style="margin: 0; color: #555; font-size: 14px;">
                                <strong>Didn't receive the email?</strong><br>
                                • Check your spam or junk folder<br>
                                • Wait a few minutes and refresh your inbox<br>
                                • Make sure you entered the correct email address
                            </p>
                        </div>

                        <form action="{{ route('auth.resend-verification') }}" method="POST" style="margin-bottom: 15px;">
                            @csrf
                            <input type="hidden" name="email" value="{{ session('verification_email', '') }}">
                            <button type="submit" class="btn btn-primary" style="min-width: 200px;">
                                <i class="bi bi-arrow-clockwise" style="margin-right: 8px;"></i>
                                Resend Verification Email
                            </button>
                        </form>

                        <p style="color: #7a6857; font-size: 14px;">
                            <a href="{{ route('auth.login') }}" style="color: #667eea; text-decoration: none; font-weight: 600;">Back to Login</a>
                        </p>

                        <hr style="margin: 20px 0; border-color: #e0e0e0;">

                        <p style="color: #7a6857; font-size: 13px; margin: 0;">
                            The verification link will expire in 24 hours. If it expires, you'll need to request a new one.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
