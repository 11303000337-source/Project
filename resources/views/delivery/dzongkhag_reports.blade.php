@extends('layouts.delivery')

@section('title', 'Dzongkhag Reports')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Deliveries by Dzongkhag</h5>
            </div>
            <div class="card-body">
                <form method="GET" class="mb-3">
                    <div class="row">
                        <div class="col-md-3">
                            <select name="dzongkhag" class="form-select">
                                <option value="">All Dzongkhags</option>
                                @foreach($reports->pluck('dzongkhag')->unique() as $dz)
                                    <option value="{{ $dz }}" {{ request('dzongkhag') === $dz ? 'selected' : '' }}>{{ $dz }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="date" name="start_date" value="{{ $startDate }}" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <input type="date" name="end_date" value="{{ $endDate }}" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary">Filter</button>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Dzongkhag</th>
                                <th>Total Deliveries</th>
                                <th>Completed</th>
                                <th>Failed</th>
                                <th>Success Rate</th>
                                <th>Average Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reports as $report)
                                <tr>
                                    <td>{{ $report->dzongkhag }}</td>
                                    <td>{{ $report->total_deliveries }}</td>
                                    <td>{{ $report->completed }}</td>
                                    <td>{{ $report->failed }}</td>
                                    <td>
                                        @if($report->total_deliveries > 0)
                                            <div class="progress" style="width: 100px;">
                                                @php $rate = round(($report->completed / $report->total_deliveries) * 100, 1); @endphp
                                                <div class="progress-bar bg-{{ $rate >= 80 ? 'success' : ($rate >= 60 ? 'warning' : 'danger') }}" style="width: {{ $rate }}%">{{ $rate }}%</div>
                                            </div>
                                        @else
                                            0%
                                        @endif
                                    </td>
                                    <td>{{ $report->avg_time ? round($report->avg_time) . ' min' : 'N/A' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No dzongkhag reports found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-3">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Performance by Dzongkhag</h6>
            </div>
            <div class="card-body">
                <canvas id="dzongkhagChart" width="400" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function(){
    const ctx = document.getElementById('dzongkhagChart').getContext('2d');
    const dzongkhags = @json($reports->pluck('dzongkhag'));
    const completed = @json($reports->pluck('completed'));
    const failed = @json($reports->pluck('failed'));

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: dzongkhags,
            datasets: [{
                label: 'Completed Deliveries',
                data: completed,
                backgroundColor: 'rgba(40, 167, 69, 0.8)',
                borderColor: 'rgba(40, 167, 69, 1)',
                borderWidth: 1
            }, {
                label: 'Failed Deliveries',
                data: failed,
                backgroundColor: 'rgba(220, 53, 69, 0.8)',
                borderColor: 'rgba(220, 53, 69, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
});
</script>
@endpush
@endsection