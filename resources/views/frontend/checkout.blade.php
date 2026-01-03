@extends('frontend.layouts.app')

@section('content')

<!-- Breadcrumb -->
<div class="container-fluid">
    <div class="row px-xl-5">
        <div class="col-12">
            <nav class="breadcrumb bg-light mb-30">
                <a class="breadcrumb-item text-dark" href="{{ URL('/') }}">Home</a>
                <a class="breadcrumb-item text-dark" href="{{ route('shop') }}">Shop</a>
                <span class="breadcrumb-item active">Checkout</span>
            </nav>
        </div>
    </div>
</div>

<!-- Checkout Start -->
<div class="container-fluid">
    <form action="{{ route('checkout.placeOrder') }}" method="POST">
        @csrf
        <div class="row px-xl-5">
            
            <!-- 🧾 Left Side: Billing Details -->
            <div class="col-lg-8">
                <h5 class="section-title position-relative text-uppercase mb-3">
                    <span class="bg-secondary pr-3">Billing Details</span>
                </h5>

                <div class="bg-light p-30 mb-5 rounded">
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label>Full Name</label>
                            <input class="form-control" type="text" name="full_name" required placeholder="John Doe">
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Email</label>
                            <input class="form-control" type="email" name="email" required placeholder="example@email.com">
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Mobile No</label>
                            <input class="form-control" type="text" name="mobile" required placeholder="+123 456 789">
                        </div>

                        <div class="col-md-12 form-group">
                            <label>Address</label>
                            <textarea class="form-control" name="address" rows="3" required placeholder="123 Street, City Name"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 💳 Right Side: Order Summary -->
            <div class="col-lg-4">
                <h5 class="section-title position-relative text-uppercase mb-3">
                    <span class="bg-secondary pr-3">Order Total</span>
                </h5>

                <div class="bg-light p-30 mb-5 rounded">
                    <div class="border-bottom">
                        <h6 class="mb-3">Products</h6>
                        @foreach($cart as $index => $item)
                            <div class="mb-3 border-bottom pb-2">
                                <p class="mb-1">
                                    <strong>{{ $item['name'] }}</strong> × {{ $item['quantity'] }}
                                </p>
                                <p class="small mb-1">
                                    Color: <strong>{{ $item['color'] ?? 'N/A' }}</strong><br>
                                    Size: <strong>{{ $item['size'] ?? 'N/A' }}</strong>
                                </p>
                                <p class="text-end mb-0">
                                    ${{ number_format($item['price'] * $item['quantity'], 2) }}
                                </p>

                                <!-- Hidden Inputs -->
                                <input type="hidden" name="cart[{{ $index }}][product_id]" value="{{ $item['product_id'] }}">
                                <input type="hidden" name="cart[{{ $index }}][name]" value="{{ $item['name'] }}">
                                <input type="hidden" name="cart[{{ $index }}][price]" value="{{ $item['price'] }}">
                                <input type="hidden" name="cart[{{ $index }}][quantity]" value="{{ $item['quantity'] }}">
                                <input type="hidden" name="cart[{{ $index }}][color]" value="{{ $item['color'] ?? '' }}">
                                <input type="hidden" name="cart[{{ $index }}][size]" value="{{ $item['size'] ?? '' }}">
                            </div>
                        @endforeach
                    </div>

                    <div class="border-bottom pt-3 pb-2">
                        <div class="d-flex justify-content-between mb-3">
                            <h6>Subtotal</h6>
                            <h6 id="subtotal">${{ number_format($subtotal, 2) }}</h6>
                        </div>

                        <div class="form-group">
                            <label for="shipping">Shipping</label>
                            <select id="shipping" name="shipping" class="form-control" required>
                                <option value="70" {{ old('shipping') == 70 ? 'selected' : '' }}>Inside Dhaka - $70</option>
                                <option value="140" {{ old('shipping') == 140 ? 'selected' : '' }}>Outside Dhaka - $140</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-between">
                            <h6 class="font-weight-medium">Shipping Cost</h6>
                            <h6 class="font-weight-medium" id="shipping-cost">${{ number_format($shipping ?? 70, 2) }}</h6>
                        </div>
                    </div>

                    <div class="pt-2">
                        <div class="d-flex justify-content-between mt-2">
                            <h5>Total</h5>
                            <h5 id="total">${{ number_format($subtotal + ($shipping ?? 70), 2) }}</h5>
                        </div>
                    </div>
                </div>

                <!-- Payment Section -->
                <div class="mb-5">
                    <h5 class="section-title position-relative text-uppercase mb-3">
                        <span class="bg-secondary pr-3">Payment Method</span>
                    </h5>

                    <div class="bg-light p-30 rounded">
                        <div class="form-group border-bottom pb-3 mb-3">
                            <div class="custom-control custom-radio d-flex align-items-center">
                                <input type="radio" class="custom-control-input" name="payment" value="sslcommerz" id="sslcommerz" required>
                                <label class="custom-control-label font-weight-bold ml-2" for="sslcommerz">
                                    Pay with <span class="text-success">SSLCommerz</span>
                                </label>
                            </div>
                            <p class="small text-muted mt-1 ml-4">
                                Secure online payment through SSLCommerz — supports bKash, Nagad, Rocket, Visa, MasterCard & more.
                            </p>
                            <div class="text-center mt-3">
                                <a target="_blank" href="https://www.sslcommerz.com/" title="SSLCommerz">
                                    <img style="width:300px;height:auto;" src="https://securepay.sslcommerz.com/public/image/SSLCommerz-Pay-With-logo-All-Size-01.png" />
                                </a>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-radio d-flex align-items-center">
                                <input type="radio" class="custom-control-input" name="payment" value="cod" id="cod">
                                <label class="custom-control-label font-weight-bold ml-2" for="cod">
                                    Cash on Delivery <span class="text-muted">(Pay delivery charge in advance)</span>
                                </label>
                            </div>
                            <p class="small text-muted mt-1 ml-4">
                                Pay only delivery charge in advance via bKash/Nagad, then pay rest after receiving order.
                            </p>
                        </div>

                        <button type="submit" class="btn btn-block btn-success font-weight-bold py-3 mt-4">
                            Place Order
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection


