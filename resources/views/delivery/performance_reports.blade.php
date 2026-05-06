@extends('layouts.delivery')

@section('title', 'Performance Reports')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Staff Performance Reports</h5>
            </div>
            <div class="card-body">
                <form method="GET" class="mb-3">
                    <div class="row">
                        <div class="col-md-3">
                            <select name="staff_id" class="form-select">
                                <option value="">All Staff</option>
                                @foreach($performance as $staff)
                                    <option value="{{ $staff->delivery_staff_id }}" {{ request('staff_id') == $staff->delivery_staff_id ? 'selected' : '' }}>
                                        {{ $staff->first_name }} {{ $staff->last_name }}
                                    </option>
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
                                <th>Staff Name</th>
                                <th>Total Deliveries</th>
                                <th>Completed</th>
                                <th>Failed</th>
                                <th>Success Rate</th>
                                <th>Average Time</th>
                                <th>Performance</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($performance as $staff)
                                <tr>
                                    <td>{{ $staff->first_name }} {{ $staff->last_name }}</td>
                                    <td>{{ $staff->total_deliveries }}</td>
                                    <td>{{ $staff->completed }}</td>
                                    <td>{{ $staff->failed }}</td>
                                    <td>
                                        <div class="progress" style="width: 100px;">
                                            <div class="progress-bar bg-{{ $staff->success_rate >= 80 ? 'success' : ($staff->success_rate >= 60 ? 'warning' : 'danger') }}" style="width: {{ $staff->success_rate }}%">{{ round($staff->success_rate, 1) }}%</div>
                                        </div>
                                    </td>
                                    <td>{{ $staff->avg_time ? round($staff->avg_time) . ' min' : 'N/A' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $staff->success_rate >= 80 ? 'success' : ($staff->success_rate >= 60 ? 'warning' : 'danger') }}">
                                            {{ $staff->success_rate >= 80 ? 'Excellent' : ($staff->success_rate >= 60 ? 'Good' : 'Needs Improvement') }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">No performance data found.</td>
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
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Success Rate Distribution</h6>
            </div>
            <div class="card-body">
                <canvas id="performanceChart" width="400" height="200"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Average Delivery Times</h6>
            </div>
            <div class="card-body">
                <canvas id="timeChart" width="400" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function(){
    // Performance Chart
    const perfCtx = document.getElementById('performanceChart').getContext('2d');
    const staffNames = @json($performance->pluck('first_name'));
    const successRates = @json($performance->pluck('success_rate'));

    new Chart(perfCtx, {
        type: 'doughnut',
        data: {
            labels: staffNames,
            datasets: [{
                data: successRates,
                backgroundColor: [
                    'rgba(40, 167, 69, 0.8)',
                    'rgba(255, 193, 7, 0.8)',
                    'rgba(220, 53, 69, 0.8)',
                    'rgba(23, 162, 184, 0.8)',
                    'rgba(108, 117, 125, 0.8)'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            }
        }
    });

    // Time Chart
    const timeCtx = document.getElementById('timeChart').getContext('2d');
    const avgTimes = @json($performance->pluck('avg_time'));

    new Chart(timeCtx, {
        type: 'bar',
        data: {
            labels: staffNames,
            datasets: [{
                label: 'Average Delivery Time (minutes)',
                data: avgTimes,
                backgroundColor: 'rgba(23, 162, 184, 0.8)',
                borderColor: 'rgba(23, 162, 184, 1)',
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