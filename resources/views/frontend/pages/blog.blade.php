@extends('layouts.ecommerce')
@section('page_title', $seo->meta_title ?? 'Our Blog - Health & Wellness Articles')
@section('meta_description', $seo->meta_description ?? 'Read our latest articles about health, wellness, weight loss treatments and medical therapies.')
<style>
/* Blog Listing Styles */
.blog-listing-section {
    background-color: #fff;
}

.article-card {
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.article-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.article-tag {
    position: absolute;
    top: 15px;
    left: 15px;
    background: var(--pages-bg);
    color: white;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    z-index: 1;
}

.article-img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.article-body {
    padding: 20px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.article-title {
    font-size: 1.1rem;
    margin-bottom: 10px;
    font-weight: 600;
}

.article-excerpt {
    color: #666;
    font-size: 0.9rem;
    margin-bottom: 15px;
    flex: 1;
}

.read-more {
    color: var(--pages-bg);
    font-weight: 600;
    font-size: 0.9rem;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
}

.read-more i {
    margin-left: 5px;
    transition: transform 0.3s ease;
}

.read-more:hover i {
    transform: translateX(3px);
}

/* Sidebar Styles */
.sidebar-widget {
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    margin-bottom: 30px;
}

.widget-title {
    font-size: 1.2rem;
    font-weight: 600;
    color: #333;
    position: relative;
    padding-bottom: 10px;
}

.widget-title::after {
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 40px;
    height: 3px;
    background: var(--pages-bg);
}

.recent-post img {
    height: 60px;
    object-fit: cover;
}

.recent-post h6 {
    font-size: 0.95rem;
    line-height: 1.3;
}

/* Pagination Styles */
.pagination {
    justify-content: center;
}

.page-item.active .page-link {
    background-color: var(--pages-bg);
    border-color: var(--pages-bg);
}

.page-link {
    color: var(--pages-bg);
}
</style>
@section('content')
<!-- Blog Listing Section -->
<section class="blog-listing-section py-5">
    <div class="container">
        <!-- Page Header -->
        <div class="blog-listing-header text-center mb-5">
            <h1 class="page-title mb-3">Health & Wellness Blog</h1>
            <p class="lead text-muted">Stay informed with the latest insights on weight loss, medical therapy, and wellness treatments</p>
        </div>

        <div class="row">
            <!-- Main Content Column -->
            <div class="col-lg-8">

                @if($seo->excerpt ?? false)
                <div class="lead mb-5">
                    {!! $seo->excerpt !!}
                </div>
                @endif

                <!-- Blog Posts Grid -->
                <div class="row">
                    @forelse($posts as $post)
                    <div class="col-md-6 mb-4">
                        <div class="article-card h-100">
                            <span class="article-tag">{{ $post->category ?: 'Health & Wellness' }}</span>

                            @if($post->featured_image)
                            <img src="{{ asset('storage/' . $post->featured_image) }}"
                                 alt="{{ $post->title }}"
                                 class="article-img">
                            @else
                            <img src="{{ asset('front-end/assets/imgs/shop/appointment-hospital 1.png') }}"
                                 alt="{{ $post->title }}"
                                 class="article-img">
                            @endif

                            <div class="article-body">
                                <h5 class="article-title">{{ $post->title }}</h5>

                                @if($post->excerpt)
                                <p class="article-excerpt">{{ Str::limit($post->excerpt, 100) }}</p>
                                @endif

                                <div class="article-meta mb-3">
                                    <span class="text-muted small">
                                        <i class="far fa-calendar-alt me-1"></i>
                                        {{ $post->publish_date ? $post->publish_date->format('M d, Y') : $post->created_at->format('M d, Y') }}
                                    </span>
                                    <span class="text-muted small ms-3">
                                        <i class="far fa-clock me-1"></i>
                                        {{ $post->reading_time ?: ceil(str_word_count(strip_tags($post->content)) / 200) }} min read
                                    </span>
                                </div>

                                <a href="{{ route('blog.show', $post->slug) }}" class="read-more">
                                    READ MORE <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12">
                        <div class="alert alert-info">
                            No articles found. Please check back later.
                        </div>
                    </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                @if($posts->hasPages())
                <div class="mt-5">
                    {{ $posts->links() }}
                </div>
                @endif
            </div>

            <!-- Sidebar Column -->
            <div class="col-lg-4 mt-5 mt-lg-0">
                <!-- Search Widget -->
                <div class="sidebar-widget mb-5">
                    <h4 class="widget-title mb-3">Search Articles</h4>
                    <div class="search-form">
                        <form action="{{ route('blog.index') }}" method="get">
                            <div class="input-group">
                                <input type="text" class="form-control" name="search" placeholder="Search articles..." value="{{ request('search') }}">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Categories Widget -->
                @if(count($categories) > 0)
                <div class="sidebar-widget mb-5">
                    <h4 class="widget-title mb-3">Categories</h4>
                    <ul class="list-group">
                        @foreach($categories as $category)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <a href="{{ route('blog.index', ['category' => $category->category]) }}" class="text-dark text-decoration-none">
                                    {{ $category->category }}
                                </a>
                                <span class="badge pages-bg rounded-pill">{{ $category->post_count }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <!-- Recent Posts Widget -->
                @if(count($recentPosts) > 0)
                <div class="sidebar-widget mb-5">
                    <h4 class="widget-title mb-3">Recent Posts</h4>
                    @foreach($recentPosts as $recentPost)
                        <div class="recent-post d-flex mb-3 pb-3 border-bottom">
                            @if($recentPost->featured_image)
                            <img src="{{ asset('storage/' . $recentPost->featured_image) }}"
                                 alt="{{ $recentPost->title }}"
                                 class="rounded me-3"
                                 width="80">
                            @else
                            <img src="{{ asset('front-end/assets/imgs/shop/appointment-hospital 1.png') }}"
                                 alt="{{ $recentPost->title }}"
                                 class="rounded me-3"
                                 width="80">
                            @endif
                            <div>
                                <h6 class="mb-1">
                                    <a href="{{ route('blog.show', $recentPost->slug) }}" class="text-dark">{{ Str::limit($recentPost->title, 50) }}</a>
                                </h6>
                                <span class="text-muted small">
                                    {{ $recentPost->publish_date ? $recentPost->publish_date->format('M d, Y') : $recentPost->created_at->format('M d, Y') }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
                @endif

                <!-- Popular Tags Widget -->
                <div class="sidebar-widget mb-5">
                    <h4 class="widget-title mb-3">Popular Tags</h4>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('blog.index', ['tag' => 'weight-loss']) }}" class="btn btn-sm btn-outline-secondary">Weight Loss</a>
                        <a href="{{ route('blog.index', ['tag' => 'medical-therapy']) }}" class="btn btn-sm btn-outline-secondary">Medical Therapy</a>
                        <a href="{{ route('blog.index', ['tag' => 'mounjaro']) }}" class="btn btn-sm btn-outline-secondary">Mounjaro</a>
                        <a href="{{ route('blog.index', ['tag' => 'wegovy']) }}" class="btn btn-sm btn-outline-secondary">Wegovy</a>
                        <a href="{{ route('blog.index', ['tag' => 'treatment']) }}" class="btn btn-sm btn-outline-secondary">Treatment</a>
                        <a href="{{ route('blog.index', ['tag' => 'health']) }}" class="btn btn-sm btn-outline-secondary">Health</a>
                        <a href="{{ route('blog.index', ['tag' => 'diet']) }}" class="btn btn-sm btn-outline-secondary">Diet</a>
                        <a href="{{ route('blog.index', ['tag' => 'medication']) }}" class="btn btn-sm btn-outline-secondary">Medication</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
