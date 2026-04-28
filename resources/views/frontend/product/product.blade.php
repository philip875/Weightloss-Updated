@extends('layouts.ecommerce')
@section('content')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-..." crossorigin="anonymous"></script>
<section class="products-section">
    <div class="py-4 container-fluid">
        <div class="row">
            <!-- Sidebar with Categories -->
            <div class="mb-4 col-md-3">
                <div class="categories-sidebar">
                    <div class="categories-header">Categories</div>

                    @foreach($categories as $parent)
                        @php
                            $children = $parent->children;
                        @endphp
                        <div class="category-section">
                            <div class="category-header bg-light d-flex align-items-center justify-content-between">
                                <h6 class="mb-0">
                                    <i class="bi bi-chevron-down icon me-1"></i> {{ $parent->name }}
                                </h6>
                                @if($children->isNotEmpty())
                                @endif
                            </div>

                            <div class="category-items">
                                {{-- Parent category as filterable item --}}
                                <div class="category-item"
                                     data-category-id="{{ $parent->id }}"
                                     data-category="{{ Str::slug($parent->name) }}">
                                    {{ $parent->name }}
                                </div>

                                {{-- Child categories --}}
                                @if($children->isNotEmpty())
                                    @foreach($children as $child)
                                        <div class="category-item"
                                             data-category-id="{{ $child->id }}"
                                             data-category="{{ Str::slug($child->name) }}">
                                            {{ $child->name }}
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <!-- Main Content -->
            <div class="col-md-9">
                <!-- Filters Section -->
                <div class="mb-4 filter-section">
                    <div class="flex-wrap d-flex align-items-center">
                        <div class="mb-2 me-3 mb-md-0">Sort by:</div>
                        <div class="filter-options">
                             <div class="dropdown d-inline-block me-2 ">
                                <button class="filter-btn dropdown-toggle" type="button" id="alphabeticalDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                    Alphabetically
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="alphabeticalDropdown">
                                    <li><a class="dropdown-item" href="#" data-sort="az">A - Z</a></li>
                                    <li><a class="dropdown-item" href="#" data-sort="za">Z - A</a></li>
                                </ul>
                            </div>
                            <div class="dropdown d-inline-block me-2 ">
                                <button class="filter-btn dropdown-toggle" type="button" id="priceDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                    Price
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="priceDropdown">
                                    <li><a class="dropdown-item" href="#" data-sort="price-low">Low To High</a></li>
                                    <li><a class="dropdown-item" href="#" data-sort="price-high">High To Low</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Active Filters Section -->
                    <div class="mt-2 active-filters d-flex align-items-center" id="activeFilters">
                        <!-- Active filters will be dynamically added here -->
                    </div>
                </div>

         <!-- Products Grid -->
<div class="p-4 row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4" id="productsContainer">
    @foreach($products as $product)
        @php
            $hasDiscount = $product->hasDiscount();
            $originalPrice = $product->price;
            $discountedPrice = $product->discounted_price;
            $discountPercentage = $product->discount_percentage;
            $category = $product->category->name ?? 'Supplements';
            $productImage = $product->getMainImageAttribute()
                                ? asset('storage/' . $product->getMainImageAttribute()->filepath)
                                : asset('images/default-product.jpg');
        @endphp

        <div class="col product-item"
             data-name="{{ $product->title }}"
             data-price="{{ $originalPrice }}"
             data-date="{{ $product->created_at->format('Y-m-d') }}"
             data-category="{{ strtolower($category) }}">
            <div class="product-card">
                <img src="{{ $productImage }}" alt="product-image" class="product-img">

                <div class="product-details">
                    <div class="product-category">{{ $category }}</div>
                    <h3 class="product-title">{{ $product->title }}</h3>

                    <div class="product-price">
    @if($hasDiscount && $discountedPrice < $originalPrice)
        <span class="original-price text-muted" style="text-decoration: line-through;">
            £{{ number_format($originalPrice, 2) }}
        </span>
        <span class="discounted-price text-danger">
            £{{ number_format($discountedPrice, 2) }}
        </span>
    @elseif($product->cut_price)
     <span  style="text-decoration: line-through;">
            £{{ number_format($product->cut_price, 2) }}
        </span>&nbsp;&nbsp;&nbsp;


        <span class="current-price ">
            £{{ number_format($originalPrice, 2) }}
        </span>

    @else
        <span class="product-price">£{{ number_format($originalPrice, 2) }}</span>
    @endif
