@extends('frontend.layouts.app')

@section('content')
<div id="floating-alert-container"
     style="position: fixed; bottom: 20px; right: 20px; z-index: 2000; min-width: 300px;"></div>

<!-- Page Header Start -->
<div class="container-fluid bg-secondary mb-5">
    <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 200px">
        <h1 class="font-weight-semi-bold text-uppercase mb-3">Search Results</h1>
        <div class="d-inline-flex">
            <p class="m-0"><a href="{{ url('/') }}">Home</a></p>
            <p class="m-0 px-2">-</p>
            <p class="m-0">Search</p>
        </div>
    </div>
</div>
<!-- Page Header End -->

<!-- Search Results Start -->
<div class="container-fluid pt-5">
    <div class="row px-xl-5">
        <!-- Search Info -->
        <div class="col-12 mb-4">
            <div class="bg-light p-4 rounded">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-2">
                            Search results for: <strong class="text-danger">"{{ $query }}"</strong>
                        </h5>
                        <p class="text-muted mb-0">
                            Found {{ $total }} product(s) matching your search
                        </p>
                    </div>
                    <div>
                        <form action="{{ route('search.page') }}" method="GET" class="form-inline">
                            <div class="input-group">
                                <input type="text" name="query" class="form-control" 
                                       placeholder="Refine search..." value="{{ $query }}">
                                <div class="input-group-append">
                                    <button class="btn btn-danger" type="submit">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Results Grid -->
        @if($results->count() > 0)
            <div class="col-12 pb-1">
                <div class="row pb-3">
                    @foreach($results as $result)
                        <div class="col-lg-3 col-md-4 col-sm-6 pb-1">
                            <div class="product-item bg-light mb-4 h-100 d-flex flex-column">
                                <div class="product-img position-relative overflow-hidden">
                                    <img class="img-fluid w-100" 
                                         src="{{ asset('uploads/product/full/' . ($result->main_image ?? 'no-image.jpg')) }}" 
                                         alt="{{ $result->name }}"
                                         style="height: 250px; object-fit: cover;">
                                    
                                    <!-- Relevance Badge -->
                                    <div class="position-absolute" style="top: 10px; left: 10px;">
                                        @php
                                            $score = (float) $result->relevance_score;
                                            $badgeClass = $score >= 80 ? 'success' : ($score >= 60 ? 'info' : ($score >= 40 ? 'warning' : 'secondary'));
                                        @endphp
                                        <span class="badge badge-{{ $badgeClass }} p-2">
                                            <i class="fa fa-chart-line mr-1"></i>
                                            {{ $result->match_percentage }} Match
                                        </span>
                                    </div>

                                    @if($result->discount_price < $result->price)
                                        <div class="position-absolute" style="top: 10px; right: 10px;">
                                            <span class="badge badge-danger p-2">
                                                -{{ round((($result->price - $result->discount_price) / $result->price) * 100) }}%
                                            </span>
                                        </div>
                                    @endif

                                    <div class="product-action">
                                        <a class="btn btn-outline-dark btn-square addToCart" href="javascript:void(0)" data-id="{{ $result->id }}">
                                            <i class="fa fa-shopping-cart"></i>
                                        </a>
                                        <a class="btn btn-outline-dark btn-square addToWishlist" href="javascript:void(0)" data-id="{{ $result->id }}">
                                            <i class="fa fa-heart"></i>
                                        </a>
                                        <a class="btn btn-outline-dark btn-square" href="{{ $result->url }}">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                    </div>
                                </div>

                                <div class="text-center py-4 flex-grow-1 d-flex flex-column">
                                    <a class="h6 text-decoration-none text-truncate d-block" href="{{ $result->url }}">
                                        {{ $result->name }}
                                    </a>
                                    
                                    <div class="mt-2">
                                        @if($result->category)
                                            <small class="text-muted">
                                                <i class="fa fa-tag"></i> {{ $result->category }}
                                            </small>
                                        @endif
                                        
                                        @if($result->rating > 0)
                                            <div class="text-warning small mt-1">
                                                @for($i = 0; $i < 5; $i++)
                                                    <i class="fa{{ $i < floor($result->rating) ? 's' : 'r' }} fa-star"></i>
                                                @endfor
                                                <span class="text-muted">({{ $result->rating }})</span>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="mt-auto pt-3">
                                        @if($result->discount_price < $result->price)
                                            <h6 class="mb-0">
                                                <span class="text-danger">${{ number_format($result->discount_price, 2) }}</span>
                                                <small class="text-muted" style="text-decoration: line-through;">
                                                    ${{ number_format($result->price, 2) }}
                                                </small>
                                            </h6>
                                        @else
                                            <h6 class="text-primary mb-0">${{ number_format($result->price, 2) }}</h6>
                                        @endif
                                    </div>
                                </div>
                                <input type="hidden" name="product_id" value="{{ $result->id }}">
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <!-- No Results -->
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fa fa-search fa-5x text-muted mb-4"></i>
                    <h4 class="mb-3">No products found</h4>
                    <p class="text-muted mb-4">
                        We couldn't find any products matching "{{ $query }}".<br>
                        Try different keywords or browse our categories.
                    </p>
                    <a href="{{ url('/shop') }}" class="btn btn-danger">
                        <i class="fa fa-store mr-2"></i>Browse All Products
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
<!-- Search Results End -->
@endsection

