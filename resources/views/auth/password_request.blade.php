@extends('layouts.auth')

@section('content')
<style>
    .login-wrap { padding: 1.5rem; background: linear-gradient(135deg, #f8f8f8, #ffffff); }
    .card { max-width: 700px; margin: 0 auto; border-radius: 12px; }
    .btn-primary { background: linear-gradient(90deg,#6f42c1,#8b5cf6); border: none; }
</style>

<div class="d-flex align-items-center justify-content-center min-vh-100 login-wrap">
    <div class="card shadow-sm p-4">
        <h3 class="mb-2">Forgot Password</h3>
        <p class="text-muted mb-4">Enter your email and we'll send instructions to reset your password.</p>

        @if(session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email address</label>
                <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary">Send reset link</button>
                <a href="{{ route('auth.login') }}" class="btn btn-light">Back to Login</a>
            </div>
        </form>
    </div>
</div>

@endsection
