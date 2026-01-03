@extends('frontend.layouts.app')

@section('content') 
<div class="container my-5">
    <div class="card shadow-lg border-0">
        <div class="card-body text-center">
            <div class="mb-3">
                <i class="fa fa-user-circle fa-5x text-danger"></i>
            </div>
            <h3>{{ $user->name }}</h3>
            <p class="text-muted">{{ $user->email }}</p>

            <hr>

            <!-- Frontend logout form -->
            <form id="logout-form" action="{{ route('frontend.logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="dropdown-item-1">
                    <i class="fa fa-sign-out-alt mr-2"></i> Logout
                </button>
            </form>

        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header bg-danger">
            <h5 class="mb-0 text-white">Order History</h5>
        </div>
        <div class="card-body">
            @if($orders->isEmpty())
                <p class="text-muted mb-0">No orders yet.</p>
            @else
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Delivery Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td>{{ $order->order_number }}</td>
                                <td>{{ $order->total }}</td>
                                <td>{{ ucfirst($order->status) }}</td>
                                <td>{{ ucfirst($order->delivery_status) }}</td>
                                <td>{{ $order->created_at->format('d M Y, h:i A') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
    <!-- Login Suggestion for Logged-in Users -->
    @if(Auth::guard('frontend')->check())
        <div class="text-center mt-4">
            <a href="{{ route('orders.index') }}" class="btn btn-outline-success">
                <i class="fas fa-list mr-2"></i>আমার অর্ডার লিস্ট দেখুন
            </a>
        </div>
    @endif

</div>
@endsection 

@section('footer-script')

@endsection 