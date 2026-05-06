@extends('layouts.app')

@section('content')
<div class="container py-4 py-md-5">
    <div class="card border-0 shadow-sm" style="border-radius: 14px;">
        <div class="card-body p-4 p-md-5">
            <h1 class="fw-bold mb-3">About Us</h1>
            <p class="text-muted mb-4">Thrifting is a community-driven secondhand marketplace in Bhutan where people can buy and sell quality pre-loved fashion securely.</p>

            <div class="row g-3">
                <div class="col-md-4">
                    <div class="p-3 border rounded-3 h-100">
                        <h5 class="mb-2">Our Mission</h5>
                        <p class="mb-0 text-muted">Make fashion more affordable and sustainable by extending the life of clothing through trusted resale.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 border rounded-3 h-100">
                        <h5 class="mb-2">Our Community</h5>
                        <p class="mb-0 text-muted">We connect customers, sellers, and delivery partners in one simple platform built for everyday use.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 border rounded-3 h-100">
                        <h5 class="mb-2">Our Promise</h5>
                        <p class="mb-0 text-muted">Transparent pricing, smooth order flow, and clear support for both buyers and sellers.</p>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <h5 class="mb-2">Why choose Thrifting?</h5>
            <ul class="mb-0 text-muted">
                <li>Affordable pre-loved clothing and accessories</li>
                <li>Seller-friendly listing and payout workflow</li>
                <li>Simple tracking and delivery updates</li>
            </ul>
        </div>
    </div>
</div>
@endsection
