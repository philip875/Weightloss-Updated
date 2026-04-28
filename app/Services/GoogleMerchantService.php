<?php

namespace App\Services;

use Google\Client;
use Google\Service\ShoppingContent;
use App\Models\Product;
use App\Models\Seo\GoogleMerchantProduct;
use Google_Service_ShoppingContent_Product;
use Google\Service\ShoppingContent\Price as GooglePrice;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class GoogleMerchantService
{
    protected $googleClient;
    protected $merchantService;
    protected $merchantId;

    public function __construct()
    {
        $this->merchantId = env('GOOGLE_MERCHANT_ID');
        $this->googleClient = new Client();
        $this->googleClient->setApplicationName("SEO Portal GMC Integration");
        $this->googleClient->setScopes(['https://www.googleapis.com/auth/content']);
        $credentialsPath = storage_path('app/google/service-account.json');
        $this->googleClient->setAuthConfig($credentialsPath);
        $this->merchantService = new ShoppingContent($this->googleClient);
    }

    /**
     * Upload all local products to Google Merchant Center
     */
    public function uploadProductsToGMC($products)
    {
         $results = [];
        $successCount = 0;
        $errorCount = 0;

        foreach ($products as $product) {
            $result = $this->uploadSingleProduct($product);
            $results[] = $result;

            if ($result['success']) {
                $successCount++;
            } else {
                $errorCount++;
            }
        }

        return [
            'total' => count($products),
            'success' => $successCount,
            'errors' => $errorCount,
            'results' => $results
        ];
    }

    /**
     * Get the proper image URL for a product
     */
    private function getProductImageUrl($product)
    {
        // Check if main_image is a string (direct path) or JSON object
        if (is_string($product->main_image)) {
            return 'https://myweightlosscentre.co.uk/storage/' . $product->main_image;
        }

        // If it's JSON, decode and get the filepath
        if (is_array($product->main_image) || is_object($product->main_image)) {
            $imageData = is_string($product->main_image) ? json_decode($product->main_image, true) : $product->main_image;

            if (isset($imageData['filepath'])) {
                return 'https://myweightlosscentre.co.uk/storage/' . $imageData['filepath'];
            }
            if (isset($imageData['filename'])) {
                return 'https://myweightlosscentre.co.uk/storage/products/' . $imageData['filename'];
            }
        }

        // Fallback - try to get from files relationship
        $mainFile = $product->files()->where('is_main', true)->first();
        if ($mainFile) {
            return 'https://myweightlosscentre.co.uk/storage/' . $mainFile->filepath;
        }

        // Last resort - default image or null
        return null;
    }

    /**
     * Upload a single product to Google Merchant Center
     */
    public function uploadSingleProduct($product)
    {
        try {
            $googleProduct = new Google_Service_ShoppingContent_Product();
            $googleProduct->setOfferId($product->id);
            $googleProduct->setTitle($product->title);
            $googleProduct->setDescription($product->desc ?? 'No description');
            $googleProduct->setBrand('My Weightloss Centre');

            $productUrl = 'https://myweightlosscentre.co.uk/product/' . $product->slug;
            $googleProduct->setLink($productUrl);

            // Fix: Get proper image URL
            $productImageUrl = $this->getProductImageUrl($product);
            if ($productImageUrl) {
                $googleProduct->setImageLink($productImageUrl);
            }

            $googleProduct->setPrice(new GooglePrice(['value' => $product->price, 'currency' => 'GBP']));
            $googleProduct->setAvailability($product->stock_status === 'IN' ? 'in stock' : 'out of stock');
            $googleProduct->setCondition('new');

            if (!empty($product->barcode)) {
                $googleProduct->setGtin($product->barcode);
            }

            $googleProduct->setChannel('online');
            $googleProduct->setContentLanguage('en');
            $googleProduct->setTargetCountry('GB');

            // Add additional attributes
            $googleProduct->setColor(isset($product->color) ? $product->color : null);
            $googleProduct->setAgeGroup(isset($product->age_group) ? $product->age_group : null);
            $googleProduct->setGender(isset($product->gender) ? $product->gender : 'unisex');

            // Set product types based on categories
            if ($product->childCategory && isset($product->childCategory->name)) {
                $googleProduct->setProductTypes([$product->childCategory->name]);
            } elseif ($product->subCategory && isset($product->subCategory->name)) {
                $googleProduct->setProductTypes([$product->subCategory->name]);
            } else {
                $googleProduct->setProductTypes([]);
            }

            $googleProduct->setSizes(isset($product->size) ? [$product->size] : []);

            // Sale price
            if (!empty($product->cut_price)) {
                $googleProduct->setSalePrice(new GooglePrice(['value' => $product->cut_price, 'currency' => 'GBP']));
            }

            // Custom labels
            if (!empty($product->question_risk)) {
                $googleProduct->setCustomLabel0($product->question_risk);
            }

            // Insert product to Google Merchant Center
            $result = $this->merchantService->products->insert($this->merchantId, $googleProduct);

            // Save/update in our tracking table
            GoogleMerchantProduct::updateOrCreate(
                ['product_id' => $product->id],
                [
                    'google_product_id' => $result->getId(),
                    'google_title' => $result->getTitle(),
                    'google_sku' => $product->id,
                    'google_link' => $productUrl,
                    'google_image_link' => $productImageUrl,
                    'availability' => $product->stock_status === 'IN' ? 'in stock' : 'out of stock',
                    'condition' => 'new',
                    'sync_status' => 'synced',
                    'is_synced' => true,
                    'last_synced_at' => now(),
                    'sync_error_message' => null
                ]
            );

            Log::info("Successfully uploaded product: " . $product->title);
            return ['success' => true, 'product_id' => $product->id];

        } catch (\Exception $e) {
            Log::info("Uploading product: ", [
                'id' => $product->id,
                'price' => $product->price,
                'title' => $product->title,
                'image' => $this->getProductImageUrl($product) ?? 'N/A',
            ]);

            Log::error("Error uploading product: " . $product->title . " - " . $e->getMessage());

            // Fix: Update tracking record with error - don't include google_product_id for failed uploads
            GoogleMerchantProduct::updateOrCreate(
                ['product_id' => $product->id],
                [
                    'sync_status' => 'error',
                    'is_synced' => false,
                    'sync_error_message' => $e->getMessage(),
                    'last_synced_at' => now(),
                    // Only set these fields if we don't have a google_product_id yet
                    'google_title' => null,
                    'google_sku' => null,
                    'google_link' => null,
                    'google_image_link' => null,
                    'availability' => null,
                    'condition' => null
                ]
            );

            return ['success' => false, 'error' => $e->getMessage(), 'product_id' => $product->id];
        }
    }

    /**
     * Sync all products from Google Merchant Center to local database
     */
    public function syncGoogleProducts()
    {
        try {
            $googleProducts = $this->fetchGoogleProducts();
            $syncedCount = 0;

            foreach ($googleProducts as $googleProduct) {
                $this->syncProduct($googleProduct);
                $syncedCount++;
            }

            Log::info("Synced {$syncedCount} products from Google Merchant Center");
            return ['success' => true, 'synced_count' => $syncedCount];

        } catch (\Exception $e) {
            Log::error('Error syncing Google products: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Fetch products from Google Merchant Center
     */
    public function fetchGoogleProducts()
    {
        $optParams = ['maxResults' => 250];
        $allProducts = [];

        do {
            $products = $this->merchantService->products->listProducts($this->merchantId, $optParams);
            $allProducts = array_merge($allProducts, $products->getResources());
            $optParams['pageToken'] = $products->getNextPageToken();
        } while ($optParams['pageToken']);

        return $allProducts;
    }

    /**
     * Sync or create product in the local database
     */
    private function syncProduct($googleProduct)
    {
        try {
            $offerId = $googleProduct->getOfferId();
            $product = Product::find($offerId);

            if (!$product) {
                return; // If the product doesn't exist locally, skip it
            }

            // Sync Google Merchant product data
            GoogleMerchantProduct::updateOrCreate(
                ['google_product_id' => $googleProduct->getId()],
                [
                    'product_id' => $product->id,
                    'google_title' => $googleProduct->getTitle(),
                    'google_sku' => $googleProduct->getOfferId(),
                    'google_link' => $googleProduct->getLink(),
                    'google_image_link' => $googleProduct->getImageLink(),
                    'availability' => $googleProduct->getAvailability(),
                    'condition' => $googleProduct->getCondition(),
                    'sync_status' => 'synced',
                    'is_synced' => true,
                    'last_synced_at' => now()
                ]
            );

        } catch (\Exception $e) {
            Log::error('Error syncing individual product: ' . $e->getMessage());
        }
    }

    /**
     * Upload single Google product to GMC (for re-submission)
     */
    public function uploadGoogleSingleProductsToGMC($productId)
    {
        Log::info("Attempting to resubmit Google Product: {$productId}");

        if (empty($this->merchantId)) {
            Log::error('Google Merchant ID is missing.');
            return false;
        }

        $googleProduct = DB::table('google_merchant_products')->where('google_product_id', $productId)->first();
        if (!$googleProduct) {
            Log::error("Google Product not found in database: {$productId}");
            return false;
        }

        $product = Product::find($googleProduct->product_id);
        if (!$product) {
            Log::error("Product not found in database: {$googleProduct->product_id}");
            return false;
        }

        try {
            $result = $this->uploadSingleProduct($product);
            if ($result['success']) {
                Log::info("Google Merchant: Successfully uploaded product $productId");
                return true;
            } else {
                Log::error("Google Merchant: Upload failed for product $productId - " . $result['error']);
                return false;
            }
        } catch (\Exception $e) {
            Log::error("Google Merchant: Upload failed for product $productId - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete product from Google Merchant Center
     */
    public function deleteProduct($productId)
    {
        try {
            // Find the Google product ID from our tracking table
            $merchantProduct = GoogleMerchantProduct::where('product_id', $productId)->first();

            if (!$merchantProduct || !$merchantProduct->google_product_id) {
                return ['success' => false, 'error' => 'Product not found in Google Merchant Center'];
            }

            $googleProductId = $merchantProduct->google_product_id;

            $this->merchantService->products->delete($this->merchantId, $googleProductId);

            // Update local tracking
            $merchantProduct->update([
                'sync_status' => 'disabled',
                'is_synced' => false,
                'last_synced_at' => now()
            ]);

            Log::info("Successfully deleted product from GMC: " . $productId);
            return ['success' => true];

        } catch (\Google\Service\Exception $e) {
            $errorResponse = json_decode($e->getMessage(), true);

            if (isset($errorResponse['error']['code']) && $errorResponse['error']['code'] == 404) {
                Log::warning("Google Merchant: Product {$productId} not found.");
                return ['success' => false, 'error' => 'Product not found on Google Merchant.'];
            }

            Log::error("Error deleting product {$productId}: " . $e->getMessage());
            return ['success' => false, 'error' => 'Failed to delete product from Google Merchant.'];
        } catch (\Exception $e) {
            Log::error('Error deleting product from GMC: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Delete product from Google using Google Product ID
     */
    public function deleteProductFromGoogle($googleProductId)
    {
        Log::info("Attempting to delete Google Product: {$googleProductId}");

        try {
            $this->merchantService->products->delete($this->merchantId, $googleProductId);

            // Update local tracking
            GoogleMerchantProduct::where('google_product_id', $googleProductId)
                ->update([
                    'sync_status' => 'disabled',
                    'is_synced' => false,
                    'last_synced_at' => now()
                ]);

            Log::info("Google Merchant: Product {$googleProductId} deleted successfully.");
            return ['success' => true, 'message' => "Product {$googleProductId} deleted successfully."];

        } catch (\Google\Service\Exception $e) {
            $errorResponse = json_decode($e->getMessage(), true);

            if (isset($errorResponse['error']['code']) && $errorResponse['error']['code'] == 404) {
                Log::warning("Google Merchant: Product {$googleProductId} not found.");
                return ['success' => false, 'message' => 'Product not found on Google Merchant.'];
            }

            Log::error("Error deleting product {$googleProductId}: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to delete product from Google Merchant.'];
        }
    }

    /**
     * Get sync statistics
     */
    public function getSyncStats()
    {
        return [
            'total_products' => Product::where('status', '1')->count(),
            'synced_products' => GoogleMerchantProduct::where('is_synced', true)->count(),
            'pending_products' => GoogleMerchantProduct::where('sync_status', 'pending')->count(),
            'error_products' => GoogleMerchantProduct::where('sync_status', 'error')->count(),
            'last_sync' => GoogleMerchantProduct::max('last_synced_at')
        ];
    }

    /**
     * Generate XML feed for Google Shopping
     */
    public function generateXMLFeed()
    {
        $products = Product::with(['subCategory', 'childCategory'])
            ->where('status', '1')
            ->get();

        $xml = new \DOMDocument('1.0', 'UTF-8');
        $xml->formatOutput = true;

        // Create RSS root element
        $rss = $xml->createElement('rss');
        $rss->setAttribute('version', '2.0');
        $rss->setAttribute('xmlns:g', 'http://base.google.com/ns/1.0');
        $xml->appendChild($rss);

        $channel = $xml->createElement('channel');
        $rss->appendChild($channel);

        // Channel info
        $channel->appendChild($xml->createElement('title', 'My Weightloss Centre Products'));
        $channel->appendChild($xml->createElement('link', 'https://myweightlosscentre.co.uk/'));
        $channel->appendChild($xml->createElement('description', 'Product feed for Google Shopping'));

        // Add products
        foreach ($products as $product) {
            $item = $xml->createElement('item');

            $item->appendChild($xml->createElement('g:id', $product->id));
            $item->appendChild($xml->createElement('g:title', htmlspecialchars($product->title)));
            $item->appendChild($xml->createElement('g:description', htmlspecialchars($product->desc ?? 'No description')));
            $item->appendChild($xml->createElement('g:link', 'https://myweightlosscentre.co.uk/product/' . $product->slug));

            // Fix: Use proper image URL method
            $imageUrl = $this->getProductImageUrl($product);
            if ($imageUrl) {
                $item->appendChild($xml->createElement('g:image_link', $imageUrl));
            }

            $item->appendChild($xml->createElement('g:availability', $product->stock_status === 'IN' ? 'in stock' : 'out of stock'));
            $item->appendChild($xml->createElement('g:price', $product->price . ' GBP'));
            $item->appendChild($xml->createElement('g:brand', 'My Weightloss Centre'));
            $item->appendChild($xml->createElement('g:condition', 'new'));

            if ($product->barcode) {
                $item->appendChild($xml->createElement('g:gtin', $product->barcode));
            }

            if ($product->cut_price && $product->cut_price < $product->price) {
                $item->appendChild($xml->createElement('g:sale_price', $product->cut_price . ' GBP'));
            }

            if ($product->color) {
                $item->appendChild($xml->createElement('g:color', htmlspecialchars($product->color)));
            }

            if ($product->age_group) {
                $item->appendChild($xml->createElement('g:age_group', htmlspecialchars($product->age_group)));
            }

            $item->appendChild($xml->createElement('g:gender', htmlspecialchars($product->gender ?? 'unisex')));

            if ($product->childCategory && $product->childCategory->name) {
                $item->appendChild($xml->createElement('g:product_type', htmlspecialchars($product->childCategory->name)));
            } elseif ($product->subCategory && $product->subCategory->name) {
                $item->appendChild($xml->createElement('g:product_type', htmlspecialchars($product->subCategory->name)));
            }

            if ($product->size) {
                $item->appendChild($xml->createElement('g:size', htmlspecialchars($product->size)));
            }

            if ($product->question_risk) {
                $item->appendChild($xml->createElement('g:custom_label_0', htmlspecialchars($product->question_risk)));
            }

            $channel->appendChild($item);
        }

        return $xml->saveXML();
    }
}
