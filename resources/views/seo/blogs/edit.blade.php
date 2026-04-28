@extends('layouts.seo')
@section('seo-content')
     <div class="page-content">
        <!-- Breadcrumb -->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">SEO</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="{{ route('seo.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('seo.blogs.index') }}">Blogs</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit: {{ Str::limit($blog->title, 30) }}</li>
                    </ol>
                </nav>
            </div>
        </div>

        <form action="{{ route('seo.blogs.update', $blog) }}" method="POST" enctype="multipart/form-data" id="blog-form">
            @csrf
            @method('PUT')

            <div class="row">
                <!-- Main Content -->
                <div class="col-lg-8">
                    <!-- Basic Information -->
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">
                                <i class="bx bx-edit me-2"></i>Blog Content
                            </h5>
                            <div class="d-flex gap-2">
                                <span class="badge bg-{{ $blog->status == 'published' ? 'success' : ($blog->status == 'draft' ? 'secondary' : 'warning') }}">
                                    {{ ucfirst($blog->status) }}
                                </span>
                                @if($blog->seo_score > 0)
                                <span class="badge bg-{{ $blog->seo_score >= 80 ? 'success' : ($blog->seo_score >= 60 ? 'warning' : 'danger') }}">
                                    SEO: {{ $blog->seo_score }}%
                                </span>
                                @endif
                            </div>
                        </div>
                        <div class="card-body">
                            <!-- Title -->
                            <div class="mb-3">
                                <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror"
                                       id="title" name="title" value="{{ old('title', $blog->title) }}"
                                       placeholder="Enter blog title..." maxlength="255">
                                <div class="form-text">
                                    <span id="title-count">{{ strlen($blog->title) }}</span>/60 characters (recommended for SEO)
                                </div>
                                @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Slug -->
                            <div class="mb-3">
                                <label for="slug" class="form-label">URL Slug</label>
                                <div class="input-group">
                                    <span class="input-group-text">{{ url('/') }}/</span>
                                    <input type="text" class="form-control @error('slug') is-invalid @enderror"
                                           id="slug" name="slug" value="{{ old('slug', $blog->slug) }}">
                                </div>
                                @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Content Editor -->
                            <div class="mb-3">
                                <label for="content" class="form-label">Content <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('content') is-invalid @enderror"
                                          id="content" name="content" rows="15">{{ old('content', $blog->content) }}</textarea>
                                <div class="form-text">
                                    Word count: <span id="word-count">0</span> |
                                    Reading time: <span id="reading-time">{{ $blog->reading_time ?? 0 }}</span> minutes
                                </div>
                                @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Excerpt -->
                            <div class="mb-3">
                                <label for="excerpt" class="form-label">Excerpt</label>
                                <textarea class="form-control @error('excerpt') is-invalid @enderror"
                                          id="excerpt" name="excerpt" rows="3" maxlength="500"
                                          placeholder="Brief description of the blog post...">{{ old('excerpt', $blog->excerpt) }}</textarea>
                                <div class="form-text">
                                    <span id="excerpt-count">{{ strlen($blog->excerpt ?? '') }}</span>/500 characters
                                </div>
                                @error('excerpt')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- SEO Optimization -->
                    <div class="card mt-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">
                                <i class="bx bx-search-alt me-2"></i>SEO Optimization
                            </h5>
                            <div class="d-flex gap-2">
                                <div class="seo-score-badge">
                                    <span class="badge bg-{{ $seoData['score'] >= 80 ? 'success' : ($seoData['score'] >= 60 ? 'warning' : 'danger') }}" id="seo-score">
                                        Score: {{ $seoData['score'] }}%
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <!-- Current SEO Analysis -->
                            @if($seoData['score'] > 0)
                            <div class="alert alert-info mb-4">
                                <h6 class="alert-heading">Current SEO Analysis</h6>
                                <div class="row">
                                    @foreach($seoData['analysis'] as $check => $result)
                                    <div class="col-md-6 mb-2">
                                        <div class="d-flex align-items-center">
                                            <i class="bx bx-{{ $result['passed'] ? 'check-circle text-success' : 'x-circle text-danger' }} me-2"></i>
                                            <span class="small">{{ $result['message'] }}</span>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            @endif

                            <!-- Focus Keyword -->
                            <div class="mb-3">
                                <label for="focus_keyword" class="form-label">Focus Keyword</label>
                                <input type="text" class="form-control @error('focus_keyword') is-invalid @enderror"
                                       id="focus_keyword" name="focus_keyword" value="{{ old('focus_keyword', $blog->focus_keyword) }}"
                                       placeholder="Primary keyword for this blog post">
                                <div class="form-text">Main keyword you want to rank for</div>
                                @error('focus_keyword')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Meta Title -->
                            <div class="mb-3">
                                <label for="meta_title" class="form-label">Meta Title</label>
                                <input type="text" class="form-control @error('meta_title') is-invalid @enderror"
                                       id="meta_title" name="meta_title" value="{{ old('meta_title', $blog->meta_title) }}"
                                       maxlength="60" placeholder="SEO optimized title for search engines">
                                <div class="form-text">
                                    <span id="meta-title-count">{{ strlen($blog->meta_title ?? '') }}</span>/60 characters
                                </div>
                                @error('meta_title')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Meta Description -->
                            <div class="mb-3">
                                <label for="meta_description" class="form-label">Meta Description</label>
                                <textarea class="form-control @error('meta_description') is-invalid @enderror"
                                          id="meta_description" name="meta_description" rows="3" maxlength="160"
                                          placeholder="Compelling description for search engine results">{{ old('meta_description', $blog->meta_description) }}</textarea>
                                <div class="form-text">
                                    <span id="meta-desc-count">{{ strlen($blog->meta_description ?? '') }}</span>/160 characters
                                </div>
                                @error('meta_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
<!-- Indexing Option -->
<div class="mb-3">
    <label for="is_indexed" class="form-label">Search Engine Indexing</label>
    <select class="form-select @error('is_indexed') is-invalid @enderror" id="is_indexed" name="is_indexed">
        <option value="1" {{ old('is_indexed', $blog->is_indexed) == 1 ? 'selected' : '' }}>Index</option>
        <option value="0" {{ old('is_indexed', $blog->is_indexed) == 0 ? 'selected' : '' }}>Noindex</option>
    </select>
    <div class="form-text">Choose whether search engines should index this page.</div>
    @error('is_indexed')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

                            <!-- Canonical URL -->
                            <div class="mb-3">
                                <label for="canonical_url" class="form-label">Canonical URL</label>
                                <input type="url" class="form-control @error('canonical_url') is-invalid @enderror"
                                       id="canonical_url" name="canonical_url" value="{{ old('canonical_url', $blog->canonical_url) }}"
                                       placeholder="https://example.com/blog/post-url">
                                <div class="form-text">Leave blank to use default URL</div>
                                @error('canonical_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Real-time SEO Analysis -->
                            <div id="seo-analysis d-none" class="mt-4">
                                <h6 class="d-none">Real-time SEO Analysis</h6>
                                <div id="seo-recommendations"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Social Media -->
                    <div class="card mt-4 d-none">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="bx bx-share-alt me-2"></i>Social Media Optimization
                            </h5>
                        </div>
                        <div class="card-body">
                            <!-- Open Graph -->
                            <h6 class="mb-3">Open Graph (Facebook)</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="og_title" class="form-label">OG Title</label>
                                        <input type="text" class="form-control @error('og_title') is-invalid @enderror"
                                               id="og_title" name="og_title" value="{{ old('og_title', $blog->og_title) }}"
                                               maxlength="60" placeholder="Facebook share title">
                                        @error('og_title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="og_image" class="form-label">OG Image</label>
                                        <input type="file" class="form-control @error('og_image') is-invalid @enderror"
                                               id="og_image" name="og_image" accept="image/*">
                                        <div class="form-text">Recommended: 1200x630px</div>
                                        @if($blog->og_image)
                                        <div class="mt-2">
                                            <img src="{{ asset('storage/' . $blog->og_image) }}" alt="Current OG Image" class="img-thumbnail" style="max-height: 100px;">
                                            <div class="form-text">Current OG image</div>
                                        </div>
                                        @endif
                                        @error('og_image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="og_description" class="form-label">OG Description</label>
                                <textarea class="form-control @error('og_description') is-invalid @enderror"
                                          id="og_description" name="og_description" rows="2" maxlength="160"
                                          placeholder="Facebook share description">{{ old('og_description', $blog->og_description) }}</textarea>
                                @error('og_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Twitter -->
                            <h6 class="mb-3 mt-4">Twitter</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="twitter_title" class="form-label">Twitter Title</label>
                                        <input type="text" class="form-control @error('twitter_title') is-invalid @enderror"
                                               id="twitter_title" name="twitter_title" value="{{ old('twitter_title', $blog->twitter_title) }}"
                                               maxlength="60" placeholder="Twitter share title">
                                        @error('twitter_title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="twitter_description" class="form-label">Twitter Description</label>
                                        <textarea class="form-control @error('twitter_description') is-invalid @enderror"
                                                  id="twitter_description" name="twitter_description" rows="2" maxlength="160"
                                                  placeholder="Twitter share description">{{ old('twitter_description', $blog->twitter_description) }}</textarea>
                                        @error('twitter_description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Schema Markup -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="bx bx-code-alt me-2"></i>Schema Markup
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="schema_markup" class="form-label">JSON-LD Schema</label>
                                <textarea class="form-control @error('schema_markup') is-invalid @enderror"
                                          id="schema_markup" name="schema_markup" rows="8"
                                          placeholder='{"@context": "https://schema.org", "@type": "BlogPosting", ...}'>{{ old('schema_markup', $blog->schema_markup) }}</textarea>
                                <div class="form-text">Add structured data markup for rich snippets</div>
                                @error('schema_markup')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-outline-secondary btn-sm" id="generate-schema">
                                    <i class="bx bx-magic-wand me-1"></i>Auto Generate Schema
                                </button>
                                <button type="button" class="btn btn-outline-info btn-sm" id="validate-schema">
                                    <i class="bx bx-check-circle me-1"></i>Validate Schema
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Publish -->
                    <div class="card">
                        <div class="card-header">
                            <h6 class="card-title mb-0">
                                <i class="bx bx-send me-2"></i>Update & Publish
                            </h6>
                        </div>
                        <div class="card-body">
                            <!-- Status -->
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                                    <option value="draft" {{ old('status', $blog->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="published" {{ old('status', $blog->status) == 'published' ? 'selected' : '' }}>Published</option>
                                    <option value="scheduled" {{ old('status', $blog->status) == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                </select>
                                @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Publish Date -->
                            <div class="mb-3" id="publish-date-group" style="{{ old('status', $blog->status) == 'scheduled' ? '' : 'display: none;' }}">
                                <label for="published_at" class="form-label">Publish Date</label>
                                <input type="datetime-local" class="form-control @error('published_at') is-invalid @enderror"
                                       id="published_at" name="published_at"
                                       value="{{ old('published_at', $blog->published_at ? $blog->published_at->format('Y-m-d\TH:i') : '') }}">
                                @error('published_at')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Reading Time -->
                            <div class="mb-3">
                                <label for="reading_time" class="form-label d-none">Reading Time (minutes)</label>
                                <input type="number" class="form-control d-none @error('reading_time') is-invalid @enderror"
                                       id="reading_time" name="reading_time" value="{{ old('reading_time', $blog->reading_time) }}"
                                       min="1" placeholder="Auto-calculated">
                                <div class="form-text">Leave blank for auto-calculation</div>
                                @error('reading_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Last Updated Info -->
                            <div class="mb-3">
                                <small class="text-muted">
                                    <strong>Created:</strong> {{ $blog->created_at->format('M d, Y \a\t h:i A') }}<br>
                                    <strong>Last Updated:</strong> {{ $blog->updated_at->format('M d, Y \a\t h:i A') }}
                                </small>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bx bx-save me-1"></i>Update Blog
                                </button>
                                <a href="{{ route('seo.blogs.show', $blog) }}" class="btn btn-outline-info">
                                    <i class="bx bx-show me-1"></i>Preview
                                </a>
                                <a href="{{ route('seo.blogs.index') }}" class="btn btn-outline-secondary">
                                    <i class="bx bx-arrow-back me-1"></i>Back to List
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Featured Image -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h6 class="card-title mb-0">
                                <i class="bx bx-image me-2"></i>Featured Image
                            </h6>
                        </div>
                        <div class="card-body">
                            @if($blog->featured_image)
                            <div class="current-image mb-3">
                                <img src="{{ asset('storage/' . $blog->featured_image) }}" alt="Current Featured Image"
                                     class="img-fluid rounded" style="max-height: 200px; width: 100%; object-fit: cover;">
                                <div class="form-text mt-2">Current featured image</div>
                            </div>
                            @endif
                            <div class="mb-3">
                                <input type="file" class="form-control @error('featured_image') is-invalid @enderror"
                                       id="featured_image" name="featured_image" accept="image/*">
                                <div class="form-text">Recommended: 1200x800px, Max: 2MB {{ $blog->featured_image ? '(Upload new to replace)' : '' }}</div>
                                @error('featured_image')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div id="featured-preview" class="text-center" style="display: none;">
                                <img id="featured-img" src="" alt="Preview" class="img-fluid rounded" style="max-height: 200px;">
                                <div class="form-text mt-2">New image preview</div>
                            </div>
                        </div>
                    </div>

                    <!-- Categories & Tags -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h6 class="card-title mb-0">
                                <i class="bx bx-category me-2"></i>Organization
                            </h6>
                        </div>
                        <div class="card-body">
                            <!-- Category -->
                            <div class="mb-3">
                                <label for="category" class="form-label">Category</label>
                                <div class="input-group">
                                    <select class="form-select @error('category') is-invalid @enderror" id="category" name="category">
                                        <option value="">Select Category</option>
                                        @foreach($categories as $cat)
                                        <option value="{{ $cat }}" {{ old('category', $blog->category) == $cat ? 'selected' : '' }}>
                                            {{ ucfirst($cat) }}
                                        </option>
                                        @endforeach
                                    </select>
                                    <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#newCategoryModal">
                                        <i class="bx bx-plus"></i>
                                    </button>
                                </div>
                                @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Tags -->
                            <div class="mb-3 d-none">
                                <label for="tags" class="form-label">Tags</label>
                                <input type="text" class="form-control @error('tags') is-invalid @enderror"
                                       id="tags" name="tags" value="{{ old('tags', $blog->tags) }}"
                                       placeholder="tag1, tag2, tag3..." data-role="tagsinput">
                                <div class="form-text">Separate tags with commas</div>
                                @error('tags')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- SEO Preview -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h6 class="card-title mb-0">
                                <i class="bx bx-search me-2"></i>Search Preview
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="google-preview">
                                <div class="google-url text-success small mb-1" id="preview-url">
                                    {{ url('/' . $blog->slug) }}
                                </div>
                                <h6 class="google-title text-primary mb-1" id="preview-title">
                                    {{ $blog->meta_title ?: $blog->title }}
                                </h6>
                                <p class="google-description text-muted small mb-0" id="preview-description">
                                    {{ $blog->meta_description ?: Str::limit(strip_tags($blog->content), 160) }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Blog Statistics -->
                    @if($blog->created_at)
                    <div class="card mt-4">
                        <div class="card-header">
                            <h6 class="card-title mb-0">
                                <i class="bx bx-bar-chart me-2"></i>Blog Statistics
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-6">
                                    <div class="border-end">
                                        <h4 class="text-primary mb-1">{{ str_word_count(strip_tags($blog->content)) }}</h4>
                                        <p class="text-muted small mb-0">Words</p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <h4 class="text-info mb-1">{{ $blog->reading_time ?? 0 }}</h4>
                                    <p class="text-muted small mb-0">Min Read</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </form>
    </div>

<!-- New Category Modal -->
<div class="modal fade" id="newCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="text" class="form-control" id="new-category" placeholder="Category name">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="add-category">Add Category</button>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
   <script>
        document.addEventListener('DOMContentLoaded', function () {
            ClassicEditor
                .create(document.querySelector('#content'), {
                    toolbar: [
                        'heading', '|', 'bold', 'italic', 'underline', '|',
                        'bulletedList', 'numberedList', '|',
                        'link', 'blockQuote', '|',
                        'undo', 'redo'
                    ],
                    removePlugins: ['CKFinderUploadAdapter', 'CKFinder']
                })
                .then(editor => {
                    const wordCountElement = document.getElementById('word-count');
                    const readingTimeElement = document.getElementById('reading-time');

                    const updateStats = () => {
                        const html = editor.getData();
                        const text = html.replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim();
                        const wordCount = text.length > 0 ? text.split(' ').length : 0;
                        const readingTime = Math.ceil(wordCount / 200);

                        wordCountElement.textContent = wordCount;
                        readingTimeElement.textContent = readingTime;
                    };

                    editor.model.document.on('change:data', updateStats);
                    updateStats(); // Run once on load
                })
                .catch(error => {
                    console.error('Error initializing CKEditor:', error);
                });
        });
    </script>
<script>
$(document).ready(function() {
    // Initialize Summernote
    $('#content').summernote({
        height: 400,
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'underline', 'clear']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'picture', 'video']],
            ['view', ['fullscreen', 'codeview', 'help']]
        ],
        callbacks: {
            onChange: function(contents) {
                updateWordCount();
                updateSeoPreview();
                clearTimeout(window.seoAnalysisTimeout);
                window.seoAnalysisTimeout = setTimeout(performSeoAnalysis, 1000);
            }
        }
    });

    // Initialize tags input
    $('#tags').tagsinput();

    // Character counters
    function setupCharCounter(input, counter, max) {
        $(input).on('input', function() {
            const length = $(this).val().length;
            $(counter).text(length);

            if (length > max) {
                $(counter).addClass('text-danger').removeClass('text-warning');
            } else if (length > max * 0.8) {
                $(counter).addClass('text-warning').removeClass('text-danger');
            } else {
                $(counter).removeClass('text-warning text-danger');
            }
        });
    }

    setupCharCounter('#title', '#title-count', 60);
    setupCharCounter('#meta_title', '#meta-title-count', 60);
    setupCharCounter('#meta_description', '#meta-desc-count', 160);
    setupCharCounter('#excerpt', '#excerpt-count', 500);

    // Auto-generate slug from title (only if slug is empty)
    $('#title').on('input', function() {
        updateSeoPreview();
        clearTimeout(window.seoAnalysisTimeout);
        window.seoAnalysisTimeout = setTimeout(performSeoAnalysis, 1000);
    });

    // Update SEO preview when relevant fields change
    $('#title, #meta_title, #meta_description, #slug, #focus_keyword').on('input', function() {
        updateSeoPreview();
        clearTimeout(window.seoAnalysisTimeout);
        window.seoAnalysisTimeout = setTimeout(performSeoAnalysis, 1000);
    });

    function updateSeoPreview() {
        const title = $('#meta_title').val() || $('#title').val() || 'Your Blog Title';
        const description = $('#meta_description').val() || $('#excerpt').val() || 'Your meta description will appear here...';
        const slug = $('#slug').val() || 'your-blog-title';

        $('#preview-title').text(title);
        $('#preview-description').text(description);
        $('#preview-url').text(`{{ url('/') }}/${slug}`);
    }

    // Word count and reading time
    function updateWordCount() {
        const content = $('#content').summernote('code');
        const text = $('<div>').html(content).text();
        const wordCount = text.split(/\s+/).filter(word => word.length > 0).length;
        const readingTime = Math.max(1, Math.round(wordCount / 200));

        $('#word-count').text(wordCount);
        $('#reading-time').text(readingTime);

        if ($('#reading_time').val() === '') {
            $('#reading_time').val(readingTime);
        }
    }

    // Featured image preview
    $('#featured_image').change(function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#featured-img').attr('src', e.target.result);
                $('#featured-preview').show();
            };
            reader.readAsDataURL(file);
        }
    });

    // Status change handler
    $('#status').change(function() {
        if ($(this).val() === 'scheduled') {
            $('#publish-date-group').show();
            $('#published_at').prop('required', true);
        } else {
            $('#publish-date-group').hide();
            $('#published_at').prop('required', false);
        }
    });

    // Add new category
    $('#add-category').click(function() {
        const categoryName = $('#new-category').val().trim();
        if (categoryName) {
            $('#category').append(`<option value="${categoryName}" selected>${categoryName}</option>`);
            $('#newCategoryModal').modal('hide');
            $('#new-category').val('');
        }
    });

    // Auto-generate schema markup
    $('#generate-schema').click(function() {
        const title = $('#title').val();
        const description = $('#meta_description').val() || $('#excerpt').val();
        const author = '{{ auth("seo")->user()->name ?? "Admin" }}';
        const publishDate = '{{ $blog->published_at ? $blog->published_at->toISOString() : $blog->created_at->toISOString() }}';
        const modifiedDate = new Date().toISOString();

        const schema = {
            "@context": "https://schema.org",
            "@type": "BlogPosting",
            "headline": title,
            "description": description,
            "author": {
                "@type": "Person",
                "name": author
            },
            "publisher": {
                "@type": "Organization",
                "name": "{{ config('app.name') }}",
                "logo": {
                    "@type": "ImageObject",
                    "url": "{{ asset('logo.png') }}"
                }
            },
            "datePublished": publishDate,
            "dateModified": modifiedDate,
            "mainEntityOfPage": {
                "@type": "WebPage",
                "@id": "{{ url('/' . $blog->slug) }}"
            },
            "image": "{{ $blog->featured_image ? asset('storage/' . $blog->featured_image) : asset('default-blog-image.jpg') }}"
        };

        $('#schema_markup').val(JSON.stringify(schema, null, 2));
    });

    // Validate schema markup
    $('#validate-schema').click(function() {
        const schema = $('#schema_markup').val();
        if (!schema.trim()) {
            toastr.warning('Please enter schema markup to validate');
            return;
        }

        try {
            JSON.parse(schema);
            toastr.success('Schema markup is valid JSON');
        } catch (e) {
            toastr.error('Invalid JSON in schema markup: ' + e.message);
        }
    });

    // SEO Analysis
    function performSeoAnalysis() {
        const title = $('#title').val();
        const content = $('#content').summernote('code');
        const metaDesc = $('#meta_description').val();
        const focusKeyword = $('#focus_keyword').val();

        let score = 0;
        let recommendations = [];

        // Title check (20 points)
        if (title.length >= 30 && title.length <= 60) {
            score += 20;
        } else if (title.length > 0) {
            score += 10;
            recommendations.push(`Title should be 30-60 characters (currently ${title.length})`);
        } else {
            recommendations.push('Add a title for your blog post');
        }

        // Meta description check (20 points)
        if (metaDesc.length >= 120 && metaDesc.length <= 160) {
            score += 20;
        } else if (metaDesc.length > 0) {
            score += 10;
            recommendations.push(`Meta description should be 120-160 characters (currently ${metaDesc.length})`);
        } else {
            recommendations.push('Add a meta description');
        }

        // Content length check (20 points)
        const text = $('<div>').html(content).text();
        const wordCount = text.split(/\s+/).filter(word => word.length > 0).length;
        if (wordCount >= 300) {
            score += 20;
        } else if (wordCount > 0) {
            score += Math.round((wordCount / 300) * 20);
            recommendations.push(`Content should be at least 300 words (currently ${wordCount})`);
        } else {
            recommendations.push('Add content to your blog post');
        }

        // Focus keyword checks (40 points total)
        if (focusKeyword) {
            score += 10; // 10 points for having a focus keyword

            // Keyword in title (10 points)
            if (title.toLowerCase().includes(focusKeyword.toLowerCase())) {
                score += 10;
            } else {
                recommendations.push('Include focus keyword in title');
            }

            // Keyword in meta description (10 points)
            if (metaDesc.toLowerCase().includes(focusKeyword.toLowerCase())) {
                score += 10;
            } else {
                recommendations.push('Include focus keyword in meta description');
            }

            // Keyword in content (10 points)
            if (text.toLowerCase().includes(focusKeyword.toLowerCase())) {
                score += 10;
            } else {
                recommendations.push('Include focus keyword in content');
            }
        } else {
            recommendations.push('Add a focus keyword');
        }

        // Update score badge
        let badgeClass = 'bg-danger';
        if (score >= 80) badgeClass = 'bg-success';
        else if (score >= 60) badgeClass = 'bg-warning';

        $('#seo-score').removeClass('bg-secondary bg-success bg-warning bg-danger').addClass(badgeClass);
        $('#seo-score').text(`Score: ${score}%`);

        // Show recommendations
        if (recommendations.length > 0) {
            let html = '<div class="alert alert-info"><strong>SEO Recommendations:</strong><ul class="mb-0 mt-2">';
            recommendations.forEach(rec => {
                html += `<li>${rec}</li>`;
            });
            html += '</ul></div>';
            $('#seo-recommendations').html(html);
        } else {
            $('#seo-recommendations').html('<div class="alert alert-success">Great! Your blog post follows SEO best practices.</div>');
        }
    }



    // Initial setup
    updateWordCount();
    updateSeoPreview();
    performSeoAnalysis();

    // Form submission with loading state
    $('#blog-form').submit(function() {
        $('button[type="submit"]').html('<i class="bx bx-loader-alt bx-spin me-1"></i>Updating...');
        $('button[type="submit"]').prop('disabled', true);
    });
});
</script>
@endsection
