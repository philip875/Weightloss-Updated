@extends('layouts.seo')
@section('seo-content')
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
     <div class="page-content">
        <!-- Breadcrumb -->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">SEO</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="{{ route('seo.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('seo.blogs.index') }}">Blogs</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Create New Blog</li>
                    </ol>
                </nav>
            </div>
        </div>

        <form action="{{ route('seo.blogs.store') }}" method="POST" enctype="multipart/form-data" id="blog-form">
            @csrf

            <div class="row">
                <!-- Main Content -->
                <div class="col-lg-8">
                    <!-- Basic Information -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="bx bx-edit me-2"></i>Blog Content
                            </h5>
                        </div>
                        <div class="card-body">
                            <!-- Title -->
                            <div class="mb-3">
                                <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror"
                                       id="title" name="title" value="{{ old('title') }}"
                                       placeholder="Enter blog title..." maxlength="255">
                                <div class="form-text">
                                    <span id="title-count">0</span>/60 characters (recommended for SEO)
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
                                           id="slug" name="slug" value="{{ old('slug') }}"
                                           placeholder="auto-generated-from-title">
                                </div>
                                <div class="form-text">Leave blank to auto-generate from title</div>
                                @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Content Editor -->
                         <div class="mb-3">
    <label for="content" class="form-label">Content <span class="text-danger">*</span></label>
    <textarea class="form-control @error('content') is-invalid @enderror"
              id="content" name="content" rows="15">{{ old('content') }}</textarea>
    <div class="form-text">
        Word count: <span id="word-count">0</span> |
        Reading time: <span id="reading-time">0</span> minutes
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
                                          placeholder="Brief description of the blog post...">{{ old('excerpt') }}</textarea>
                                <div class="form-text">
                                    <span id="excerpt-count">0</span>/500 characters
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
                            <div class="seo-score-badge">
                                <span class="badge bg-secondary" id="seo-score">Score: 0%</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <!-- Focus Keyword -->
                            <div class="mb-3">
                                <label for="focus_keyword" class="form-label">Focus Keyword</label>
                                <input type="text" class="form-control @error('focus_keyword') is-invalid @enderror"
                                       id="focus_keyword" name="focus_keyword" value="{{ old('focus_keyword') }}"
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
                                       id="meta_title" name="meta_title" value="{{ old('meta_title') }}"
                                       maxlength="60" placeholder="SEO optimized title for search engines">
                                <div class="form-text">
                                    <span id="meta-title-count">0</span>/60 characters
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
                                          placeholder="Compelling description for search engine results">{{ old('meta_description') }}</textarea>
                                <div class="form-text">
                                    <span id="meta-desc-count">0</span>/160 characters
                                </div>
                                @error('meta_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
<!-- Indexing Option -->
<div class="mb-3">
    <label for="is_indexed" class="form-label">Search Engine Indexing</label>
    <select class="form-select @error('is_indexed') is-invalid @enderror" id="is_indexed" name="is_indexed">
        <option value="1" {{ old('is_indexed', 1) == 1 ? 'selected' : '' }}>Index</option>
        <option value="0" {{ old('is_indexed') == '0' ? 'selected' : '' }}>Noindex</option>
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
                                       id="canonical_url" name="canonical_url" value="{{ old('canonical_url') }}"
                                       placeholder="https://example.com/blog/post-url">
                                <div class="form-text">Leave blank to use default URL</div>
                                @error('canonical_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- SEO Analysis Results -->
                            <div id="seo-analysis" class="mt-4" style="display: none;">
                                <h6>SEO Analysis</h6>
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
                                               id="og_title" name="og_title" value="{{ old('og_title') }}"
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
                                          placeholder="Facebook share description">{{ old('og_description') }}</textarea>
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
                                               id="twitter_title" name="twitter_title" value="{{ old('twitter_title') }}"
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
                                                  placeholder="Twitter share description">{{ old('twitter_description') }}</textarea>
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
                                          placeholder='{"@context": "https://schema.org", "@type": "BlogPosting", ...}'>{{ old('schema_markup') }}</textarea>
                                <div class="form-text">Add structured data markup for rich snippets</div>
                                @error('schema_markup')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="button" class="btn btn-outline-secondary btn-sm" id="generate-schema">
                                <i class="bx bx-magic-wand me-1"></i>Auto Generate Schema
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Publish -->
                    <div class="card">
                        <div class="card-header">
                            <h6 class="card-title mb-0">
                                <i class="bx bx-send me-2"></i>Publish
                            </h6>
                        </div>
                        <div class="card-body">
                            <!-- Status -->
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                                    <option value="draft" {{ old('status', 'draft') == 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Publish Now</option>
                                    <option value="scheduled" {{ old('status') == 'scheduled' ? 'selected' : '' }}>Schedule</option>
                                </select>
                                @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Publish Date -->
                            <div class="mb-3" id="publish-date-group" style="display: none;">
                                <label for="published_at" class="form-label">Publish Date</label>
                                <input type="datetime-local" class="form-control @error('published_at') is-invalid @enderror"
                                       id="published_at" name="published_at" value="{{ old('published_at') }}">
                                @error('published_at')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Reading Time -->
                            <div class="mb-3 d-none">
                                <label for="reading_time" class="form-label">Reading Time (minutes)</label>
                                <input type="number" class="form-control @error('reading_time') is-invalid @enderror"
                                       id="reading_time" name="reading_time" value="{{ old('reading_time') }}"
                                       min="1" placeholder="Auto-calculated">
                                <div class="form-text">Leave blank for auto-calculation</div>
                                @error('reading_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bx bx-save me-1"></i>Create Blog
                                </button>
                                <a href="{{ route('seo.blogs.index') }}" class="btn btn-outline-secondary">
                                    <i class="bx bx-x me-1"></i>Cancel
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
                            <div class="mb-3">
                                <input type="file" class="form-control @error('featured_image') is-invalid @enderror"
                                       id="featured_image" name="featured_image" accept="image/*">
                                <div class="form-text">Recommended: 1200x800px, Max: 2MB</div>
                                @error('featured_image')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div id="featured-preview" class="text-center" style="display: none;">
                                <img id="featured-img" src="" alt="Preview" class="img-fluid rounded" style="max-height: 200px;">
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
                                        <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>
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
                            <div class="mb-3">
                                <label for="tags" class="form-label">Tags</label>
                                <input type="text" class="form-control @error('tags') is-invalid @enderror"
                                       id="tags" name="tags" value="{{ old('tags') }}"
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
                                    {{ url('/blog/your-blog-title') }}
                                </div>
                                <h6 class="google-title text-primary mb-1" id="preview-title">
                                    Your Blog Title
                                </h6>
                                <p class="google-description text-muted small mb-0" id="preview-description">
                                    Your meta description will appear here...
                                </p>
                            </div>
                        </div>
                    </div>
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
                $(counter).addClass('text-danger');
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

    // Auto-generate slug from title
    $('#title').on('input', function() {
        if ($('#slug').val() === '') {
            const slug = $(this).val()
                .toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-')
                .trim('-');
            $('#slug').val(slug);
        }
        updateSeoPreview();
    });

    // Auto-fill meta fields
    $('#title, #meta_title, #meta_description, #slug').on('input', updateSeoPreview);

    function updateSeoPreview() {
        const title = $('#meta_title').val() || $('#title').val() || 'Your Blog Title';
        const description = $('#meta_description').val() || $('#excerpt').val() || 'Your meta description will appear here...';
        const slug = $('#slug').val() || 'your-blog-title';

        $('#preview-title').text(title);
        $('#preview-description').text(description);
        $('#preview-url').text(`{{ url('/blog') }}/${slug}`);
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
                "name": "{{ config('app.name') }}"
            },
            "datePublished": new Date().toISOString(),
            "mainEntityOfPage": {
                "@type": "WebPage",
                "@id": window.location.origin + "/" + ($('#slug').val() || 'blog-post')
            }
        };

        $('#schema_markup').val(JSON.stringify(schema, null, 2));
    });

    // SEO Analysis (simulated)
    function performSeoAnalysis() {
        const title = $('#title').val();
        const content = $('#content').summernote('code');
        const metaDesc = $('#meta_description').val();
        const focusKeyword = $('#focus_keyword').val();

        let score = 0;
        let recommendations = [];

        // Title check
        if (title.length >= 30 && title.length <= 60) {
            score += 20;
        } else {
            recommendations.push('Title should be 30-60 characters long');
        }

        // Meta description check
        if (metaDesc.length >= 120 && metaDesc.length <= 160) {
            score += 20;
        } else {
            recommendations.push('Meta description should be 120-160 characters');
        }

        // Content length check
        const wordCount = $('<div>').html(content).text().split(/\s+/).length;
        if (wordCount >= 300) {
            score += 20;
        } else {
            recommendations.push('Content should be at least 300 words');
        }

        // Focus keyword check
        if (focusKeyword) {
            score += 20;
            if (title.toLowerCase().includes(focusKeyword.toLowerCase())) {
                score += 10;
            } else {
                recommendations.push('Include focus keyword in title');
            }
            if (content.toLowerCase().includes(focusKeyword.toLowerCase())) {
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
            let html = '<div class="alert alert-info"><ul class="mb-0">';
            recommendations.forEach(rec => {
                html += `<li>${rec}</li>`;
            });
            html += '</ul></div>';
            $('#seo-recommendations').html(html);
            $('#seo-analysis').show();
        } else {
            $('#seo-analysis').hide();
        }
    }

    // Trigger SEO analysis on input
    $('#title, #meta_description, #focus_keyword').on('input', function() {
        clearTimeout(window.seoAnalysisTimeout);
        window.seoAnalysisTimeout = setTimeout(performSeoAnalysis, 1000);
    });

    $('#content').summernote({
        callbacks: {
            onChange: function() {
                clearTimeout(window.seoAnalysisTimeout);
                window.seoAnalysisTimeout = setTimeout(performSeoAnalysis, 1000);
                updateWordCount();
                updateSeoPreview();
            }
        }
    });

    // Initial updates
    updateWordCount();
    updateSeoPreview();
    performSeoAnalysis();
});
</script>
 @endsection
