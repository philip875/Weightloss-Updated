<?php

namespace App\Http\Controllers\Seo;

use App\Http\Controllers\Controller;
use App\Models\Seo\SeoRedirect;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RedirectsExport;
use App\Imports\RedirectsImport;

class RedirectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = SeoRedirect::with('creator');

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('from_url', 'LIKE', "%{$search}%")
                  ->orWhere('to_url', 'LIKE', "%{$search}%")
                  ->orWhere('notes', 'LIKE', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        // Filter by type
        if ($request->has('type') && !empty($request->type)) {
            $query->where('type', $request->type);
        }

        // Filter by status code
        if ($request->has('status_code') && !empty($request->status_code)) {
            $query->where('status_code', $request->status_code);
        }

        $redirects = $query->orderBy('created_at', 'desc')->paginate(15);

        // Statistics
        $stats = [
            'total' => SeoRedirect::count(),
            'active' => SeoRedirect::where('status', 'active')->count(),
            'inactive' => SeoRedirect::where('status', 'inactive')->count(),
            'total_hits' => SeoRedirect::sum('hits'),
            'manual' => SeoRedirect::where('type', 'manual')->count(),
            'automatic' => SeoRedirect::where('type', 'automatic')->count(),
        ];

        return view('seo.redirects.index', compact('redirects', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('seo.redirects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'from_url' => 'required|string|max:255|unique:seo_redirects,from_url',
            'to_url' => 'required|string|max:255',
            'status_code' => 'required|integer|in:301,302,303,307,308',
            'type' => 'required|in:manual,automatic',
            'status' => 'required|in:active,inactive',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Clean URLs
        $fromUrl = $this->cleanUrl($request->from_url);
        $toUrl = $this->cleanUrl($request->to_url);

        // Validate URLs
        if (!$this->isValidUrl($fromUrl) || !$this->isValidUrl($toUrl)) {
            return redirect()->back()
                ->withErrors(['url' => 'Please provide valid URLs.'])
                ->withInput();
        }

        SeoRedirect::create([
            'from_url' => $fromUrl,
            'to_url' => $toUrl,
            'status_code' => $request->status_code,
            'type' => $request->type,
            'status' => $request->status,
            'notes' => $request->notes,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('seo.redirects.index')
            ->with('success', 'Redirect created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(SeoRedirect $redirect)
    {
        $redirect->load('creator');
        return view('seo.redirects.show', compact('redirect'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SeoRedirect $redirect)
    {
        return view('seo.redirects.edit', compact('redirect'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SeoRedirect $redirect)
    {
        $validator = Validator::make($request->all(), [
            'from_url' => 'required|string|max:255|unique:seo_redirects,from_url,' . $redirect->id,
            'to_url' => 'required|string|max:255',
            'status_code' => 'required|integer|in:301,302,303,307,308',
            'type' => 'required|in:manual,automatic',
            'status' => 'required|in:active,inactive',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Clean URLs
        $fromUrl = $this->cleanUrl($request->from_url);
        $toUrl = $this->cleanUrl($request->to_url);

        // Validate URLs
        if (!$this->isValidUrl($fromUrl) || !$this->isValidUrl($toUrl)) {
            return redirect()->back()
                ->withErrors(['url' => 'Please provide valid URLs.'])
                ->withInput();
        }

        $redirect->update([
            'from_url' => $fromUrl,
            'to_url' => $toUrl,
            'status_code' => $request->status_code,
            'type' => $request->type,
            'status' => $request->status,
            'notes' => $request->notes,
        ]);

        return redirect()->route('seo.redirects.index')
            ->with('success', 'Redirect updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SeoRedirect $redirect)
    {
        $redirect->delete();

        return redirect()->route('seo.redirects.index')
            ->with('success', 'Redirect deleted successfully.');
    }

    /**
     * Update redirect status via AJAX
     */
    public function updateStatus(Request $request, $id)
    {
        $redirect = SeoRedirect::findOrFail($id);

        $request->validate([
            'status' => 'required|in:active,inactive'
        ]);

        $redirect->update(['status' => $request->status]);

        return response()->json(['success' => true]);
    }

    /**
     * Bulk import redirects from CSV/Excel
     */
    public function bulkImport(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,xlsx,xls|max:2048'
        ]);

        try {
            $import = new RedirectsImport();
            Excel::import($import, $request->file('file'));

            return redirect()->route('seo.redirects.index')
                ->with('success', "Successfully imported {$import->getRowCount()} redirects.");
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    /**
     * Export redirects to Excel
     */
    public function export(Request $request)
    {
        $filename = 'seo-redirects-' . date('Y-m-d-H-i-s') . '.xlsx';

        return Excel::download(new RedirectsExport($request->all()), $filename);
    }

    /**
     * Clean and normalize URL
     */
    private function cleanUrl($url)
    {
        if (empty($url)) {
            return '';
        }

        // Remove protocol and domain if present
        $url = preg_replace('/^https?:\/\/[^\/]+/', '', $url);

        // Remove port number if present (like :8000)
        $url = preg_replace('/:\d+/', '', $url);

        // Ensure URL starts with /
        if (!str_starts_with($url, '/')) {
            $url = '/' . $url;
        }

        // Remove trailing slash unless it's the root
        if ($url !== '/' && str_ends_with($url, '/')) {
            $url = rtrim($url, '/');
        }

        // Remove any double slashes
        $url = preg_replace('/\/+/', '/', $url);

        return $url;
    }

    /**
     * Validate URL format
     */
    private function isValidUrl($url)
    {
        // Check if it's a valid path or full URL
        return filter_var($url, FILTER_VALIDATE_URL) ||
               (str_starts_with($url, '/') && !str_contains($url, ' '));
    }
}
