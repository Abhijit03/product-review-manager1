<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalReviews = Review::count();
        $pendingReviews = Review::where('status','pending')->count();

        return view('dashboard.admin', compact('totalProducts','totalReviews','pendingReviews'));
    }
}
