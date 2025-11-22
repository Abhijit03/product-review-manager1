@extends('layouts.admin')
@section('title','New product')

@section('content')
<h1>Create product</h1>

<form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
    @csrf
    <label>Name <input name="name" required></label>
    <label>Price <input name="price" type="number" step="0.01" required></label>
    <label>Category <input name="category"></label>
    <label>Description <textarea name="description"></textarea></label>
    <label>Image <input type="file" name="image" accept="image/*"></label>

    <div class="form-actions">
        <button class="btn" type="submit">Create</button>
        <a class="btn alt" href="{{ route('admin.products.index') }}">Cancel</a>
    </div>
</form>
@endsection
