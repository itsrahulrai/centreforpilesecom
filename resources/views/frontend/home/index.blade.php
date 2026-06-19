@extends('layouts.app')
@section('title', setting('site_name', 'Sanni Cad Cam'))

@section('content')

    {{-- Hero Slider --}}
    @if ($banners->count())

        <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">

            {{-- Indicators --}}
            <div class="carousel-indicators">
                @foreach ($banners as $i => $banner)
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $i }}"
                        class="{{ $i === 0 ? 'active' : '' }}">
                    </button>
                @endforeach
            </div>

            {{-- Slides --}}
            <div class="carousel-inner">

                @foreach ($banners as $i => $banner)
                    <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">

                        @if ($banner->link)
                            <a href="{{ $banner->link }}">
                        @endif

                        {{-- Desktop Image --}}
                        <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}"
                            class="w-100 d-none d-md-block hero-banner-img">

                        {{-- Mobile Image --}}
                        <img src="{{ $banner->mobile_image ? asset('public/storage/' . $banner->mobile_image) : $banner->image_url }}"
                            alt="{{ $banner->title }}" class="w-100 d-block d-md-none hero-banner-mobile-img">

                        @if ($banner->link)
                            </a>
                        @endif

                    </div>
                @endforeach

            </div>

            {{-- Controls --}}
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">

                <span class="carousel-control-prev-icon"></span>
            </button>

            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">

                <span class="carousel-control-next-icon"></span>
            </button>

        </div>
    @else
        {{-- Default Banner --}}
        <div class="hero-default-banner">

            {{-- Desktop --}}
            <img src="{{ base_public_url('assets/img/dummy.png') }}" alt="Banner"
                class="w-100 d-none d-md-block hero-banner-img">

            {{-- Mobile --}}
            <img src="{{ base_public_url('assets/img/dummy.png') }}" alt="Banner"
                class="w-100 d-block d-md-none hero-banner-mobile-img">

        </div>

    @endif



    {{-- Featured Categories --}}
    @if ($featuredCategories->count())

        <section class="simple-premium-category py-5">

            <div class="container">

                <div class="section-header text-center mb-5">

                    <span class="category-mini-title">
                        Explore Collections
                    </span>

                    <h2 class="category-main-title">
                        Shop By Category
                    </h2>

                </div>

                <div class="row g-4 justify-content-center">

                    @foreach ($featuredCategories as $cat)
                        <div class="col-xl-3 col-lg-4 col-md-6 col-6">

                            <a href="{{ route('shop.category', $cat->slug) }}"
                                class="simple-category-card text-decoration-none">

                                <div class="simple-category-image">

                                    @if ($cat->image)
                                        <img src="{{ $cat->image_url }}" alt="{{ $cat->name }}">
                                    @else
                                        <img src="{{ base_public_url('assets/img/no-category.jpg') }}" alt="{{ $cat->name }}">
                                    @endif

                                </div>


                                <div class="simple-category-content">

                                    <h5>
                                        {{ $cat->name }}
                                    </h5>

                                    {{-- <span>
                                        {{ rand(10, 40) }} Products
                                    </span> --}}

                                </div>

                            </a>

                        </div>
                    @endforeach

                </div>

            </div>

        </section>

    @endif




    {{-- Trending Products --}}
    @if ($trendingProducts->count())
        <section class="py-5">
            <div class="container">
                <div class="section-header text-center mb-5">
                    <span class="category-mini-title">
                        Trusted Healthcare
                    </span>
                    <h2 class="category-main-title">
                        Popular Medicines
                    </h2>
                    <p>Top-selling medicines and wellness essentials.</p>
                </div>

                <div class="row g-3">
                    @foreach ($trendingProducts as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>
                <div class="text-center mt-4">
                    <a href="{{ route('shop') }}" class="btn btn-outline-pink px-4">View All Products</a>
                </div>
            </div>
        </section>
    @endif
   
    {{-- Flash Sale --}}
    @if ($saleProducts->count())
        <section class="py-5" style="
                    background:
                    radial-gradient(circle at top right, rgba(255,255,255,.08), transparent 25%),
                    linear-gradient(135deg, #0B3C49 0%, #0E5A68 40%, #0A9396 100%);
                    ">
            <div class="container"> 
                <div class="section-header" style="color:#fff;">
                    <span
                        style="background:rgba(255,255,255,.15);color:#fff;padding:5px 14px;border-radius:20px;font-size:.78rem;font-weight:600;display:inline-block;margin-bottom:10px;">
                        Recommended</span>
                    <h2 style="color:#fff;">Daily Care</h2>
                    <p style="color:rgba(255,255,255,.7);"> Carefully selected products for your daily wellness.</p>
                </div>
                <div class="row g-3">
                    @foreach ($saleProducts as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- New Arrivals --}}
    @if ($newArrivals->count())
        <section class="py-5" style="background:#f8f9fa;">
            <div class="container">
                <div class="section-header text-center mb-5">
                    <span class="category-mini-title">
                        Latest Collection
                    </span>
                    <h2 class="category-main-title">
                         New Arrivals
                    </h2>
                    <p>Newly added medicines and healthcare essentials.</p>
                </div>

                <div class="row g-3">
                    @foreach ($newArrivals as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Best Sellers --}}
    @if ($bestSellers->count())
        <section class="py-5">
            <div class="container">
                <div class="section-header text-center mb-5">
                    <span class="category-mini-title">
                          Customer Favorites
                    </span>
                    <h2 class="category-main-title">
                        Best Sellers
                    </h2>
                    <p>Most trusted and frequently purchased products.</p>
                </div>


                <div class="row g-3">
                    @foreach ($bestSellers as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Testimonials --}}
    {{-- @if ($testimonials->count())
        <section class="py-5" style="background:#f8f9fa;">
            <div class="container">
                <div class="section-header">
                    <span class="badge-label">💬 Reviews</span>
                    <h2>What Our Customers Say</h2>
                </div>
                <div class="row g-3">
                    @foreach ($testimonials as $t)
                    <div class="col-md-4">
                        <div class="p-4" style="background:#fff;border-radius:14px;border:1px solid #e9ecef;height:100%;">
                            <div class="text-warning mb-3">
                                @for ($i = 0; $i < 5; $i++)
                                <i class="bi bi-star{{ $i < $t->rating ? '-fill' : '' }}"></i>
                                @endfor
                            </div>
                            <p style="font-size:.9rem;color:#555;line-height:1.7;">"{{ $t->message }}"</p>
                            <div class="d-flex align-items-center gap-3 mt-3">
                                <img src="{{ $t->avatar_url }}" style="width:44px;height:44px;border-radius:50%;object-fit:cover;" alt="{{ $t->name }}">
                                <div>
                                    <div style="font-weight:700;font-size:.88rem;">{{ $t->name }}</div>
                                    <div style="font-size:.78rem;color:#6c757d;">{{ $t->designation }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif --}}

    {{-- Latest Blog --}}
    @if ($latestBlogs->count())
        <section class="py-5">
            <div class="container">
                <div class="section-header">
                    <span class="badge-label">📖 Blog</span>
                    <h2>Latest Industry Updates</h2>
                </div>
                <div class="row g-3">
                    @foreach ($latestBlogs as $blog)
                        <div class="col-md-4">
                            <a href="{{ route('blog.show', $blog->slug) }}" class="text-decoration-none">
                                <div style="border-radius:14px;overflow:hidden;border:1px solid #e9ecef;transition:all .25s;"
                                    onmouseover="this.style.boxShadow='0 4px 20px rgba(46,111,64,.1)'"
                                    onmouseout="this.style.boxShadow=''">
                                    <img src="{{ $blog->thumbnail_url }}"
                                        style="width:100%;height:200px;object-fit:cover;" alt="{{ $blog->title }}">
                                    <div class="p-4">
                                        <div
                                            style="font-size:.75rem;color:var(--kkt-primary);font-weight:600;margin-bottom:8px;">
                                            {{ $blog->published_at?->format('d M Y') }}</div>
                                        <h6 style="font-weight:700;color:var(--kkt-dark);">
                                            {{ Str::limit($blog->title, 60) }}</h6>
                                        <p style="font-size:.84rem;color:#6c757d;">{{ Str::limit($blog->excerpt, 100) }}
                                        </p>
                                        <span style="color:var(--kkt-primary);font-size:.84rem;font-weight:600;">Read More
                                            →</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

@endsection
