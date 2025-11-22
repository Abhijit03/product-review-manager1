@extends('layouts.admin')
@section('title','Edit product')

@section('content')
<h1>Edit product</h1>

<form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <label>Name <input name="name" value="{{ $product->name }}" required></label>
    <label>Price <input name="price" type="number" step="0.01" value="{{ $product->price }}" required></label>
    <label>Category <input name="category" value="{{ $product->category }}"></label>
    <label>Description <textarea name="description">{{ $product->description }}</textarea></label>
    <label>Image <input type="file" name="image" accept="image/*"></label>

    <div class="form-actions">
        <button class="btn" type="submit">Save</button>
        <a class="btn alt" href="{{ route('admin.products.index') }}">Cancel</a>
    </div>
</form>
@endsection
