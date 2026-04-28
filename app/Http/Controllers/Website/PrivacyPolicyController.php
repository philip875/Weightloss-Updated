<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Seo\SchemaMarkup;
use App\Models\Seo\SeoPage;

class PrivacyPolicyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index()
{
    $currentPage = str_replace('-', ' ', request()->path());
    $seo = SeoPage::where('slug', 'like', '%privacy%')->first();
    $schemaMarkup = SchemaMarkup::where('name', 'like', '%' . $currentPage . '%')
        ->where('status', 'active')
        ->first();
    return view('frontend.pages.privacy-policy', compact('seo', 'schemaMarkup'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
