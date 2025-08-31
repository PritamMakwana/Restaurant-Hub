<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RestaurantReviewStatusUpdateRequest;
use App\Models\Review;
use App\Models\ReviewReply;
use Exception;
use Illuminate\Http\Request;

class RestaurantReviewsController extends Controller
{
    /**
     * Get all reviews
     * @method GET /admin/manage-restaurant-reviews
     * @return Renderable
     */

    public function manageReviews()
    {
        try {
            $reviews = Review::with('reviewReply.user')->orderBy('id', 'DESC')->paginate(10);
            return view('admin.admindashboard.manage_reviews', compact('reviews'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Set Restaurant Review Status
     * @method POST /admin/update-restaurant-review-status
     * @param RestaurantReviewStatusUpdateRequest $request
     * @return JSON
     */

    public function setReviewStatus(RestaurantReviewStatusUpdateRequest $request)
    {
        try {
            if ($request->type == 'review') {
                $review = Review::findOrFail($request->id);
                $review->update([
                    'status' => $request->status
                ]);
            } elseif ($request->type == 'reply') {
                $reply = ReviewReply::findOrFail($request->id);
                $reply->update([
                    'status' => $request->status
                ]);
            }
            return response()->json(['success' => true, 'message' => 'Review Status Updated Successfully']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }
}
