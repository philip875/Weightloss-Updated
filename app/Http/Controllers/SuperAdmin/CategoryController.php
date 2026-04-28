<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\CategoryRequest;
use App\Models\Category;
use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::with(['parent', 'products', 'files'])->orderBy('created_at', 'desc')
        ->get();
         return view('superadmin.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $parentCategories = Category::parentOnly()->get();
        return view('superadmin.categories.create', compact('parentCategories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryRequest $request)
    {
        // Create the category
        // dd($request->all());
        $category = Category::create([
            'name' => $request->name,
            'slug' => $request->slug ?? Str::slug($request->name),
            'description' => $request->description,
            'parent_id' => $request->parent_id,
            'is_active' => $request->has('is_active'),
            'is_featured' => $request->has('is_featured'),
            'sort_order' => $request->sort_order ?? 0,
            'meta_data' => [
                'meta_title' => $request->meta_title,
                'meta_description' => $request->meta_description,
                'meta_keywords' => $request->meta_keywords
            ]
        ]);
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            
            // Debug information
            \Log::info('File upload:', [
                'has_file' => $request->hasFile('image'),
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getClientMimeType(),
                'size' => $file->getSize(),
                'error' => $file->getError()
            ]);
            
            $filename = $category->slug . '-' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('categories', $filename, 'public');
            
            // More debug info
            \Log::info('File stored:', [
                'filename' => $filename,
                'path' => $path
            ]);
        
            // Create file record
            $fileRecord = $category->files()->create([
                'filename' => $filename,
                'filepath' => $path,
                'filetype' => $file->getClientMimeType(),
                'filesize' => $file->getSize(),
                'is_main' => true
            ]);
            
            \Log::info('File record created:', [
                'file_id' => $fileRecord->id ?? 'Failed to create'
            ]);
        }
        return redirect()->route('super-admin.categories.index')
            ->with('success', 'Category created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        return view('superadmin.categories.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        $parentCategories = Category::where('id', '!=', $category->id)
            ->parentOnly()
            ->get();
        
        return view('superadmin.categories.edit', compact('category', 'parentCategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryRequest $request, Category $category)
    {
        // Update the category
        $category->update([
            'name' => $request->name,
            'slug' => $request->slug ?? Str::slug($request->name),
            'description' => $request->description,
            'parent_id' => $request->parent_id,
            'is_active' => $request->has('is_active'),
            'is_featured' => $request->has('is_featured'),
            'sort_order' => $request->sort_order ?? 0,
            'meta_data' => [
                'meta_title' => $request->meta_title,
                'meta_description' => $request->meta_description,
                'meta_keywords' => $request->meta_keywords
            ]
        ]);

        // Handle image upload if provided
        if ($request->hasFile('image')) {
            // Remove old main image if exists
            if ($mainImage = $category->getMainImageAttribute()) {
                // Delete file from storage
                if (Storage::disk('public')->exists($mainImage->filepath)) {
                    Storage::disk('public')->delete($mainImage->filepath);
                }
                $mainImage->delete();
            }

            $file = $request->file('image');
            $filename = $category->slug . '-' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('categories', $filename, 'public');

            // Create file record
            $category->files()->create([
                'filename' => $filename,
                'filepath' => $path,
                'filetype' => $file->getClientMimeType(),
                'filesize' => $file->getSize(),
                'is_main' => true
            ]);
        }

        return redirect()->route('super-admin.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        // Check if category has children
        if ($category->children->count() > 0) {
            return redirect()->route('super-admin.categories.index')
                ->with('error', 'Cannot delete category with child categories. Please delete child categories first.');
        }

        // Check if category has products
        if ($category->products->count() > 0) {
            return redirect()->route('super-admin.categories.index')
                ->with('error', 'Cannot delete category with products. Please remove products from this category first.');
        }

        // Delete files
        foreach ($category->files as $file) {
            if (Storage::disk('public')->exists($file->filepath)) {
                Storage::disk('public')->delete($file->filepath);
            }
            $file->delete();
        }

        // Delete category
        $category->delete();

        return redirect()->route('super-admin.categories.index')
            ->with('success', 'Category deleted successfully.');
    }

    /**
     * Update the status of the specified resource.
     */
    public function updateStatus(Request $request, Category $category)
    {
        $validated = $request->validate([
            'is_active' => 'required|boolean',
        ]);

        $category->update([
            'is_active' => $validated['is_active']
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully'
            ]);
        }

        return redirect()->back()->with('success', 'Status updated successfully');
    }

    /**
     * Update the featured status of the specified resource.
     */
    public function updateFeatured(Request $request, Category $category)
    {
        $validated = $request->validate([
            'is_featured' => 'required|boolean',
        ]);

        $category->update([
            'is_featured' => $validated['is_featured']
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Featured status updated successfully'
            ]);
        }

        return redirect()->back()->with('success', 'Featured status updated successfully');
    }
}