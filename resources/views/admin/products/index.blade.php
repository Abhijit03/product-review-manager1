@extends('layouts.admin')
@section('title','Products')

@section('content')
<h1>Products</h1>

<a class="btn" href="{{ route('products.create') }}">Create product</a>

<table class="table">
    <thead><tr><th>Name</th><th>Price</th><th>Category</th><th>Reviews</th><th>Actions</th></tr></thead>
    <tbody>
        @foreach($products as $p)
            <tr>
                <td>{{ $p->name }}</td>
                <td>₹{{ number_format($p->price,2) }}</td>
                <td>{{ $p->category }}</td>
                <td>{{ $p->approved_reviews_count ?? $p->reviews()->where('status','approved')->count() }}</td>
                <td>
                    <a class="btn small" href="{{ route('products.edit',$p) }}">Edit</a>
                    <form method="POST" action="{{ route('products.destroy',$p) }}" style="display:inline">
                        @csrf @method('DELETE')
                        <button class="btn small danger">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="pagination-wrap">{{ $products->links() }}</div>
@endsection
