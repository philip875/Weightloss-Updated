<?php
namespace App\Http\Controllers\Website;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
 use App\Models\Seo\SeoBlog;
 use App\Models\Seo\SchemaMarkup;
 use App\Models\Seo\SeoPage;
class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('customer.dashboard');
    }
    public function home()
{
    $featuredProducts = Product::with(['files', 'discounts' => function($query) {
        $query->where('active', true);
    }])
    ->where('is_featured', 1)
    ->take(3)
    ->get();

    $weekDealProducts = Product::with(['files', 'discounts' => function($query) {
        $query->where('active', true);
    }])
    ->where('is_week_deal', 1)
    ->take(4)
    ->get();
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
    $seo = SeoPage::where('slug', 'home')->first();

    $schemaMarkup = SchemaMarkup::where('name', 'like', '%home%')
        ->where('status', 'active')
        ->first();

    return view('frontend.home', compact('featuredProducts', 'weekDealProducts', 'recentArticles', 'seo', 'schemaMarkup'));
}
public function products()
{
    $products = Product::with(['files', 'discounts' => function($query) {
        $query->where('active', true);
    }])->get();
     return view('frontend.product.product', compact('products'));
}

    public function consultation()
    {
        $products = Product::with(['files', 'discounts' => function($query) {
            $query->where('active', true);
        }])->get();
        return view('frontend.consultation.consultation');
    }
    /**
     * Show the form for creating a new resource.
     */

     public function pharmacist(){
        return view('frontend.pages.todays-pharmacist');
     }
     public function eligibilityCheck(){
        return view('frontend.pages.eligibility_check');
     }
}
