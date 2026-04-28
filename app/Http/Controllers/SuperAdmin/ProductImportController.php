<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Services\ProductImportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductImportController extends Controller
{
    protected $importService;
    
    public function __construct(ProductImportService $importService)
    {
        $this->importService = $importService;
    }
    
    /**
     * Show the import form
     */
    public function showImportForm()
    {
        return view('superadmin.products.import');
    }
    
    /**
     * Import products from a CSV or Excel file
     */
    public function import(Request $request)
    {
        $request->validate([
            'import_file' => 'required|file|mimes:csv,xls,xlsx|max:10240',
        ]);
        
        $file = $request->file('import_file');
        $result = $this->importService->importProducts($file);
        
        if ($result['success']) {
            return redirect()->route('super-admin.products.index')
                ->with('success', $result['message']);
        } else {
            return redirect()->back()
            ->with('error', $result['message'] ?? 'An error occurred during import.')
            ->with('import_errors', $result['errors'] ?? [])
            ->withInput();
        
            
        }
    }
    
    /**
     * Download template file for importing products
     */
    public function downloadTemplate()
    {
        $templatePath = $this->importService->generateTemplate();
        return response()->download($templatePath, 'product_import_template.csv');
    }
    
    /**
     * Process sample data to populate template
     */
    public function downloadSampleData()
    {
        // Define sample data for a product
        $sampleData = [
            [
                'title' => 'Sample Product',
                'slug' => 'sample-product',
                'short_desc' => 'This is a sample product for demonstration',
                'desc' => 'Full description of the sample product with details',
                'price' => '29.99',
                'cut_price' => '24.99',
                'stock' => '100',
                'low_limit' => '10',
                'stock_status' => 'IN',
                'weight' => '500',
                'product_type' => 'Physical',
                'tags' => 'sample,demo,test',
                'min_buy' => '1',
                'max_buy' => '10',
                'high_risk' => '0',
                'leaflet_link' => 'https://example.com/leaflet.pdf',
                'SKU' => 'SAMPLE-001',
                'barcode' => '1234567890123',
                'category_id' => '1',  // User will need to change this
                'sub_category' => null,
                'child_category' => null,
                'product_template' => '1',
                'question_risk' => 'Low_risk',
                'status' => '1',
                'is_featured' => '1',
                'is_bestseller' => '0',
                'meta_title' => 'Sample Product | Your Store',
                'meta_description' => 'This is a sample product for demonstration purposes',
                'meta_keywords' => 'sample,product,demo',
                'variants' => 'Size:Small,Color:Red|Size:Medium,Color:Blue|Size:Large,Color:Green'
            ],
            [
                'title' => 'Another Sample Product',
                'slug' => 'another-sample-product',
                'short_desc' => 'This is another sample product',
                'desc' => 'Full description of another sample product',
                'price' => '49.99',
                'cut_price' => '',
                'stock' => '50',
                'low_limit' => '5',
                'stock_status' => 'IN',
                'weight' => '750',
                'product_type' => 'Digital',
                'tags' => 'sample,digital',
                'min_buy' => '1',
                'max_buy' => '',
                'high_risk' => '0',
                'leaflet_link' => '',
                'SKU' => 'SAMPLE-002',
                'barcode' => '1234567890124',
                'category_id' => '2',  // User will need to change this
                'sub_category' => null,
                'child_category' => null,
                'product_template' => '1',
                'question_risk' => 'Low_risk',
                'status' => '1',
                'is_featured' => '0',
                'is_bestseller' => '1',
                'meta_title' => 'Another Sample | Your Store',
                'meta_description' => 'This is another sample product for demonstration',
                'meta_keywords' => 'another,sample,product',
                'variants' => ''
            ]
        ];
        
        // Create CSV file with sample data
        $filePath = storage_path('app/public/templates/product_import_sample.csv');
        $dirPath = dirname($filePath);
        
        if (!file_exists($dirPath)) {
            mkdir($dirPath, 0755, true);
        }
        
        $file = fopen($filePath, 'w');
        
        // Add headers (keys from the first sample data)
        fputcsv($file, array_keys($sampleData[0]));
        
        // Add sample data rows
        foreach ($sampleData as $row) {
            fputcsv($file, $row);
        }
        
        fclose($file);
        
        return response()->download($filePath, 'product_import_sample.csv');
    }
}