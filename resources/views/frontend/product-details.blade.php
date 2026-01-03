@extends('frontend.layouts.app')

@section('content')
<div id="floating-alert-container"
     style="position: fixed; bottom: 20px; right: 20px; z-index: 2000; min-width: 300px;"></div>

<!-- Breadcrumb Start -->
<div class="container-fluid">
    <div class="row px-xl-5">
        <div class="col-12">
            <nav class="breadcrumb bg-light mb-30">
                <a class="breadcrumb-item text-dark" href="{{ url('/') }}">Home</a>
                <a class="breadcrumb-item text-dark" href="{{ url('/shop') }}">Shop</a>
                <span class="breadcrumb-item active">{{ $product->name }}</span>
            </nav>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->


<!-- Product Detail Start -->
<div class="container-fluid pb-5">
    <div class="row px-xl-5">
        <!-- Product Images -->
        <div class="col-lg-5 mb-30">
            <div id="product-carousel" class="carousel slide" data-ride="carousel">
                <div class="carousel-inner bg-light">

                    <div class="carousel-item active">
                        <img class="w-100 h-100 object-fit-cover" 
                             src="{{ $product->main_image ? asset('uploads/product/full/' . $product->main_image) : asset('uploads/product/full/no-image.jpg') }}" 
                             alt="{{ $product->name }}">
                    </div>

                    @if(!empty($product->gallery_images))
                        @foreach(json_decode($product->gallery_images) as $gallery)
                            <div class="carousel-item">
                                <img class="w-100 h-100 object-fit-cover" 
                                     src="{{ asset('uploads/product/gallery/' . $gallery) }}" 
                                     alt="{{ $product->name }}">
                            </div>
                        @endforeach
                    @endif

                </div>
                <a class="carousel-control-prev" href="#product-carousel" data-slide="prev">
                    <i class="fa fa-2x fa-angle-left text-dark"></i>
                </a>
                <a class="carousel-control-next" href="#product-carousel" data-slide="next">
                    <i class="fa fa-2x fa-angle-right text-dark"></i>
                </a>
            </div>
        </div>

        <!-- Product Info -->
        <div class="col-lg-7 h-auto mb-30">
            <div class="h-100 bg-light p-30 rounded">
                <h3>{{ $product->name }}</h3>

                <div class="d-flex mb-3">
                    <div class="text-primary mr-2">
                        @for ($i = 1; $i <= 5; $i++)
                            <small class="fa fa-star {{ $i <= $product->rating ? 'text-primary' : 'text-muted' }}"></small>
                        @endfor
                    </div>
                    <small class="pt-1">({{ $product->rating ?? 0 }} Rating)</small>
                </div>

                <h3 class="font-weight-semi-bold mb-4">
                    BDT {{ number_format($product->discount_price ?? $product->price, 2) }}
                    @if($product->discount_price && $product->discount_price < $product->price)
                        <small class="text-muted ml-2"><del>BDT {{ number_format($product->price, 2) }}</del></small>
                    @endif
                </h3>

                <p class="mb-4">{!! $product->short_description !!}</p>

                @php
                    // ✅ Size এবং Color কে comma-separated থেকে individual values এ convert করুন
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

                {{-- Size Selection --}}
                @if($sizes->count() > 0)
                    <div class="mb-3">
                        <strong class="text-dark mr-3 d-block mb-2">Select Size:</strong>
                        @foreach($sizes as $size)
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" class="custom-control-input size-radio" 
                                       id="size-{{ str_replace(' ', '-', trim($size)) }}" 
                                       name="size" 
                                       value="{{ trim($size) }}">
                                <label class="custom-control-label" 
                                       for="size-{{ str_replace(' ', '-', trim($size)) }}">
                                    {{ strtoupper(trim($size)) }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Color Selection --}}
                @if($colors->count() > 0)
                    <div class="mb-3">
                        <strong class="text-dark mr-3 d-block mb-2">Select Color:</strong>
                        @foreach($colors as $color)
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" class="custom-control-input color-radio" 
                                       id="color-{{ str_replace(' ', '-', trim($color)) }}" 
                                       name="color" 
                                       value="{{ trim($color) }}">
                                <label class="custom-control-label" 
                                       for="color-{{ str_replace(' ', '-', trim($color)) }}">
                                    {{ ucfirst(trim($color)) }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Stock Display --}}
                <div class="mb-4">
                    <strong class="text-dark mr-3">Available Stock:</strong>
                    <span class="badge badge-secondary" id="availableStock">Please select size & color</span>
                </div>

                <div class="d-flex align-items-center mb-4 pt-2">

                  <!-- Quantity Box -->
                  <div class="d-flex align-items-center mr-3 border rounded overflow-hidden" style="width: 130px;">
                    <button type="button" class="btn btn-danger flex-shrink-0 btn-minus" style="width: 40px;">−</button>
                    <input type="text" id="quantity" class="form-control bg-secondary border-0 text-center" value="1" style="max-width: 50px;">
                    <button type="button" class="btn btn-danger flex-shrink-0 btn-plus" style="width: 40px;">+</button>
                  </div>

                  <!-- Add to Cart -->
                  <form action="{{ route('cart.add') }}" method="POST" class="add-to-cart-form mr-2">
                      @csrf
                      <input type="hidden" name="product_id" value="{{ $product->id }}">
                      <input type="hidden" name="variant_id" id="variantId">
                      <input type="hidden" name="quantity" id="cartQuantity" value="1">
                      <input type="hidden" name="color" id="selectedColor">
                      <input type="hidden" name="size" id="selectedSize">
                      <button type="submit" class="btn btn-danger px-3 add-cart-btn">
                          <i class="fa fa-shopping-cart mr-1"></i> Add To Cart
                      </button>
                  </form>

                  <!-- Buy Now -->
                  <form action="{{ route('buy.now') }}" method="POST" id="buy-now-form">
                      @csrf
                      <input type="hidden" name="product_id" value="{{ $product->id }}">
                      <input type="hidden" name="variant_id" id="buyVariantId">
                      <input type="hidden" name="quantity" id="buyQuantity" value="1">
                      <input type="hidden" name="color" id="buyColor">
                      <input type="hidden" name="size" id="buySize">
                      <button type="submit" class="btn btn-danger px-3">
                          <i class="fa fa-credit-card mr-1"></i> Buy Now
                      </button>
                  </form>

                </div>


                <div class="d-flex pt-2">
                    <strong class="text-dark mr-2">Share on:</strong>
                    <div class="d-inline-flex">
                        <a class="text-dark px-2" href="#"><i class="fab fa-facebook-f"></i></a>
                        <a class="text-dark px-2" href="#"><i class="fab fa-twitter"></i></a>
                        <a class="text-dark px-2" href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a class="text-dark px-2" href="#"><i class="fab fa-pinterest"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Related / Other Products Start -->
