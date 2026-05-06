@extends('layouts.auth')

@section('content')
<style>
    .otp-wrap { padding: 1.5rem; background: #f3f6f9; }
    .otp-card { max-width: 980px; width:100%; border-radius: 20px; overflow:hidden; background: var(--card-surface); }
    .otp-left { background: transparent; position:relative; border-top-left-radius:20px; border-bottom-left-radius:20px; overflow:hidden; }
    .otp-left .h1, .otp-left h1, .otp-left p { color: #ffffff !important; }
    .otp-left .left-logo { position: absolute; top: 18px; left: 18px; z-index: 4; display:flex; align-items:center; gap:8px; }
    .otp-left .left-logo img { height: 50px; width: auto; filter: none; }
    @media (max-width: 576px) {
        .otp-left .left-logo img { height: 40px; }
    }
    .otp-left-bg { background-size: cover; background-position: center; }
    .left-testimonial { position: absolute; bottom: 28px; left: 24px; z-index: 4; max-width: 220px; }
    .otp-left .text-badge { border: 2px solid rgba(255, 255, 255, 0.95); padding: 14px 18px; border-radius: 10px; background: rgba(255,255,255,0.04); display:inline-block; }
    .otp-left .text-badge h1 { margin:0 0 8px 0; }
    .otp-left .text-badge p { margin:0; font-weight:700; }

    :root { --login-accent: #8b5a3a; }
        :root{
            --login-accent: #8b5a3a;
            --left-brown-1: #4a2319;
            --left-brown-2: #6a3426;
            --right-dark: #2e1b16;
            --card-white: #5e2f24;
            --card-surface: #ffffff;
            --accent: #d8973a;
            --muted: #b99b8f;
            --img-color-1: #5a2f22;
            --img-color-2: #caa179;
            --input-bg: #ffffff;
            --input-color: #2e1b16;
            --input-border: #e6e6e6;
        }
    .otp-form { background: transparent !important; color: #2e1b16; border-top-right-radius:20px; border-bottom-right-radius:20px; }
    .otp-form .form-control { background: var(--input-bg); border: 1px solid var(--input-border); border-radius: 6px; padding: 8px 10px; height:40px; font-size:0.95rem; color:var(--input-color); }
    .otp-form .form-control::placeholder { color: rgba(46,31,24,0.45); }
    .otp-form .form-control:focus { box-shadow: 0 6px 18px rgba(46,31,24,0.06); border-color: rgba(46,31,24,0.12); outline: none; }
    .otp-form .form-label { font-weight:600; }
    .btn-otp { background: linear-gradient(90deg,#9e5031,#5e2f24); color: #fff; border:none; padding:8px 20px; border-radius:10px; font-weight:700; font-size:0.95rem; box-shadow:0 8px 22px rgba(94,47,34,0.18); height:44px; }
    .btn-otp:hover { filter: brightness(1.03); }
    .otp-form h2, .otp-form p, .otp-form label, .otp-form .form-label, .otp-form .form-check-label, .otp-form .text-muted, .otp-form .small { color: rgba(246,232,224,0.95) !important; }
    .otp-form a { color: #f8e7db !important; }
    .otp-form .form-control { background: #ffffff !important; border: 1px solid var(--input-border) !important; color: var(--input-color) !important; }
    .otp-form input.form-control:-webkit-autofill,
    .otp-form input.form-control:-webkit-autofill:hover,
    .otp-form input.form-control:-webkit-autofill:focus,
    .otp-form textarea.form-control:-webkit-autofill,
    .otp-form textarea.form-control:-webkit-autofill:hover,
    .otp-form textarea.form-control:-webkit-autofill:focus {
        -webkit-box-shadow: 0 0 0px 1000px #ffffff inset !important;
        box-shadow: 0 0 0px 1000px #ffffff inset !important;
        -webkit-text-fill-color: var(--input-color) !important;
    }
    .otp-info { background: #f0f0f0; border-left: 4px solid #8b5a3a; padding: 12px; border-radius: 4px; margin: 15px 0; }
    .otp-timer { color: #d32f2f; font-weight: bold; }
    .otp-input-group { gap: 10px; }
    .otp-digit { text-align: center; font-size: 20px; }
</style>

<div class="otp-wrap d-flex align-items-center justify-content-center" style="min-height: 100vh;">
    <div class="otp-card shadow-lg">
        <div class="row no-gutters">
            <!-- Left Panel -->
            <div class="col-md-6 otp-left otp-left-bg" style="background-image: url('{{ asset('images/thrifting-bg.jpg') }}'); background-color: #5a2f22;">
                <div class="left-logo">
                    <img src="{{ asset('logo.svg') }}" alt="Thrifting Logo">
                    <span style="color: white; font-weight: 700; font-size: 18px;">Thrifting</span>
                </div>
                <div class="left-testimonial">
                    <div class="text-badge">
                        <h1 style="font-size: 24px;">Verify Your Login</h1>
                        <p>🔒 Two-Factor Authentication for added security</p>
                    </div>
                </div>
            </div>

            <!-- Right Panel -->
            <div class="col-md-6 bg-white otp-form" style="background-color: #5e2f24 !important;">
                <div class="p-4 p-md-5">
                    <h2 class="mb-2">Verify Your Registration</h2>
                    <p class="text-muted mb-4">We've sent a 6-digit code to {{ $email }}. Please enter it below to verify your account and complete registration.</p>

                    @if ($errors->has('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>❌ Error:</strong> {{ $errors->first('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('auth.verify-otp.submit') }}">
                        @csrf
                        <input type="hidden" name="email" value="{{ $email }}">
                        <input type="hidden" name="role" value="{{ $role }}">

                        <div class="mb-3">
                            <label for="otp_code" class="form-label">One-Time Password (OTP)</label>
                            <input 
                                type="text" 
                                class="form-control @error('otp_code') is-invalid @enderror" 
                                id="otp_code" 
                                name="otp_code"
                                placeholder="000000"
                                maxlength="6"
                                inputmode="numeric"
                                pattern="[0-9]{6}"
                                autocomplete="off"
                                required
                                autofocus
                            >
                            @error('otp_code')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="otp-info">
                            <p style="margin: 0; color: #2e1b16;">
                                <strong>⏱️ Time Remaining:</strong> 
                                <span class="otp-timer" id="timer">5:00</span>
                            </p>
                        </div>

                        <button type="submit" class="btn btn-otp w-100 mb-3">Verify OTP</button>
                    </form>

                    <div class="text-center">
                        <p class="small text-muted mb-2">Didn't receive the registration code?</p>
                        <form method="POST" action="{{ route('auth.resend-otp') }}" class="d-inline">
                            @csrf
                            <input type="hidden" name="email" value="{{ $email }}">
                            <input type="hidden" name="role" value="{{ $role }}">
                            <button type="submit" class="btn btn-link p-0" style="color: #f8e7db !important;">Resend OTP</button>
                        </form>
                    </div>

                    <hr style="border-color: rgba(255, 255, 255, 0.1);">

                    <div class="text-center mt-3">
                        <p class="small text-muted mb-0">
                            <a href="{{ route('auth.login') }}" style="color: #f8e7db !important;">Back to Login</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Timer countdown for OTP expiry
    const timerElement = document.getElementById('timer');
    let timeRemaining = 300; // 5 minutes in seconds

    const interval = setInterval(() => {
        timeRemaining--;
        const minutes = Math.floor(timeRemaining / 60);
        const seconds = timeRemaining % 60;
        timerElement.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;

        if (timeRemaining <= 0) {
            clearInterval(interval);
            document.querySelector('form').innerHTML = '<div class="alert alert-danger">Your OTP has expired. Please <a href="{{ route("auth.login") }}">log in again</a> to get a new code.</div>';
        }
    }, 1000);

    // Auto-focus and format OTP input
    const otpInput = document.getElementById('otp_code');
    otpInput.addEventListener('keyup', function() {
        // Only allow numbers
        this.value = this.value.replace(/[^0-9]/g, '');
        
        // Auto-submit when 6 digits entered
        if (this.value.length === 6) {
            setTimeout(() => {
                // Could auto-submit here if desired
                // document.querySelector('form').submit();
            }, 100);
        }
    });
</script>
@endsection
