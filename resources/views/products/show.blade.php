@extends('layouts.app')
@section('title', $product->name)

@push('head')
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
@endpush

@section('content')
<div class="product-detail">
    <div class="grid product-grid">
        <div class="col media-col">
            @if($product->image_path)
                <img class="product-image" src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}">
            @else
                <img class="product-image" src="{{ asset('assets/images/placeholder-large.png') }}" alt="no image">
            @endif
        </div>

        <div class="col info-col">
            <h1 class="product-title">{{ $product->name }}</h1>
            <div class="meta-row">
                <div class="rating-big">★ <strong>{{ $product->average_rating }}</strong> <span class="muted">/5</span></div>
                <div class="muted total-reviews">({{ $product->total_reviews }} reviews)</div>
            </div>

            <p class="product-desc">{{ $product->description }}</p>

            <div class="price-block">
                <div class="price">₹{{ number_format($product->price,2) }}</div>
            </div>

            <hr>

            <h3>Write a review</h3>
            @include('reviews._form',['product'=>$product])
        </div>
    </div>

    <hr>
    <h3>Reviews</h3>
    <div id="reviews">
        @include('reviews._list',['reviews'=>$product->reviews->where('status','approved')])
    </div>

</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/reviews.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function(){
        window.initStarPickers();
        Reviews.init({
            formSelector:'#review-form',
            reviewsContainer:'#reviews',
            submitUrl: "{{ route('reviews.store') }}"
        });
    });
</script>
@endpush
