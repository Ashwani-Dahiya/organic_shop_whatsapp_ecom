@extends('layouts.app')

@section('title', config('shop.name') . ' - Pure Atta, Bajra, Desi Ghee & Cold-Pressed Oil')

@section('content')

<!-- Hero Banner Carousel -->
<section class="eco-hero-section">
    <div id="ecoHeroCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#ecoHeroCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#ecoHeroCarousel" data-bs-slide-to="1"></button>
        </div>

        <div class="carousel-inner">
            <!-- Slide 1 -->
            <div class="carousel-item active">
                <div class="eco-hero-slide eco-hero-slide-1">
                    <div class="container">
                        <div class="row align-items-center g-4">
                            <div class="col-lg-6">
                                <span class="badge eco-pill-badge mb-3">100% Farm Fresh &amp; Unadulterated</span>
                                <h1 class="eco-hero-title mb-3">Shudh Chakki Atta, Bajra &amp; A2 Desi Ghee</h1>
                                <p class="eco-hero-desc mb-4">
                                    Freshly ground on order in 500 g, 1 kg, 2 kg, 5 kg &amp; 1 ltr packs. Add to cart and confirm your order directly on WhatsApp in seconds.
                                </p>
                                <div class="d-flex flex-wrap gap-3">
                                    <a href="{{ route('products.index') }}" class="btn eco-btn-accent btn-lg px-4">
                                        Shop Now <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                    <a href="{{ route('about') }}" class="btn btn-outline-light btn-lg px-4">
                                        Our Purity Promise
                                    </a>
                                </div>
                            </div>
                            <div class="col-lg-6 text-center">
                                <img src="https://placehold.co/640x420/F5EFE6/2E6F40?text=Pure+Atta+%26+Desi+Ghee" alt="Pure Atta and Desi Ghee" class="img-fluid rounded-4 shadow-lg eco-hero-img">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="carousel-item">
                <div class="eco-hero-slide eco-hero-slide-2">
                    <div class="container">
                        <div class="row align-items-center g-4">
                            <div class="col-lg-6">
                                <span class="badge eco-pill-badge mb-3">Wood-Pressed Lakdi Ghani</span>
                                <h2 class="eco-hero-title mb-3">Kachi Ghani Mustard Oil &amp; Pure Spices</h2>
                                <p class="eco-hero-desc mb-4">
                                    Zero chemicals, zero heat refining. Authentic aroma and traditional nutrition delivered right to your doorstep.
                                </p>
                                <div class="d-flex flex-wrap gap-3">
                                    <a href="{{ route('products.index', ['unit' => 'ltr']) }}" class="btn eco-btn-accent btn-lg px-4">
                                        Explore Oils &amp; Ghee
                                    </a>
                                    <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg px-4">
                                        Bulk Inquiry
                                    </a>
                                </div>
                            </div>
                            <div class="col-lg-6 text-center">
                                <img src="https://placehold.co/640x420/FFF7E6/B8860B?text=Kachi+Ghani+Oil+%26+Spices" alt="Cold Pressed Oils" class="img-fluid rounded-4 shadow-lg eco-hero-img">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#ecoHeroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#ecoHeroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</section>

