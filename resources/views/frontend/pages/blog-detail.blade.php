@extends('layouts.ecommerce')
@section('page_title', $post->meta_title ?: $post->title)
@section('content')
<!-- Blog Detail Section -->
<section class="blog-detail-section py-5">
    <div class="container">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ url('/') }}#article-section">Blog</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $post->title }}</li>
            </ol>
        </nav>

        <div class="row">
            <!-- Main Content Column -->
            <div class="col-lg-8">
                <!-- Article Header -->
                <div class="blog-header mb-4">
                    <span class="article-tag d-inline-block mb-3">{{ $post->category ?: 'Health & Wellness' }}</span>
                    <h1 class="blog-title mb-3">{{ $post->title }}</h1>
                    <div class="blog-meta d-flex align-items-center mb-4">
                        <span class="author me-4" style="display: none;">{{ $post->creator->name ?? 'Dr. John Smith' }}</span>
                        <span class="date me-4">
                            <i class="far fa-calendar-alt me-1"></i>
                            {{ $post->publish_date ? $post->publish_date->format('M d, Y') : $post->created_at->format('M d, Y') }}
                        </span>
                        <span class="read-time">
                            <i class="far fa-clock me-1"></i>
                            {{ $post->reading_time ?: ceil(str_word_count(strip_tags($post->content)) / 200) }} min read
                        </span>
                    </div>
                </div>

                <!-- Excerpt -->
                @if($post->excerpt)
                <div class="blog-excerpt mb-4">
                    <p class="lead text-muted">{{ $post->excerpt }}</p>
                </div>
                @endif

                <!-- Featured Image -->
                @if($post->featured_image)
                <div class="blog-featured-image mb-5">
                    <img src="{{ asset('storage/' . $post->featured_image) }}"
                         alt="{{ $post->title }}"
                         class="img-fluid w-100 rounded">
                </div>
                @endif

                <!-- Article Content -->
                <div class="blog-content">
                    {!! $post->content !!}
                </div>

                <!-- Tags -->
                <div class="blog-tags mt-5 pt-4 border-top">
                    <h5 class="mb-3">Tags</h5>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#" class="btn btn-sm btn-outline-secondary">{{ $post->category ?: 'Health & Wellness' }}</a>
                        <a href="#" class="btn btn-sm btn-outline-secondary">Weight Loss</a>
                        <a href="#" class="btn btn-sm btn-outline-secondary">Medical Therapy</a>
                        @if(strpos(strtolower($post->title), 'mounjaro') !== false)
                            <a href="#" class="btn btn-sm btn-outline-secondary">Mounjaro</a>
                        @endif
                        @if(strpos(strtolower($post->title), 'wegovy') !== false)
                            <a href="#" class="btn btn-sm btn-outline-secondary">Wegovy</a>
                        @endif
                        <a href="#" class="btn btn-sm btn-outline-secondary">Treatment</a>
                        @if($post->focus_keyword)
                            <a href="#" class="btn btn-sm btn-outline-secondary">{{ $post->focus_keyword }}</a>
                        @endif
                    </div>
                </div>

                <!-- Author Box -->
                @if($post->creator)
                <div class="author-box bg-light p-4 rounded mt-5" style="display: none;">
                    <div class="d-flex">
                        <img src="{{ $post->creator->avatar ?? asset('front-end/assets/imgs/theme/avatar.jpg') }}"
                             alt="Author"
                             class="rounded-circle me-4"
                             width="100">
                        <div>
                            <h5 class="mb-2">{{ $post->creator->name }}</h5>
                            <p class="mb-2 text-muted">Content Creator</p>
                            <p class="mb-3">{{ $post->creator->bio ?? 'Professional content creator specializing in health and wellness topics.' }}</p>
                            <div class="social-icons">
                                <a href="#" class="me-2"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="me-2"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#"><i class="fas fa-envelope"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Related Articles -->
                @if(count($relatedPosts) > 0)
                <div class="related-articles mt-5 pt-4 border-top">
                    <h3 class="mb-4">Related Articles</h3>
                    <div class="row">
                        @foreach($relatedPosts->take(4) as $related)
                        <div class="col-md-6 mb-4">
                            <div class="article-card h-100">
                                <span class="article-tag">{{ $related->category ?: 'Health & Wellness' }}</span>
                                <img src="{{ $related->featured_image ? asset('storage/' . $related->featured_image) : asset('front-end/assets/imgs/shop/appointment-hospital 1.png') }}"
                                     alt="{{ $related->title }}"
                                     class="article-img">
                                <div class="article-body">
                                    <h5 class="article-title">{{ $related->title }}</h5>
                                    @if($related->excerpt)
                                    <p class="article-excerpt">{{ Str::limit($related->excerpt, 100) }}</p>
                                    @endif
                                    <a href="{{ route('blog.show', $related->slug) }}" class="read-more">READ MORE <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Comments Section (Disabled for now) -->
                <div class="comments-section mt-5 pt-4 border-top d-none">
                    <h3 class="mb-4">Comments</h3>
                    <p class="text-muted">Comments are currently disabled. Please contact us directly for any questions.</p>
                </div>
            </div>

            <!-- Sidebar Column -->
            <div class="col-lg-4 mt-5 mt-lg-0">
                <!-- Search Widget -->
                <div class="sidebar-widget mb-5 d-none">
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
                                <a href="#" class="text-dark text-decoration-none">
                                    {{ $category->name }}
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
                            <img src="{{ $recentPost->featured_image ? asset('storage/' . $recentPost->featured_image) : asset('front-end/assets/imgs/shop/appointment-hospital 1.png') }}"
                                 alt="{{ $recentPost->title }}"
                                 class="rounded me-3"
                                 width="80">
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

                <!-- Newsletter Widget -->
                <div class="sidebar-widget mb-5 p-4 bg-light rounded d-none">
                    <h4 class="widget-title mb-3">Newsletter</h4>
                    <p>Subscribe to our newsletter to receive updates on new articles and health information.</p>
                    <form action="#" method="post">
                        <div class="mb-3">
                            <input type="email" class="form-control" placeholder="Your Email *" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Subscribe</button>
                    </form>
                </div>

                <!-- Popular Tags Widget -->
                <div class="sidebar-widget mb-5">
                    <h4 class="widget-title mb-3">Popular Tags</h4>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#" class="btn btn-sm btn-outline-secondary">Weight Loss</a>
                        <a href="#" class="btn btn-sm btn-outline-secondary">Medical Therapy</a>
                        <a href="#" class="btn btn-sm btn-outline-secondary">Mounjaro</a>
                        <a href="#" class="btn btn-sm btn-outline-secondary">Wegovy</a>
                        <a href="#" class="btn btn-sm btn-outline-secondary">Treatment</a>
                        <a href="#" class="btn btn-sm btn-outline-secondary">Health</a>
                        <a href="#" class="btn btn-sm btn-outline-secondary">Diet</a>
                        <a href="#" class="btn btn-sm btn-outline-secondary">Medication</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
