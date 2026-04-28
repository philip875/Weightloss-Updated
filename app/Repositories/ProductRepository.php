<?php

namespace App\Repositories;

use App\Models\Product;
use App\Models\Category;
use App\Models\ProductVariant;
use App\Models\RelatedProductGroup;
use App\Models\RelatedProductItem;
use App\Models\ProductReview;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
class ProductRepository implements ProductRepositoryInterface
{
    protected $product;
    protected $category;
    protected $productVariant;

    public function __construct(Product $product, Category $category, ProductVariant $productVariant)
    {
        $this->product = $product;
        $this->category = $category;
        $this->productVariant = $productVariant;
    }

    // public function getAllProducts($perPage = 10)
    // {
    //     return $this->product->with(['category', 'subCategory', 'childCategory', 'files', 'variants'])
    //         ->latest()
    //         ->paginate($perPage);
    // }
    public function getAllProducts()
    {
        return $this->product->with(['category', 'subCategory', 'childCategory', 'files', 'variants'])
            ->latest()
            ->get();
    }

    public function getProductById($id)
    {
        return $this->product->with(['category', 'subCategory', 'childCategory', 'files', 'variants'])
            ->findOrFail($id);
    }

    public function getProductBySlug($slug)
    {
        return $this->product->with(['category', 'subCategory', 'childCategory', 'files', 'variants','reviews'])
            ->where('slug', $slug)
            ->firstOrFail();
    }
  public function getRelatedProducts($productId, $categoryId, $limit = 3)
{
    return $this->product->with(['category', 'files'])
        ->where('category_id', $categoryId)
        ->where('id', '!=', $productId)
        ->where('status', 1)
        ->latest()
        ->take($limit)
        ->get();
}


    public function createProduct(array $data)
    {
        // Handle JSON fields
        $data = $this->handleJsonFields($data);

        // Create the product
        return $this->product->create($data);
    }

    public function updateProduct($id, array $data)
    {
        $product = $this->getProductById($id);
        $data = $this->handleJsonFields($data);
        $product->update($data);
        return $product;
    }

    public function deleteProduct($id)
    {
        $product = $this->getProductById($id);
        return $product->delete();
    }

    public function uploadProductImage($product, $file, $isMain = false)
    {
        // If setting a new main image, unset the current main image
        if ($isMain) {
            $product->files()->where('is_main', true)->update(['is_main' => false]);
        }

        $filename = $product->slug . '-' . time() . '-' . Str::random(5) . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('products', $filename, 'public');

        // Create file record
        return $product->files()->create([
            'filename' => $filename,
            'filepath' => $path,
            'filetype' => $file->getClientMimeType(),
            'filesize' => $file->getSize(),
            'is_main' => $isMain
        ]);
    }

    public function uploadVariantImage($variant, $file)
    {
        $product = $variant->product;
        $filename = $product->slug . '-variant-' . $variant->id . '-' . time() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('products/variants', $filename, 'public');

        // Create file record
        return $variant->files()->create([
            'filename' => $filename,
            'filepath' => $path,
            'filetype' => $file->getClientMimeType(),
            'filesize' => $file->getSize(),
            'is_main' => true
        ]);
    }

    public function getCategoriesForDropdown()
    {
        return [
            'mainCategories' => $this->category->parentOnly()->active()->get(),
            'allCategories' => $this->category->active()->get()
        ];
    }

    public function createVariants($product, array $variantData)
    {
        if (
            empty($variantData['variant_names']) ||
            empty($variantData['variant_values']) ||
            !is_array($variantData['variant_names']) ||
            !is_array($variantData['variant_values'])
        ) {
            return false;
        }

        $count = count($variantData['variant_names']);

        for ($i = 0; $i < $count; $i++) {
            if (empty($variantData['variant_names'][$i]) || empty($variantData['variant_values'][$i])) {
                continue;
            }
            // Prepare options JSON
            $options = [
                [
                    'name' => $variantData['variant_names'][$i],
                    'value' => $variantData['variant_values'][$i]
                ]
            ];

            // Create variant
            $variant = $this->productVariant->create([
                'product_id' => $product->id,
                'title' => $variantData['variant_names'][$i] . ': ' . $variantData['variant_values'][$i],
                'SKU' => $variantData['variant_skus'][$i] ?? null,
                'barcode' => $variantData['variant_barcodes'][$i] ?? null,
                'price' => $variantData['variant_prices'][$i] ?? $product->price,
                'stock' => $variantData['variant_stocks'][$i] ?? null,
                'stock_status' => !empty($variantData['variant_stocks'][$i]) && $variantData['variant_stocks'][$i] > 0 ? 'IN' : 'OUT',
                'is_default' => $i === 0, // First variant is default
                'options' => $options
            ]);

            // Handle variant image if exists
            if (isset($variantData['variant_images'][$i]) && $variantData['variant_images'][$i]) {
                $this->uploadVariantImage($variant, $variantData['variant_images'][$i]);
            }
        }

        return true;
    }

public function updateVariants($product, array $variantData)
{
    // Log::info('Updating variants for product ' . $product->id);
    // Log::info('Variant data:', ['data' => $variantData]);
    $existingVariants = $product->variants()->count();
    // Log::info('Removing ' . $existingVariants . ' existing variants');
    $product->variants()->delete();
    $result = $this->createVariants($product, $variantData);
    // Log::info('Created new variants: ' . ($result ? 'success' : 'failure'));
    return $result;
}

