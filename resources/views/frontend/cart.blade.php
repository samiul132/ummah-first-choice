@extends('frontend.layouts.app')

@section('content') 

<!-- Breadcrumb Start -->
<div class="container-fluid">
    <div class="row px-xl-5">
        <div class="col-12">
            <nav class="breadcrumb bg-light mb-30">
                <a class="breadcrumb-item text-dark" href="{{ url('/') }}">Home</a>
                <span class="breadcrumb-item active">Shopping Cart</span>
            </nav>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->

<!-- Alert Container -->
<div class="container-fluid px-xl-5">
    <div id="alert-container"></div>
</div>

<!-- Cart Start -->
<div class="container-fluid">
    <div class="row px-xl-5">
        <div class="col-lg-9 table-responsive mb-5">
            <table class="table table-light table-borderless table-hover text-center mb-0">
                <thead class="thead-dark">
                    <tr>
                        <th>Product</th>
                        <th>Color</th>
                        <th>Size</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Remove</th>
                    </tr>
                </thead>
                <tbody class="align-middle">
                    @forelse ($cart as $uniqueKey => $item)
                        <tr data-cart-id="{{ $uniqueKey }}" data-price="{{ $item['price'] }}">
                            <td class="align-middle">
                                <img src="{{ asset('uploads/product/full/' . $item['image']) }}" 
                                     alt="{{ $item['name'] }}" 
                                     style="width: 50px;">
                                {{ $item['name'] }}
                            </td>

                            <td class="align-middle">{{ $item['color'] ?? '-' }}</td>
                            <td class="align-middle">{{ $item['size'] ?? '-' }}</td>
                            <td class="align-middle">BDT {{ number_format($item['price'], 2) }}</td>

                            <td class="align-middle">
                                <form action="{{ route('cart.addOne') }}" method="POST" 
                                      onsubmit="return handleAddOne(event, '{{ $uniqueKey }}')">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $uniqueKey }}">
                                    <button type="submit" class="btn btn-sm btn-success">+</button>
                                </form>

                                <span class="mx-2 quantity-{{ $uniqueKey }}">{{ $item['quantity'] }}</span>

                                <form action="{{ route('cart.removeOne', $uniqueKey) }}" method="POST"  
                                      onsubmit="return handleRemoveOne(event, '{{ $uniqueKey }}')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">-</button>
                                </form>
                            </td>

                            <td class="align-middle total-{{ $uniqueKey }}">
                                BDT {{ number_format($item['price'] * $item['quantity'], 2) }}
                            </td>

                            <td class="align-middle">
                                <a href="{{ url('/cart/remove/' . $uniqueKey) }}" class="btn btn-sm btn-danger">
                                    <i class="fa fa-times"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                Your cart is empty! <br>
                                <a href="{{ url('/') }}" class="btn btn-danger mt-3">Go Shopping</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(count($cart))
        <div class="col-lg-3">
            <h5 class="section-title position-relative text-uppercase mb-3">
                <span class="bg-secondary pr-3">Cart Summary</span>
            </h5>

            <div class="bg-light p-30 mb-5">
                <div class="border-bottom pb-2">
                    <div class="d-flex justify-content-between mb-3">
                        <h6>Subtotal</h6>
                        <h6 id="cart-subtotal">${{ number_format($total, 2) }}</h6>
                    </div>
                </div>
                <div class="pt-2">
                    <div class="d-flex justify-content-between mt-2">
                        <h5>Total</h5>
                        <h5 id="cart-total">${{ number_format($total + 10, 2) }}</h5>
                    </div>

                    <a href="{{ route('checkout', ['source' => 'cart']) }}" 
                       class="btn btn-block btn-danger font-weight-bold my-3 py-3">
                        Proceed To Checkout
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
<!-- Cart End -->

<script>
// Get CSRF Token
function getToken() {
    var meta = document.querySelector('meta[name="csrf-token"]');
    if (meta) return meta.getAttribute('content');
    var input = document.querySelector('input[name="_token"]');
    return input ? input.value : '';
}

