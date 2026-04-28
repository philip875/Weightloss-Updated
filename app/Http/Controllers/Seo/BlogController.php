<?php
namespace App\Http\Controllers\Seo;
use App\Http\Controllers\Controller;
use App\Models\Seo\SeoBlog;
use App\Services\SeoAnalyzer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BlogController extends Controller
{
    protected $seoAnalyzer;

    public function __construct(SeoAnalyzer $seoAnalyzer)
    {
        $this->seoAnalyzer = $seoAnalyzer;
    }

    /**
     * Display a listing of blogs
     */
    public function index(Request $request)
    {
        $query = SeoBlog::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhere('meta_description', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Category filter
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Date range filter
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $blogs = $query->latest()->paginate(15);

        // Get unique categories for filter
        $categories = SeoBlog::distinct()->pluck('category')->filter();

        // SEO Analytics for all blogs
        $seoStats = [
            'total_blogs' => SeoBlog::count(),
            'published_blogs' => SeoBlog::where('status', 'published')->count(),
            'draft_blogs' => SeoBlog::where('status', 'draft')->count(),
            'avg_seo_score' => SeoBlog::where('seo_score', '>', 0)->avg('seo_score') ?? 0,
            'blogs_missing_meta' => SeoBlog::whereNull('meta_description')->orWhere('meta_description', '')->count(),
            'blogs_missing_focus_keyword' => SeoBlog::whereNull('focus_keyword')->orWhere('focus_keyword', '')->count(),
        ];

        return view('seo.blogs.index', compact('blogs', 'categories', 'seoStats'));
    }

    /**
     * Show the form for creating a new blog
     */
    public function create()
    {
        $categories = SeoBlog::distinct()->pluck('category')->filter();
        return view('seo.blogs.create', compact('categories'));
    }



       public function store(Request $request) // Changed from ProductRequest to Request
    {
        // Validate the request
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:seo_blogs,slug',
            'content' => 'required|string',
            'excerpt' => 'nullable|string|max:500',
            'is_indexed' => 'nullable|boolean',
            'category' => 'nullable|string|max:100',
            'tags' => 'nullable|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'meta_title' => 'nullable|string|max:60',
            'meta_description' => 'nullable|string|max:160',
            'focus_keyword' => 'nullable|string|max:100',
            'canonical_url' => 'nullable|url|max:255',
            'og_title' => 'nullable|string|max:60',
            'og_description' => 'nullable|string|max:160',
            'og_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'twitter_title' => 'nullable|string|max:60',
            'twitter_description' => 'nullable|string|max:160',
            'schema_markup' => 'nullable|string',
            'status' => 'required|in:draft,published,scheduled',
             'reading_time' => 'nullable|integer|min:1'
        ]);
$validated['created_by'] = auth('seo')->id();
        try {
            // Auto-generate slug if not provided
            if (empty($validated['slug'])) {
                $validated['slug'] = Str::slug($validated['title']);

                // Ensure slug is unique
                $originalSlug = $validated['slug'];
                $counter = 1;
                while (SeoBlog::where('slug', $validated['slug'])->exists()) {
                    $validated['slug'] = $originalSlug . '-' . $counter;
                    $counter++;
                }
            }

            // Handle featured image upload
            if ($request->hasFile('featured_image')) {
                $validated['featured_image'] = $request->file('featured_image')->store('blogs/featured', 'public');
            }

            // Handle OG image upload
            if ($request->hasFile('og_image')) {
                $validated['og_image'] = $request->file('og_image')->store('blogs/og', 'public');
            }

            // Auto-generate meta fields if not provided
            if (empty($validated['meta_title'])) {
                $validated['meta_title'] = Str::limit($validated['title'], 60);
            }

            if (empty($validated['excerpt'])) {
                $validated['excerpt'] = Str::limit(strip_tags($validated['content']), 150);
            }

            if (empty($validated['meta_description'])) {
                $validated['meta_description'] = Str::limit(strip_tags($validated['content']), 160);
            }

            // Calculate reading time if not provided
            if (empty($validated['reading_time'])) {
                $wordCount = str_word_count(strip_tags($validated['content']));
                $validated['reading_time'] = max(1, round($wordCount / 200)); // 200 words per minute
            }

            // Set author
            $validated['author_id'] = Auth::guard('seo')->id();

            // Create blog
            $blog = SeoBlog::create($validated);

            // Perform SEO analysis with error handling
            try {
                $seoData = $this->seoAnalyzer->analyzeBlog($blog);

                // Ensure we have the expected structure
                if (is_array($seoData) && isset($seoData['score']) && isset($seoData['analysis'])) {
                    $blog->update([
                        'seo_score' => $seoData['score'],
                        'seo_analysis' => json_encode($seoData['analysis'])
                    ]);
                    $successMessage = 'Blog created successfully with SEO score: ' . $seoData['score'] . '%';
                } else {
                    // Fallback if SEO analysis fails
                    $blog->update([
                        'seo_score' => 0,
                        'seo_analysis' => json_encode(['error' => 'SEO analysis failed'])
                    ]);
                    $successMessage = 'Blog created successfully. SEO analysis will be available shortly.';
                }
            } catch (\Exception $seoException) {
                // Log the SEO analysis error but don't fail the blog creation
                Log::warning('SEO analysis failed for blog ID ' . $blog->id . ': ' . $seoException->getMessage());

                $blog->update([
                    'seo_score' => 0,
                    'seo_analysis' => json_encode(['error' => 'SEO analysis unavailable'])
                ]);
                $successMessage = 'Blog created successfully. SEO analysis will be available shortly.';
            }

            return redirect()->route('seo.blogs.index')
                ->with('success', $successMessage);

        } catch (\Exception $e) {
            Log::error('Error creating blog: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Error creating blog: ' . $e->getMessage())
                ->withInput();
        }
    }
    /**
     * Display the specified blog
     */
    public function show(SeoBlog $blog)
    {
        // Perform fresh SEO analysis
        $seoData = $this->seoAnalyzer->analyzeBlog($blog);

        return view('seo.blogs.show', compact('blog', 'seoData'));
    }

    /**
     * Show the form for editing the specified blog
     */
    public function edit(SeoBlog  $blog)
    {
        $categories = SeoBlog ::distinct()->pluck('category')->filter();

        // Get current SEO analysis
        $seoData = $this->seoAnalyzer->analyzeBlog($blog);

        return view('seo.blogs.edit', compact('blog', 'categories', 'seoData'));
    }

    /**
     * Update the specified blog
     */
    public function update(Request $request, SeoBlog  $blog)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('seo_blogs', 'slug')->ignore($blog->id)],
            'content' => 'required|string',
            'excerpt' => 'nullable|string|max:500',
            'category' => 'nullable|string|max:100',
            'tags' => 'nullable|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'meta_title' => 'nullable|string|max:680',
            'meta_description' => 'nullable|string|max:360',
            'focus_keyword' => 'nullable|string|max:100',
            'canonical_url' => 'nullable|url|max:255',
            'og_title' => 'nullable|string|max:60',
            'og_description' => 'nullable|string|max:160',
            'og_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'twitter_title' => 'nullable|string|max:60',
            'twitter_description' => 'nullable|string|max:160',
            'schema_markup' => 'nullable|string',
            'status' => 'required|in:draft,published,scheduled',
            'published_at' => 'nullable|date',
            'reading_time' => 'nullable|integer|min:1',
            'is_indexed' => 'nullable|boolean'
        ]);

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            // Delete old image
            if ($blog->featured_image) {
                Storage::disk('public')->delete($blog->featured_image);
            }
            $validated['featured_image'] = $request->file('featured_image')->store('seo/blogs/featured', 'public');
        }

        // Handle OG image upload
        if ($request->hasFile('og_image')) {
            // Delete old image
            if ($blog->og_image) {
                Storage::disk('public')->delete($blog->og_image);
            }
            $validated['og_image'] = $request->file('og_image')->store('seo/blogs/og', 'public');
        }

        // Update reading time if content changed
        if ($validated['content'] !== $blog->content && empty($validated['reading_time'])) {
            $wordCount = str_word_count(strip_tags($validated['content']));
            $validated['reading_time'] = max(1, round($wordCount / 200));
        }

        // Update blog
        $blog->update($validated);

        // Perform SEO analysis
        $seoData = $this->seoAnalyzer->analyzeBlog($blog);
        $blog->update([
            'seo_score' => $seoData['score'],
            'seo_analysis' => json_encode($seoData['analysis'])
        ]);

        return redirect()->route('seo.blogs.index', $blog)
            ->with('success', 'Blog updated successfully with SEO score: ' . $seoData['score'] . '%');
    }

    /**
     * Remove the specified blog
     */
    public function destroy(SeoBlog  $blog)
    {
        // Delete associated images
        if ($blog->featured_image) {
            Storage::disk('public')->delete($blog->featured_image);
        }
        if ($blog->og_image) {
            Storage::disk('public')->delete($blog->og_image);
        }

        $blog->delete();

        return redirect()->route('seo.blogs.index')
            ->with('success', 'Blog deleted successfully.');
    }

    /**
     * Update blog status
     */
    public function updateStatus(Request $request, SeoBlog  $blog)
    {
        $validated = $request->validate([
            'status' => 'required|in:draft,published,scheduled'
        ]);

        $blog->update($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully'
            ]);
        }

        return redirect()->back()->with('success', 'Status updated successfully');
    }

    /**
     * Duplicate a blog
     */
    public function duplicate(SeoBlog  $blog)
    {
        $newBlog = $blog->replicate();
        $newBlog->title = $blog->title . ' (Copy)';
        $newBlog->slug = Str::slug($newBlog->title);

        // Ensure slug is unique
        $originalSlug = $newBlog->slug;
        $counter = 1;
        while (SeoBlog ::where('slug', $newBlog->slug)->exists()) {
            $newBlog->slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        $newBlog->status = 'draft';
        $newBlog->published_at = null;
        $newBlog->seo_score = 0;
        $newBlog->seo_analysis = null;
        $newBlog->save();

        return redirect()->route('seo.blogs.edit', $newBlog)
            ->with('success', 'Blog duplicated successfully.');
    }

    /**
     * Analyze SEO for a specific blog (AJAX)
     */
    public function analyzeSeo(Request $request, SeoBlog  $blog)
    {
        $seoData = $this->seoAnalyzer->analyzeBlog($blog);

        // Update blog with new analysis
        $blog->update([
            'seo_score' => $seoData['score'],
            'seo_analysis' => json_encode($seoData['analysis'])
        ]);

        return response()->json($seoData);
    }

    /**
     * Get blog preview for SEO analysis (AJAX)
     */
    public function previewSeo(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'content' => 'required|string',
            'meta_description' => 'nullable|string',
            'focus_keyword' => 'nullable|string'
        ]);

        // Create temporary blog object for analysis
        $tempBlog = new SeoBlog ($data);
        $seoData = $this->seoAnalyzer->analyzeBlog($tempBlog);

        return response()->json($seoData);
    }
}
