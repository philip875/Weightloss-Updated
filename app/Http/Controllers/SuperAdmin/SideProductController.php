<?php
namespace App\Http\Controllers\SuperAdmin;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\SideProduct;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class SideProductController extends Controller
{
    protected $productRepository;

    public function __construct(ProductRepositoryInterface $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    /**
     * Display a listing of the side products.
     */
    public function index()
    {
        $sideProducts = SideProduct::with('product')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('superadmin.products.side-products.index', compact('sideProducts'));
    }

    /**
     * Show the form for creating a new side product.
     */
    public function create()
    {
        $products = $this->productRepository->getAllProductsForDropdown();
        return view('superadmin.products.side-products.create', compact('products'));
    }

    /**
     * Store a newly created side product in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'name' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'selling_point' => 'nullable|string|max:255',
        ]);

        try {
            $sideProduct = new SideProduct();
            $sideProduct->product_id = $request->product_id;
            $sideProduct->name = $request->name;
            $sideProduct->title = $request->title;
            $sideProduct->price = $request->price;
            $sideProduct->description = $request->description;
            $sideProduct->selling_point = $request->selling_point;

            // // Get the highest sort order for the product and add 1
            // $maxSortOrder = SideProduct::where('product_id', $request->product_id)
            //     ->max('sort_order');
            // $sideProduct->sort_order = $maxSortOrder ? $maxSortOrder + 1 : 0;

            // Handle image upload
            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('side-products', 'public');
                $sideProduct->image = $path;
            }

            $sideProduct->save();

            return redirect()->route('super-admin.side-products.index')
                ->with('success', 'Side product added successfully.');
        } catch (\Exception $e) {
            Log::error('Error creating side product: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Error creating side product: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified side product.
     */
    public function show($id)
    {
        $sideProduct = SideProduct::with('product')->findOrFail($id);

        return view('superadmin.products.side-products.show', compact('sideProduct'));
    }

    /**
     * Show the form for editing the specified side product.
     */
    public function edit($id)
    {
        $sideProduct = SideProduct::findOrFail($id);
        $products = $this->productRepository->getAllProductsForDropdown();

        return view('superadmin.products.side-products.edit', compact('sideProduct', 'products'));
    }

    /**
     * Update the specified side product in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'name' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'selling_point' => 'nullable|string|max:255',
        ]);

        try {
            $sideProduct = SideProduct::findOrFail($id);

            $sideProduct->product_id = $request->product_id;
            $sideProduct->name = $request->name;
            $sideProduct->title = $request->title;
            $sideProduct->price = $request->price;
            $sideProduct->description = $request->description;
            $sideProduct->selling_point = $request->selling_point;

            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($sideProduct->image) {
                    Storage::disk('public')->delete($sideProduct->image);
                }

                $path = $request->file('image')->store('side-products', 'public');
                $sideProduct->image = $path;
            }

            $sideProduct->save();

            return redirect()->route('super-admin.side-products.index')
                ->with('success', 'Side product updated successfully.');
        } catch (\Exception $e) {
            Log::error('Error updating side product: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Error updating side product: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified side product from storage.
     */
    public function destroy($id)
    {
        try {
            $sideProduct = SideProduct::findOrFail($id);

            // Delete image if exists
            if ($sideProduct->image) {
                Storage::disk('public')->delete($sideProduct->image);
            }

            $sideProduct->delete();

            return redirect()->route('super-admin.side-products.index')
                ->with('success', 'Side product deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Error deleting side product: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Error deleting side product: ' . $e->getMessage());
        }
    }

    /**
     * Update the sort order of side products.
     */
    public function updateSortOrder(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:side_products,id',
            'items.*.sort_order' => 'required|integer|min:0',
        ]);

        try {
            foreach ($request->items as $item) {
                SideProduct::where('id', $item['id'])
                    ->update(['sort_order' => $item['sort_order']]);
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            Log::error('Error updating sort order: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error updating sort order'
            ], 500);
        }
    }

      public function getSideProducts($id)
    {
        $product = Product::findOrFail($id);
        $sideProducts = SideProduct::where('product_id', $id)->get();
        return response()->json($sideProducts);
    }
}
