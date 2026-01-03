@extends('frontend.layouts.app')

@section('content')
<div class="container my-5">
    <h2 class="mb-4">My Orders</h2>

    @forelse($orders as $order)
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-danger text-white">
                <strong>Order #{{ $order->order_number }}</strong> 
                <span class="badge bg-light text-dark float-end">{{ $order->status }}</span>
            </div>
            <div class="card-body">
                <p><strong>Name:</strong> {{ $order->full_name }}</p>
                <p><strong>Email:</strong> {{ $order->email }}</p>
                <p><strong>Mobile:</strong> {{ $order->mobile }}</p>
                <p><strong>Address:</strong> {{ $order->address }}</p>
                <p><strong>Payment:</strong> {{ ucfirst($order->payment_method) }}</p>

                <table class="table table-bordered mt-3">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Qty</th>
                            <th>Price</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item->product_name }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>BDT {{ number_format($item->price, 2) }}</td>
                                <td>BDT {{ number_format($item->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <p class="text-end mt-3">
                    <strong>Subtotal:</strong> BDT {{ number_format($order->subtotal, 2) }} <br>
                    <strong>Shipping:</strong> BDT {{ number_format($order->shipping, 2) }} <br>
                    <strong>Total:</strong> BDT {{ number_format($order->total, 2) }}
                </p>
            </div>
        </div>
    @empty
        <div class="alert alert-info">No orders found!</div>
    @endforelse
</div>
@endsection
