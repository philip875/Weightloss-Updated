<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\ProductReviewRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductReviewController extends Controller
{
    protected $reviewRepository;

    public function __construct(ProductReviewRepository $reviewRepository)
    {
        $this->reviewRepository = $reviewRepository;
    }

    /**
     * Display pending reviews
     */
    public function pending()
    {
        $pendingReviews = $this->reviewRepository->getPendingReviews();
        return view('admin.reviews.pending', compact('pendingReviews'));
    }

    /**
     * Approve a review
     */
    public function approve(Request $request, $reviewId)
    {
        $review = $this->reviewRepository->findOrFail($reviewId);
        $this->reviewRepository->update($review->id, ['is_approved' => true]);

        return redirect()->back()->with('success', 'Review approved successfully.');
    }

    /**
     * Add admin reply to a review
     */
    public function reply(Request $request, $reviewId)
    {
        $request->validate([
            'admin_reply' => 'required|string|max:1000'
        ]);

        $review = $this->reviewRepository->findOrFail($reviewId);
        $review->addReply($request->admin_reply, Auth::id());

        return redirect()->back()->with('success', 'Reply added successfully.');
    }

    /**
     * Delete a review
     */
    public function destroy($reviewId)
    {
        $this->reviewRepository->delete($reviewId);
        return redirect()->back()->with('success', 'Review deleted successfully.');
    }
}
