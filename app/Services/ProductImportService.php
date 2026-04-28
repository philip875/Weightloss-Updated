<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\IOFactory;
class ProductImportService
{
    public function importProducts($file)
    {
        $extension = $file->getClientOriginalExtension();
        $allowedExtensions = ['csv', 'xls', 'xlsx'];
        
        if (!in_array($extension, $allowedExtensions)) {
            return ['success' => false, 'message' => 'Invalid file type.'];
        }
        
        try {
            $data = $this->readFile($file);
            
            if (empty($data)) {
                return ['success' => false, 'message' => 'File is empty.'];
            }
            
            return $this->processProductData($data);
        } catch (\Exception $e) {
            Log::error('Import error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Error importing products.'];
        }
    }
    
    protected function readFile($file)
    {
        $data = [];
    
        // Detect file extension
        $extension = $file->getClientOriginalExtension();
        
        if ($extension == 'csv') {
            $csvFile = fopen($file->getRealPath(), 'r');
            $headers = fgetcsv($csvFile);
    
            while (($row = fgetcsv($csvFile)) !== false) {
                if (count($headers) === count($row)) {
                    $data[] = array_combine($headers, $row);
                }
            }
    
            fclose($csvFile);
        } else {
            // Handle Excel with PhpSpreadsheet
            $spreadsheet = IOFactory::load($file->getRealPath());
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray(null, true, true, true);
    
            $headers = array_values($rows[1]); // First row is headers
    
            for ($i = 2; $i <= count($rows); $i++) {
                $rowData = array_values($rows[$i]);
                if (count($headers) === count($rowData)) {
                    $data[] = array_combine($headers, $rowData);
                }
            }
        }
    
        // Log the extracted data
        Log::info('Extracted file data: ', $data);
    
        return $data;
    }
    
    protected function processProductData($data)
    {
        Log::info('Processing product data...', ['data' => $data]);
    
        $processed = 0;
        $failed = 0;
        $errors = [];
    
        DB::beginTransaction();
    
        try {
            foreach ($data as $row) {
                Log::info('Processing row: ', $row);
    
                $validationResult = $this->validateProductData($row);
    
                if ($validationResult['valid']) {
                    if ($this->saveProduct($row)) {
                        $processed++;
                    } else {
                        $failed++;
                        $errors[] = "Failed to save product: " . ($row['title'] ?? 'Unknown');
                    }
                } else {
                    $failed++;
                    $errors[] = "Validation failed for product: " . ($row['title'] ?? 'Unknown') .
                                " - " . implode(', ', $validationResult['errors']);
                }
            }
    
            DB::commit();
    
            Log::info("Import summary: Success - $processed, Failed - $failed", ['errors' => $errors]);
    
            return [
                'success' => $processed > 0,
                'message' => "Imported $processed products successfully. Failed: $failed",
                'processed' => $processed,
                'failed' => $failed,
                'errors' => $errors
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error processing product data: ' . $e->getMessage());
    
            return [
                'success' => false,
                'message' => 'Error processing product data: ' . $e->getMessage(),
                'processed' => $processed,
                'failed' => count($data) - $processed,
                'errors' => [$e->getMessage()]
            ];
        }
    }
    
    
    protected function validateProductData($data)
    {
        $rules = [
            'title' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'category_id' => 'required|exists:categories,id'
        ];
        
        $validator = Validator::make($data, $rules);
        return ['valid' => !$validator->fails(), 'errors' => $validator->errors()->all()];
    }
    
    protected function saveProduct($data)
    {
        try {
            Log::info('Attempting to save product: ', $data);
    
            $slug = $data['slug'] ?? Str::slug($data['title']);
            $existingProduct = Product::where('slug', $slug)->first();
    
            if ($existingProduct) {
                Log::info("Product with slug {$slug} already exists. Updating...");
                $product = $existingProduct;
            } else {
                Log::info("Creating a new product with slug {$slug}...");
                $product = new Product();
                $product->slug = $slug;
            }
    
            $product->title = $data['title'];
            $product->price = $data['price'];
            $product->stock = $data['stock'];
            $product->stock_status = $data['stock_status'];
            $product->product_type = $data['product_type'];
            $product->status = $data['status'];
            $product->category_id = $data['category_id'];
    
            // Ensure 'desc' is set
            $product->desc = $data['desc'] ?? '';
    
            $product->save();
    
            Log::info("Product saved successfully: ID " . $product->id);
    
            return true;
        } catch (\Exception $e) {
            Log::error('Error saving product: ' . $e->getMessage());
            return false;
        }
    }
    
    
    protected function processVariants($product, $variantsData)
    {
        try {
            $variants = json_decode($variantsData, true);
            if (is_array($variants)) {
                ProductVariant::where('product_id', $product->id)->delete();
                foreach ($variants as $variantData) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'title' => $variantData['title'] ?? '',
                        'price' => $variantData['price'] ?? 0,
                        'stock' => $variantData['stock'] ?? 0,
                        'SKU' => $variantData['SKU'] ?? null,
                        'attributes' => json_encode($variantData['attributes'] ?? [])
                    ]);
                }
            }
        } catch (\Exception $e) {
            Log::error('Variant error: ' . $e->getMessage());
        }
    }
}