<div class="container-fluid py-5">
    <div class="text-center mb-4">
        <h2 class="section-title px-5"><span class="px-2">Other Products</span></h2>
    </div>
    <div class="row px-xl-5">
        <div class="col">
            <div class="owl-carousel related-carousel">

                @foreach($otherProducts as $other)
                    <div class="product-item bg-light mb-4">
                        <div class="product-img position-relative overflow-hidden">
                            <img class="img-fluid w-100" 
                                 src="{{ $other->main_image ? asset('uploads/product/full/' . $other->main_image) : asset('uploads/product/full/no-image.jpg') }}" 
                                 alt="{{ $other->name }}">
                            <div class="product-action">
                                <button type="button"
                                        class="btn btn-outline-dark btn-square"
                                        data-toggle="modal"
                                        data-target="#quickViewModal{{ $other->id }}">
                                    <i class="fa fa-shopping-cart"></i>
                                </button>
                                <a class="btn btn-outline-dark btn-square add-to-wishlist" 
                                   href="javascript:void(0)" 
                                   data-id="{{ $other->id }}">
                                    <i class="far fa-heart"></i>
                                </a>
                                <a class="btn btn-outline-dark btn-square" 
                                   href="{{ route('product.product-details', $other->slug) }}">
                                    <i class="fa fa-eye"></i>
                                </a>
                            </div>
                        </div>

                        <div class="text-center py-4">
                            <a class="h6 text-decoration-none text-truncate" 
                               href="{{ route('product.product-details', $other->slug) }}">
                                {{ $other->name }}
                            </a>
                            <div class="d-flex align-items-center justify-content-center mt-2">
                                <h5>BDT {{ number_format($other->discount_price, 2) }}</h5>
                                @if($other->discount_price < $other->price)
                                    <h6 class="text-muted ml-2"><del>BDT {{ number_format($other->price, 2) }}</del></h6>
                                @endif
                            </div>
                            <div class="d-flex align-items-center justify-content-center mb-1">
                                @for ($i = 1; $i <= 5; $i++)
                                    <small class="fa fa-star {{ $i <= $other->rating ? 'text-danger' : 'text-muted' }} mr-1"></small>
                                @endfor
                                <small>({{ $other->variants->sum('stock') }} in stock)</small>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </div>
