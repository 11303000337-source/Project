@extends('layouts.delivery')

@section('title', 'Reports & Analytics')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Delivery Reports</h5>
            </div>
            <div class="card-body">
                <ul class="nav nav-tabs" id="reportsTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="daily-tab" data-bs-toggle="tab" data-bs-target="#daily" type="button" role="tab">Daily Reports</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="dzongkhag-tab" data-bs-toggle="tab" data-bs-target="#dzongkhag" type="button" role="tab">By Dzongkhag</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="performance-tab" data-bs-toggle="tab" data-bs-target="#performance" type="button" role="tab">Performance</button>
                    </li>
                </ul>
                <div class="tab-content mt-3" id="reportsTabContent">
                    <div class="tab-pane fade show active" id="daily" role="tabpanel">
                        <form method="GET" class="mb-3">
                            <div class="row">
                                <div class="col-md-3">
                                    <select name="period" class="form-select">
                                        <option value="daily" {{ request('period') === 'daily' ? 'selected' : '' }}>Daily</option>
                                        <option value="weekly" {{ request('period') === 'weekly' ? 'selected' : '' }}>Weekly</option>
                                        <option value="monthly" {{ request('period') === 'monthly' ? 'selected' : '' }}>Monthly</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <input type="date" name="date" value="{{ request('date', today()->format('Y-m-d')) }}" class="form-control">
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-primary">Generate Report</button>
                                </div>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Dzongkhag</th>
                                        <th>Total Deliveries</th>
                                        <th>Completed</th>
                                        <th>Failed</th>
                                        <th>Success Rate</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($reports as $report)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($report->date)->format('d/m/Y') }}</td>
                                            <td>{{ $report->dzongkhag }}</td>
                                            <td>{{ $report->total_deliveries }}</td>
                                            <td>{{ $report->completed }}</td>
                                            <td>{{ $report->failed }}</td>
                                            <td>
                                                @if($report->total_deliveries > 0)
                                                    {{ round(($report->completed / $report->total_deliveries) * 100, 1) }}%
                                                @else
                                                    0%
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">No reports found for the selected period.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="dzongkhag" role="tabpanel">
                        <a href="{{ route('delivery.reports.dzongkhag') }}" class="btn btn-primary mb-3">View Dzongkhag Reports</a>
                        <p class="text-muted">Click the button above to view detailed dzongkhag-wise delivery reports.</p>
                    </div>

                    <div class="tab-pane fade" id="performance" role="tabpanel">
                        <a href="{{ route('delivery.reports.performance') }}" class="btn btn-primary mb-3">View Performance Reports</a>
                        <p class="text-muted">Click the button above to view delivery staff performance reports.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Quick Stats</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="p-3">
                            <h4 class="text-primary">{{ $reports->sum('total_deliveries') }}</h4>
                            <small>Total Deliveries</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3">
                            <h4 class="text-success">{{ $reports->sum('completed') }}</h4>
                            <small>Completed</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Export Options</h6>
            </div>
            <div class="card-body">
                <button class="btn btn-outline-primary me-2" onclick="exportReport('pdf')">Export PDF</button>
                <button class="btn btn-outline-success" onclick="exportReport('csv')">Export CSV</button>
            </div>
        </div>
    </div>
</div>

<script>
function exportReport(format) {
    alert('Export functionality for ' + format.toUpperCase() + ' will be implemented soon.');
}
</script>
@endsection