    private function handleJsonFields(array $data)
    {
        // Handle tags
        if (isset($data['tags']) && is_string($data['tags'])) {
            $data['tags'] = array_map('trim', explode(',', $data['tags']));
        }

        // Handle meta data
        $metaData = [];
        if (isset($data['meta_title'])) {
            $metaData['meta_title'] = $data['meta_title'];
            unset($data['meta_title']);
        }
        if (isset($data['meta_description'])) {
            $metaData['meta_description'] = $data['meta_description'];
            unset($data['meta_description']);
        }
        if (isset($data['meta_keywords'])) {
            $metaData['meta_keywords'] = $data['meta_keywords'];
            unset($data['meta_keywords']);
        }
        if (!empty($metaData)) {
            $data['meta_data'] = $metaData;
        }

        // Handle additional info (specifications)
        if (isset($data['specifications']) && is_array($data['specifications'])) {
            $additionalInfo = [];
            foreach ($data['specifications'] as $key => $value) {
                if (!empty($value['key']) && !empty($value['value'])) {
                    $additionalInfo[] = [
                        'key' => $value['key'],
                        'value' => $value['value']
                    ];
                }
            }
            $data['additional_info'] = $additionalInfo;
            unset($data['specifications']);
        }

        // Handle ingredients
        if (isset($data['ingredients']) && is_string($data['ingredients'])) {
            $data['ingredients'] = array_map('trim', explode(',', $data['ingredients']));
        }

        // Handle usage instructions
        if (isset($data['usage_instructions']) && is_array($data['usage_instructions'])) {
            $instructions = [];
            foreach ($data['usage_instructions'] as $instruction) {
                if (!empty($instruction)) {
                    $instructions[] = $instruction;
                }
            }
            $data['usage_instructions'] = $instructions;
        }

        return $data;
        /**
 * Delete specified product images
 *
 * @param \App\Models\Product $product
 * @param array $imageIds
 * @return bool
 */
    }
public function deleteProductImages($product, $imageIds)
{
    try {
        // Get the File model namespace - adjust this if your File model is in a different namespace
        $fileModel = $product->files()->getRelated();

        // Find all files by the given IDs that belong to this product
        $files = $fileModel::whereIn('id', $imageIds)
            ->where('fileable_type', get_class($product))
            ->where('fileable_id', $product->id)
            ->get();

        foreach ($files as $file) {
            // Delete the physical file
            if (Storage::disk('public')->exists($file->filepath)) {
                Storage::disk('public')->delete($file->filepath);
            }

            // Delete the database record
            $file->delete();
        }

        return true;
    } catch (\Exception $e) {
        Log::error('Error deleting product images: ' . $e->getMessage());
        throw $e;
    }
}

public function getAllProductsForDropdown()
{
    return Product::select('id', 'title')
        ->orderBy('title')
        ->get();
}

/**
 * Create a related product group.
 *
 * @param int $productId
 * @param string $sellingPoint
 * @param array $relatedProductIds
 * @return \App\Models\RelatedProductGroup
 */
public function createRelatedProductGroup($productId, $sellingPoint, $relatedProductIds)
{
    try {
        // Create a new related product group
        $group = RelatedProductGroup::create([
            'product_id' => $productId,
            'selling_point' => $sellingPoint
        ]);

        // Create related product items
        foreach ($relatedProductIds as $index => $relatedProductId) {
            RelatedProductItem::create([
                'group_id' => $group->id,
                'related_product_id' => $relatedProductId,
                'sort_order' => $index
            ]);
        }

        return $group;
    } catch (\Exception $e) {
        Log::error('Error creating related product group: ' . $e->getMessage());
        throw $e;
    }
}

/**
 * Update related product groups for a product.
 *
 * @param int $productId
 * @param array $groups
 * @return bool
 */
public function updateRelatedProductGroups($productId, $groups)
{
    try {
        // Delete existing groups for this product
        RelatedProductGroup::where('product_id', $productId)->delete();

        // Create new groups
        foreach ($groups as $group) {
            if (!empty($group['selling_point']) && !empty($group['related_products'])) {
                $this->createRelatedProductGroup(
                    $productId,
                    $group['selling_point'],
                    $group['related_products']
                );
            }
        }

        return true;
    } catch (\Exception $e) {
        Log::error('Error updating related product groups: ' . $e->getMessage());
        throw $e;
    }
}

/**
 * Get related product groups for a product.
 *
 * @param int $productId
 * @return \Illuminate\Database\Eloquent\Collection
 */
public function getRelatedProductGroups($productId)
{
    return RelatedProductGroup::with(['items.relatedProduct'])
        ->where('product_id', $productId)
        ->get();
}
    }
