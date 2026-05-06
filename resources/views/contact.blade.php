@extends('layouts.app')

@section('content')
<div class="container py-4 py-md-5">
    <div class="card border-0 shadow-sm" style="border-radius: 14px;">
        <div class="card-body p-4 p-md-5">
            <h1 class="fw-bold mb-3">Contact Us</h1>
            <p class="text-muted mb-4">We are here to help with orders, payments, delivery, and account issues.</p>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="p-3 border rounded-3 h-100">
                        <h5 class="mb-2">Support Email</h5>
                        <p class="mb-0 text-muted">support@thrifting.bt</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 border rounded-3 h-100">
                        <h5 class="mb-2">Phone</h5>
                        <p class="mb-0 text-muted">+975 17 000 000</p>
                    </div>
                </div>
                <div class="col-12">
                    <div class="p-3 border rounded-3">
                        <h5 class="mb-2">Office Address</h5>
                        <p class="mb-0 text-muted">Thimphu, Bhutan</p>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <h5 class="mb-3">Send us a message</h5>
            <form>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Your Name</label>
                        <input type="text" class="form-control" placeholder="Enter your full name">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email Address</label>
                        <input type="email" class="form-control" placeholder="Enter your email">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Message</label>
                        <textarea class="form-control" rows="5" placeholder="How can we help you?"></textarea>
                    </div>
                    <div class="col-12">
                        <button type="button" class="btn btn-primary">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
