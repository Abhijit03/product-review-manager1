<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Requests\StoreProductRequest;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::withCount(['reviews as approved_reviews_count' => fn($q) => $q->where('status','approved')])
            ->orderByDesc('created_at')->paginate(12);

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(StoreProductRequest $req)
    {
        $data = $req->validated();
        $data['slug'] = Str::slug($data['name']);

        if ($req->hasFile('image')) {
            $data['image_path'] = $req->file('image')->store('products', 'public');
        }

        $product = Product::create($data);

        return redirect()->route('products.show', $product)->with('success', 'Product created.');
    }

    public function show(Product $product)
    {
        $product->load(['reviews' => fn($q) => $q->where('status','approved')->latest()]);
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(StoreProductRequest $req, Product $product)
    {
        $data = $req->validated();
        if ($req->hasFile('image')) {
            $data['image_path'] = $req->file('image')->store('products','public');
        }
        $product->update($data);
        return redirect()->route('products.index')->with('success','Product updated.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('success','Product soft-deleted.');
    }
}