</div>

<!-- Modals for Other Products -->
@foreach($otherProducts as $other)
<div class="modal fade" id="quickViewModal{{ $other->id }}" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">{{ $other->name }}</h5>
        <button type="button" class="close" data-dismiss="modal">
          <span>&times;</span>
        </button>
      </div>
      <div class="modal-body">
          <img src="{{ asset('uploads/product/full/' . $other->main_image) }}" class="img-fluid mb-3" alt="">
          
          @php
              // ✅ Individual size/color extract করুন
              $otherSizes = $other->variants
                  ->pluck('size')
                  ->filter()
                  ->flatMap(fn($s) => array_map('trim', explode(',', $s)))
                  ->unique()
                  ->values();

              $otherColors = $other->variants
                  ->pluck('color')
                  ->filter()
                  ->flatMap(fn($c) => array_map('trim', explode(',', $c)))
                  ->unique()
                  ->values();
          @endphp
          
          <form action="{{ route('cart.add') }}" method="POST" class="other-product-cart-form" data-product-id="{{ $other->id }}">
              @csrf
              <input type="hidden" name="product_id" value="{{ $other->id }}">
              <input type="hidden" name="variant_id" class="other-variant-id">

              @if($otherSizes->count() > 0)
              <div class="form-group">
                  <label>Size:</label>
                  <select name="size" class="form-control other-size-select" required>
                      <option value="">Select Size</option>
                      @foreach($otherSizes as $size)
                          <option value="{{ trim($size) }}">{{ strtoupper(trim($size)) }}</option>
                      @endforeach
                  </select>
              </div>
              @endif

              @if($otherColors->count() > 0)
              <div class="form-group">
                  <label>Color:</label>
                  <select name="color" class="form-control other-color-select" required>
                      <option value="">Select Color</option>
                      @foreach($otherColors as $color)
                          <option value="{{ trim($color) }}">{{ ucfirst(trim($color)) }}</option>
                      @endforeach
                  </select>
              </div>
              @endif

              <div class="form-group">
                  <label>Available Stock: <span class="badge badge-success other-available-stock">-</span></label>
              </div>

              <div class="form-group">
                  <label>Quantity:</label>
                  <input type="number" name="quantity" class="form-control other-quantity-input" value="1" min="1">
              </div>

              <button type="button" class="btn btn-danger btn-block other-add-cart-btn">
                  <i class="fa fa-shopping-cart"></i> Add to Cart
              </button>
          </form>
      </div>
    </div>
  </div>
</div>
@endforeach
<!-- End Modals -->

<!-- Product Detail End -->
@endsection


@section('footer-script')
<style>
    .object-fit-cover { object-fit: cover; }
    .carousel-item img { height: 400px; }
</style>
<script>
$(document).ready(function(){
    $(".related-carousel").owlCarousel({
        autoplay: true,
        smartSpeed: 1000,
        margin: 25,
        loop: true,
        dots: false,
        nav: true,
        navText : [
            '<i class="fa fa-angle-left text-dark"></i>',
            '<i class="fa fa-angle-right text-dark"></i>'
        ],
        responsive: {
            0:{ items:1 },
            576:{ items:2 },
            768:{ items:3 },
            992:{ items:4 }
        }
    });
});
</script>

<script>
// Product variants data
const productVariants = @json($product->variants);
const otherProductVariants = @json($otherProducts->mapWithKeys(function($p) {
    return [$p->id => $p->variants];
}));

