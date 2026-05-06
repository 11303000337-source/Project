@extends('layouts.app')

@section('content')
<div class="container py-4 py-md-5">
    <div class="card border-0 shadow-sm" style="border-radius: 14px;">
        <div class="card-body p-4 p-md-5">
            <h1 class="fw-bold mb-2">Help Center</h1>
            <p class="text-muted mb-4">Find answers to common questions about shopping, payments, delivery, and returns.</p>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="p-3 border rounded-3 h-100">
                        <h5 class="mb-2">Orders</h5>
                        <p class="mb-0 text-muted">Track your order status, payment verification progress, and expected delivery timeline.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 border rounded-3 h-100">
                        <h5 class="mb-2">Payments</h5>
                        <p class="mb-0 text-muted">Learn how to upload payment proof and what to do if verification takes longer than expected.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 border rounded-3 h-100">
                        <h5 class="mb-2">Delivery</h5>
                        <p class="mb-0 text-muted">See delivery fee notes by location and understand the updates shown in tracking.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 border rounded-3 h-100">
                        <h5 class="mb-2">Account</h5>
                        <p class="mb-0 text-muted">Get help with login, password reset, and profile updates for all user roles.</p>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <h5 class="mb-2">Need more help?</h5>
            <p class="mb-0 text-muted">Please use the Contact Us page or talk to support from your dashboard if you are logged in.</p>
        </div>
    </div>
</div>
@endsection
