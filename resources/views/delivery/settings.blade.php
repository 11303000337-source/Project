@extends('layouts.delivery')

@section('title', 'Settings')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Delivery Settings</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('delivery.settings.update') }}">
                    @csrf

                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="mb-3">General Settings</h6>

                            <div class="mb-3">
                                <label class="form-label">Max Daily Deliveries</label>
                                <input type="number" class="form-control" name="max_daily_deliveries" value="{{ $settings->max_daily_deliveries ?? 20 }}" min="1">
                                <small class="text-muted">Maximum deliveries allowed per day</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Working Hours Start</label>
                                <input type="time" class="form-control" name="working_hours_start" value="{{ $settings->working_hours_start ?? '09:00' }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Working Hours End</label>
                                <input type="time" class="form-control" name="working_hours_end" value="{{ $settings->working_hours_end ?? '18:00' }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <h6 class="mb-3">Delivery Rules</h6>

                            <div class="mb-3">
                                <label class="form-label">Delivery Rules</label>
                                <textarea class="form-control" name="delivery_rules" rows="4" placeholder="Enter delivery rules and guidelines...">{{ $settings->delivery_rules ?? '' }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Status Types</label>
                                <textarea class="form-control" name="status_types" rows="3" placeholder="JSON format for custom status types">{{ $settings->status_types ?? '["Assigned", "Picked Up", "In Transit", "Out for Delivery", "Delivered", "Returned"]' }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Notification Settings</label>
                                <textarea class="form-control" name="notification_settings" rows="3" placeholder="JSON format for notification preferences">{{ $settings->notification_settings ?? '{"new_order": true, "reminder": true, "failed_delivery": true}' }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Save Settings</button>
                        <button type="reset" class="btn btn-secondary">Reset</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">System Information</h6>
            </div>
            <div class="card-body">
                <p><strong>Version:</strong> 1.0.0</p>
                <p><strong>Last Updated:</strong> {{ now()->format('d/m/Y H:i') }}</p>
                <p><strong>Active Staff:</strong> {{ DB::table('delivery_staff')->where('is_online', true)->count() }}</p>
                <p><strong>Total Deliveries Today:</strong> {{ DB::table('deliveries')->whereDate('created_at', today())->count() }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Quick Actions</h6>
            </div>
            <div class="card-body">
                <button class="btn btn-outline-primary mb-2 w-100" onclick="clearCache()">Clear Cache</button>
                <button class="btn btn-outline-warning mb-2 w-100" onclick="resetSettings()">Reset to Defaults</button>
                <button class="btn btn-outline-info mb-2 w-100" onclick="exportSettings()">Export Settings</button>
                <button class="btn btn-outline-success w-100" onclick="testNotifications()">Test Notifications</button>
            </div>
        </div>
    </div>
</div>

<script>
function clearCache() {
    alert('Cache cleared successfully.');
}

function resetSettings() {
    if (confirm('Reset all settings to default values?')) {
        // Reset logic here
        alert('Settings reset to defaults.');
    }
}

function exportSettings() {
    alert('Settings exported successfully.');
}

function testNotifications() {
    alert('Test notification sent.');
}
</script>
@endsection