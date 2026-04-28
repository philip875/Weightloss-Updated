<?php

namespace App\Http\Controllers\SuperAdmin;
use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\DiscountRequest;
use App\Repositories\Interfaces\DiscountRepositoryInterface;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use App\Models\Category;
use Illuminate\Http\Request;

class DiscountController extends Controller
{
    protected $discountRepository;
    protected $productRepository;

    public function __construct(
        DiscountRepositoryInterface $discountRepository,
        ProductRepositoryInterface $productRepository
    ) {
        $this->discountRepository = $discountRepository;
        $this->productRepository = $productRepository;
    }

    /**
     * Display a listing of the discounts.
     */
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'type', 'active', 'sort_by', 'sort_direction', 'per_page']);
        $discounts = $this->discountRepository->getAllDiscounts($filters);
         return view('superadmin.discounts.index', compact('discounts'));
    }

    /**
     * Show the form for creating a new discount.
     */
    public function create()
    {
        $products = $this->productRepository->getAllProducts();
        $categories = Category::where('is_active', 1)->get();

        return view('superadmin.discounts.create', compact('products', 'categories'));
    }

    /**
     * Store a newly created discount in storage.
     */
    public function store(DiscountRequest $request)
    {
        $data = $request->validated();
          $data['active'] = $request->has('active');
        $data['times_used'] = 0;
        $discount = $this->discountRepository->createDiscount($data);
        return redirect()->route('super-admin.discounts.index')
            ->with('success', 'Discount code created successfully.');
    }

    /**
     * Display the specified discount.
     */
    public function show($id)
    {
        $discount = $this->discountRepository->getDiscountById($id);

        return view('superadmin.discounts.show', compact('discount'));
    }

    /**
     * Show the form for editing the specified discount.
     */
    public function edit($id)
    {
        $discount = $this->discountRepository->getDiscountById($id);
        $products = $this->productRepository->getAllProducts();
        $categories = Category::where('is_active', 1)->get();

        return view('superadmin.discounts.edit', compact('discount', 'products', 'categories'));
    }

    /**
     * Update the specified discount in storage.
     */
    public function update(DiscountRequest $request, $id)
    {
        $data = $request->validated();
          // Handle active status
        $data['active'] = $request->has('active');

        $discount = $this->discountRepository->updateDiscount($id, $data);

        return redirect()->route('super-admin.discounts.index')
            ->with('success', 'Discount code updated successfully.');
    }

    /**
     * Remove the specified discount from storage.
     */
    public function destroy($id)
    {
        $this->discountRepository->deleteDiscount($id);

        return redirect()->route('super-admin.discounts.index')
            ->with('success', 'Discount code deleted successfully.');
    }

    /**
     * Toggle discount status.
     */
    public function toggleStatus($id)
    {
        $discount = $this->discountRepository->toggleStatus($id);
        $status = $discount->active ? 'activated' : 'deactivated';

        return redirect()->back()
            ->with('success', "Discount code {$status} successfully.");
    }
}