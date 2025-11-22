@extends('layouts.admin')
@section('title','Dashboard')

@section('content')
<h1>Admin Dashboard</h1>

<div class="grid cards small-cards">
    <div class="card stat">
        <div class="card-body">
            <h3>{{ $totalProducts }}</h3>
            <p class="muted">Products</p>
        </div>
    </div>
    <div class="card stat">
        <div class="card-body">
            <h3>{{ $totalReviews }}</h3>
            <p class="muted">Total reviews</p>
        </div>
    </div>
    <div class="card stat">
        <div class="card-body">
            <h3>{{ $pendingReviews }}</h3>
            <p class="muted">Pending reviews</p>
        </div>
    </div>
</div>

@endsection
