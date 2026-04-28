<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\ProductRepository;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductReview;
use App\Models\Seo\SchemaMarkup;
use App\Models\Seo\SeoPage;
use App\Models\Seo\SeoBlog;
class ProductController extends Controller
{
    protected $productRepository;

    public function __construct(ProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }

  public function show($slug)
{
    $product = $this->productRepository->getProductBySlug($slug);
    $relatedProducts = [];
    if ($product->category_id) {
        $relatedProducts = $this->productRepository->getRelatedProducts($product->id, $product->category_id);
    }
    $seo = SeoPage::where('slug', 'like', '%' . $slug . '%')->first();
     $schemaMarkup = SchemaMarkup::where(function ($query) use ($product, $slug) {
        $query->where('name', 'like', '%' . $product->title . '%')
              ->orWhere('name', 'like', '%' . $slug . '%');
    })
    ->where('type', 'product')
    ->where('status', 'active')
    ->first();
    // dd($schemaMarkup,$seo);
    return view('frontend.product.details', compact('product', 'relatedProducts', 'seo', 'schemaMarkup'));
}

public function products()
{
    $products = Product::with([
    'files',
    'discounts' => function ($query) {
        $query->where('active', true);
    }
])->where('status', 1)->get();


    $categories = Category::with(['children' => function ($query) {
        $query->with('children');
    }])->parentOnly()->get();

       $recentArticles = SeoBlog::where('status', 'published')
                             ->where('is_indexed', true)
                             ->latest('created_at')
                             ->take(6)
                             ->get()
                             ->map(function($article) {
                                return [
                                    'id' => $article->id,
                                    'title' => $article->title,
                                    'slug' => $article->slug,
                                    'featured_image' => $article->featured_image,
                                    'category' => $article->category ?: 'MEDICAL THERAPY',
                                    'excerpt' => $article->excerpt,
                                    'reading_time' => $article->reading_time,
                                    'created_at' => $article->created_at,
                                    'is_dynamic' => true
                                ];
                            });

    return view('frontend.product.product', compact('products', 'categories', 'recentArticles'));
}

public function getProductsByCategory(Request $request)
{
    $categoryId = $request->category_id;
    $products = Product::with('category', 'files')
                ->where('category_id', $categoryId)
                ->latest()
                ->get();
     $html = view('frontend.product.partial.product-grid', compact('products'))->render();
    return response()->json(['html' => $html]);
}

}