@section('footer-script')
<script>
document.addEventListener('DOMContentLoaded', function() {

    /* ===========================
       🛒 ADD TO CART FIXED
    ============================ */
    document.querySelectorAll('.addToCart').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.getAttribute('data-id');
            const url = "{{ route('cart.add') }}"; 

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ product_id: productId })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showFloatingAlert('✅ Product added to cart successfully!', 'success');

                    if (document.getElementById('cartCount')) {
                        document.getElementById('cartCount').textContent = data.count;
                    }
                    if (document.getElementById('cartTotal')) {
                        document.getElementById('cartTotal').textContent = `$${parseFloat(data.total).toFixed(2)}`;
                    }
                } else {
                    showFloatingAlert(data.message || '❌ Failed to add product to cart.', 'danger');
                }
            })
            .catch(err => {
                console.error(err);
                showFloatingAlert('⚠️ Something went wrong while adding to cart.', 'danger');
            });
        });
    });


    /* ===========================
       ❤️ ADD TO WISHLIST FIXED
    ============================ */
    document.querySelectorAll('.addToWishlist').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.getAttribute('data-id');
            const url = "{{ route('wishlist.add') }}";

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ product_id: productId })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showFloatingAlert( (data.message || 'Added to wishlist!'), 'success');

                    if (document.getElementById('wishlistCount')) {
                        document.getElementById('wishlistCount').textContent = data.count;
                    }

                    const icon = this.querySelector('i');
                    if (icon) {
                        icon.classList.remove('fa-heart');
                        icon.classList.add('fa-heart', 'text-danger');
                    }
                } else {
                    showFloatingAlert(data.message || '❌ Failed to add to wishlist.', 'danger');
                }
            })
            .catch(err => {
                console.error(err);
                showFloatingAlert('⚠️ Something went wrong while adding to wishlist.', 'danger');
            });
        });
    });


    /* ===========================
       🔔 FLOATING ALERT HELPER
    ============================ */
    function showFloatingAlert(message, type) {
        const container = document.getElementById('floating-alert-container');
        const alert = document.createElement('div');
        alert.className = `alert alert-${type} alert-dismissible fade show shadow`;
        alert.role = 'alert';
        alert.innerHTML = `
            <i class="fa ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-2"></i> 
            ${message}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        `;
        container.appendChild(alert);

        setTimeout(() => {
            alert.classList.remove('show');
            alert.classList.add('fade');
            setTimeout(() => alert.remove(), 500);
        }, 4000);
    }

});
</script>
@endsection
