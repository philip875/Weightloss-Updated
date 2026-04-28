<?php

namespace App\Repositories;

use App\Models\ProductReview;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class ProductReviewRepository
{
    protected $model;

    public function __construct(ProductReview $model)
    {
        $this->model = $model;
    }
public function getApprovedReviewsByProduct($productId)
{
    return $this->model
        ->where('product_id', $productId)
        ->where('is_approved', true)
        ->with(['files', 'user'])
        ->orderBy('created_at', 'desc')
        ->get();
}

    public function checkVerifiedPurchase($userId, $productId)
    {
         return Order::where('user_id', $userId)
            ->whereHas('items', function($query) use ($productId) {
                $query->where('product_id', $productId);
            })
            ->whereIn('status', ['completed', 'delivered'])
            ->exists();
    }
   public function getReviewStats($productId)
    {
        try {
            // Get the basic stats
            $reviewsQuery = $this->model
                ->where('product_id', $productId)
                ->where('is_approved', true);

            // Check if there are any reviews
            $totalReviews = $reviewsQuery->count();

            if ($totalReviews === 0) {
                // Return empty stats if no reviews
                return [
                    'total_reviews' => 0,
                    'average_rating' => 0,
                    'five_star' => 0,
                    'four_star' => 0,
                    'three_star' => 0,
                    'two_star' => 0,
                    'one_star' => 0,
                    'five_star_percent' => 0,
                    'four_star_percent' => 0,
                    'three_star_percent' => 0,
                    'two_star_percent' => 0,
                    'one_star_percent' => 0,
                ];
            }

            // Get the average rating and star counts
            $stats = $reviewsQuery
                ->select(
                    DB::raw('COUNT(*) as total_reviews'),
                    DB::raw('AVG(rating) as average_rating'),
                    DB::raw('COUNT(CASE WHEN rating = 5 THEN 1 END) as five_star'),
                    DB::raw('COUNT(CASE WHEN rating = 4 THEN 1 END) as four_star'),
                    DB::raw('COUNT(CASE WHEN rating = 3 THEN 1 END) as three_star'),
                    DB::raw('COUNT(CASE WHEN rating = 2 THEN 1 END) as two_star'),
                    DB::raw('COUNT(CASE WHEN rating = 1 THEN 1 END) as one_star')
                )
                ->first();

            // Convert to array
            $statsArray = $stats ? $stats->toArray() : [];

            // Make sure all fields are set with default values if not present
            $statsArray['total_reviews'] = $statsArray['total_reviews'] ?? 0;
            $statsArray['average_rating'] = $statsArray['average_rating'] ?? 0;
            $statsArray['five_star'] = $statsArray['five_star'] ?? 0;
            $statsArray['four_star'] = $statsArray['four_star'] ?? 0;
            $statsArray['three_star'] = $statsArray['three_star'] ?? 0;
            $statsArray['two_star'] = $statsArray['two_star'] ?? 0;
            $statsArray['one_star'] = $statsArray['one_star'] ?? 0;

            // Calculate percentages
            if ($statsArray['total_reviews'] > 0) {
                $statsArray['five_star_percent'] = ($statsArray['five_star'] / $statsArray['total_reviews']) * 100;
                $statsArray['four_star_percent'] = ($statsArray['four_star'] / $statsArray['total_reviews']) * 100;
                $statsArray['three_star_percent'] = ($statsArray['three_star'] / $statsArray['total_reviews']) * 100;
                $statsArray['two_star_percent'] = ($statsArray['two_star'] / $statsArray['total_reviews']) * 100;
                $statsArray['one_star_percent'] = ($statsArray['one_star'] / $statsArray['total_reviews']) * 100;
            } else {
                $statsArray['five_star_percent'] = 0;
                $statsArray['four_star_percent'] = 0;
                $statsArray['three_star_percent'] = 0;
                $statsArray['two_star_percent'] = 0;
                $statsArray['one_star_percent'] = 0;
            }

            // Debug log the stats
            Log::debug('Review stats calculated:', $statsArray);

            return $statsArray;
        } catch (\Exception $e) {
            Log::error('Error calculating review stats: ' . $e->getMessage());

            // Return empty stats in case of error
            return [
                'total_reviews' => 0,
                'average_rating' => 0,
                'five_star' => 0,
                'four_star' => 0,
                'three_star' => 0,
                'two_star' => 0,
                'one_star' => 0,
                'five_star_percent' => 0,
                'four_star_percent' => 0,
                'three_star_percent' => 0,
                'two_star_percent' => 0,
                'one_star_percent' => 0,
            ];
        }
    }

    /**
     * Create a new review
     */
    public function create(array $data)
    {
        return $this->model->create($data);
    }

    /**
     * Update a review
     */
    public function update($id, array $data)
    {
        $review = $this->findOrFail($id);
        $review->update($data);
        return $review;
    }

    /**
     * Find a review by ID or fail
     */
    public function findOrFail($id)
    {
        return $this->model->findOrFail($id);
    }

    /**
     * Delete a review
     */
    public function delete($id)
    {
        $review = $this->findOrFail($id);
        return $review->delete();
    }

    /**
     * Get pending reviews for admin approval
     */
    public function getPendingReviews()
    {
        return $this->model
            ->where('is_approved', false)
            ->with(['user:id,name', 'product:id,name'])
            ->orderBy('created_at', 'asc')
            ->paginate(20);
    }
}