document.addEventListener('DOMContentLoaded', function() {

    const qtyInput     = document.getElementById('quantity');
    const buyQtyInput  = document.getElementById('buyQuantity');
    const cartQtyInput = document.getElementById('cartQuantity');
    const plusBtn      = document.querySelector('.btn-plus');
    const minusBtn     = document.querySelector('.btn-minus');

    function syncQty() {
        const val = Math.max(1, parseInt(qtyInput.value) || 1);
        qtyInput.value     = val;
        cartQtyInput.value = val;
        buyQtyInput.value  = val;
    }

    plusBtn.addEventListener('click', e => {
        e.preventDefault();
        const maxStock = parseInt(qtyInput.max) || 999;
        const currentVal = parseInt(qtyInput.value) || 1;
        if (currentVal < maxStock) {
            qtyInput.value = currentVal + 1;
            syncQty();
        }
    });

    minusBtn.addEventListener('click', e => {
        e.preventDefault();
        let val = parseInt(qtyInput.value) || 1;
        if (val > 1) qtyInput.value = val - 1;
        syncQty();
    });

    qtyInput.addEventListener('input', syncQty);

    /* ===========================
       🔍 Main Product Variant Stock Check
    ============================ */
    const sizeRadios = document.querySelectorAll('.size-radio');
    const colorRadios = document.querySelectorAll('.color-radio');
    const stockBadge = document.getElementById('availableStock');
    const variantIdInput = document.getElementById('variantId');
    const buyVariantIdInput = document.getElementById('buyVariantId');

    function checkMainStock() {
        const selectedSize = document.querySelector('.size-radio:checked');
        const selectedColor = document.querySelector('.color-radio:checked');

        if (!selectedSize || !selectedColor) {
            stockBadge.textContent = 'Please select size & color';
            stockBadge.className = 'badge badge-secondary';
            qtyInput.max = 1;
            variantIdInput.value = '';
            buyVariantIdInput.value = '';
            return;
        }

        const size = selectedSize.value.trim().toLowerCase();
        const color = selectedColor.value.trim().toLowerCase();

        // ✅ Variant খুঁজুন যেখানে size এবং color match করে (comma-separated থেকে)
        const matchingVariants = productVariants.filter(v => {
            const variantSizes = (v.size || '').split(',').map(s => s.trim().toLowerCase());
            const variantColors = (v.color || '').split(',').map(c => c.trim().toLowerCase());
            return variantSizes.includes(size) && variantColors.includes(color);
        });

        // ✅ Stock আছে এমন variant নিন
        const variant = matchingVariants.find(v => v.stock > 0);

        if (variant) {
            stockBadge.textContent = `${variant.stock} Available`;
            stockBadge.className = 'badge badge-success';
            qtyInput.max = variant.stock;
            variantIdInput.value = variant.id;
            buyVariantIdInput.value = variant.id;

            document.getElementById('selectedSize').value = selectedSize.value;
            document.getElementById('selectedColor').value = selectedColor.value;
            document.getElementById('buySize').value = selectedSize.value;
            document.getElementById('buyColor').value = selectedColor.value;
        } else {
            stockBadge.textContent = 'Out of Stock';
            stockBadge.className = 'badge badge-danger';
            qtyInput.max = 0;
            variantIdInput.value = '';
            buyVariantIdInput.value = '';
        }
    }

    sizeRadios.forEach(radio => radio.addEventListener('change', checkMainStock));
    colorRadios.forEach(radio => radio.addEventListener('change', checkMainStock));

    function showFloatingAlert(message, type) {
        const container = document.getElementById('floating-alert-container');
        const alert = document.createElement('div');
        alert.className = `alert alert-${type} alert-dismissible fade show shadow`;
        alert.innerHTML = `
            <i class="fa ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-2"></i>
            ${message}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        `;
        container.appendChild(alert);
        setTimeout(() => alert.remove(), 4000);
    }

    // Main product add to cart
    document.querySelectorAll('.add-to-cart-form').forEach(form => {
        form.addEventListener('submit', e => {
            e.preventDefault();
            syncQty();

            const variantId = variantIdInput.value;
            if (!variantId) {
                showFloatingAlert('❗ Please select both Size and Color', 'danger');
                return;
            }

            const formData = new FormData(form);
            fetch(form.action, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': formData.get('_token') },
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
                        document.getElementById('cartTotal').textContent = `$${parseFloat(data.total).toFixed(2)}`;
                    }
                } else {
                    showFloatingAlert(data.message || '❌ Failed to add to cart.', 'danger');
                }
            })
            .catch(() => showFloatingAlert('⚠️ Something went wrong!', 'danger'));
        });
    });

    // Buy Now
    const buyNowForm = document.getElementById('buy-now-form');
    if (buyNowForm) {
        buyNowForm.addEventListener('submit', e => {
            syncQty();
            const variantId = buyVariantIdInput.value;
            if (!variantId) {
                e.preventDefault();
                showFloatingAlert('❗ Please select both Size and Color', 'danger');
                return;
            }
        });
    }

    /* ===========================
       🔍 Other Products Variant Stock Check (Modal)
    ============================ */
    document.querySelectorAll('.other-product-cart-form').forEach(form => {
        const productId = form.dataset.productId;
        const sizeSelect = form.querySelector('.other-size-select');
        const colorSelect = form.querySelector('.other-color-select');
        const stockBadge = form.querySelector('.other-available-stock');
        const quantityInput = form.querySelector('.other-quantity-input');
        const variantIdInput = form.querySelector('.other-variant-id');

        function checkOtherStock() {
            const size = sizeSelect ? sizeSelect.value.trim().toLowerCase() : '';
            const color = colorSelect ? colorSelect.value.trim().toLowerCase() : '';

            if (!size || !color) {
                stockBadge.textContent = '-';
                stockBadge.className = 'badge badge-secondary other-available-stock';
                quantityInput.max = 1;
                variantIdInput.value = '';
                return;
            }

            const variants = otherProductVariants[productId] || [];
            
            // ✅ Matching variants খুঁজুন (comma-separated থেকে)
            const matchingVariants = variants.filter(v => {
                const variantSizes = (v.size || '').split(',').map(s => s.trim().toLowerCase());
                const variantColors = (v.color || '').split(',').map(c => c.trim().toLowerCase());
                return variantSizes.includes(size) && variantColors.includes(color);
            });

            const variant = matchingVariants.find(v => v.stock > 0);

            if (variant) {
                stockBadge.textContent = variant.stock;
                stockBadge.className = 'badge badge-success other-available-stock';
                quantityInput.max = variant.stock;
                variantIdInput.value = variant.id;
            } else {
                stockBadge.textContent = 'Out of Stock';
                stockBadge.className = 'badge badge-danger other-available-stock';
                quantityInput.max = 0;
                variantIdInput.value = '';
            }
        }

        if (sizeSelect) sizeSelect.addEventListener('change', checkOtherStock);
        if (colorSelect) colorSelect.addEventListener('change', checkOtherStock);

        const btn = form.querySelector('.other-add-cart-btn');
        if (btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();

                const variantId = variantIdInput.value;
                if (!variantId) {
                    showFloatingAlert('❗ Please select both Size and Color', 'danger');
                    return;
                }

                const formData = new FormData(form);
                fetch(form.action, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': formData.get('_token') },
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
                            document.getElementById('cartTotal').textContent = `$${parseFloat(data.total).toFixed(2)}`;
                        }
                        const modal = form.closest('.modal');
                        if (modal) $(modal).modal('hide');
                    } else {
                        showFloatingAlert(data.message || '❌ Failed to add to cart.', 'danger');
                    }
                })
                .catch(() => showFloatingAlert('⚠️ Something went wrong!', 'danger'));
            });
        }
    });

    // Add to Wishlist
    document.querySelectorAll('.add-to-wishlist').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();

            const productId = this.getAttribute('data-id');
            const url = "{{ route('wishlist.add') }}";

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({
                    _token: '{{ csrf_token() }}',
                    product_id: productId
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showFloatingAlert((data.message || '❤️ Added to wishlist!'), 'success');

                    if (document.getElementById('wishlistCount')) {
                        document.getElementById('wishlistCount').textContent = data.count;
                    }

                    const icon = this.querySelector('i');
                    if (icon) {
                        icon.classList.remove('far');
                        icon.classList.add('fas', 'text-danger');
                    }
                } else {
                    showFloatingAlert(data.message || '❌ Failed to add wishlist.', 'danger');
                }
            })
            .catch(err => {
                console.error(err);
                showFloatingAlert('⚠️ Something went wrong while adding to wishlist.', 'danger');
            });
        });
    });

});
</script>
@endsection