<?php

namespace App\Http\Controllers\Seo;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Seo\GoogleMerchantProduct;
use App\Services\GoogleMerchantService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class GoogleMerchantController extends Controller
{
    protected $googleMerchantService;

    public function __construct(GoogleMerchantService $googleMerchantService)
    {
        $this->googleMerchantService = $googleMerchantService;
    }

    /**
     * Display a listing of products with sync status
     */
    public function index(Request $request)
    {
        $query = Product::with(['googleMerchantProduct', 'category', 'subCategory', 'childCategory']);

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('id', 'LIKE', "%{$search}%")
                  ->orWhere('desc', 'LIKE', "%{$search}%");
            });
        }

        // Filter by sync status
        if ($request->has('sync_status') && !empty($request->sync_status)) {
            if ($request->sync_status === 'not_synced') {
                $query->whereDoesntHave('googleMerchantProduct');
            } else {
                $query->whereHas('googleMerchantProduct', function($q) use ($request) {
                    $q->where('sync_status', $request->sync_status);
                });
            }
        }

        // Filter by stock status
        if ($request->has('stock_status') && !empty($request->stock_status)) {
            $query->where('stock_status', $request->stock_status);
        }

        // Filter by active status
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status === 'active' ? '1' : '0');
        }

        $products = $query->orderBy('created_at', 'desc')->paginate(15);

        // Statistics
        $stats = [
            'total' => Product::where('status', '1')->count(),
            'synced' => GoogleMerchantProduct::where('is_synced', true)->count(),
            'pending' => GoogleMerchantProduct::where('sync_status', 'pending')->count(),
            'errors' => GoogleMerchantProduct::where('sync_status', 'error')->count(),
            'not_synced' => Product::where('status', '1')->whereDoesntHave('googleMerchantProduct')->count(),
            'in_stock' => Product::where('stock_status', 'IN')->count(),
            'total_value' => Product::where('status', '1')->sum('price'),
        ];

        return view('seo.merchant.index', compact('products', 'stats'));
    }

    /**
     * Display the specified product with sync details
     */
    public function show(Product $product)
    {
        $product->load(['googleMerchantProduct', 'category', 'subCategory', 'childCategory']);
        return view('seo.merchant.show', compact('product'));
    }

    /**
     * Sync single product to Google Merchant Center
     */
    public function syncSingleProduct(Product $product)
    {
        try {
            $result = $this->googleMerchantService->uploadSingleProduct($product);

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'message' => 'Product synced successfully to Google Merchant Center.'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $result['error']
                ], 400);
            }
        } catch (\Exception $e) {
            Log::error('Sync single product error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Sync failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Sync all products that need syncing
     */
    public function syncAllProducts(Request $request)
    {
        try {
            // Get all active products that are not synced or have errors
            $products = Product::where('status', '1')
                ->where(function($query) {
                    $query->whereDoesntHave('googleMerchantProduct')
                          ->orWhereHas('googleMerchantProduct', function($q) {
                              $q->where('sync_status', 'pending')
                                ->orWhere('sync_status', 'error')
                                ->orWhere('is_synced', false);
                          });
                })
                ->with(['category', 'subCategory', 'childCategory'])
                ->limit(50) // Limit to prevent timeout
                ->get();

            if ($products->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No products need syncing.'
                ]);
            }

            $result = $this->googleMerchantService->uploadProductsToGMC($products);

            $message = "Sync completed: {$result['success']} products synced successfully";
            if ($result['errors'] > 0) {
                $message .= ", {$result['errors']} errors occurred";
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'stats' => $result
            ]);

        } catch (\Exception $e) {
            Log::error('Sync all products error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Sync failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete product from Google Merchant Center
     */
    public function deleteFromGoogle(Product $product)
    {
        try {
            $result = $this->googleMerchantService->deleteProduct($product->id);

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'message' => 'Product removed from Google Merchant Center successfully.'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to remove product: ' . $result['error']
                ], 400);
            }
        } catch (\Exception $e) {
            Log::error('Delete from Google error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to remove product: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk actions on selected products
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:sync,delete',
            'product_ids' => 'required|array',
            'product_ids.*' => 'exists:products,id'
        ]);

        try {
            $products = Product::whereIn('id', $request->product_ids)
                ->with(['category', 'subCategory', 'childCategory'])
                ->get();

            $successCount = 0;
            $errorCount = 0;
            $errors = [];

            foreach ($products as $product) {
                try {
                    if ($request->action === 'sync') {
                        $result = $this->googleMerchantService->uploadSingleProduct($product);
                        if ($result['success']) {
                            $successCount++;
                        } else {
                            $errorCount++;
                            $errors[] = "Product '{$product->title}': {$result['error']}";
                        }
                    } elseif ($request->action === 'delete') {
                        $result = $this->googleMerchantService->deleteProduct($product->id);
                        if ($result['success']) {
                            $successCount++;
                        } else {
                            $errorCount++;
                            $errors[] = "Product '{$product->title}': {$result['error']}";
                        }
                    }
                } catch (\Exception $e) {
                    $errorCount++;
                    $errors[] = "Product '{$product->title}': {$e->getMessage()}";
                    Log::error("Bulk action error for product {$product->id}: " . $e->getMessage());
                }
            }

            $message = "Bulk action completed: {$successCount} successful";
            if ($errorCount > 0) {
                $message .= ", {$errorCount} errors";
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'stats' => [
                    'successful' => $successCount,
                    'errors' => $errorCount,
                    'error_details' => $errors
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Bulk action error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Bulk action failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get sync statistics
     */
    public function getStats()
    {
        try {
            $stats = $this->googleMerchantService->getSyncStats();
            return response()->json($stats);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
