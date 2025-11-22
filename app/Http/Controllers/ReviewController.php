<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Models\Review;
use App\Services\SpamDetectionService;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(StoreReviewRequest $request)
    {
        $data = $request->validated();

        // spam detection middleware might flag earlier; fallback to service
        $isSpam = $request->input('detected_spam') ?? SpamDetectionService::isSpam($data['body'], ['ip' => $request->ip()]);

        $data['is_spam'] = $isSpam;
        $data['status'] = $isSpam ? 'spam' : 'pending';

        $review = Review::create($data);

        if ($request->wantsJson()) {
            return response()->json(['message' => $isSpam ? 'Detected as spam.' : 'Submitted (pending moderation).', 'review' => $review]);
        }

        return back()->with('success', 'Thanks — your review is pending moderation.');
    }
}
