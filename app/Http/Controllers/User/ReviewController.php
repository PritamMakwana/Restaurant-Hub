<?php

namespace App\Http\Controllers\User;

use App\Models\Review;
use App\Http\Controllers\Controller;
use App\Http\Requests\RestaurantReviewReactionRequest;
use App\Http\Requests\RestaurantReviewReplyRequest;
use App\Http\Requests\RestaurantReviewRequest;
use App\Models\ReviewReaction;
use App\Models\ReviewReply;
use Exception;

class ReviewController extends Controller
{
    /**
     * Leave restaurant review
     * @method POST /leave-review/
     * @param RestaurantReviewRequest $request
     * @return Renderable
     */

    public function submitReview(RestaurantReviewRequest $request)
    {
        try {
            Review::create([
                'status' => 'pending',
                'restaurant_id' => $request->restaurant_id,
                'user_id' => auth()->guard('web')->user()->id,
                'title' => $request->title,
                'review' => $request->review,
                'food_rating' => $request->food_rating,
                'location_rating' => $request->location_rating,
                'service_rating' => $request->service_rating,
                'price_rating' => $request->price_rating,
                'average_rating' => ($request->food_rating + $request->location_rating + $request->service_rating + $request->price_rating) / 4,
            ]);
            return redirect()->back()->with('success', 'Review Added Successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Add Review Reply
     * @method POST /leave-review-reply/
     * @param RestaurantReviewReplyRequest $request
     * @return Renderable
     */

    public function submitReviewReply(RestaurantReviewReplyRequest $request)
    {
        try {
            ReviewReply::create([
                'status' => 'pending',
                'review_id' => $request->review_id,
                'user_id' => auth()->guard('web')->user()->id,
                'reply' => $request->reply,
            ]);
            return redirect()->back()->with('success', 'Review Reply Added Successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Register Review Reaction
     * @method POST /review-reaction/
     * @param
     * @return JSON
     */

    public function reviewReaction(RestaurantReviewReactionRequest $request)
    {
        try {
            ReviewReaction::updateOrCreate([
                'review_id' => $request->review_id,
                'user_id' => auth()->guard('web')->user()->id,
            ], [
                'review_id' => $request->review_id,
                'user_id' => auth()->guard('web')->user()->id,
                'reaction' => $request->reaction,
            ]);
            return response()->json(['success' => true, 'message' => 'Reaction Submitted Successfully']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }
}
