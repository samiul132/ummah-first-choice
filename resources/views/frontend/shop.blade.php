@extends('frontend.layouts.app')

@section('content') 

<div id="floating-alert-container"
     style="position: fixed; bottom: 20px; right: 20px; z-index: 2000; min-width: 300px;"></div>

<!-- Breadcrumb Start -->
<div class="container-fluid">
    <div class="row px-xl-5">
        <div class="col-12">
            <nav class="breadcrumb bg-light mb-30">
                <a class="breadcrumb-item text-dark" href="{{ route('home') }}">Home</a>
                <a class="breadcrumb-item text-dark" href="{{ route('shop') }}">Shop</a>
                <span class="breadcrumb-item active">Shop List</span>
            </nav>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->

<!-- Shop Start -->
<div class="container-fluid">
    <div class="row px-xl-5">
        <!-- Shop Sidebar Start -->
        <div class="col-lg-3 col-md-4">
            <form id="filterForm" method="GET" action="{{ route('shop') }}">
                
                <!-- Price Start -->
                <h5 class="section-title position-relative text-uppercase mb-3">
                    <span class="bg-secondary pr-3">Filter by price</span>
                </h5>
                <div class="bg-light p-4 mb-30">
                    <div class="form-group mb-3">
                        <label for="min_price" class="font-weight-bold">Min Price ($):</label>
                        <input type="number" name="min_price" id="min_price"
                               class="form-control"
                               value="{{ request('min_price') }}"
                               placeholder="e.g. 50" min="0" step="1">
                    </div>

                    <div class="form-group mb-3">
                        <label for="max_price" class="font-weight-bold">Max Price ($):</label>
                        <input type="number" name="max_price" id="max_price"
                               class="form-control"
                               value="{{ request('max_price') }}"
                               placeholder="e.g. 500" min="0" step="1">
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fa fa-filter"></i> Apply Filter
                    </button>

                    @if(request('min_price') || request('max_price'))
                        <a href="{{ route('shop') }}" class="btn btn-outline-danger btn-block mt-2">
                            <i class="fa fa-times"></i> Clear Filter
                        </a>
                    @endif
                </div>
                <!-- Price End -->

                <!-- Color Start -->
                <h5 class="section-title position-relative text-uppercase mb-3">
                    <span class="bg-secondary pr-3">Filter by color</span>
                </h5>
                <div class="bg-light p-4 mb-30">
                    <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                        <input type="checkbox" class="custom-control-input" id="color-all"
                               {{ !request('colors') ? 'checked' : '' }}>
                        <label class="custom-control-label" for="color-all">All Color</label>
                        <span class="badge border font-weight-normal">{{ $allProductsCount }}</span>
                    </div>
                    
                    @foreach($colors as $colorKey => $colorData)
                    <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                        <input type="checkbox" class="custom-control-input filter-checkbox"
                               name="colors[]"
                               value="{{ $colorKey }}"
                               id="color-{{ $loop->iteration }}"
                               {{ in_array($colorKey, request('colors', [])) ? 'checked' : '' }}>
                        <label class="custom-control-label" for="color-{{ $loop->iteration }}">
                            {{ $colorData['name'] }}
                        </label>
                        <span class="badge border font-weight-normal">{{ $colorData['count'] }}</span>
                    </div>
                    @endforeach
                </div>
                <!-- Color End -->

                <!-- Size Start -->
                <h5 class="section-title position-relative text-uppercase mb-3">
                    <span class="bg-secondary pr-3">Filter by size</span>
                </h5>
                <div class="bg-light p-4 mb-30">
                    <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                        <input type="checkbox" class="custom-control-input" id="size-all"
                               {{ !request('sizes') ? 'checked' : '' }}>
                        <label class="custom-control-label" for="size-all">All Size</label>
                        <span class="badge border font-weight-normal">{{ $allProductsCount }}</span>
                    </div>
                    
                    @foreach($sizes as $sizeKey => $sizeData)
                    <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                        <input type="checkbox" class="custom-control-input filter-checkbox"
                               name="sizes[]"
                               value="{{ $sizeKey }}"
                               id="size-{{ $loop->iteration }}"
                               {{ in_array($sizeKey, request('sizes', [])) ? 'checked' : '' }}>
                        <label class="custom-control-label" for="size-{{ $loop->iteration }}">
                            {{ $sizeData['name'] }}
                        </label>
                        <span class="badge border font-weight-normal">{{ $sizeData['count'] }}</span>
                    </div>
                    @endforeach
                </div>
                <!-- Size End -->

            </form>
        </div>
        <!-- Shop Sidebar End -->


        <!-- Shop Product Start -->
        <div class="col-lg-9 col-md-8">
            <div class="row pb-3">
                <div class="col-12 pb-1">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div>
                            <button class="btn btn-sm btn-light"><i class="fa fa-th-large"></i></button>
                            <button class="btn btn-sm btn-light ml-2"><i class="fa fa-bars"></i></button>
                        </div>
                        <div class="ml-2">
                            <div class="btn-group">
                                <button type="button" class="btn btn-sm btn-light dropdown-toggle" data-toggle="dropdown">
                                    Sorting
                                </button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item-1 sort-option" href="#" data-sort="latest">Latest</a>
                                    <a class="dropdown-item-1 sort-option" href="#" data-sort="popularity">Popularity</a>
                                    <a class="dropdown-item-1 sort-option" href="#" data-sort="rating">Best Rating</a>
                                    <a class="dropdown-item-1 sort-option" href="#" data-sort="price_low">Price: Low to High</a>
                                    <a class="dropdown-item-1 sort-option" href="#" data-sort="price_high">Price: High to Low</a>
                                </div>
                            </div>
                            <div class="btn-group ml-2">
                                <button type="button" class="btn btn-sm btn-light dropdown-toggle" data-toggle="dropdown">
                                    Showing
                                </button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item-1 show-option" href="#" data-show="5">5</a>
                                    <a class="dropdown-item-1 show-option" href="#" data-show="10">10</a>
                                    <a class="dropdown-item-1 show-option" href="#" data-show="18">18</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @forelse($products as $product)
                <div class="col-lg-4 col-md-6 col-sm-6 pb-1">
                    <div class="product-item bg-light mb-4 position-relative">
                        @php
                            // 🧮 Discount percentage হিসাব
                            $discount = 0;
                            if ($product->price > 0 && $product->discount_price && $product->discount_price < $product->price) {
                                $discount = round((($product->price - $product->discount_price) / $product->price) * 100);
                            }
                        @endphp

                        {{-- 🔖 Discount Badge --}}
                        @if($discount > 0)
                            <div class="position-absolute bg-danger text-white px-2 py-1 shadow"
                                 style="top:10px; right:10px; border-radius:5px; font-size:12px; z-index:20;">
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
                                <h5>${{ number_format($product->discount_price, 2) }}</h5>
                                @if($product->discount_price < $product->price)
                                    <h6 class="text-muted ml-2"><del>${{ number_format($product->price, 2) }}</del></h6>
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
                              // ✅ Extract individual sizes and colors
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

                              <button type="button" class="btn btn-primary btn-block add-cart-btn">
                                  <i class="fa fa-shopping-cart"></i> Add to Cart
                              </button>
                          </form>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- End Modal -->

                @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <h5>No products found matching your filters.</h5>
                    </div>
                </div>
                @endforelse

                <div class="col-12">
                    <nav>
                        {{ $products->links('pagination::bootstrap-4') }}
                    </nav>
                </div>
            </div>
        </div>
        <!-- Shop Product End -->
    </div>
