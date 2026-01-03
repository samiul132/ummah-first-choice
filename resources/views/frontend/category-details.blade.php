@extends('frontend.layouts.app')

@section('content')
<div id="floating-alert-container"
     style="position: fixed; bottom: 20px; right: 20px; z-index: 2000; min-width: 300px;"></div>

<!-- Category Header Start -->
<div class="container-fluid py-5 bg-light mb-5">
    <div class="row px-xl-5 align-items-start">
        <div class="col-md-4 text-center">
            <div class="category-image-wrapper">
                <img 
                    class="img-fluid rounded shadow-sm" 
                    src="{{ $category->image 
                            ? asset('uploads/category/full/' . $category->image) 
                            : asset('uploads/category/full/no-image.jpg') }}" 
                    alt="{{ $category->category_name }}">
            </div>
        </div>
        <div class="col-md-8">
            <h1 class="display-5 text-uppercase mb-3">{{ $category->category_name }}</h1>
            <p class="text-muted">{!! $category->description !!}</p>
        </div>
    </div>
</div>
<!-- Category Header End -->



<!-- Products Start -->
<div class="container-fluid pt-3 pb-5">
    <h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4">
        <span class="bg-secondary pr-3">{{ $category->category_name }} Products</span>
    </h2>

    <div class="row px-xl-5">

        @forelse($products as $product)
            <div class="col-lg-3 col-md-4 col-sm-6 pb-1">
                <div class="product-item bg-light mb-4 position-relative">
                    @php
                        // 🧮 ডিসকাউন্ট পার্সেন্টেজ হিসাব করা হচ্ছে
                        $discount = 0;
                        if ($product->price > 0 && $product->discount_price && $product->discount_price < $product->price) {
                            $discount = round((($product->price - $product->discount_price) / $product->price) * 100);
                        }
                    @endphp

                    {{-- 🔖 ডিসকাউন্ট ব্যাজ --}}
                    @if($discount > 0)
                        <div class="position-absolute bg-danger text-white px-2 py-1 shadow-sm"
                             style="top:10px; right:10px; border-radius:5px; font-size:12px; z-index:20;">
                            -{{ $discount }}%
                        </div>
                    @endif

                    <div class="product-img position-relative overflow-hidden">
                        <img 
                            class="img-fluid w-100" 
                            src="{{ $product->main_image 
                                    ? asset('uploads/product/full/' . $product->main_image) 
                                    : asset('uploads/product/full/no-image.jpg') }}" 
                            alt="{{ $product->name }}">
                        <div class="product-action">
                            <button type="button"
                                    class="btn btn-outline-dark btn-square"
                                    data-toggle="modal"
                                    data-target="#quickViewModal{{ $product->id }}">
                                <i class="fa fa-shopping-cart"></i>
                            </button>
                            <a class="btn btn-outline-dark btn-square addToWishlist" href="javascript:void(0)" data-id="{{ $product->id }}">
                                <i class="far fa-heart"></i>
                            </a>
                            <a class="btn btn-outline-dark btn-square" href="{{ route('product.product-details', $product->slug) }}">
                                <i class="fa fa-eye"></i>
                            </a>
                        </div>
                    </div>

                    <div class="text-center py-4">
                        <a class="h6 text-decoration-none text-truncate" 
                           href="{{ route('product.product-details', $product->slug) }}">
                            {{ $product->name }}
                        </a>
                        <div class="d-flex align-items-center justify-content-center mt-2">
                            <h5>${{ number_format($product->discount_price, 2) }}</h5>
                            @if($product->discount_price < $product->price)
                                <h6 class="text-muted ml-2">
                                    <del>${{ number_format($product->price, 2) }}</del>
                                </h6>
                            @endif
                        </div>
                        <div class="d-flex align-items-center justify-content-center mb-1">
                            @for ($i = 1; $i <= 5; $i++)
                                <small class="fa fa-star {{ $i <= $product->rating ? 'text-primary' : 'text-muted' }} mr-1"></small>
                            @endfor
                            <small>({{ $product->stock }})</small>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <h5 class="text-muted">No products available in this category.</h5>
            </div>
        @endforelse

    </div>
