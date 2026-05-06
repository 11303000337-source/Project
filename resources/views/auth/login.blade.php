@extends('layouts.auth')

@section('content')
<style>
    .login-wrap { padding: 1.5rem; background: #f3f6f9; }
    .login-card { max-width: 980px; width:100%; border-radius: 20px; overflow:hidden; background: var(--card-surface); }
    .login-left { background: transparent; position:relative; border-top-left-radius:20px; border-bottom-left-radius:20px; overflow:hidden; }
    /* Left panel title and paragraph should be white as requested */
    .login-left .h1, .login-left h1, .login-left p { color: #ffffff !important; }
    .login-left .left-logo { position: absolute; top: 18px; left: 18px; z-index: 4; display:flex; align-items:center; gap:8px; }
    /* Larger header logo for better visibility */
    .login-left .left-logo img { height: 50px; width: auto; filter: none; }
    @media (max-width: 576px) {
        .login-left .left-logo img { height: 40px; }
    }
    .login-left-bg { background-size: cover; background-position: center; }
    .left-testimonial { position: absolute; bottom: 28px; left: 24px; z-index: 4; max-width: 220px; }
    /* Bordered wrapper for the left text to improve legibility */
    .login-left .text-badge { border: 2px solid rgba(255, 255, 255, 0.95); padding: 14px 18px; border-radius: 10px; background: rgba(255,255,255,0.04); display:inline-block; }
    .login-left .text-badge h1 { margin:0 0 8px 0; }
    .login-left .text-badge p { margin:0; font-weight:700; }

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
            --img-color-1: #5a2f22; /* sampled image brown */
            --img-color-2: #caa179; /* sampled lighter tone */
            --input-bg: #ffffff; /* input white on white card */
            --input-color: #2e1b16;
            --input-border: #e6e6e6;
        }
    .login-form { background: transparent !important; color: #2e1b16; border-top-right-radius:20px; border-bottom-right-radius:20px; }
        /* Inputs use white background on the white card */
        .login-form .form-control { background: var(--input-bg); border: 1px solid var(--input-border); border-radius: 6px; padding: 8px 10px; height:40px; font-size:0.95rem; color:var(--input-color); }
        .login-form .form-control::placeholder { color: rgba(46,31,24,0.45); }
        .login-form .form-control:focus { box-shadow: 0 6px 18px rgba(46,31,24,0.06); border-color: rgba(46,31,24,0.12); outline: none; }
    .login-form .form-label { font-weight:600; }
    .login-form .input-group-text { background: transparent; border: 1px solid #e9eef8; border-right: 0; color: var(--login-accent); border-top-left-radius: 10px; border-bottom-left-radius: 10px; }
    .login-form .input-group .form-control:focus { box-shadow: 0 6px 20px rgba(111,66,193,0.08); border-color: var(--login-accent); }
    .btn-login { background: linear-gradient(90deg,#9e5031,#5e2f24); color: #fff; border:none; padding:8px 20px; border-radius:10px; font-weight:700; font-size:0.95rem; box-shadow:0 8px 22px rgba(94,47,34,0.18); height:44px; }
    .btn-login:hover { filter: brightness(1.03); }
    .text-muted.custom { color: var(--text-muted) !important; }
    .card.shadow-lg { box-shadow: 0 18px 44px rgba(59,42,35,0.08) !important; background: transparent !important; }
    /* Ensure the right column keeps the brown background even with Bootstrap's bg-white */
    .bg-white.login-form, .login-card .bg-white.login-form { background: var(--card-white) !important; }
    /* Text and label colors inside the form */
    .login-form h2, .login-form p, .login-form label, .login-form .form-label, .login-form .form-check-label, .login-form .text-muted, .login-form .small { color: rgba(246,232,224,0.95) !important; }
    .login-form a { color: #f8e7db !important; }
    /* Force input styles to white and override browser autofill colors */
    .login-form .form-control { background: #ffffff !important; border: 1px solid var(--input-border) !important; color: var(--input-color) !important; }
    .login-form input.form-control:-webkit-autofill,
    .login-form input.form-control:-webkit-autofill:hover,
    .login-form input.form-control:-webkit-autofill:focus,
    .login-form textarea.form-control:-webkit-autofill,
    .login-form textarea.form-control:-webkit-autofill:hover,
    .login-form textarea.form-control:-webkit-autofill:focus {
        -webkit-box-shadow: 0 0 0px 1000px #ffffff inset !important;
        box-shadow: 0 0 0px 1000px #ffffff inset !important;
        -webkit-text-fill-color: var(--input-color) !important;
    }

    .login-grid .col-md-6 { padding-top: 0.5rem; }
    .small-muted-center { text-align:center; color: var(--text-muted); }
    /* Social button (Google) - white pill with icon */
    .social-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 8px 16px;
        background: #ffffff;
        color: #000 !important;
        border: 1px solid #dcdcdc;
        border-radius: 28px;
        text-decoration: none;
        font-weight: 600;
        box-shadow: 0 6px 20px rgba(0,0,0,0.06);
        height: 40px;
    }
    /* Ensure all inner text/elements inherit black color (higher specificity) */
    .login-form .social-btn, .login-form .social-btn * { color: #000 !important; }
    .social-btn img { width: 18px; height: 18px; display:block; }
    .social-btn:hover { box-shadow: 0 8px 28px rgba(0,0,0,0.08); transform: translateY(-1px); }
    @media (max-width: 992px) {
        .login-left { display: none; }
    }
</style>

<div class="d-flex align-items-center justify-content-center min-vh-100 login-wrap">
    <div class="card shadow-lg border-0 login-card">
        <div class="row g-0">
            <div class="col-lg-4 login-left login-left-bg" style="background-image: url('{{ asset('images/download.png') }}');">
                <div class="left-logo">
                    @if(file_exists(public_path('images/logo.png')))
                        <a href="/"><img src="{{ asset('images/logo.png') }}" alt="logo"></a>
                    @else
                        <span style="font-weight:800; color:var(--surface)">Thrifting</span>
                    @endif
                </div>
                <div class="h-100 d-flex flex-column justify-content-center align-items-start text-white p-5" style="position:relative; z-index:3;">
                    <div class="text-badge">
                        <h1 class="mb-3" style="font-size:2.25rem; font-weight:700;">Welcome back</h1>
                        <p class="mb-4" style="font-size:1.05rem; max-width: 320px;">Sign in to continue buying and selling secondhand clothing securely.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-8 bg-white login-form ">
                <div class="p-4 p-md-5">
                    <a href="{{ route('home') }}" class="btn-back" title="Go back to home" style="text-decoration:none;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="vertical-align:middle; margin-right:8px;">
                            <path d="M15 18L9 12L15 6" stroke="#dcdcdc" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span style="vertical-align:middle; color:#dcdcdc; font-weight:600;">Go back</span>
                    </a>
                    <h2 class="fw-bold mb-2 text-center">WELCOME!</h2>
                    <p class="text-muted custom mb-4 text-center">Login with Email.</p>

                    <form method="POST" action="{{ route('auth.login.submit') }}">
                        @csrf
                        @php
                            $loginRole = old('role', $role ?? 'customer');
                        @endphp
                        <input type="hidden" name="role" value="{{ $loginRole }}">

                        <div class="row g-3 login-grid">
                            <div class="col-12">
                                <label class="form-label">Email Address *</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="your.email@example.com" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Password *</label>
                                <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                            </div>
                            <div class="col-12 d-flex justify-content-between align-items-center">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                                    <label class="form-check-label" for="remember">Remember me</label>
                                </div>
                                <div>
                                    <a href="{{ route('password.request') }}" class="text-muted">Forgot password?</a>
                                </div>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-login btn-lg w-100">Log in</button>
                            </div>
                            <div class="col-12">
                                <div class="or-sep d-flex align-items-center gap-2">
                                    <hr style="flex:1; border:none; height:1px; background:rgba(255,255,255,0.06);">
                                    <div class="small text-muted">OR</div>
                                    <hr style="flex:1; border:none; height:1px; background:rgba(255,255,255,0.06);">
                                </div>
                            </div>
                            <div class="col-12 d-flex justify-content-center">
                                                <a class="social-btn" href="{{ route('auth.social.redirect', ['provider' => 'google']) }}" rel="noopener noreferrer">
                                                    <img src="https://www.google.com/favicon.ico" alt="Google"> Continue with Google
                                                </a>
                            </div>
                        </div>
                    </form>

                    <div class="text-center mt-4">
                        <small class="text-muted">Don't have an account? <a href="{{ route('auth.register', ['role' => $loginRole]) }}" class="fw-semibold">Register Now</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

