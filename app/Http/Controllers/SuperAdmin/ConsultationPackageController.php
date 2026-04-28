<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\ConsultationPackage;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ConsultationPackageController extends Controller
{
    /**
     * Display a listing of consultation packages
     */
    public function index(Request $request)
    {
        $query = ConsultationPackage::with('product');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('package_name', 'like', "%{$search}%")
                  ->orWhere('dosage', 'like', "%{$search}%")
                  ->orWhere('treatment_type', 'like', "%{$search}%")
                  ->orWhereHas('product', function($productQuery) use ($search) {
                      $productQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by treatment type
        if ($request->filled('treatment_type')) {
            $query->where('treatment_type', $request->treatment_type);
        }

        // Filter by maintenance
        if ($request->filled('is_maintenance')) {
            $query->where('is_maintenance', $request->is_maintenance == 'yes');
        }

        $packages = $query->ordered()->paginate(40);

        return view('superadmin.consultation-packages.index', compact('packages'));
    }

    /**
     * Show the form for creating a new consultation package
     */
    public function create()
    {
        $products = Product::orderBy('title')->get();
        return view('superadmin.consultation-packages.create', compact('products'));
    }

    /**
     * Store a newly created consultation package
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'treatment_type' => ['required', Rule::in(['mounjaro', 'wegovy','Test'])],
            'dosage' => 'required|string|max:50',
            'month_number' => 'required|integer|min:1|max:12',
            'package_name' => 'required|string|max:255',
            'duration' => 'required|string|max:100',
            'description' => 'nullable|string',
            'features' => 'nullable|array',
            'features.*' => 'string|max:500',
            'is_maintenance' => 'boolean',
            'display_order' => 'integer|min:0|max:999',
        ]);

        // Clean up features array
        if (isset($validated['features'])) {
            $validated['features'] = array_filter($validated['features'], function($feature) {
                return !empty(trim($feature));
            });
            $validated['features'] = array_values($validated['features']); // Reindex array
        }

        ConsultationPackage::create($validated);

        return redirect()->route('super-admin.consultation-packages.index')
                        ->with('success', 'Consultation package created successfully!');
    }

    /**
     * Display the specified consultation package
     */
    public function show(ConsultationPackage $consultationPackage)
    {
        $consultationPackage->load('product');
        return view('superadmin.consultation-packages.show', compact('consultationPackage'));
    }

    /**
     * Show the form for editing the specified consultation package
     */
    public function edit(ConsultationPackage $consultationPackage)
    {
        $products = Product::orderBy('title')->get();
        return view('superadmin.consultation-packages.edit', compact('consultationPackage', 'products'));
    }

    /**
     * Update the specified consultation package
     */
    public function update(Request $request, ConsultationPackage $consultationPackage)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'treatment_type' => ['required', Rule::in(['mounjaro', 'wegovy'])],
            'dosage' => 'required|string|max:50',
            'month_number' => 'required|integer|min:1|max:12',
            'package_name' => 'required|string|max:255',
            'duration' => 'required|string|max:100',
            'description' => 'nullable|string',
            'features' => 'nullable|array',
            'features.*' => 'string|max:500',
            'is_maintenance' => 'boolean',
            'display_order' => 'integer|min:0|max:999',
        ]);

        // Clean up features array
        if (isset($validated['features'])) {
            $validated['features'] = array_filter($validated['features'], function($feature) {
                return !empty(trim($feature));
            });
            $validated['features'] = array_values($validated['features']); // Reindex array
        }

        $consultationPackage->update($validated);

        return redirect()->route('super-admin.consultation-packages.index')
                        ->with('success', 'Consultation package updated successfully!');
    }

    /**
     * Remove the specified consultation package
     */
    public function destroy(ConsultationPackage $consultationPackage)
    {
        try {
            $consultationPackage->delete();
            return redirect()->route('super-admin.consultation-packages.index')
                            ->with('success', 'Consultation package deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->route('super-admin.consultation-packages.index')
                            ->with('error', 'Error deleting consultation package. It may be associated with existing orders.');
        }
    }



    /**
     * Update display order for packages
     */
    public function updateOrder(Request $request)
    {
        $request->validate([
            'packages' => 'required|array',
            'packages.*.id' => 'required|exists:consultation_packages,id',
            'packages.*.display_order' => 'required|integer|min:0',
        ]);

        foreach ($request->packages as $packageData) {
            ConsultationPackage::where('id', $packageData['id'])
                ->update(['display_order' => $packageData['display_order']]);
        }

        return response()->json(['success' => true, 'message' => 'Package order updated successfully!']);
    }
}
