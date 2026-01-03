@extends('admin.layouts.app')

@section('content')
<div class="page-content">
    <div class="container-fluid">

        <!-- Page Title -->
        <div class="row mb-3">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h4 class="mb-0 text-dark font-size-18">Order Details - #{{ $order->order_number }}</h4>
                <a href="{{ url('admin/order') }}" class="btn btn-primary">
                    <i class="mdi mdi-arrow-left"></i> Back to Orders
                </a>
            </div>
        </div>

        <!-- Flash Messages -->
        <div class="row">
            <div class="col-12">
                @include('admin/layouts/flash-message')
                @include('admin/layouts/validation-message')
            </div>
        </div>

        <!-- Order Info Card -->
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary">
                        <h5 class="mb-0 text-white">Customer & Order Information</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless mb-0">
                            <tr>
                                <th width="30%">Full Name:</th>
                                <td>{{ $order->full_name }}</td>
                            </tr>
                            <tr>
                                <th>Email:</th>
                                <td>{{ $order->email }}</td>
                            </tr>
                            <tr>
                                <th>Mobile:</th>
                                <td>{{ $order->mobile }}</td>
                            </tr>
                            <tr>
                                <th>Address:</th>
                                <td>{{ $order->address }}</td>
                            </tr>
                            <tr>
                                <th>Payment Method:</th>
                                <td><span class="badge bg-info text-white">{{ strtoupper($order->payment_method) }}</span></td>
                            </tr>
                            <tr>
                                <th>Status:</th>
                                <td>
                                    @if($order->status == 'Pending')
                                        <span style="color: orange;">{{ $order->status }}</span>
                                    @elseif($order->status == 'Confirmed')
                                        <span style="color: green;">{{ $order->status }}</span>
                                    @elseif($order->status == 'Cancelled')
                                        <span style="color: red;">{{ $order->status }}</span>
                                    @else
                                        <span style="color: gray;">{{ $order->status }}</span>
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <th>Delivery Status:</th>
                                <td>
                                    @if($order->delivery_status == 'Delivered')
                                        <span style="color: green;">{{ $order->delivery_status }}</span>
                                    @elseif($order->delivery_status == 'Processing')
                                        <span style="color: orange;">{{ $order->delivery_status }}</span>
                                    @else
                                        <span style="color: red;">{{ $order->delivery_status }}</span>
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <th>Payment Status:</th>
                                <td>
                                    @if($order->payment_status == 'Paid')
                                        <span style="color: green;">{{ $order->payment_status }}</span>
                                    @elseif($order->payment_status == 'Pending')
                                        <span style="color: orange;">{{ $order->payment_status }}</span>
                                    @else
                                        <span style="color: red;">{{ $order->payment_status }}</span>
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <th>Transaction ID:</th>
                                <td>{{ $order->transaction_id ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th>Order Date:</th>
                                <td>{{ \Carbon\Carbon::parse($order->created_at)->setTimezone('Asia/Dhaka')->format('d M Y, h:i A') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="card shadow-sm border-0 mt-4">
                    <div class="card-header bg-success">
                        <h5 class="mb-0 text-white">Ordered Products</h5>
                    </div>
                    <div class="card-body">
                        @if($order->items->count() > 0)
                            <table class="table table-striped align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Product</th>
                                        <th>Color</th>
                                        <th>Size</th>
                                        <th>Quantity</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $key => $item)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td><strong>{{ $item->product_name }}</strong></td>
                                            <td>{{ $item->color ?? '—' }}</td>
                                            <td>{{ $item->size ?? '—' }}</td>
                                            <td>
                                                <span class="badge px-4 py-2 fw-bold fs-4 shadow-sm border border-light" 
                                                      style="background-color: #d7d7d7; color: red; font-size: 1rem;">
                                                    {{ $item->quantity }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <p class="text-muted mb-0">No items found for this order.</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Payment Summary Section -->
            <div class="col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-dark">
                        <h5 class="mb-0 text-white">Payment Summary</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group mb-3">
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Subtotal:</span>
                                <strong>{{ number_format($order->subtotal, 2) }} ৳</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Shipping:</span>
                                <strong>{{ number_format($order->shipping, 2) }} ৳</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Total:</span>
                                <strong class="text-primary">{{ number_format($order->total, 2) }} ৳</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Paid Amount:</span>
                                <strong class="text-success">{{ number_format($order->paid_amount, 2) }} ৳</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Due Amount:</span>
                                <strong class="text-danger">{{ number_format($order->due_amount, 2) }} ৳</strong>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- ✅ User Information Section -->
                <div class="card shadow-sm border-0 mt-4">
                    <div class="card-header bg-info">
                        <h5 class="mb-0 text-white">User Account Info</h5>
                    </div>
                    <div class="card-body">
                        @php
                            $user = \App\Models\UserAccount::find($order->user_id);
                        @endphp

                        @if($user)
                            <table class="table table-borderless mb-0">
                                <tr>
                                    <th width="35%">Name:</th>
                                    <td>{{ $user->name }}</td>
                                </tr>
                                <tr>
                                    <th>Email:</th>
                                    <td>{{ $user->email }}</td>
                                </tr>
                                <tr>
                                    <th>Phone:</th>
                                    <td>{{ $user->phone_number ?? '—' }}</td>
                                </tr>
                            </table>
                        @else
                            <p class="text-muted mb-0">No registered user for this order.</p>
                        @endif
                    </div>
                </div>

            </div>

        </div>

    </div>
</div>
@endsection
