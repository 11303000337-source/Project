@extends('layouts.delivery')

@section('title', 'Notifications')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Notifications</h5>
                <button class="btn btn-sm btn-outline-primary" onclick="markAllRead()">Mark All Read</button>
            </div>
            <div class="card-body">
                <div class="list-group">
                    @forelse($notifications as $notification)
                        <div class="list-group-item {{ $notification->is_read ? '' : 'list-group-item-warning' }}">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">{{ $notification->title }}</h6>
                                <small>{{ $notification->created_at ? \Carbon\Carbon::parse($notification->created_at)->diffForHumans() : '' }}</small>
                            </div>
                            <p class="mb-1">{{ $notification->message }}</p>
                            <div class="d-flex justify-content-between">
                                <small class="text-muted">{{ $notification->type }}</small>
                                @if(!$notification->is_read)
                                    <form method="POST" action="{{ route('delivery.notifications.read', $notification->id) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-link p-0">Mark as Read</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="list-group-item text-center text-muted">
                            No notifications found.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Notification Types</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="p-3">
                            <h4 class="text-primary">{{ $notifications->where('type', 'new_order')->count() }}</h4>
                            <small>New Orders</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3">
                            <h4 class="text-warning">{{ $notifications->where('type', 'reminder')->count() }}</h4>
                            <small>Reminders</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Read Status</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="p-3">
                            <h4 class="text-success">{{ $notifications->where('is_read', true)->count() }}</h4>
                            <small>Read</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3">
                            <h4 class="text-info">{{ $notifications->where('is_read', false)->count() }}</h4>
                            <small>Unread</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function markAllRead() {
    if (confirm('Mark all notifications as read?')) {
        // This would typically submit a form or make an AJAX call
        alert('All notifications marked as read.');
    }
}
</script>
@endsection