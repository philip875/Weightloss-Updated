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
                    @else
                        <span class="product-price">£{{ number_format($originalPrice, 2) }}</span>
                    @endif
                </div>
                @if($hasDiscount && $discountPercentage)
                    <span class="discount-badge">{{ $discountPercentage }}% OFF</span>
                @endif
                <a href="{{ route('products.show', $product->slug) }}" class="p-learn-more-btn secondary">Learn More</a>
            </div>
        </div>
    </div>
@endforeach