// Handle Add One (+)
function handleAddOne(event, cartId) {
    event.preventDefault();
    
    var form = event.target;
    var button = form.querySelector('button');
    button.disabled = true;
    
    var xhr = new XMLHttpRequest();
    xhr.open('POST', '{{ route("cart.addOne") }}', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    
    xhr.onload = function() {
        button.disabled = false;
        
        if (xhr.status === 200) {
            try {
                var response = JSON.parse(xhr.responseText);
                
                if (response.success) {
                    // Update quantity
                    var qtyEl = document.querySelector('.quantity-' + cartId);
                    var currentQty = parseInt(qtyEl.textContent);
                    qtyEl.textContent = currentQty + 1;
                    
                    // Update totals
                    updateAllTotals();
                    
                    // Show success alert
                    showAlert('success', 'Quantity increased successfully!');
                } else {
                    showAlert('warning', response.message || 'Could not increase quantity');
                }
            } catch(e) {
                console.error('Parse error:', e);
                showAlert('danger', 'Error processing response');
            }
        } else {
            showAlert('danger', 'Server error occurred');
        }
    };
    
    xhr.onerror = function() {
        button.disabled = false;
        showAlert('danger', 'Network error occurred');
    };
    
    xhr.send('_token=' + encodeURIComponent(getToken()) + '&product_id=' + encodeURIComponent(cartId));
    
    return false;
}

// Handle Remove One (-)
function handleRemoveOne(event, cartId) {
    event.preventDefault();
    
    var qtyEl = document.querySelector('.quantity-' + cartId);
    var currentQty = parseInt(qtyEl.textContent);
    
    if (currentQty <= 1) {
        if (!confirm('Remove this item from cart?')) {
            return false;
        }
        // Let it submit normally to remove
        event.target.submit();
        return true;
    }
    
    var form = event.target;
    var button = form.querySelector('button');
    button.disabled = true;
    
    var xhr = new XMLHttpRequest();
    xhr.open('POST', form.action, true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    
    xhr.onload = function() {
        button.disabled = false;
        
        // Update quantity (even if no JSON response)
        qtyEl.textContent = currentQty - 1;
        
        // Update totals
        updateAllTotals();
        
        // Show success alert
        showAlert('success', 'Quantity decreased successfully!');
    };
    
    xhr.onerror = function() {
        button.disabled = false;
        showAlert('danger', 'Network error occurred');
    };
    
    xhr.send('_token=' + encodeURIComponent(getToken()));
    
    return false;
}

// Update all totals
function updateAllTotals() {
    var subtotal = 0;
    
    var rows = document.querySelectorAll('[data-cart-id]');
    rows.forEach(function(row) {
        var cartId = row.getAttribute('data-cart-id');
        var price = parseFloat(row.getAttribute('data-price'));
        var qtyEl = document.querySelector('.quantity-' + CSS.escape(cartId));
        var qty = parseInt(qtyEl.textContent);
        var itemTotal = price * qty;
        
        var totalEl = document.querySelector('.total-' + CSS.escape(cartId));
        totalEl.textContent = 'BDT ' + itemTotal.toFixed(2);
        
        subtotal += itemTotal;
    });
    
    var subtotalEl = document.getElementById('cart-subtotal');
    var totalEl = document.getElementById('cart-total');
    
    if (subtotalEl) subtotalEl.textContent = 'BDT ' + subtotal.toFixed(2);
    if (totalEl) totalEl.textContent = 'BDT ' + (subtotal + 10).toFixed(2);
}

// Show alert
function showAlert(type, message) {
    var alertDiv = document.createElement('div');
    alertDiv.className = 'alert alert-' + type + ' alert-dismissible fade show';
    alertDiv.innerHTML = '<strong>' + 
        (type === 'success' ? 'Success!' : type === 'warning' ? 'Warning!' : 'Error!') + 
        '</strong> ' + message +
        '<button type="button" class="close" data-dismiss="alert">' +
        '<span>&times;</span></button>';
    
    var container = document.getElementById('alert-container');
    container.innerHTML = '';
    container.appendChild(alertDiv);
    
    window.scrollTo({ top: 0, behavior: 'smooth' });
    
    setTimeout(function() {
        alertDiv.style.display = 'none';
    }, 3000);
}
</script>

@endsection