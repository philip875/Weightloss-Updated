<?php

namespace App\Repositories\Interfaces;

interface ProductRepositoryInterface
{
    public function getAllProducts();
    public function getProductById($id);
    public function getProductBySlug($slug);
    public function getRelatedProducts($productId, $categoryId, $limit = 6);
    public function createProduct(array $data);
    public function updateProduct($id, array $data);
    public function deleteProduct($id);
    public function uploadProductImage($product, $file, $isMain = false);
    public function uploadVariantImage($variant, $file);
    public function getCategoriesForDropdown();
    public function createVariants($product, array $variantData);
    public function updateVariants($product, array $variantData);
   public function getAllProductsForDropdown();
    public function createRelatedProductGroup($productId, $sellingPoint, $relatedProductIds);
public function updateRelatedProductGroups($productId, $groups);
public function getRelatedProductGroups($productId);
}