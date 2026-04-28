<?php

namespace App\Http\Controllers\Website;
use App\Http\Requests\Website\ProductReviewRequest;
use App\Http\Controllers\Controller;
use App\Repositories\ProductReviewRepository;
use App\Models\Product;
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
     * Display reviews for a specific product
     */
   public function index(Product $product)
    {
        $reviews = $this->reviewRepository->getApprovedReviewsByProduct($product->id);

        // Debug the reviews structure including files
        \Log::debug('Reviews structure:', [
            'reviews' => $reviews->toArray()
        ]);

        // Modify the response to make file paths more accessible
        $reviews->each(function ($review) {
            if ($review->files && $review->files->count() > 0) {
                $review->files->each(function ($file) {
                     if (!isset($file->path) && isset($file->filepath)) {
                        $file->path = $file->filepath;
                    }
                    if (!isset($file->filepath) && isset($file->path)) {
                        $file->filepath = $file->path;
                    }
                });
            }
        });

        return response()->json($reviews);
    }

    /**
     * Get the count of reviews for a product
     */
    public function count(Product $product)
    {
        $count = $this->reviewRepository->getApprovedReviewsByProduct($product->id)->count();
        return response()->json(['count' => $count]);
    }

    /**
     * Get review statistics for a product
     */
 public function stats(Product $product)
    {
        $stats = $this->reviewRepository->getReviewStats($product->id);

        // Log the stats for debugging
        Log::debug('Review stats response:', $stats);

        // Make sure all required fields are present
        $fields = [
            'total_reviews', 'average_rating',
            'five_star', 'four_star', 'three_star', 'two_star', 'one_star',
            'five_star_percent', 'four_star_percent', 'three_star_percent', 'two_star_percent', 'one_star_percent'
        ];

        foreach ($fields as $field) {
            if (!isset($stats[$field])) {
                $stats[$field] = 0;
            }
        }

        return response()->json($stats);
    }

    /**
     * Store a new review
     */
    public function store(ProductReviewRequest $request, Product $product)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();
        $data['product_id'] = $product->id;

        // Check if user has purchased the product
        $isVerifiedPurchase = $this->reviewRepository->checkVerifiedPurchase(Auth::id(), $product->id);
        $data['is_verified_purchase'] = $isVerifiedPurchase;

        // Auto-approve reviews or set for moderation based on your business logic
        $data['is_approved'] = config('reviews.auto_approve', true);

        $review = $this->reviewRepository->create($data);

        // Handle file uploads if any
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('reviews', 'public');

                // Using correct DB field names - check the 'files' table schema
                $review->files()->create([
                    'filepath' => $path, // Changed from 'path' to 'filepath'
                    'filename' => $image->getClientOriginalName(),
                    'type' => 'image'
                 ]);
            }
        }

        return response()->json([
            'message' => 'Review submitted successfully' .
                         (!$data['is_approved'] ? '. It will be visible after approval.' : ''),
            'review' => $review
        ]);
    }

    /**
     * Update an existing review
     */
    public function update(ProductReviewRequest $request, $reviewId)
    {
        $review = $this->reviewRepository->findOrFail($reviewId);

        // Check if the user owns this review
        if ($review->user_id != Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $data = $request->validated();
        $review = $this->reviewRepository->update($review->id, $data);

        // Handle file uploads if any
        if ($request->hasFile('images')) {
            // You might want to delete existing files first
            // $review->files()->delete();

            foreach ($request->file('images') as $image) {
                $path = $image->store('reviews', 'public');
                $review->files()->create([
                    'path' => $path,
                    'type' => 'image',
                    'original_name' => $image->getClientOriginalName()
                ]);
            }
        }

        return response()->json([
            'message' => 'Review updated successfully',
            'review' => $review
        ]);
    }

    /**
     * Delete a review
     */
    public function destroy($reviewId)
    {
        $review = $this->reviewRepository->findOrFail($reviewId);

        // Check if the user owns this review
        if ($review->user_id != Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $this->reviewRepository->delete($review->id);

        return response()->json([
            'message' => 'Review deleted successfully'
        ]);
    }
}
