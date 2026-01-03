@extends('admin.layouts.app')

@section('content')
<div class="page-content">
    <div class="container-fluid">

        <!-- Page Title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0 font-size-18">Edit Order</h4>
                    <a href="{{ url('admin/order') }}" class="btn btn-primary">Back to List</a>
                </div>
            </div>
        </div>

        <!-- Flash Messages -->
        <div class="row">
            <div class="col-12">
                @include('admin/layouts/flash-message')
                @include('admin/layouts/validation-message')
            </div>
        </div>

        <!-- Edit Form -->
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">

                        <form action="{{ url('admin/order/' . $order->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label>Status</label>
                                <select name="status" class="form-control" required>
                                    <option value="Pending" {{ $order->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="Processing" {{ $order->status == 'Processing' ? 'selected' : '' }}>Processing</option>
                                    <option value="Confirmed" {{ $order->status == 'Confirmed' ? 'selected' : '' }}>Confirmed</option>
                                    <option value="Cancelled" {{ $order->status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Delivery Status</label>
                                <select name="delivery_status" class="form-control" required>
                                    <option value="pending" {{ $order->delivery_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="delivered" {{ $order->delivery_status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                    <option value="cancelled" {{ $order->delivery_status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Payment Status</label>
                                <select name="payment_status" class="form-control" required>
                                    <option value="Partially Paid" {{ $order->payment_status == 'Partially Paid' ? 'selected' : '' }}>Partially Paid</option>
                                    <option value="Completed" {{ $order->payment_status == 'Completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="Cancelled" {{ $order->payment_status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-success mt-3">Update Order</button>
                        </form>

                    </div>
                </div>
            </div>

            <!-- Order Info Summary -->
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h5>Order Info</h5>
                        <p><strong>Order No:</strong> {{ $order->order_number }}</p>
                        <p><strong>Customer:</strong> {{ $order->full_name }}</p>
                        <p><strong>Email:</strong> {{ $order->email }}</p>
                        <p><strong>Mobile:</strong> {{ $order->mobile }}</p>
                        <p><strong>Total:</strong> ৳{{ number_format($order->total, 2) }}</p>
                        <p><strong>Paid:</strong> ৳{{ number_format($order->paid_amount, 2) }}</p>
                        <p><strong>Due:</strong> ৳{{ number_format($order->due_amount, 2) }}</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
