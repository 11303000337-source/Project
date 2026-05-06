@extends('layouts.seller')

@section('title', 'Reviews & Feedback')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3>Reviews & Feedback</h3>
        <p class="text-muted mb-0">See what buyers are saying about your products.</p>
    </div>
    <div>
        <a href="{{ route('seller.dashboard') }}" class="btn btn-outline-secondary btn-sm">Back to dashboard</a>
    </div>
</div>

<div class="row gy-4">
    <div class="col-lg-4">
        <div class="card p-3 mb-3">
            <h5>Average Rating</h5>
            <div class="display-6">{{ $avgRating ? number_format($avgRating, 1) : '—' }}/5</div>
            <p class="text-muted mb-0">Overall rating for your listed items.</p>
        </div>

        <div class="card p-3">
            <h5>Rating Distribution</h5>
            @forelse($ratingDistribution as $ratingRow)
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span>{{ $ratingRow->rating }} star</span>
                    <span>{{ $ratingRow->count }}</span>
                </div>
            @empty
                <p class="text-muted mb-0">No reviews yet.</p>
            @endforelse
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card p-3">
            <h5>Recent Reviews</h5>
            @if($reviews->isEmpty())
                <p class="text-muted mb-0">No reviews have been left for your products yet.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Customer</th>
                                <th>Item</th>
                                <th>Rating</th>
                                <th>Comment</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reviews as $review)
                                <tr>
                                    <td>{{ $review->first_name }} {{ $review->last_name }}<br><small class="text-muted">{{ $review->email }}</small></td>
                                    <td>{{ $review->item_name }}</td>
                                    <td>{{ number_format($review->rating, 1) }}/5</td>
                                    <td>{{ \Illuminate\Support\Str::limit($review->comment, 120) }}</td>
                                    <td>{{ \Carbon\Carbon::parse($review->created_at)->format('d M Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    {{ $reviews->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection