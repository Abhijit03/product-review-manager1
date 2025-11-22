@extends('layouts.admin')

@section('content')
<div class="container">
    <h1>Review Moderation</h1>

    <form method="GET" class="mb-3">
        <label for="status">Filter by status</label>
        <select name="status" id="status" onchange="this.form.submit()" class="form-select" style="width:200px">
            <option value="">All</option>
            <option value="pending" {{ request('status')=='pending' ? 'selected' : '' }}>Pending</option>
            <option value="approved" {{ request('status')=='approved' ? 'selected' : '' }}>Approved</option>
            <option value="rejected" {{ request('status')=='rejected' ? 'selected' : '' }}>Rejected</option>
            <option value="spam" {{ request('status')=='spam' ? 'selected' : '' }}>Spam</option>
        </select>
    </form>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Product</th>
                <th>Author</th>
                <th>Rating</th>
                <th>Excerpt</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reviews as $review)
                <tr>
                    <td>{{ $review->id }}</td>
                    <td><a href="{{ route('products.show', $review->product) }}">{{ $review->product->name }}</a></td>
                    <td>{{ $review->author_name ?? $review->author_email ?? 'Guest' }}</td>
                    <td>{{ $review->rating }}</td>
                    <td>{{ Str::limit($review->body,60) }}</td>
                    <td>{{ ucfirst($review->status) }} @if($review->is_spam) (spam) @endif</td>
                    <td>
                        <form action="{{ route('admin.reviews.moderate', $review) }}" method="POST" style="display:inline">
                            @csrf
                            <input type="hidden" name="action" value="approve">
                            <button class="btn btn-sm btn-success">Approve</button>
                        </form>

                        <form action="{{ route('admin.reviews.moderate', $review) }}" method="POST" style="display:inline">
                            @csrf
                            <input type="hidden" name="action" value="reject">
                            <button class="btn btn-sm btn-warning">Reject</button>
                        </form>

                        <form action="{{ route('admin.reviews.moderate', $review) }}" method="POST" style="display:inline">
                            @csrf
                            <input type="hidden" name="action" value="spam">
                            <button class="btn btn-sm btn-danger">Mark Spam</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">No reviews found.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-3">{{ $reviews->withQueryString()->links() }}</div>
</div>
@endsection
