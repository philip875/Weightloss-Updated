<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Seo\SchemaMarkup;
class AboutController extends Controller
{

    public function index()
    {
     $seo = \App\Models\Seo\SeoPage::where('slug', 'about-us')->first();
     $currentPage = str_replace('-', ' ', request()->path());
     $schemaMarkup = SchemaMarkup::where('name', 'like', '%' . $currentPage . '%')
    ->where('status', 'active')
    ->first();
       return view('frontend.pages.about', compact('schemaMarkup', 'seo'));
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