</div>
<!-- Shop End -->
    
@endsection 

@section('footer-script')
<script>
// Product variants data
const productVariants = @json($products->mapWithKeys(function($product) {
    return [$product->id => $product->variants];
}));

$(document).ready(function() {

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
       🛒 ADD TO CART
    ============================ */
    $(document).on('click', '.add-cart-btn', function(e) {
        e.preventDefault();
        
        const form = $(this).closest('.add-to-cart-form')[0];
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

                if ($('#cartCount').length) {
                    $('#cartCount').text(data.count);
                }
                if ($('#cartTotal').length) {
                    $('#cartTotal').text(`BDT ${parseFloat(data.total).toFixed(2)}`);
                }

                $(form).closest('.modal').modal('hide');
                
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

    /* ===========================
       ❤️ ADD TO WISHLIST
    ============================ */
    $(document).on('click', '.add-to-wishlist', function(e) {
        e.preventDefault();

        const productId = $(this).data('id');
        const url = "{{ route('wishlist.add') }}";
        const icon = $(this).find('i');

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
                showFloatingAlert(data.message || '❤️ Added to wishlist!', 'success');

                if ($('#wishlistCount').length) {
                    $('#wishlistCount').text(data.count);
                }

                icon.removeClass('far').addClass('fas text-danger');
            } else {
                showFloatingAlert(data.message || '❌ Failed to add to wishlist.', 'danger');
            }
        })
        .catch(err => {
            console.error(err);
            showFloatingAlert('⚠️ Something went wrong while adding to wishlist.', 'danger');
        });
    });

    /* ===========================
       🔍 FILTER FUNCTIONALITY
    ============================ */
    $('.filter-checkbox').on('change', function() {
        $('#filterForm').submit();
    });
    
    $('#price-all, #color-all, #size-all').on('change', function() {
        if($(this).is(':checked')) {
            $(this).closest('.bg-light').find('.filter-checkbox').prop('checked', false);
            $('#filterForm').submit();
        }
    });
    
    /* ===========================
       📊 SORTING
    ============================ */
    $('.sort-option').on('click', function(e) {
        e.preventDefault();
        var sortValue = $(this).data('sort');
        var url = new URL(window.location.href);
        url.searchParams.set('sort', sortValue);
        window.location.href = url.toString();
    });
    
    /* ===========================
       📄 SHOW PER PAGE
    ============================ */
    $('.show-option').on('click', function(e) {
        e.preventDefault();
        var showValue = $(this).data('show');
        var url = new URL(window.location.href);
        url.searchParams.set('show', showValue);
        window.location.href = url.toString();
    });

    /* ===========================
       🔔 Floating Alert Helper
    ============================ */
    function showFloatingAlert(message, type) {
        const container = $('#floating-alert-container');
        const alert = $(`
            <div class="alert alert-${type} alert-dismissible fade show shadow" role="alert">
                <i class="fa ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-2"></i> 
                ${message}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        `);
        
        container.append(alert);

        setTimeout(() => {
            alert.alert('close');
        }, 4000);
    }
});
</script>
@endsection