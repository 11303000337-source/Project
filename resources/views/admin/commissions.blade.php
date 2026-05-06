@extends('layouts.admin')

@section('title', 'Commissions')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0">Commissions</h4>
            <small class="text-muted">Overview of commission earnings</small>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="p-3" style="border:1px solid #eef2f6; border-radius:12px; background:#fff;">
                <div class="small text-muted">Total Commission</div>
                <div class="h4 mb-0">Nu. {{ number_format($totalCommission ?? 0, 2) }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-3" style="border:1px solid #eef2f6; border-radius:12px; background:#fff;">
                <div class="small text-muted">Avg. Commission Rate</div>
                <div class="h4 mb-0">{{ $avgRate ?? 0 }}%</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0">Commissions</h6>
                <div>
                    <input id="commissionsSearch" class="form-control form-control-sm" placeholder="Search" style="min-width:220px;" />
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Seller</th>
                            <th>Order Amount</th>
                            <th>Commission %</th>
                            <th>Commission</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recent as $c)
                            @php
                                $pct = $c->total_amount > 0 ? round(($c->commission_amount / $c->total_amount) * 100, 2) : 0;
                            @endphp
                            <tr>
                                <td>@if(!empty($c->order_number)) <a href="#">#{{ $c->order_number }}</a> @else {{ '#'.$c->order_id }} @endif</td>
                                <td>{{ $c->seller_name ?? '—' }}</td>
                                <td>Nu. {{ number_format($c->total_amount ?? 0, 2) }}</td>
                                <td>{{ $pct }}%</td>
                                <td>Nu. {{ number_format($c->commission_amount ?? 0, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
