<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\RelatedProductGroup;
use Illuminate\Http\Request;

class ProductApiController extends Controller
{
    /**
     * Get related products for a specific product.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function getRelatedProducts($id)
    {
        try {
            $product = Product::findOrFail($id);
            
            // Get related product groups with their items and the related products
            $relatedProductGroups = RelatedProductGroup::with(['items.relatedProduct.files'])
                ->where('product_id', $id)
                ->get();
            
            // Transform data to include main image for each related product
            $transformedGroups = $relatedProductGroups->map(function ($group) {
                $items = $group->items->map(function ($item) {
                    // Add main image to related product
                    if ($item->relatedProduct) {
                        $mainImage = $item->relatedProduct->files()
                            ->where('is_main', true)
                            ->first();
                            
                        if ($mainImage) {
                            $item->relatedProduct->main_image = $mainImage;
                        }
                    }
                    
                    return $item;
                });
                
                $group->items = $items;
                return $group;
            });
            
            return response()->json($transformedGroups);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to fetch related products: ' . $e->getMessage()
            ], 500);
        }
    }
}