</div>


                    <!-- Discount Badge (Optional) -->
                    @if($hasDiscount && $discountPercentage)
                        <span class="discount-badge">{{ $discountPercentage }}% OFF</span>
                    @endif

                    <a href="{{ route('products.show', $product->slug) }}" class="p-learn-more-btn secondary">Learn More</a>
                </div>
            </div>
        </div>
    @endforeach
</div>


                <!-- No Products Found Message (Hidden by Default) -->
                <div class="text-center no-products-message" id="noProductsMessage" style="display: none;">
                    <h4>Products Not Found in This Category</h4>
                    <p>Please try a different category or clear the filters to view all products.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Wrapper with background color -->
<div class="p-4 gradient-line-wrapper" style="background-color: #F8F9FA;">
    <div class="mx-auto custom-gradient-line"></div>
  </div>

<!-- Articles Section -->
<section class="articles-section" id="article-section">
    <div class="container">
        <h2 class="section-title">Recent Articles</h2>
        <div class="row">
            @foreach($recentArticles->take(3) as $article)
                <div class="mb-4 col-md-6 col-lg-4">
                    <div class="article-card">
                        <span class="article-tag">{{ $article['category'] ?? 'MEDICAL THERAPY' }}</span>

                        @if(isset($article['featured_image']) && $article['featured_image'])
                            @if($article['is_dynamic'] ?? false)
                                {{-- Dynamic article from database --}}
                                <img src="{{ asset('storage/' . $article['featured_image']) }}"
                                     alt="{{ $article['title'] }}"
                                     class="article-img">
                            @else
                                {{-- Static article --}}
                                <img src="{{ asset($article['featured_image']) }}"
                                     alt="{{ $article['title'] }}"
                                     class="article-img">
                            @endif
                        @else
                            <img src="{{ asset('front-end/assets/imgs/blog/consultant 1.png') }}"
                                 alt="{{ $article['title'] }}"
                                 class="article-img">
                        @endif

                        <div class="article-body">
                            <h5 class="article-title">{{ $article['title'] }}</h5>

                            @if(isset($article['excerpt']) && $article['excerpt'])
                                <p class="article-excerpt">{{ Str::limit($article['excerpt'], 100) }}</p>
                            @endif

                            <div class="mb-3 article-meta">
                                @if(isset($article['created_at']))
                                    <span class="text-muted small">
                                        <i class="far fa-calendar-alt me-1"></i>
                                        @if(is_object($article['created_at']))
                                            {{ $article['created_at']->format('M d, Y') }}
                                        @else
                                            {{ date('M d, Y', strtotime($article['created_at'])) }}
                                        @endif
                                    </span>
                                @endif

                                @if(isset($article['reading_time']) && $article['reading_time'])
                                    <span class="text-muted small ms-3">
                                        <i class="far fa-clock me-1"></i>
                                        {{ $article['reading_time'] }} min read
                                    </span>
                                @endif
                            </div>

                            <a href="{{ route('blog.show', $article['slug']) }}" class="read-more">
                                READ MORE <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- View All Articles Button -->
        <div class="mt-4 text-center d-none">
            <a href="{{ url('/') }}#article-section" class="px-4 py-2 btn btn-outline-primary">
                View All Articles <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

    </div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.category-header').forEach(header => {
                header.addEventListener('click', function() {
                    const items = this.nextElementSibling;
                    const isVisible = items.style.display !== 'none';

                    if (isVisible) {
                        items.style.display = 'none';
                        this.classList.add('collapsed');
                    } else {
                        items.style.display = 'block';
                        this.classList.remove('collapsed');
                    }
                });
            });
        const categoryItems = document.querySelectorAll('.category-item');
        const productsContainer = document.getElementById('productsContainer');
        const noProductsMessage = document.getElementById('noProductsMessage');
        const activeFiltersContainer = document.getElementById('activeFilters');
        let currentCategory = null;

        // Store the default state of the products (initial HTML)
        const defaultProductsHTML = productsContainer.innerHTML;

        // Function to update the active filters display
        function updateActiveFilters() {
            activeFiltersContainer.innerHTML = '';
            if (currentCategory) {
                const filterTag = document.createElement('span');
                filterTag.classList.add('filter-badge');
                filterTag.innerHTML = `
                    ${currentCategory.name}
                    <span class="remove-filter" data-category-id="${currentCategory.id}">&times;</span>
                `;
                activeFiltersContainer.appendChild(filterTag);

                // Add event listener to remove filter
                filterTag.querySelector('.remove-filter').addEventListener('click', function () {
                    currentCategory = null;
                    productsContainer.innerHTML = defaultProductsHTML;
                    noProductsMessage.style.display = 'none';
                    updateActiveFilters();
                });
            }
        }

        // Handle category filter click
        categoryItems.forEach(item => {
            item.addEventListener('click', function () {
                const categoryId = this.dataset.categoryId;
                const categoryName = this.textContent.trim();

                // Update current category
                currentCategory = { id: categoryId, name: categoryName };

                // Fetch products for the selected category
                fetch(`/products-by-category?category_id=${categoryId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.html && data.html.trim() !== '') {
                            // Products found, display them
                            productsContainer.innerHTML = data.html;
                            noProductsMessage.style.display = 'none';
                        } else {
                            // No products found, show message
                            productsContainer.innerHTML = '';
                            noProductsMessage.style.display = 'block';
                        }
                        updateActiveFilters();
                    })
                    .catch(error => {
                        console.error('Error fetching products:', error);
                        productsContainer.innerHTML = '';
                        noProductsMessage.style.display = 'block';
                        updateActiveFilters();
                    });
            });
        });
    });

    // Product Filtering and Sorting Script
document.addEventListener('DOMContentLoaded', function() {
    // Initialize products container and filter elements
    const productsContainer = document.getElementById('productsContainer');
    const activeFiltersContainer = document.getElementById('activeFilters');
    let productItems = Array.from(document.querySelectorAll('.product-item'));
    let activeFilters = [];

    // Event listeners for sorting options
    document.querySelectorAll('[data-sort]').forEach(option => {
        option.addEventListener('click', function(e) {
            e.preventDefault();
            const sortType = this.getAttribute('data-sort');
            sortProducts(sortType);
            updateActiveFilters('sort', getSortLabel(sortType));
        });
    });

    // Function to sort products
    function sortProducts(sortType) {
        productItems.sort((a, b) => {
            switch(sortType) {
                case 'az':
                    return a.getAttribute('data-name').localeCompare(b.getAttribute('data-name'));
                case 'za':
                    return b.getAttribute('data-name').localeCompare(a.getAttribute('data-name'));
                case 'price-low':
                    return parseFloat(a.getAttribute('data-price')) - parseFloat(b.getAttribute('data-price'));
                case 'price-high':
                    return parseFloat(b.getAttribute('data-price')) - parseFloat(a.getAttribute('data-price'));
                case 'newest':
                    return new Date(b.getAttribute('data-date')) - new Date(a.getAttribute('data-date'));
                case 'oldest':
                    return new Date(a.getAttribute('data-date')) - new Date(b.getAttribute('data-date'));
                default:
                    return 0;
            }
        });

        // Reappend sorted items
        productItems.forEach(item => {
            productsContainer.appendChild(item);
        });
    }

    // Function to get readable label for sort options
    function getSortLabel(sortType) {
        const labels = {
            'az': 'A to Z',
            'za': 'Z to A',
            'price-low': 'Price: Low to High',
            'price-high': 'Price: High to Low',
            'newest': 'Newest First',
            'oldest': 'Oldest First'
        };
        return labels[sortType] || 'Unknown';
    }

    // Function to update active filters display
    function updateActiveFilters(type, value) {
        // Remove existing filter of the same type
        activeFilters = activeFilters.filter(filter => filter.type !== type);

        // Add new filter
        activeFilters.push({ type, value });

        // Update active filters UI
        renderActiveFilters();
    }

    // Function to render active filters
    function renderActiveFilters() {
        activeFiltersContainer.innerHTML = '';

        if (activeFilters.length > 0) {
            const filtersLabel = document.createElement('div');
            filtersLabel.classList.add('me-2');
            filtersLabel.textContent = 'Active Filters:';
            activeFiltersContainer.appendChild(filtersLabel);
        }

        activeFilters.forEach(filter => {
            const filterBadge = document.createElement('div');
            filterBadge.classList.add('filter-badge', 'me-2');
            filterBadge.innerHTML = `
                ${filter.value}
                <span class="filter-remove" data-type="${filter.type}">×</span>
            `;
            activeFiltersContainer.appendChild(filterBadge);
        });

        // Add event listeners to remove buttons
        document.querySelectorAll('.filter-remove').forEach(btn => {
            btn.addEventListener('click', function() {
                const filterType = this.getAttribute('data-type');
                removeFilter(filterType);
            });
        });
    }

    // Function to remove a filter
    function removeFilter(type) {
        activeFilters = activeFilters.filter(filter => filter.type !== type);
        renderActiveFilters();
        applyAllFilters();
    }

    // Function to apply all current filters
    function applyAllFilters() {
        // First, show all products
        productItems.forEach(item => {
            item.style.display = 'block';
        });

        // Then, apply each filter in sequence
        activeFilters.forEach(filter => {
            if (filter.type === 'sort') {
                // Find the sort value from the filter value
                const sortType = getSortTypeFromLabel(filter.value);
                if (sortType) {
                    sortProducts(sortType);
                }
            } else if (filter.type === 'category') {
                // Example of category filtering
                productItems.forEach(item => {
                    if (item.getAttribute('data-category') !== filter.value.toLowerCase()) {
                        item.style.display = 'none';
                    }
                });
            }
            // Add other filter types as needed
        });
    }

    // Helper function to get sort type from label
    function getSortTypeFromLabel(label) {
        const reversedLabels = {
            'A to Z': 'az',
            'Z to A': 'za',
            'Price: Low to High': 'price-low',
            'Price: High to Low': 'price-high',
            'Newest First': 'newest',
            'Oldest First': 'oldest'
        };
        return reversedLabels[label] || null;
    }

    // Load products dynamically (example function)
    function loadProducts(url) {
        fetch(url)
            .then(response => response.json())
            .then(data => {
                renderProducts(data.products);
                // Refresh product items array after loading
                productItems = Array.from(document.querySelectorAll('.product-item'));
            })
            .catch(error => console.error('Error loading products:', error));
    }

    // Render products from data
    function renderProducts(products) {
        productsContainer.innerHTML = '';

        products.forEach(product => {
            const hasDiscount = product.hasDiscount;
            const originalPrice = product.price;
            const discountedPrice = product.discounted_price;
            const discountPercentage = product.discount_percentage;
            const category = product.category?.name || 'Supplements';
            const productImage = product.mainImage || 'images/default-product.jpg';

            const productElement = document.createElement('div');
            productElement.className = 'col product-item';
            productElement.setAttribute('data-name', product.title);
            productElement.setAttribute('data-price', originalPrice);
            productElement.setAttribute('data-date', product.created_at);
            productElement.setAttribute('data-category', category.toLowerCase());

            productElement.innerHTML = `
                <div class="product-card">
                    <img src="${productImage}" alt="product-image" class="product-img">
                    <div class="product-details">
                        <div class="product-category">${category}</div>
                        <h3 class="product-title">${product.title}</h3>
                        <div class="product-price">
                            ${hasDiscount && discountedPrice < originalPrice ?
                                `<span class="original-price text-muted" style="text-decoration: line-through;">
                                    £${parseFloat(originalPrice).toFixed(2)}
                                </span>
                                <span class="discounted-price text-danger">
                                    £${parseFloat(discountedPrice).toFixed(2)}
                                </span>` :
                                `<span class="product-price">£${parseFloat(originalPrice).toFixed(2)}</span>`
                            }
                        </div>
                        ${hasDiscount && discountPercentage ?
                            `<span class="discount-badge">${discountPercentage}% OFF</span>` : ''
                        }
                        <a href="/products/${product.slug}" class="p-learn-more-btn secondary">Learn More</a>
                    </div>
                </div>
            `;

            productsContainer.appendChild(productElement);
        });
    }

    // Initialize with default sorting
    sortProducts('az');

    // Example API endpoint - replace with your actual endpoint
    // loadProducts('/api/products');

    // For testing, you can uncomment the following to simulate a category filter
    // updateActiveFilters('category', 'Supplements');
});


</script>
@endsection