</div>
<!-- Products End -->

<!-- Modals for Quick View -->
@foreach($products as $product)
<div class="modal fade" id="quickViewModal{{ $product->id }}" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">{{ $product->name }}</h5>
        <button type="button" class="close" data-dismiss="modal">
          <span>&times;</span>
        </button>
      </div>
      <div class="modal-body">
          <img src="{{ asset('uploads/product/full/' . $product->main_image) }}" class="img-fluid mb-3" alt="">
          
          @php
              // ✅ Extract individual sizes and colors from variants
              $sizes = $product->variants
                  ->pluck('size')
                  ->filter()
                  ->flatMap(fn($s) => array_map('trim', explode(',', $s)))
                  ->unique()
                  ->values();

              $colors = $product->variants
                  ->pluck('color')
                  ->filter()
                  ->flatMap(fn($c) => array_map('trim', explode(',', $c)))
                  ->unique()
                  ->values();
          @endphp
          
          <form action="{{ route('cart.add') }}" method="POST" class="add-to-cart-form" data-product-id="{{ $product->id }}">
              @csrf
              <input type="hidden" name="product_id" value="{{ $product->id }}">
              <input type="hidden" name="variant_id" class="variant-id-input" value="">
              
              <!-- ✅ Hidden fields for selected size and color -->
              <input type="hidden" name="size" class="selected-size-input" value="">
              <input type="hidden" name="color" class="selected-color-input" value="">

              @if($sizes->count() > 0)
              <div class="form-group">
                  <label for="size">Size:</label>
                  <select name="size_select" class="form-control size-select" required>
                      <option value="">Select Size</option>
                      @foreach($sizes as $size)
                          <option value="{{ $size }}">{{ strtoupper($size) }}</option>
                      @endforeach
                  </select>
              </div>
              @endif

              @if($colors->count() > 0)
              <div class="form-group">
                  <label for="color">Color:</label>
                  <select name="color_select" class="form-control color-select" required>
                      <option value="">Select Color</option>
                      @foreach($colors as $color)
                          <option value="{{ $color }}">{{ ucfirst($color) }}</option>
                      @endforeach
                  </select>
              </div>
              @endif

              <div class="form-group available-stock-container" style="display: none;">
                  <label><span class="badge badge-danger available-stock">Out of Stock</span></label>
              </div>

              <div class="form-group">
                  <label for="quantity">Quantity:</label>
                  <input type="number" name="quantity" class="form-control quantity-input" value="1" min="1">
              </div>

              <button type="button" class="btn btn-danger btn-block add-cart-btn">
                  <i class="fa fa-shopping-cart"></i> Add to Cart
              </button>
          </form>
      </div>
    </div>
  </div>
</div>
@endforeach
<!-- End Modals -->

@endsection

@section('footer-script')
<style>
    /* Category Header Image Size */
    .category-image-wrapper {
        width: 100%;
        max-width: 350px; 
        height: 300px;
        margin: 0 auto;
        overflow: hidden;
        border-radius: 10px;
    }

    .category-image-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover; 
        transition: transform 0.4s ease;
    }

    .category-image-wrapper img:hover {
        transform: scale(1.05); 
    }

    @media (max-width: 768px) {
        .category-image-wrapper {
            max-width: 250px;
            height: 220px;
        }
    }
</style>

<script>
// Product variants data
const productVariants = @json($products->mapWithKeys(function($product) {
    return [$product->id => $product->variants];
}));

