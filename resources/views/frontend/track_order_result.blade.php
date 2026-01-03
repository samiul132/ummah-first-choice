@extends('frontend.layouts.app')

@section('content')
<div class="container-fluid pt-5 pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Header -->
            <div class="card shadow-sm mb-4">
                <div class="card-body bg-success text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-check-circle mr-2"></i>
                        আপনার অর্ডার লিস্ট 
                        <span class="badge badge-light text-success ml-2">{{ $orders->count() }} টি অর্ডার</span>
                    </h4>
                    <p class="mb-0 mt-2">খুঁজেছেন: <strong>{{ $search }}</strong></p>
                </div>
            </div>

            <!-- Orders List -->
            @foreach($orders as $order)
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h5 class="mb-0">
                                    <i class="fas fa-receipt mr-2 text-danger"></i>
                                    অর্ডার নম্বর: <strong>{{ $order->order_number }}</strong>
                                </h5>
                            </div>
                            <div class="col-md-6 text-right">
                                <small class="text-muted">
                                    <i class="far fa-clock mr-1"></i>
                                    {{ $order->created_at->format('d M Y, h:i A') }}
                                </small>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <!-- Customer Info -->
                            <div class="col-md-6">
                                <h6 class="font-weight-bold text-danger">
                                    <i class="fas fa-user mr-2"></i>গ্রাহক তথ্য
                                </h6>
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td class="text-muted">নাম:</td>
                                        <td><strong>{{ $order->full_name }}</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">মোবাইল:</td>
                                        <td><strong>{{ $order->mobile }}</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">ইমেইল:</td>
                                        <td>{{ $order->email ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">ঠিকানা:</td>
                                        <td>{{ $order->address }}</td>
                                    </tr>
                                </table>
                            </div>

                            <!-- Order Status -->
                            <div class="col-md-6">
                                <h6 class="font-weight-bold text-danger">
                                    <i class="fas fa-info-circle mr-2"></i>অর্ডার স্ট্যাটাস
                                </h6>
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td class="text-muted">অর্ডার স্ট্যাটাস:</td>
                                        <td>
                                            <span class="badge badge-pill badge-info">
                                                {{ $order->status }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">পেমেন্ট স্ট্যাটাস:</td>
                                        <td>
                                            <span class="badge badge-pill badge-success">
                                                {{ $order->payment_status }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">পেমেন্ট মেথড:</td>
                                        <td>{{ strtoupper($order->payment_method) }}</td>
                                    </tr>
                                    @if($order->transaction_id)
                                    <tr>
                                        <td class="text-muted">Transaction ID:</td>
                                        <td><code>{{ $order->transaction_id }}</code></td>
                                    </tr>
                                    @endif
                                </table>
                            </div>
                        </div>

                        <hr>

                        <!-- Order Items -->
                        <h6 class="font-weight-bold text-danger mb-3">
                            <i class="fas fa-shopping-bag mr-2"></i>পণ্যের তালিকা
                        </h6>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th>পণ্যের নাম</th>
                                        <th class="text-center">রঙ</th>
                                        <th class="text-center">সাইজ</th>
                                        <th class="text-center">পরিমাণ</th>
                                        <th class="text-right">মূল্য</th>
                                        <th class="text-right">সাবটোটাল</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                    <tr>
                                        <td>{{ $item->product_name }}</td>
                                        <td class="text-center">
                                            {{ $item->color ?? 'N/A' }}
                                        </td>
                                        <td class="text-center">
                                            {{ $item->size ?? 'N/A' }}
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-secondary">
                                                {{ $item->quantity }} টি
                                            </span>
                                        </td>
                                        <td class="text-right">
                                            ৳{{ number_format($item->price, 2) }}
                                        </td>
                                        <td class="text-right font-weight-bold">
                                            ৳{{ number_format($item->subtotal, 2) }}
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-light">
                                    <tr>
                                        <td colspan="5" class="text-right font-weight-bold">
                                            সাবটোটাল:
                                        </td>
                                        <td class="text-right font-weight-bold">
                                            ৳{{ number_format($order->subtotal, 2) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="5" class="text-right font-weight-bold">
                                            ডেলিভারি চার্জ:
                                        </td>
                                        <td class="text-right font-weight-bold">
                                            ৳{{ number_format($order->shipping, 2) }}
                                        </td>
                                    </tr>
                                    <tr class="bg-success text-white">
                                        <td colspan="5" class="text-right font-weight-bold">
                                            মোট:
                                        </td>
                                        <td class="text-right font-weight-bold">
                                            ৳{{ number_format($order->total, 2) }}
                                        </td>
                                    </tr>
                                    @if($order->payment_method === 'cod')
                                    <tr>
                                        <td colspan="5" class="text-right">
                                            <span class="text-success font-weight-bold">পরিশোধিত (ডেলিভারি চার্জ):</span>
                                        </td>
                                        <td class="text-right font-weight-bold text-success">
                                            ৳{{ number_format($order->paid_amount, 2) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="5" class="text-right">
                                            <span class="text-danger font-weight-bold">বাকি (ডেলিভারিতে দিতে হবে):</span>
                                        </td>
                                        <td class="text-right font-weight-bold text-danger">
                                            ৳{{ number_format($order->due_amount, 2) }}
                                        </td>
                                    </tr>
                                    @endif
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- Back Button -->
            <div class="text-center mt-4">
                <a href="{{ route('order.history') }}" class="btn btn-outline-danger">
                    <i class="fas fa-arrow-left mr-2"></i>আবার খুঁজুন
                </a>
                <a href="{{ route('home') }}" class="btn btn-outline-danger">
                    <i class="fas fa-home mr-2"></i>হোমে ফিরুন
                </a>
            </div>
        </div>
    </div>
</div>
@endsection