<!-- Trust Highlights Bar -->
<section class="py-4 bg-white border-bottom">
    <div class="container">
        <div class="row g-3 text-center text-md-start">
            <div class="col-6 col-lg-3">
                <div class="eco-trust-box">
                    <i class="bi bi-patch-check-fill eco-trust-icon"></i>
                    <div>
                        <h6 class="fw-bold mb-0">100% Pure &amp; Natural</h6>
                        <small class="text-muted">No preservatives added</small>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="eco-trust-box">
                    <i class="bi bi-box-seam-fill eco-trust-icon"></i>
                    <div>
                        <h6 class="fw-bold mb-0">Multiple Pack Sizes</h6>
                        <small class="text-muted">500 g, 1 kg, 2 kg, 5 kg &amp; ltr</small>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="eco-trust-box">
                    <i class="bi bi-whatsapp eco-trust-icon text-success"></i>
                    <div>
                        <h6 class="fw-bold mb-0">WhatsApp Checkout</h6>
                        <small class="text-muted">Instant direct order confirmation</small>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="eco-trust-box">
                    <i class="bi bi-truck eco-trust-icon"></i>
                    <div>
                        <h6 class="fw-bold mb-0">Fast Home Delivery</h6>
                        <small class="text-muted">Fresh stock every week</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Shop By Category -->
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="eco-section-kicker">Explore Categories</span>
                <h2 class="eco-section-title mb-0">Shop By Category</h2>
            </div>
            <a href="{{ route('products.index') }}" class="btn eco-btn-outline btn-sm">View All</a>
        </div>

        <div class="row g-3 g-md-4">
            @foreach($categories as $category)
                <div class="col-6 col-md-4 col-lg">
                    <a href="{{ route('products.category', $category->slug) }}" class="eco-category-card text-decoration-none">
                        <div class="eco-category-img-wrap">
                            <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="img-fluid">
                        </div>
                        <div class="p-3 text-center">
                            <h6 class="fw-bold text-dark mb-1">{{ $category->name }}</h6>
                            <small class="text-muted">{{ $category->products_count }} Products</small>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="eco-section-kicker">Customer Favourites</span>
                <h2 class="eco-section-title mb-0">Best Selling Products</h2>
            </div>
            <a href="{{ route('products.index') }}" class="btn eco-btn-outline btn-sm">See All Products</a>
        </div>

        <div class="row g-3 g-md-4">
            @foreach($featuredProducts as $product)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="eco-product-card h-100 d-flex flex-column">
                        <div class="eco-product-img-wrap position-relative">
                            @if($product->discount_percent > 0)
                                <span class="eco-discount-badge">{{ $product->discount_percent }}% OFF</span>
                            @endif
                            <span class="eco-weight-badge">{{ $product->formatted_packing }}</span>
                            <a href="{{ route('products.details', $product->slug) }}">
                                <img src="{{ $product->thumbnail_url }}" alt="{{ $product->name }}" class="img-fluid eco-product-img">
                            </a>
                        </div>

                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <small class="text-success fw-semibold mb-1">{{ $product->category->name ?? 'Grocery' }}</small>
                            <h6 class="eco-product-title mb-2">
                                <a href="{{ route('products.details', $product->slug) }}" class="text-dark text-decoration-none">
                                    {{ $product->name }}
                                </a>
                            </h6>

                            <div class="mt-auto">
                                <div class="d-flex align-items-baseline gap-2 mb-3">
                                    <span class="eco-price-sale">₹{{ number_format($product->sale_price, 0) }}</span>
                                    @if($product->mrp_price > $product->sale_price)
                                        <span class="eco-price-mrp">₹{{ number_format($product->mrp_price, 0) }}</span>
                                    @endif
                                </div>

                                @auth
                                    <form action="{{ route('cart.add') }}" method="POST" class="js-add-to-cart-form">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn eco-btn-primary w-100 btn-sm">
                                            <i class="bi bi-bag-plus me-1"></i>Add to Cart
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}" class="btn eco-btn-outline w-100 btn-sm">
                                        <i class="bi bi-lock me-1"></i>Login to Add
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Promo Banner -->
<section class="py-5">
    <div class="container">
        <div class="eco-promo-banner rounded-4 p-4 p-md-5 text-white">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="badge bg-warning text-dark mb-2">Easy WhatsApp Ordering</span>
                    <h2 class="fw-bold mb-2">Want Monthly Kitchen Ration in Bulk?</h2>
                    <p class="mb-0 opacity-75">
                        Add your Atta (5 kg), Bajra (2 kg), A2 Desi Ghee (1 ltr), and Mustard Oil (1 ltr) to cart and place your order directly on WhatsApp with one click.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('products.index') }}" class="btn eco-btn-accent btn-lg px-4">
                        Start Shopping <i class="bi bi-cart-check ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
