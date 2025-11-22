@extends('layouts.app')
@section('title','Products')

@section('content')
<h1 class="page-title">Products</h1>

<div class="grid cards">
    @foreach($products as $product)
        <article class="card">
            <a class="card-link" href="{{ route('products.show',$product) }}">
                <div class="card-media">
                    @if($product->image_path)
                        <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}">
                    @else
                        <img src="{{ asset('assets/images/placeholder-rect.png') }}" alt="placeholder">
                    @endif
                </div>
                <div class="card-body">
                    <h3 class="card-title">{{ $product->name }}</h3>
                    <p class="muted small">{{ Str::limit($product->description,90) }}</p>
                    <div class="card-footer">
                        <strong class="price">₹{{ number_format($product->price,2) }}</strong>
                        <div class="rating-inline">★ {{ $product->average_rating }}</div>
                    </div>
                </div>
            </a>
        </article>
    @endforeach
</div>

<div class="pagination-wrap">
    {{ $products->links() }}
</div>
@endsection
