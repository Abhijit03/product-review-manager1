@extends('layouts.admin')
@section('title','Moderation')

@section('content')
<h1>Reviews Moderation</h1>

<form method="GET" class="filter">
    <label>Filter:
        <select name="status" onchange="this.form.submit()">
            <option value="">All</option>
            <option value="pending" {{ request('status')=='pending' ? 'selected':'' }}>Pending</option>
            <option value="approved" {{ request('status')=='approved' ? 'selected':'' }}>Approved</option>
            <option value="spam" {{ request('status')=='spam' ? 'selected':'' }}>Spam</option>
            <option value="rejected" {{ request('status')=='rejected' ? 'selected':'' }}>Rejected</option>
        </select>
    </label>
</form>

<table class="table moderation">
    <thead>
        <tr><th>Product</th><th>Author</th><th>Rating</th><th>Excerpt</th><th>Status</th><th>Actions</th></tr>
    </thead>
    <tbody>
        @foreach($reviews as $r)
            <tr>
                <td><a href="{{ route('products.show', $r->product) }}" target="_blank">{{ $r->product->name }}</a></td>
                <td>{{ $r->author_name }}<div class="muted small">{{ $r->author_email }}</div></td>
                <td>{{ $r->rating }}★</td>
                <td>{{ Str::limit($r->body,80) }}</td>
                <td><span class="status {{ $r->status }}">{{ ucfirst($r->status) }}</span></td>
                <td>
                    <form method="POST" action="{{ route('admin.reviews.moderate', $r) }}">
                        @csrf
                        <button class="btn small" name="action" value="approve">Approve</button>
                        <button class="btn small alt" name="action" value="reject">Reject</button>
                        <button class="btn small danger" name="action" value="spam">Spam</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="pagination-wrap">{{ $reviews->links() }}</div>
@endsection
