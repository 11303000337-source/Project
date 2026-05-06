@extends('layouts.seller')

@section('page_title', 'Manage Pickup Availability')
@section('content')
<style>
    .availability-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 40px 20px;
    }

    .availability-card {
        background: white;
        border: 1px solid #e5ddd5;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .card-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: #2d1810;
        margin-bottom: 20px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
    }

    .form-control, .form-select {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 1rem;
        transition: all 0.2s;
    }

    .form-control:focus, .form-select:focus {
        outline: none;
        border-color: #3f2a20;
        box-shadow: 0 0 0 3px rgba(63, 42, 32, 0.1);
    }

    .btn {
        padding: 12px 24px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-primary {
        background: linear-gradient(90deg, #3f2a20 0%, #4f3428 100%);
        color: white;
    }

    .btn-primary:hover {
        opacity: 0.92;
        transform: translateY(-2px);
    }

    .btn-danger {
        background: #ef4444;
        color: white;
    }

    .btn-danger:hover {
        background: #dc2626;
    }

    .availability-list {
        margin-top: 24px;
    }

    .availability-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px;
        border: 1px solid #e5ddd5;
        border-radius: 8px;
        margin-bottom: 12px;
        background: #f9fafb;
    }

    .availability-date {
        font-weight: 600;
        color: #2d1810;
    }

    .availability-status {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 6px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .status-available {
        background: #d1fae5;
        color: #065f46;
    }

    .status-unavailable {
        background: #fee2e2;
        color: #7f1d1d;
    }

    .timeslots-section {
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #e5ddd5;
    }

    .timeslot-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px;
        border: 1px solid #e5ddd5;
        border-radius: 6px;
        margin-bottom: 8px;
        background: #f9fafb;
        font-size: 0.9rem;
    }

    .timeslot-time {
        font-weight: 600;
        color: #2d1810;
    }

    .timeslot-availability {
        color: #6b7280;
    }

    .row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
    }

    @media (max-width: 640px) {
        .row {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="availability-container">
    <h1 style="font-size: 2rem; font-weight: 700; color: #2d1810; margin-bottom: 30px;">📅 Manage Pickup Availability</h1>

    <!-- Add Availability -->
    <div class="availability-card">
        <div class="card-title">Add Available Date</div>
        <form method="POST" action="{{ route('seller.availability.store') }}">
            @csrf
            <div class="row">
                <div class="form-group">
                    <label class="form-label">Select Date</label>
                    <input type="date" name="date" class="form-control" required min="{{ date('Y-m-d') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Add Date</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Current Availability -->
    <div class="availability-card">
        <div class="card-title">Your Available Dates</div>
        @if($availableDates->isEmpty())
            <p style="color: #9ca3af;">No available dates set yet. Add a date above to get started.</p>
        @else
            <div class="availability-list">
                @foreach($availableDates as $item)
                    <div class="availability-item">
                        <div>
                            <div class="availability-date">{{ \Carbon\Carbon::parse($item->date)->format('M d, Y (l)') }}</div>
                        </div>
                        <form method="POST" action="{{ route('seller.availability.destroy', $item->id) }}" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Remove this date?');">Remove</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Add Time Slots -->
    <div class="availability-card">
        <div class="card-title">Add Time Slots for Date</div>
        <form method="POST" action="{{ route('seller.timeslots.store') }}">
            @csrf
            <div class="row">
                <div class="form-group">
                    <label class="form-label">Select Date</label>
                    <select name="date" class="form-select" required>
                        <option value="">-- Select an available date --</option>
                        @foreach($availableDates as $item)
                            <option value="{{ $item->date }}">{{ \Carbon\Carbon::parse($item->date)->format('M d, Y (l)') }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Time Slot</label>
                    <input type="text" name="time" class="form-control" placeholder="e.g., 09:00 - 10:00" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Number of Slots Available</label>
                    <input type="number" name="availability" class="form-control" value="5" min="1" max="20" required>
                </div>
                <div class="form-group">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Add Time Slot</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Time Slots List -->
    <div class="availability-card">
        <div class="card-title">Your Time Slots</div>
        @if($timeSlots->isEmpty())
            <p style="color: #9ca3af;">No time slots set yet. Add a time slot above.</p>
        @else
            <div class="timeslots-section">
                @php
                    $groupedByDate = $timeSlots->groupBy('date');
                @endphp
                @foreach($groupedByDate as $date => $slots)
                    <div style="margin-bottom: 24px;">
                        <div style="font-weight: 700; color: #2d1810; margin-bottom: 12px;">
                            {{ \Carbon\Carbon::parse($date)->format('M d, Y (l)') }}
                        </div>
                        @foreach($slots as $slot)
                            <div class="timeslot-item">
                                <div>
                                    <span class="timeslot-time">{{ $slot->time }}</span>
                                    <span class="timeslot-availability"> • {{ $slot->availability }} slot(s)</span>
                                </div>
                                <form method="POST" action="{{ route('seller.timeslots.destroy', $slot->id) }}" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Remove this time slot?');" style="padding: 6px 12px; font-size: 0.85rem;">Remove</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Info Section -->
    <div class="availability-card" style="background: #f0f9ff; border-color: #bfdbfe;">
        <div style="font-weight: 700; color: #1e40af; margin-bottom: 12px;">💡 How It Works</div>
        <ul style="color: #1e40af; line-height: 1.8; margin-left: 20px;">
            <li>Add dates when you're available for customer pickups</li>
            <li>For each date, add time slots (e.g., 09:00 - 10:00)</li>
            <li>Specify how many customers can pick up in each time slot</li>
            <li>Customers will see only your available dates and times when checking out</li>
            <li>Your availability updates the calendar in real-time</li>
        </ul>
    </div>
</div>
@endsection