document.addEventListener('DOMContentLoaded', function() {

    /* ===========================
       🔍 Variant Stock Check
    ============================ */
    document.querySelectorAll('.add-to-cart-form').forEach(form => {
        const productId = form.dataset.productId;
        const sizeSelect = form.querySelector('.size-select');
        const colorSelect = form.querySelector('.color-select');
        const stockBadge = form.querySelector('.available-stock');
        const quantityInput = form.querySelector('.quantity-input');
        const variantIdInput = form.querySelector('.variant-id-input');
        const stockContainer = form.querySelector('.available-stock-container');

        function checkStock() {
            const size = sizeSelect ? sizeSelect.value : '';
            const color = colorSelect ? colorSelect.value : '';

            // Hide stock if size/color not selected
            if (!size || !color) {
                if (stockContainer) stockContainer.style.display = 'none';
                quantityInput.max = 1;
                variantIdInput.value = '';
            } else {
                const variants = productVariants[productId] || [];

                // Filter variants that match size & color
                const matchingVariants = variants.filter(v => {
                    const variantSizes = (v.size || '').split(',').map(s => s.trim().toLowerCase());
                    const variantColors = (v.color || '').split(',').map(c => c.trim().toLowerCase());
                    return variantSizes.includes(size.toLowerCase().trim()) &&
                           variantColors.includes(color.toLowerCase().trim());
                });

                // Pick first variant with stock > 0
                const variant = matchingVariants.find(v => v.stock > 0);

                if (variant) {
                    stockContainer.style.display = 'block';
                    stockBadge.textContent = `${variant.stock} in stock`;
                    stockBadge.className = 'badge badge-success available-stock';
                    quantityInput.max = variant.stock;
                    variantIdInput.value = variant.id;
                } else {
                    stockContainer.style.display = 'block';
                    stockBadge.textContent = 'Out of Stock';
                    stockBadge.className = 'badge badge-danger available-stock';
                    quantityInput.max = 0;
                    variantIdInput.value = '';
                }
            }

            // ✅ Update hidden inputs (CRITICAL!)
            if (sizeSelect) form.querySelector('.selected-size-input').value = size;
            if (colorSelect) form.querySelector('.selected-color-input').value = color;
        }

        // 🔄 Trigger checkStock on change
        if (sizeSelect) sizeSelect.addEventListener('change', checkStock);
        if (colorSelect) colorSelect.addEventListener('change', checkStock);
        
        // Run once on modal open to set default
        checkStock();
    });

    /* ===========================
       🛒 ADD TO CART WITH MODAL
    ============================ */
    document.querySelectorAll('.add-to-cart-form').forEach(form => {
        const btn = form.querySelector('.add-cart-btn');
        if (!btn) return;

        btn.addEventListener('click', function(e) {
            e.preventDefault();

            const variantId = form.querySelector('.variant-id-input').value;
            
            if (!variantId) {
                showFloatingAlert('❗ Please select both Size and Color', 'danger');
                return;
            }

            const formData = new FormData(form);
            const actionUrl = form.action;

            fetch(actionUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': formData.get('_token'),
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showFloatingAlert('✅ Product added to cart successfully!', 'success');

                    if (document.getElementById('cartCount')) {
                        document.getElementById('cartCount').textContent = data.count;
                    }
                    if (document.getElementById('cartTotal')) {
                        document.getElementById('cartTotal').textContent = `BDT ${parseFloat(data.total).toFixed(2)}`;
                    }

                    const modal = form.closest('.modal');
                    if (modal) $(modal).modal('hide');
                    
                    // Reset form
                    form.reset();
                    form.querySelector('.available-stock-container').style.display = 'none';
                    form.querySelector('.variant-id-input').value = '';
                    form.querySelector('.selected-size-input').value = '';
                    form.querySelector('.selected-color-input').value = '';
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
       ❤️ ADD TO WISHLIST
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
                    showFloatingAlert(data.message || '❤️ Added to wishlist!', 'success');

                    if (document.getElementById('wishlistCount')) {
                        document.getElementById('wishlistCount').textContent = data.count;
                    }

                    const icon = this.querySelector('i');
                    if (icon) {
                        icon.classList.remove('far');
                        icon.classList.add('fas', 'text-danger');
                    }
                } else {
                    showFloatingAlert(data.message || '❌ Failed to add to wishlist.', 'danger');
                }
            })
            .catch(error => {
                console.error(error);
                showFloatingAlert('⚠️ Something went wrong while adding to wishlist.', 'danger');
            });
        });
    });


    /* ===========================
       🔔 Floating Alert Helper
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