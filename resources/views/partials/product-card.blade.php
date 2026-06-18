<div class="col-xl-3 col-lg-4 col-md-4 col-6">
    <div class="product-card">
        <div class="card-img-wrapper">
            <a href="{{ route('product.show', $product->slug) }}">
                <img src="{{ $product->thumbnail_url }}"
                    alt="{{ $product->name }}"
                    loading="lazy"
                    onerror="this.onerror=null;this.src='{{ base_public_url('assets/img/no-product.jpg') }}';">
                            </a>

            {{-- Badges --}}
            <div class="position-absolute top-0 start-0 p-2 d-flex flex-column gap-1">
                @if($product->is_new_arrival)
                    <span class="badge-new">New</span>
                @endif
                @if($product->discount_percent > 0)
                    <span class="badge-discount">-{{ $product->discount_percent }}%</span>
                @endif
                @if($product->stock === 0 && $product->manage_stock)
                    <span class="badge bg-secondary" style="font-size:.65rem;">Out of Stock</span>
                @endif
            </div>

            {{-- Action overlay --}}
            <div class="overlay-actions">
                <button class="overlay-btn btn-wishlist {{ auth()->check() && auth()->user()->wishlists()->where('product_id', $product->id)->exists() ? 'wishlisted' : '' }}"
                        data-product-id="{{ $product->id }}" title="Wishlist">
                    <i class="bi bi-heart{{ auth()->check() && auth()->user()->wishlists()->where('product_id', $product->id)->exists() ? '-fill' : '' }}"></i>
                </button>
                <a href="{{ route('product.show', $product->slug) }}" class="overlay-btn" title="Quick View">
                    <i class="bi bi-eye"></i>
                </a>
            </div>
        </div>

        <div class="card-body">
            <div style="font-size:.72rem;color:var(--kkt-muted);margin-bottom:4px;">{{ $product->category->name ?? '' }}</div>
            <a href="{{ route('product.show', $product->slug) }}" class="text-decoration-none">
                <div class="product-title">{{ $product->name }}</div>
            </a>

            {{-- Rating --}}
            @if($product->reviews->count() > 0)
            <div class="d-flex align-items-center gap-1 mb-2">
                <div class="text-warning" style="font-size:.7rem;">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="bi bi-star{{ $i <= round($product->avg_rating) ? '-fill' : ($i - $product->avg_rating < 1 ? '-half' : '') }}"></i>
                    @endfor
                </div>
                <span style="font-size:.72rem;color:#6c757d;">({{ $product->reviews->count() }})</span>
            </div>
            @endif

            <div class="d-flex justify-content-between align-items-center mt-2">
                <div>
                    <span class="price-current">₹{{ number_format($product->effective_price, 2) }}</span>
                    @if($product->sale_price && $product->sale_price < $product->price)
                    <span class="price-original ms-1">₹{{ number_format($product->price, 2) }}</span>
                    @endif
                </div>
                @if($product->isInStock())
                <button class="btn btn-primary btn-sm btn-add-to-cart px-3"
                        data-product-id="{{ $product->id }}"
                        style="border-radius:8px;font-size:.78rem;padding:5px 12px;">
                    <i class="bi bi-bag-plus"></i>
                </button>
                @else
                <span style="font-size:.75rem;color:#dc3545;font-weight:600;">Sold Out</span>
                @endif
            </div>
        </div>
    </div>
</div>
