@extends('layouts.seller')

@section('title', 'Sales & Payouts')

@section('content')
<h3 class="mb-3">Sales & Payouts</h3>
<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>Payout ID</th>
                    <th>Order Item</th>
                    <th>Gross</th>
                    <th>Net</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payouts as $payout)
                    <tr>
                        <td>{{ $payout->seller_payouts_id }}</td>
                        <td>{{ $payout->order_item_id }}</td>
                        <td>Nu. {{ number_format($payout->gross_amount, 2) }}</td>
                        <td>Nu. {{ number_format($payout->net_amount, 2) }}</td>
                        <td>{{ ucfirst($payout->status) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center">No payouts yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection