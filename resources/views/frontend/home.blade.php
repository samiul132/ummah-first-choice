@extends('frontend.layouts.app')

@section('content') 
<div id="floating-alert-container"
     style="position: fixed; bottom: 20px; right: 20px; z-index: 2000; min-width: 300px;"></div>

    <!-- Carousel Start -->
    <div class="container-fluid mb-3">
        <div class="row px-xl-5">
            <div class="col-lg-8">
                <div id="header-carousel" class="carousel slide carousel-fade mb-30 mb-lg-0" data-ride="carousel">
                    <ol class="carousel-indicators">
                        <li data-target="#header-carousel" data-slide-to="0" class="active"></li>
                        <li data-target="#header-carousel" data-slide-to="1"></li>
                        <li data-target="#header-carousel" data-slide-to="2"></li>
                    </ol>
                    <div class="carousel-inner">
                        @foreach($slider as $key => $sliders)
                            <div class="carousel-item position-relative {{ $key == 0 ? 'active' : '' }}" style="height: 430px;">
                                <img class="position-absolute w-100 h-100" 
                                     src="{{ asset('uploads/slider/full/' . ($sliders->image ?? 'no-image.jpg')) }}" 
                                     alt="{{ $sliders->title }}"
                                     style="object-fit: cover;">
                                     
                                <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                                    <div class="p-3" style="max-width: 700px;">
                                        <h1 class="display-4 text-white mb-3 animate__animated animate__fadeInDown">
                                            {{ $sliders->title }}
                                        </h1>
                                        @if($sliders->sub_title)
                                            <p class="mx-md-5 px-5 animate__animated animate__bounceIn">
                                                {!! $sliders->sub_title !!}
                                            </p>
                                        @endif

                                        @if($sliders->button_text && $sliders->button_link)
                                            <a class="btn btn-outline-light py-2 px-4 mt-3 animate__animated animate__fadeInUp" 
                                               href="{{ $sliders->button_link }}">
                                                {{ $sliders->button_text }}
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                @foreach($special_offer_latest as $offer)
                    <div class="product-offer mb-30" style="height: 200px;">
                        <img class="img-fluid" 
                             src="{{ asset('uploads/special-offer/full/' . ($offer->image ?? 'no-image.jpg')) }}" 
                             alt="{{ $offer->offer_text }}">

                        <div class="offer-text">
                            <h6 class="text-white text-uppercase">
                                {{ $offer->offer_text }}
                            </h6>

                            @if($offer->sub_title)
                                <h3 class="text-white mb-3">
                                    {{ $offer->sub_title }}
                                </h3>
                            @endif

                            @if($offer->button_text && $offer->button_link)
                                <a href="{{ $offer->button_link }}" 
                                   class="btn btn-danger">
                                   {{ $offer->button_text }}
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Carousel End -->


    <!-- Featured Start -->
    <div class="container-fluid pt-5">
        <div class="row px-xl-5 pb-3">
            <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                <div class="d-flex align-items-center bg-light mb-4" style="padding: 30px;">
                    <h1 class="fa fa-check text-danger m-0 mr-3"></h1>
                    <h5 class="font-weight-semi-bold m-0">Quality Product</h5>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                <div class="d-flex align-items-center bg-light mb-4" style="padding: 30px;">
                    <h1 class="fa fa-shipping-fast text-danger m-0 mr-2"></h1>
                    <h5 class="font-weight-semi-bold m-0">Free Shipping</h5>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                <div class="d-flex align-items-center bg-light mb-4" style="padding: 30px;">
                    <h1 class="fas fa-exchange-alt text-danger m-0 mr-3"></h1>
                    <h5 class="font-weight-semi-bold m-0">14-Day Return</h5>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                <div class="d-flex align-items-center bg-light mb-4" style="padding: 30px;">
                    <h1 class="fa fa-phone-volume text-danger m-0 mr-3"></h1>
                    <h5 class="font-weight-semi-bold m-0">24/7 Support</h5>
                </div>
            </div>
        </div>
    </div>
    <!-- Featured End -->


    <!-- Categories Start -->
    <div class="container-fluid pt-5">
        <h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4"><span class="bg-secondary pr-3">Categories</span></h2>
        <div class="row px-xl-5 pb-3">
            @foreach($categories as $category)
                <div class="col-lg-3 col-md-4 col-sm-6 pb-1">
                    <a class="text-decoration-none" href="{{ url('category/' . ($category->slug ?? '')) }}">
                        <div class="cat-item d-flex align-items-center mb-4">
                            <div class="overflow-hidden" style="width: 100px; height: 100px;">
                                <img 
                                    class="img-fluid" 
                                    src="{{ $category->image 
                                            ? asset('uploads/category/thumbnail/' . $category->image) 
                                            : asset('uploads/category/thumbnail/no-image.jpg') }}" 
                                    alt="{{ $category->category_name }}">
                            </div>
                            <div class="flex-fill pl-3">
                                <h6>{{ $category->category_name }}</h6>
                                <small class="text-body">{{ \Str::limit(strip_tags($category->description), 20, '...') }}</small>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach

        </div>
    </div>
    <!-- Categories End -->


    <!-- Products Start -->
    <div class="container-fluid pt-5 pb-3">
        <h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4"><span class="bg-secondary pr-3">Featured Products</span></h2>
        <div class="row px-xl-5">

            @foreach($products as $product)
            <div class="col-lg-3 col-md-4 col-sm-6 pb-1">
                <div class="product-item bg-light mb-4">
                    <div class="product-img position-relative overflow-hidden">
                        <img class="img-fluid w-100" 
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

                            <a href="javascript:void(0);" 
                               class="btn btn-outline-dark btn-square add-to-wishlist" 
                               data-id="{{ $product->id }}">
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
                            <h5>BDT {{ number_format($product->discount_price, 2) }}</h5>
                            @if($product->discount_percentage > 0)
                                <div class="position-absolute bg-danger text-white px-2 py-1" 
                                     style="top:10px; right:20px; border-radius:5px; font-size:12px; z-index:20;">
                                    -{{ $product->discount_percentage }}%
                                </div>
                            @endif

                        </div>
                        <div class="d-flex align-items-center justify-content-center mb-1">
                            @for ($i = 1; $i <= 5; $i++)
                                <small class="fa fa-star {{ $i <= $product->rating ? 'text-danger' : 'text-muted' }} mr-1"></small>
                            @endfor
                            <small>({{ $product->variants->sum('stock') }} in stock)</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal -->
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
                          // ✅ প্রথমে sizes এবং colors extract করুন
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

                          <!-- Size Select -->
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

                          <!-- Color Select -->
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

        </div>
    </div>
    <!-- Products End -->


    <!-- Offer Start -->
    <div class="container-fluid pt-5 pb-3">
        <div class="row px-xl-5">
            @foreach($special_offer as $offer)
                <div class="col-md-6">
                    <div class="product-offer mb-30" style="height: 300px;">
                        <img class="img-fluid" 
                             src="{{ asset('uploads/special-offer/full/' . ($offer->image ?? 'no-image.jpg')) }}" 
                             alt="{{ $offer->offer_text }}">

                        <div class="offer-text">
                            <h6 class="text-white text-uppercase">
                                {{ $offer->offer_text }}
                            </h6>

                            @if($offer->sub_title)
                                <h3 class="text-white mb-3">
                                    {{ $offer->sub_title }}
                                </h3>
                            @endif

                            @if($offer->button_text && $offer->button_link)
                                <a href="{{ $offer->button_link }}" 
                                   class="btn btn-danger">
                                   {{ $offer->button_text }}
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <!-- Offer End -->


    <!-- Recent Products Start -->
    <div class="container-fluid pt-5 pb-3">
        <h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4">
            <span class="bg-secondary pr-3">Recent Products</span>
        </h2>
        <div class="row px-xl-5">

            @foreach($recent_products as $product)
            <div class="col-lg-3 col-md-4 col-sm-6 pb-1">
                <div class="product-item bg-light mb-4 position-relative">

                    {{-- 🏷️ Discount Badge --}}
                    @php
                        $discount = 0;
                        if ($product->price > 0 && $product->discount_price < $product->price) {
                            $discount = round((($product->price - $product->discount_price) / $product->price) * 100);
                        }
                    @endphp

                    @if($discount > 0)
                        <div class="position-absolute bg-danger text-white px-2 py-1" 
                             style="top: 10px; right: 10px; border-radius: 5px; font-size: 12px;">
                            -{{ $discount }}%
                        </div>
                    @endif

                    <div class="product-img position-relative overflow-hidden">
                        <img class="img-fluid w-100"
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

                            <a href="javascript:void(0);" 
                               class="btn btn-outline-dark btn-square add-to-wishlist" 
                               data-id="{{ $product->id }}">
                                <i class="far fa-heart"></i>
                            </a>

                            <a class="btn btn-outline-dark btn-square" 
                               href="{{ route('product.product-details', $product->slug) }}">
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
                            <h5>BDT {{ number_format($product->discount_price, 2) }}</h5>
                            @if($product->discount_percentage > 0)
                                <div class="position-absolute bg-danger text-white px-2 py-1" 
                                     style="top:10px; right:10px; border-radius:5px; font-size:12px; z-index:20;">
                                    -{{ $product->discount_percentage }}%
                                </div>
                            @endif

                        </div>
                        <div class="d-flex align-items-center justify-content-center mb-1">
                            @for ($i = 1; $i <= 5; $i++)
                                <small class="fa fa-star {{ $i <= $product->rating ? 'text-danger' : 'text-muted' }} mr-1"></small>
                            @endfor
                            <small>({{ $product->variants->sum('stock') }} in stock)</small>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

        </div>
    </div>
    <!-- Recent Products End -->



    <!-- Vendor Start -->
    <div class="container-fluid py-5">
        <div class="row px-xl-5">
            <div class="col">
                <div class="owl-carousel vendor-carousel">
                    <div class="bg-light p-4">
                        <img src="{{ URL::asset('frontend/assets/img/vendor-1.jpg')}}" alt="">
                    </div>
                    <div class="bg-light p-4">
                        <img src="{{ URL::asset('frontend/assets/img/vendor-2.jpg')}}" alt="">
                    </div>
                    <div class="bg-light p-4">
                        <img src="{{ URL::asset('frontend/assets/img/vendor-3.jpg')}}" alt="">
                    </div>
                    <div class="bg-light p-4">
                        <img src="{{ URL::asset('frontend/assets/img/vendor-4.jpg')}}" alt="">
                    </div>
                    <div class="bg-light p-4">
                        <img src="{{ URL::asset('frontend/assets/img/vendor-5.jpg')}}" alt="">
                    </div>
                    <div class="bg-light p-4">
                        <img src="{{ URL::asset('frontend/assets/img/vendor-6.jpg')}}" alt="">
                    </div>
                    <div class="bg-light p-4">
                        <img src="{{ URL::asset('frontend/assets/img/vendor-7.jpg')}}" alt="">
                    </div>
                    <div class="bg-light p-4">
                        <img src="{{ URL::asset('frontend/assets/img/vendor-8.jpg')}}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Vendor End -->