@section('footer-script')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const paymentRadios = document.querySelectorAll('input[name="payment"]');
        const totalEl = document.getElementById('total');
        const shippingSelect = document.getElementById('shipping');
        const subtotal = parseFloat({{ $subtotal }});

        // Custom alert message container তৈরি করব
        const alertBox = document.createElement('div');
        alertBox.id = 'custom-alert';
        alertBox.style.display = 'none';
        alertBox.style.position = 'fixed';
        alertBox.style.bottom = '20px';
        alertBox.style.right = '20px';
        alertBox.style.zIndex = '9999';
        alertBox.style.padding = '15px 20px';
        alertBox.style.borderRadius = '8px';
        alertBox.style.fontWeight = '600';
        alertBox.style.boxShadow = '0 4px 10px rgba(0,0,0,0.2)';
        alertBox.style.color = '#fff';
        alertBox.style.transition = 'all 0.3s ease';
        document.body.appendChild(alertBox);

        // Function: show custom alert
        function showAlert(message, type = 'info') {
            alertBox.textContent = message;

            if (type === 'success') {
                alertBox.style.backgroundColor = '#28a745';
            } else if (type === 'warning') {
                alertBox.style.backgroundColor = '#ffc107';
                alertBox.style.color = '#000';
            } else if (type === 'error') {
                alertBox.style.backgroundColor = '#dc3545';
            } else {
                alertBox.style.backgroundColor = '#17a2b8';
            }

            alertBox.style.display = 'block';
            alertBox.style.opacity = '1';

            setTimeout(() => {
                alertBox.style.opacity = '0';
                setTimeout(() => alertBox.style.display = 'none', 500);
            }, 4000);
        }

        function updateTotal() {
            const shipping = parseFloat(shippingSelect.value);
            const total = subtotal + shipping;
            document.getElementById('shipping-cost').textContent = '$' + shipping.toFixed(2);
            totalEl.textContent = '$' + total.toFixed(2);
            return total;
        }

        updateTotal();

        paymentRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                const total = updateTotal();
                const shipping = parseFloat(shippingSelect.value);

                if (this.value === 'bkash_full') {
                    showAlert(`✅ আপনি সম্পূর্ণ অর্থ ($${total.toFixed(2)}) বিকাশে প্রদান করবেন।`, 'success');
                } 
                else if (this.value === 'cod') {
                    showAlert(`⚠️ Cash on Delivery নির্বাচন করেছেন। আগে কেবল ডেলিভারি চার্জ ($${shipping.toFixed(2)}) বিকাশে দিতে হবে।`, 'warning');
                }
            });
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const shippingSelect = document.getElementById('shipping');
        const shippingCostEl = document.getElementById('shipping-cost');
        const totalEl = document.getElementById('total');
        const subtotal = parseFloat({{ $subtotal }});

        function updateTotal() {
            const shipping = parseFloat(shippingSelect.value);
            const total = subtotal + shipping;
            shippingCostEl.textContent = '$' + shipping.toFixed(2);
            totalEl.textContent = '$' + total.toFixed(2);
        }

        shippingSelect.addEventListener('change', updateTotal);
    });
</script>
@endsection
