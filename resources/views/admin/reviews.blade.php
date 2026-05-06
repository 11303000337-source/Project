@extends('layouts.admin')

@section('title', 'Review Moderation')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="mb-1">Smart Review Queue</h4>
                <p class="text-muted mb-0">Admins review exceptions only: pending, flagged, and reported reviews.</p>
            </div>
        </div>

        @if(!empty($requiresMigration))
            <div class="alert alert-warning">
                Review moderation columns are missing. Run migrations first to enable smart moderation.
            </div>
        @else
            <div class="row g-3 mb-3">
                <div class="col-6 col-md-2">
                    <div class="card-stats p-3">
                        <div class="text-muted small">Pending</div>
                        <div style="font-weight:800;font-size:1.45rem;">{{ number_format($reviewStats['pending'] ?? 0) }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <div class="card-stats p-3">
                        <div class="text-muted small">Flagged</div>
                        <div style="font-weight:800;font-size:1.45rem;">{{ number_format($reviewStats['flagged'] ?? 0) }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <div class="card-stats p-3">
                        <div class="text-muted small">Reported</div>
                        <div style="font-weight:800;font-size:1.45rem;">{{ number_format($reviewStats['reported'] ?? 0) }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <div class="card-stats p-3">
                        <div class="text-muted small">Approved</div>
                        <div style="font-weight:800;font-size:1.45rem;">{{ number_format($reviewStats['approved'] ?? 0) }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <div class="card-stats p-3">
                        <div class="text-muted small">Rejected</div>
                        <div style="font-weight:800;font-size:1.45rem;">{{ number_format($reviewStats['rejected'] ?? 0) }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <div class="card-stats p-3">
                        <div class="text-muted small">Auto Approved</div>
                        <div style="font-weight:800;font-size:1.45rem;">{{ number_format($reviewStats['auto_approved'] ?? 0) }}</div>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <form class="row g-2" method="GET" action="{{ route('admin.reviews') }}">
                        <div class="col-12 col-md-3">
                            <select name="status" class="form-select">
                                <option value="priority" {{ ($status ?? 'priority') === 'priority' ? 'selected' : '' }}>Priority Queue</option>
                                <option value="pending" {{ ($status ?? '') === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="flagged" {{ ($status ?? '') === 'flagged' ? 'selected' : '' }}>Flagged</option>
                                <option value="reported" {{ ($status ?? '') === 'reported' ? 'selected' : '' }}>Reported</option>
                                <option value="approved" {{ ($status ?? '') === 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="rejected" {{ ($status ?? '') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <input type="text" name="search" class="form-control" value="{{ $search ?? '' }}" placeholder="Search item, reviewer, or comment...">
                        </div>
                        <div class="col-12 col-md-3 d-grid d-md-flex justify-content-md-end gap-2">
                            <button type="submit" class="btn btn-primary">Filter</button>
                            <a href="{{ route('admin.reviews') }}" class="btn btn-outline-secondary">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Priority</th>
                                    <th>Review</th>
                                    <th>Reviewer</th>
                                    <th>Rating</th>
                                    <th>Status</th>
                                    <th>Reason</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($reviews as $review)
                                    <tr>
                                        <td>
                                            @if((int) ($review->moderation_priority ?? 3) === 1)
                                                <span class="badge bg-danger">P1</span>
                                            @elseif((int) ($review->moderation_priority ?? 3) === 2)
                                                <span class="badge bg-warning text-dark">P2</span>
                                            @else
                                                <span class="badge bg-secondary">P3</span>
                                            @endif
                                        </td>
                                        <td style="min-width:260px;">
                                            <div style="font-weight:700;">{{ $review->item_name }}</div>
                                            <div class="text-muted small">{{ \Illuminate\Support\Str::limit($review->comment ?? 'No comment', 110) }}</div>
                                        </td>
                                        <td>{{ $review->customer_name }}</td>
                                        <td>{{ (int) $review->rating }}/5</td>
                                        <td>
                                            <span class="badge
                                                @if($review->moderation_status === 'approved') bg-success
                                                @elseif($review->moderation_status === 'rejected') bg-dark
                                                @elseif($review->moderation_status === 'flagged') bg-danger
                                                @else bg-warning text-dark @endif">
                                                {{ ucfirst($review->moderation_status ?? 'pending') }}
                                            </span>
                                            @if(!empty($review->is_reported))
                                                <span class="badge bg-info text-dark">Reported {{ (int) ($review->report_count ?? 0) }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $review->moderation_reason ?: '—' }}</td>
                                        <td style="min-width:260px;">
                                            <div class="d-flex flex-wrap gap-1">
                                                <form action="{{ route('admin.reviews.moderate', ['reviewId' => $review->reviews_id]) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="action" value="approve">
                                                    <button class="btn btn-sm btn-outline-success" type="submit">Approve</button>
                                                </form>
                                                <form action="{{ route('admin.reviews.moderate', ['reviewId' => $review->reviews_id]) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="action" value="flag">
                                                    <button class="btn btn-sm btn-outline-danger" type="submit">Flag</button>
                                                </form>
                                                <form action="{{ route('admin.reviews.moderate', ['reviewId' => $review->reviews_id]) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="action" value="reject">
                                                    <button class="btn btn-sm btn-outline-dark" type="submit">Reject</button>
                                                </form>
                                                <form action="{{ route('admin.reviews.moderate', ['reviewId' => $review->reviews_id]) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="action" value="unflag">
                                                    <button class="btn btn-sm btn-outline-secondary" type="submit">Back to Queue</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7">No reviews found for this filter.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $reviews->links() }}
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
