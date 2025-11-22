<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class AdminReviewController extends Controller
{
    public function index(Request $req)
    {
        $q = Review::with('product')->latest();
        if ($req->filled('status')) $q->where('status', $req->status);
        $reviews = $q->paginate(20);
        return view('reviews.moderation', compact('reviews'));
    }

    public function moderate(Request $req, Review $review)
    {
        $action = $req->input('action');
        if ($action === 'approve') {
            $review->update(['status' => 'approved', 'is_spam' => false]);
        } elseif ($action === 'reject') {
            $review->update(['status' => 'rejected']);
        } elseif ($action === 'spam') {
            $review->update(['status' => 'spam', 'is_spam' => true]);
        }
        return back()->with('success','Review status updated.');
    }
}
