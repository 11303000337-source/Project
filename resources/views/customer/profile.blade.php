@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0 py-4">
                    <h2 class="mb-0" style="color: #392a23; font-weight: 800;">My Profile</h2>
                </div>
                <div class="card-body p-4">
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 600; color: #392a23;">Full Name</label>
                            <p class="form-control-plaintext" style="padding: 10px 0; border-bottom: 1px solid #e8ddd4;">
                                {{ $customer->first_name ?? 'N/A' }} {{ $customer->last_name ?? '' }}
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 600; color: #392a23;">Email</label>
                            <p class="form-control-plaintext" style="padding: 10px 0; border-bottom: 1px solid #e8ddd4;">
                                {{ $customer->email ?? 'N/A' }}
                            </p>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 600; color: #392a23;">Phone Number</label>
                            <p class="form-control-plaintext" style="padding: 10px 0; border-bottom: 1px solid #e8ddd4;">
                                {{ $customer->phone ?? 'N/A' }}
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 600; color: #392a23;">Address</label>
                            <p class="form-control-plaintext" style="padding: 10px 0; border-bottom: 1px solid #e8ddd4;">
                                {{ $customer->address ?? 'N/A' }}
                            </p>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 600; color: #392a23;">City</label>
                            <p class="form-control-plaintext" style="padding: 10px 0; border-bottom: 1px solid #e8ddd4;">
                                {{ $customer->city ?? 'N/A' }}
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 600; color: #392a23;">Member Since</label>
                            <p class="form-control-plaintext" style="padding: 10px 0; border-bottom: 1px solid #e8ddd4;">
                                {{ $customer->created_at ? \Carbon\Carbon::parse($customer->created_at)->format('d/m/Y') : 'N/A' }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-5 pt-3" style="border-top: 1px solid #e8ddd4;">
                        <a href="{{ route('orders.my') }}" class="btn btn-light me-2" style="background-color: #f3efe6; color: #392a23; border: 1px solid #d1c7b8; font-weight: 600;">
                            <i class="bi bi-bag"></i> View My Orders
                        </a>
                        <a href="{{ route('home') }}" class="btn" style="background-color: #392a23; color: #f3efe6; font-weight: 600;">
                            <i class="bi bi-shop"></i> Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border-radius: 12px;
    }

    .card-header {
        border-radius: 12px 12px 0 0 !important;
    }

    .form-label {
        font-size: 0.95rem;
    }

    .form-control-plaintext {
        color: #5a2f21;
        font-size: 1rem;
    }

    .btn {
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(57, 42, 35, 0.1);
    }

    .btn-light:hover {
        background-color: #e8ddd4 !important;
    }
</style>
@endsection
