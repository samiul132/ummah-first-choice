@extends('frontend.layouts.app')

@section('content')
<div class="container-fluid pt-5" style="min-height: 70vh;">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card shadow-lg border-0 rounded-lg">
                <div class="card-body p-5">
                    <!-- Header -->
                    <div class="text-center mb-4">
                        <i class="fas fa-box-open text-danger" style="font-size: 60px;"></i>
                        <h2 class="mt-3 font-weight-bold">অর্ডার হিস্টরি</h2>
                        <p class="text-muted">আপনার ফোন নম্বর বা ইমেইল দিয়ে অর্ডার খুঁজুন</p>
                    </div>

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            {{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert">
                                <span>&times;</span>
                            </button>
                        </div>
                    @endif

                    <!-- Search Form -->
                    <form action="{{ route('order.search') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="search" class="font-weight-bold">
                                <i class="fas fa-search mr-2"></i>ফোন নম্বর বা ইমেইল
                            </label>
                            <input 
                                type="text" 
                                name="search" 
                                id="search" 
                                class="form-control form-control-lg @error('search') is-invalid @enderror" 
                                placeholder="01XXXXXXXXX অথবা email@example.com"
                                value="{{ old('search') }}"
                                required
                            >
                            @error('search')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-danger btn-lg btn-block mt-4">
                            <i class="fas fa-search mr-2"></i>অর্ডার খুঁজুন
                        </button>
                    </form>

                    <div class="info-box mt-4">
                        <div class="info-icon">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <div class="info-content">
                            <h5>কিভাবে খুঁজবেন?</h5>
                            <ul>
                                <li>অর্ডারের সময় যে ফোন নম্বর দিয়েছেন সেটি লিখুন</li>
                                <li>অথবা আপনার ইমেইল ঠিকানা দিন</li>
                                <li>আপনার সব অর্ডার দেখতে পারবেন</li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>

            @if(Auth::guard('frontend')->check())
                <div class="text-center mt-4">
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-success">
                        <i class="fas fa-list mr-2"></i>আমার অর্ডার লিস্ট দেখুন
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection


@section('footer-script')
<style>
.info-box {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    background-color: #e9f2ff;
    border-left: 5px solid #4e73df;
    padding: 20px;
    border-radius: 10px;
    margin-top: 25px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
}

.info-icon {
    color: #4e73df;
    font-size: 28px;
    margin-top: 4px;
}

.info-content h5 {
    font-weight: 600;
    color: #2e59d9;
    margin-bottom: 10px;
}

.info-content ul {
    margin: 0;
    padding-left: 20px;
}

.info-content ul li {
    color: #444;
    margin-bottom: 6px;
    font-size: 15px;
}
</style>
@endsection