@endsection 

@section('footer-script')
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

            if (!size || !color) {
                if (stockContainer) stockContainer.style.display = 'none';
                quantityInput.max = 1;
                variantIdInput.value = '';
            } else {
                const variants = productVariants[productId] || [];

                const matchingVariants = variants.filter(v => {
                    const variantSizes = (v.size || '').split(',').map(s => s.trim().toLowerCase());
                    const variantColors = (v.color || '').split(',').map(c => c.trim().toLowerCase());
                    return variantSizes.includes(size.toLowerCase().trim()) &&
                           variantColors.includes(color.toLowerCase().trim());
                });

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

            if (sizeSelect) form.querySelector('.selected-size-input').value = size;
            if (colorSelect) form.querySelector('.selected-color-input').value = color;
        }

        if (sizeSelect) sizeSelect.addEventListener('change', checkStock);
        if (colorSelect) colorSelect.addEventListener('change', checkStock);
        
        // Run once on modal open to set default
        checkStock();
    });


    /* ===========================
       🛒 ADD TO CART
    ============================ */
    document.querySelectorAll('.add-to-cart-form').forEach(form => {
        const btn = form.querySelector('.add-cart-btn');
        if (!btn) return;

        btn.addEventListener('click', function(e) {
        e.preventDefault();

        const variantId = form.querySelector('.variant-id-input').value;
        const size = form.querySelector('.selected-size-input').value;
        const color = form.querySelector('.selected-color-input').value;
        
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
                
                // ✅ Form reset করুন যাতে পরবর্তী selection clean থাকে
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