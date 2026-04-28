<?php
namespace App\Http\Controllers\Website;
use App\Http\Controllers\Controller;
 use App\Models\Seo\SeoPage;
use App\Models\Seo\SeoBlog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Seo\SchemaMarkup;
use Illuminate\Support\Str;
class BlogController extends Controller
{
   public function index(Request $request)
{
    $query = SeoBlog::query()
        ->where('status', 'published')
        ->where('is_indexed', true)
        ->orderBy('publish_date', 'desc');

    // Search functionality
    if ($request->has('search')) {
        $search = $request->input('search');
        $query->where(function($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('content', 'like', "%{$search}%")
              ->orWhere('excerpt', 'like', "%{$search}%");
        });
    }

    // Category filter
    if ($request->has('category')) {
        $query->where('category', $request->input('category'));
    }

    // Tag filter
    if ($request->has('tag')) {
        $query->where(function($q) use ($request) {
            $q->where('title', 'like', "%{$request->input('tag')}%")
              ->orWhere('content', 'like', "%{$request->input('tag')}%")
              ->orWhere('focus_keyword', 'like', "%{$request->input('tag')}%")
              ->orWhere('tags', 'like', "%{$request->input('tag')}%");
        });
    }

    $posts = $query->paginate(9);

    // Get categories with counts
    $categories = SeoBlog::select('category')
                        ->selectRaw('count(*) as post_count')
                        ->where('status', 'published')
                        ->where('is_indexed', true)
                        ->groupBy('category')
                        ->orderBy('post_count', 'desc')
                        ->get();

    // Get popular posts (you can implement your own popularity logic)
    $popularPosts = SeoBlog::where('status', 'published')
                         ->where('is_indexed', true)
                         ->take(3)
                         ->get();

    // Get recent posts for sidebar
    $recentPosts = SeoBlog::where('status', 'published')
                         ->where('is_indexed', true)
                         ->latest('publish_date')
                         ->take(3)
                         ->get();

    // Get SEO data
    $seo = SeoPage::where('slug', 'blog')->first();

    return view('frontend.pages.blog', compact('posts', 'categories', 'popularPosts', 'recentPosts', 'seo'));
}
   public function show($slug)
    {
        $post = SeoBlog::where('slug', $slug)
                      ->where('status', 'published')
                      ->where('is_indexed', true)
                      ->firstOrFail();

        // Get related posts - since category is null, get latest posts
        $relatedPosts = SeoBlog::where('status', 'published')
                              ->where('is_indexed', true)
                              ->where('id', '!=', $post->id)
                              ->latest('created_at')
                              ->take(4)
                              ->get();

        // If post has category, try to get from same category first
        if ($post->category) {
            $categoryRelated = SeoBlog::where('status', 'published')
                                    ->where('is_indexed', true)
                                    ->where('category', $post->category)
                                    ->where('id', '!=', $post->id)
                                    ->latest('created_at')
                                    ->take(4)
                                    ->get();

            if ($categoryRelated->count() > 0) {
                $relatedPosts = $categoryRelated;
            }
        }

        // Static categories for now (as requested)
        $categories = collect([
            (object) ['name' => 'Weight Loss', 'post_count' => 5],
            (object) ['name' => 'Medical Therapy', 'post_count' => 3],
            (object) ['name' => 'Treatment', 'post_count' => 8],
            (object) ['name' => 'Health & Wellness', 'post_count' => 12],
        ]);

        // Recent posts for sidebar
        $recentPosts = SeoBlog::where('status', 'published')
                             ->where('is_indexed', true)
                             ->where('id', '!=', $post->id)
                             ->latest('created_at')
                             ->take(5)
                             ->get();
 $currentSlug = Str::slug(last(explode('/', request()->path())));
 $seo = SeoBlog::where('status', 'published')
              ->where('is_indexed', true)
              ->where('slug', $currentSlug)
              ->select('meta_title', 'meta_description')
              ->first();
 $schemaMarkup = SchemaMarkup::where('status', 'active')->get()
    ->first(function ($item) use ($currentSlug) {
        return Str::slug($item->name) === $currentSlug;
    });
return view('frontend.pages.blog-detail', compact('post', 'relatedPosts', 'categories', 'recentPosts', 'schemaMarkup', 'seo'));
    }
}
