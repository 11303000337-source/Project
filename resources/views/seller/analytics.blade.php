@extends('layouts.seller')

@section('title', 'Seller Analytics')

@section('content')
<div class="row">
    <div class="col-md-3 mb-3">
        <div class="card p-3">
            <h6>Total Products</h6>
            <h3>{{ $productCount }}</h3>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card p-3">
            <h6>Pending Items</h6>
            <h3>{{ $pending }}</h3>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card p-3">
            <h6>Approved Items</h6>
            <h3>{{ $approved }}</h3>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card p-3">
            <h6>Total Sold</h6>
            <h3>{{ $sales->total_sold ?? 0 }}</h3>
        </div>
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-6">
        <div class="card p-3">
            <h6>Revenue</h6>
            <h3>Nu. {{ number_format($sales->revenue ?? 0, 2) }}</h3>
        </div>
    </div>
</div>
@endsection