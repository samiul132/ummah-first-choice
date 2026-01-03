<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Ummah First Choice</title>
    <meta name="google" content="notranslate">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Ummah First Choice " name="keywords">
    <meta content="Ummah First Choice " name="description">

    <!-- Favicon -->
    <link href="{{ URL::asset('frontend/assets/img/logo.jpg')}}" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">  

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ URL::asset('frontend/assets/lib/animate/animate.min.css')}}" rel="stylesheet">
    <link href="{{ URL::asset('frontend/assets/lib/owlcarousel/assets/owl.carousel.min.css')}}" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ URL::asset('frontend/assets/css/style.css')}}" rel="stylesheet">
    <link href="{{ URL::asset('frontend/assets/css/app-blade.css')}}" rel="stylesheet">

    <style>
        /* Sticky Navbar Styles */
        .sticky-navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }
        
        .sticky-navbar.scrolled {
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .dropdown-menu-right{
            z-index: 9999 !important;
        }
        
        /* Active Navigation Item */
        .navbar-nav .nav-item .nav-link.active {
            color: #dc3545 !important;
            font-weight: 600;
        }
        
        /* Mobile Bottom Navigation */
        .mobile-bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #fff;
            border-top: 1px solid #e0e0e0;
            display: none;
            z-index: 1000;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
        }
        /* Mobile bottom nav badges - Fixed positioning */
        .mobile-bottom-nav .nav-item {
            position: relative;
        }

        .mobile-bottom-nav .nav-item .badge {
            position: absolute;
            top: 2px;
            right: 40% !important;
            transform: translateX(30px); /* Move it to the right side */
            background: #dc3545;
            color: white;
            border-radius: 50%;
            width: 16px;
            height: 16px;
            font-size: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #fff;
            z-index: 1;
        }
        .mobile-bottom-nav .nav-item {
            flex: 1;
            text-align: center;
            padding: 10px 5px;
            color: #6c757d;
            text-decoration: none;
            font-size: 12px;
            position: relative;
        }
        
        .mobile-bottom-nav .nav-item.active {
            color: #dc3545;
        }
        
        .mobile-bottom-nav .nav-item i {
            display: block;
            font-size: 18px;
            margin-bottom: 4px;
        }
        
        /* Cart Badge Positioning */
        .cart-badge-container {
            position: relative;
            display: inline-block;
        }
        
        #cartCount, #cartCountMobile {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #fff;
        }
        
        /* Wishlist Badge Positioning */
        .wishlist-badge-container {
            position: relative;
            display: inline-block;
        }
        
        #wishlistCount, #wishlistCountMobile {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #fff;
        }
        
        /* Mobile bottom nav badges */
        .mobile-bottom-nav .nav-item .badge {
            position: absolute;
            top: 5px;
            right: 50%;
            transform: translateX(50%);
            background: #dc3545;
            color: white;
            border-radius: 50%;
            width: 16px;
            height: 16px;
            font-size: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #fff;
        }
        
        /* Adjust body padding for mobile bottom nav */
        @media (max-width: 991px) {
            body {
                padding-bottom: 60px;
            }
            
            .mobile-bottom-nav {
                display: flex;
            }
        }
        /* ==========================================
   GOOGLE SIGN-IN BUTTON - PERFECT DESIGN
   ========================================== */

.google-btn {
    width: 100%;
    height: 50px;
    background-color: #fff;
    border: 1px solid #dadce0;
    border-radius: 4px;
    cursor: pointer;
    transition: all .3s ease;
    padding: 0 16px;
    margin: 15px 0;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none !important;
    position: relative;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.google-btn:hover {
    background-color: #f8f9fa;
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    border-color: #dadce0;
    text-decoration: none !important;
}

.google-btn:active {
    background-color: #f1f3f4;
    box-shadow: 0 1px 2px rgba(0,0,0,0.1);
}

.google-btn:focus {
    outline: none;
    text-decoration: none !important;
}

.google-icon-wrapper {
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 12px;
    flex-shrink: 0;
}

.google-icon {
    width: 20px;
    height: 20px;
    display: block;
}

.google-btn-text {
    font-size: 14px;
    font-family: "Roboto", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    font-weight: 500;
    color: #3c4043 !important;
    white-space: nowrap;
    line-height: 1;
}

/* Alternative Blue Style (Facebook-like) */
.google-btn-blue {
    background-color: #4285f4;
    border-color: #4285f4;
}

.google-btn-blue:hover {
    background-color: #357ae8;
    border-color: #357ae8;
}

.google-btn-blue .google-btn-text {
    color: #fff !important;
}

.google-btn-blue .google-icon-wrapper {
    background-color: #fff;
    border-radius: 2px;
    padding: 2px;
}

/* Divider Style */
.divider {
    display: flex;
    align-items: center;
    text-align: center;
    margin: 20px 0;
}

.divider::before,
.divider::after {
    content: '';
    flex: 1;
    border-bottom: 1px solid #ddd;
}

.divider span {
    padding: 0 15px;
    color: #6c757d;
    font-size: 13px;
    font-weight: 500;
    background: #fff;
}

/* ==========================================
   MODAL SCROLL FIX
   ========================================== */

.modal-dialog {
    max-height: calc(100vh - 60px);
    margin: 30px auto;
    display: flex;
    align-items: center;
}

.modal-content {
    max-height: calc(100vh - 60px);
    display: flex;
    flex-direction: column;
    border-radius: 8px;
    overflow: hidden;
}

.modal-body {
    overflow-y: auto;
    overflow-x: hidden;
    max-height: calc(100vh - 200px);
    padding: 25px;
    flex: 1 1 auto;
}

/* Custom Scrollbar for Modal */
.modal-body::-webkit-scrollbar {
    width: 6px;
}

.modal-body::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.modal-body::-webkit-scrollbar-thumb {
    background: #dc3545;
    border-radius: 10px;
}

.modal-body::-webkit-scrollbar-thumb:hover {
    background: #c82333;
}

/* Firefox Scrollbar */
.modal-body {
    scrollbar-width: thin;
    scrollbar-color: #dc3545 #f1f1f1;
}

/* Modal Header & Footer - Fixed Position */
.modal-header {
    flex-shrink: 0;
    border-radius: 8px 8px 0 0;
    padding: 1rem 1.5rem;
}

.modal-footer {
    flex-shrink: 0;
    border-radius: 0 0 8px 8px;
    padding: 1rem 1.5rem;
}

/* Form Styling inside Modal */
.modal-body form {
    margin-bottom: 0;
}

.modal-body .form-group {
    margin-bottom: 1.25rem;
}

.modal-body .form-group:last-of-type {
    margin-bottom: 1rem;
}

.modal-body .form-control {
    height: 44px;
    border-radius: 4px;
    border: 1px solid #ced4da;
    padding: 10px 15px;
    font-size: 14px;
}

.modal-body .form-control:focus {
    border-color: #dc3545;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}

.modal-body label {
    font-weight: 500;
    margin-bottom: 8px;
    color: #333;
    font-size: 14px;
}

.modal-body .btn {
    height: 44px;
    font-size: 15px;
    font-weight: 500;
    border-radius: 4px;
}

/* ==========================================
   MOBILE RESPONSIVE
   ========================================== */

@media (max-width: 576px) {
    .modal-dialog {
        margin: 10px;
        max-height: calc(100vh - 20px);
    }
    
    .modal-content {
        max-height: calc(100vh - 20px);
        border-radius: 12px;
    }
    
    .modal-body {
        max-height: calc(100vh - 180px);
        padding: 20px;
    }
    
    .modal-header,
    .modal-footer {
        padding: 1rem;
    }
    
    .google-btn {
        height: 48px;
        padding: 0 14px;
    }
    
    .google-btn-text {
        font-size: 13px;
    }
    
    .google-icon-wrapper {
        width: 18px;
        height: 18px;
        margin-right: 10px;
    }
    
    .google-icon {
        width: 18px;
        height: 18px;
    }
}

/* ==========================================
   SMOOTH ANIMATIONS
   ========================================== */

.modal.fade .modal-dialog {
    transition: transform .3s ease-out;
    transform: translate(0, -50px);
}

.modal.show .modal-dialog {
    transform: none;
}

/* Prevent body scroll when modal is open */
body.modal-open {
    overflow: hidden;
}

/* Loading state for Google button */
.google-btn.loading {
    pointer-events: none;
    opacity: 0.6;
}

.google-btn.loading::after {
    content: "";
    position: absolute;
    width: 16px;
    height: 16px;
    border: 2px solid #fff;
    border-top-color: transparent;
    border-radius: 50%;
    animation: spin 0.6s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}
        
    </style>

    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'en',
                includedLanguages: 'en,bn',
                layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
                autoDisplay: false
            }, 'google_translate_element');
        }
    </script>
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

</head>

<body>

    <div id="google_translate_element"></div>

    <div id="floating-alert-container" style="position: fixed; top: 20px; right: 20px; z-index: 1050; min-width: 300px;"></div>

    <div id="wishlistOverlay" 
         style="position: fixed; top: 0; left: 0; width: 100%; height: 100%;
                background: rgba(0,0,0,0.5); z-index: 2000; display: none;"></div>

    <div style="position: fixed; top: 20px; right: 20px; z-index: 1050; min-width: 300px;">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow" role="alert">
                <i class="fa fa-check-circle mr-2"></i> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow" role="alert">
                <i class="fa fa-exclamation-circle mr-2"></i> {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
    </div>

    <!-- Topbar Start -->
    <div class="container-fluid">
        <div class="row bg-secondary py-1 px-xl-5">
            <div class="col-lg-6 d-none d-lg-block">
                <div class="d-inline-flex align-items-center h-100">
                    <a class="text-body mr-3" href="">About</a>
                    <a class="text-body mr-3" href="">Contact</a>
                    <a class="text-body mr-3" href="">Help</a>
                    <a class="text-body mr-3" href="">FAQs</a>
                </div>
            </div>
            <div class="col-lg-6 text-center text-lg-right">
                <div class="d-inline-flex align-items-center">
                    <div class="btn-group">
                        @if(Auth::guard('frontend')->check())
                            <!-- ✅ Logged-in user -->
                            <button type="button" class="btn btn-sm btn-light dropdown-toggle" data-toggle="dropdown">
                                <i class="fa fa-user mr-1"></i>
                                {{ Auth::guard('frontend')->user()->name }}
                            </button>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item-1" href="{{ route('frontend.profile') }}">
                                    <i class="fa fa-id-card mr-2"></i> My Profile
                                </a>
                                <!-- Frontend logout form -->
                                <form id="logout-form" action="{{ route('frontend.logout') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="dropdown-item-1">
                                        <i class="fa fa-sign-out-alt mr-2"></i> Logout
                                    </button>
                                </form>
                            </div>
                        @else
                            <!-- 🚪 Guest user -->
                            <button type="button" class="btn btn-sm btn-light dropdown-toggle" data-toggle="dropdown">My Account</button>
                            <div class="dropdown-menu dropdown-menu-right">
                                <button class="dropdown-item-1" type="button" data-toggle="modal" data-target="#signinModal">Sign in</button>
                                <button class="dropdown-item-1" type="button" data-toggle="modal" data-target="#signupModal">Sign up</button>
                            </div>
                        @endif
                    </div>

                    <div class="btn-group">
                        <button type="button" class="btn btn-sm btn-light dropdown-toggle" data-toggle="dropdown" id="languageBtn">
                            <img id="currentFlag" src="https://flagcdn.com/w20/gb.png" width="20" class="mr-1" alt="English">
                            <span id="currentLang">English</span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right">
                            <button class="dropdown-item-1" type="button" onclick="changeLanguage('en')">
                                <img src="https://flagcdn.com/w20/gb.png" width="20" class="mr-2" alt="English">
                                English
                            </button>
                            <button class="dropdown-item-1" type="button" onclick="changeLanguage('bn')">
                                <img src="https://flagcdn.com/w20/bd.png" width="20" class="mr-2" alt="Bangla">
                                বাংলা (Bangla)
                            </button>
                        </div>
                    </div>
                </div>
                <div class="d-inline-flex align-items-center d-block d-lg-none">
                    <!-- Mobile -->
                    <a href="javascript:void(0)" id="wishlistToggleMobile" class="btn px-0 ml-2 wishlist-badge-container">
                        <i class="fas fa-heart text-dark"></i>
                        <span id="wishlistCount" class="badge">0</span>
                    </a>

                    <a href="javascript:void(0)" id="openCart" class="btn px-0 ml-2 cart-badge-container">
                        <i class="fas fa-shopping-cart text-dark"></i>
                        <span id="cartCount" class="badge">0</span>
                    </a>
                </div>
            </div>
        </div>
        <div class="row align-items-center bg-light py-3 px-xl-5 d-none d-lg-flex">
            <div class="col-lg-4">
                <a href="{{ URL('/')}}" class="text-decoration-none">
                    <img src="{{ URL::asset('frontend/assets/img/logo.jpg')}}" style="height: 60px; width: auto;">
                </a>
            </div>
            <div class="col-lg-4 col-6 text-left">
                <form action="{{ route('search.page') }}" method="GET" id="searchForm">
                    <div class="input-group" style="position: relative;">
                        <input type="text" 
                               name="query" 
                               id="searchInput"
                               class="form-control" 
                               placeholder="Search for products"
                               autocomplete="off">
                        <div class="input-group-append">
                            <button type="submit" class="input-group-text bg-transparent text-danger" style="border: 1px solid #ced4da; cursor: pointer;">
                                <i class="fa fa-search"></i>
                            </button>
                        </div>
                        
                        <div id="searchResults" 
                             style="position: absolute; 
                                    top: 100%; 
                                    left: 0; 
                                    right: 0; 
                                    background: #fff; 
                                    border: 1px solid #ddd; 
                                    border-top: none; 
                                    max-height: 500px; 
                                    overflow-y: auto; 
                                    z-index: 1050; 
                                    display: none; 
                                    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
                                    border-radius: 0 0 4px 4px;">
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-lg-4 col-6 text-right">
                <p class="m-0 text-muted">Customer Service</p>
                <h5 class="m-0">
                    <a href="tel:01612043558" class="text-dark font-weight-bold" style="text-decoration: none;">
                        <i class="fa fa-phone-alt text-danger mr-2"></i>01612-043558
                    </a>
                </h5>
            </div>
        </div>
    </div>
    <!-- Topbar End -->

    <!-- Navbar Start -->
    <div class="container-fluid bg-dark mb-30 sticky-navbar" id="mainNavbar">
        <div class="row px-xl-5">
            <div class="col-lg-3 d-none d-lg-block">
                <a class="btn d-flex align-items-center justify-content-between bg-danger w-100" data-toggle="collapse" href="#navbar-vertical" style="height: 65px; padding: 0 30px;">
                    <h6 class="text-light m-0"><i class="fa fa-bars mr-2"></i>Categories</h6>
                    <i class="fa fa-angle-down text-light"></i>
                </a>
                <nav class="collapse position-absolute navbar navbar-vertical navbar-light align-items-start p-0 bg-light" id="navbar-vertical" style="width: calc(100% - 30px); z-index: 999;">
                    <div class="navbar-nav w-100">
                        @foreach ($categories as $category)
                            <a href="{{ url('category/' . ($category->slug ?? '')) }}" class="nav-item nav-link">
                                {{ $category->category_name }}
                            </a>
                        @endforeach
                    </div>
                </nav>
            </div>
            <div class="col-lg-9">
                <nav class="navbar navbar-expand-lg bg-dark navbar-dark py-3 py-lg-0 px-0">
                    <a href="{{ URL('/')}}" class="text-decoration-none">
                        <img src="{{ URL::asset('frontend/assets/img/logo.jpg')}}" style="height: 40px; width: auto;">
                    </a>
                    <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                        <div class="navbar-nav mr-auto py-0">
                            <a href="{{ URL('/')}}" class="nav-item nav-link {{ Request::is('/') ? 'active' : '' }}">Home</a>
                            <a href="{{ URL('shop') }}" class="nav-item nav-link {{ Request::is('shop') ? 'active' : '' }}">Shop</a>
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle {{ Request::is('cart') || Request::is('checkout') ? 'active' : '' }}" data-toggle="dropdown">Pages <i class="fa fa-angle-down mt-1"></i></a>
                                <div class="dropdown-menu bg-danger rounded-0 border-0 m-0 text-light">
                                    <a href="{{ URL('cart') }}" class="dropdown-item {{ Request::is('cart') ? 'active' : '' }}">Shopping Cart</a>
                                    <a href="{{ URL('checkout') }}" class="dropdown-item {{ Request::is('checkout') ? 'active' : '' }}">Checkout</a>
                                </div>
                            </div>
                            <a href="{{ URL('contact')}}" class="nav-item nav-link {{ Request::is('contact') ? 'active' : '' }}">Contact</a>
                        </div>
                        <div class="navbar-nav ml-auto py-0 d-none d-lg-block">
                            <!-- Desktop -->
                            <a href="javascript:void(0)" id="wishlistToggleDesktop" class="btn px-0 wishlist-badge-container">
                                <i class="fas fa-heart text-danger"></i>
                                <span id="wishlistCount" class="badge">0</span>
                            </a>
                            <a href="javascript:void(0)" id="openCart" class="btn px-0 ml-3 cart-badge-container">
                              <i class="fas fa-shopping-cart text-danger"></i>
                              <span id="cartCount" class="badge">0</span>
                            </a>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </div>
    <!-- Navbar End -->

    <!-- Mobile Bottom Navigation -->
    <div class="mobile-bottom-nav">
        <a href="{{ URL('/')}}" class="nav-item {{ Request::is('/') ? 'active' : '' }}">
            <i class="fas fa-home"></i>
            <span>Home</span>
        </a>
        <a href="javascript:void(0)" id="wishlistToggleMobileBottom" class="nav-item">
            <i class="fas fa-heart"></i>
            <span>Wishlist</span>
            <span id="wishlistCountMobile" class="badge">0</span>
        </a>
        <a href="javascript:void(0)" id="openCartMobile" class="nav-item">
            <i class="fas fa-shopping-cart"></i>
            <span>Cart</span>
            <span id="cartCountMobile" class="badge">0</span>
        </a>
        @if(Auth::guard('frontend')->check())
            <a href="{{ route('frontend.profile') }}" class="nav-item {{ Request::is('profile') ? 'active' : '' }}">
                <i class="fas fa-user"></i>
                <span>Profile</span>
            </a>
        @else
            <a href="javascript:void(0)" data-toggle="modal" data-target="#signinModal" class="nav-item">
                <i class="fas fa-user"></i>
                <span>Account</span>
            </a>
        @endif
    </div>

    @yield('content')
    
    <a href="{{ route('order.history') }}" class="floating-order-btn" title="Order History">
        <i class="fas fa-history"></i>
        <span class="btn-text">Order History</span>
    </a>

    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-secondary mt-5 pt-5">
        <div class="row px-xl-5 pt-5">
            <div class="col-lg-4 col-md-12 mb-5 pr-3 pr-xl-5">
                <h5 class="text-secondary text-uppercase mb-4">Get In Touch</h5>
                <p class="mb-4">No dolore ipsum accusam no lorem. Invidunt sed clita kasd clita et et dolor sed dolor. Rebum tempor no vero est magna amet no</p>
                <p class="mb-2"><i class="fa fa-map-marker-alt text-danger mr-3"></i>123 Street, New York, USA</p>
                <p class="mb-2"><i class="fa fa-envelope text-danger mr-3"></i>info@example.com</p>
                <p class="mb-0">
                  <i class="fa fa-phone-alt text-danger mr-2"></i>
                  <a href="tel:01612043558" class="text-white" style="text-decoration: none;">
                    01612-043558
                  </a>
                </p>
            </div>
            <div class="col-lg-8 col-md-12">
                <div class="row">
                    <div class="col-md-4 mb-5">
                        <h5 class="text-secondary text-uppercase mb-4">Quick Shop</h5>
                        <div class="d-flex flex-column justify-content-start">
                            <a class="text-secondary mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Home</a>
                            <a class="text-secondary mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Our Shop</a>
                            <a class="text-secondary mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Product Detail</a>
                            <a class="text-secondary mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Shopping Cart</a>
                            <a class="text-secondary mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Checkout</a>
                            <a class="text-secondary" href="#"><i class="fa fa-angle-right mr-2"></i>Contact Us</a>
                        </div>
                    </div>
                    <div class="col-md-4 mb-5">
                        <h5 class="text-secondary text-uppercase mb-4">My Account</h5>
                        <div class="d-flex flex-column justify-content-start">
                            <a class="text-secondary mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Home</a>
                            <a class="text-secondary mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Our Shop</a>
                            <a class="text-secondary mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Shop Detail</a>
                            <a class="text-secondary mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Shopping Cart</a>
                            <a class="text-secondary mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Checkout</a>
                            <a class="text-secondary" href="#"><i class="fa fa-angle-right mr-2"></i>Contact Us</a>
                        </div>
                    </div>
                    <div class="col-md-4 mb-5">
                        <h5 class="text-secondary text-uppercase mb-4">Newsletter</h5>
                        <p>Duo stet tempor ipsum sit amet magna ipsum tempor est</p>
                        <form action="">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Your Email Address">
                                <div class="input-group-append">
                                    <button class="btn btn-danger">Sign Up</button>
                                </div>
                            </div>
                        </form>
                        <h6 class="text-secondary text-uppercase mt-4 mb-3">Follow Us</h6>
                        <div class="d-flex">
                            <a class="btn btn-danger btn-square mr-2" href="#"><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-danger btn-square mr-2" href="#"><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-danger btn-square mr-2" href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a class="btn btn-danger btn-square" href="#"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row border-top mx-xl-5 py-4" style="border-color: rgba(256, 256, 256, .1) !important;">
            <div class="col-md-6 px-xl-0">
                <p class="mb-md-0 text-center text-md-left text-secondary">
                    &copy; <a class="text-danger" href="{{ URL('/')}}">Domain</a>. All Rights Reserved. Designed
                    by
                    <a class="text-danger" href="">Samiul Hasan</a>
                </p>
            </div>
            <div class="col-md-6 px-xl-0 text-center text-md-right">
                <img class="img-fluid" src="img/payments.png" alt="">
            </div>
        </div>
    </div>
    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-danger back-to-top"><i class="fa fa-angle-double-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="{{ URL::asset('frontend/assets/lib/easing/easing.min.js')}}"></script>
    <script src="{{ URL::asset('frontend/assets/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{ URL::asset('frontend/assets/lib/owlcarousel/owl.carousel.min.js')}}"></script>

    <!-- Contact Javascript File -->
    <script src="{{ URL::asset('frontend/assets/mail/jqBootstrapValidation.min.js')}}"></script>
    <script src="{{ URL::asset('frontend/assets/mail/contact.js')}}"></script>

    <!-- Template Javascript -->
    <script src="{{ URL::asset('frontend/assets/js/main.js')}}"></script>

    @yield('footer-script')

    <div id="wishlistSidebar" 
     style="position: fixed; top: 0; right: -400px; width: 400px; height: 100%; background: #fff; box-shadow: -2px 0 10px rgba(0,0,0,.2); overflow-y:auto; transition: right 0.3s ease; z-index: 2001;">
        <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
            <h5 class="mb-0">My Wishlist</h5>
            <button class="btn btn-sm btn-danger" id="closeWishlist">&times;</button>
        </div>
        <div id="wishlistItems" class="p-3"></div>
    </div>

    <!-- Sign In Modal -->
    <div class="modal fade" id="signinModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Sign In</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Regular Login Form -->
                    <form method="POST" action="{{ route('frontend.login') }}">
                        @csrf
                        <div class="form-group">
                            <label>Email address</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter email" required>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                        </div>
                        <button type="submit" class="btn btn-danger btn-block">Sign In</button>
                    </form>

                    <!-- Divider -->
                    <div class="divider">
                        <span>OR</span>
                    </div>

                    <!-- Google Sign-In Button (White Style) -->
                    <a href="{{ route('auth.google') }}" class="google-btn">
                        <div class="google-icon-wrapper">
                            <svg class="google-icon" viewBox="0 0 24 24">
                                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                            </svg>
                        </div>
                        <span class="google-btn-text">Sign in with Google</span>
                    </a>

                    <!-- OR use Blue Style -->
                    <!-- <a href="{{ route('auth.google') }}" class="google-btn google-btn-blue">
                        <div class="google-icon-wrapper">
                            <svg class="google-icon" viewBox="0 0 24 24">
                                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                            </svg>
                        </div>
                        <span class="google-btn-text">Sign in with Google</span>
                    </a> -->
                </div>
                <div class="modal-footer">
                    <small>Don't have an account? 
                        <a href="#" data-toggle="modal" data-target="#signupModal" data-dismiss="modal">Sign up</a>
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Sign Up Modal -->
    <div class="modal fade" id="signupModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Sign Up</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Registration Form -->
                    <form method="POST" action="{{ route('frontend.register') }}">
                        @csrf
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
                        </div>
                        <div class="form-group">
                            <label>Email address</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter email" required>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Create password" required>
                        </div>
                        <div class="form-group">
                            <label>Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm password" required>
                        </div>
                        <button type="submit" class="btn btn-danger btn-block">Sign Up</button>
                    </form>

                    <!-- Divider -->
                    <div class="divider">
                        <span>OR</span>
                    </div>

                    <!-- Google Sign-In Button -->
                    <a href="{{ route('auth.google') }}" class="google-btn">
                        <div class="google-icon-wrapper">
                            <svg class="google-icon" viewBox="0 0 24 24">
                                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                            </svg>
                        </div>
                        <span class="google-btn-text">Sign up with Google</span>
                    </a>
                </div>
                <div class="modal-footer">
                    <small>Already have an account? 
                        <a href="#" data-toggle="modal" data-target="#signinModal" data-dismiss="modal">Sign in</a>
                    </small>
                </div>
            </div>
        </div>
    </div>

    <div id="cartOverlay" class="cart-overlay"></div>

    <div id="cartSidebar" class="cart-sidebar">
        <div class="cart-header d-flex justify-content-between align-items-center p-3 bg-dark text-white">
        <h5 class="m-0 text-light" a>Your Cart</h5>
        <button id="closeCart" class="btn btn-sm btn-light text-dark">&times;</button>
        </div>

        <div class="cart-body p-3" style="max-height: 60vh; overflow-y: auto;">
        <table class="table table-light table-bordered table-hover text-center mb-0">
          <thead class="thead-dark">
            <tr>
              <th>Product</th>
              <th>Qty</th>
              <th>Total</th>
              <th></th>
            </tr>
            </thead>
            <tbody id="cartTableBody">
                <tr>
                <td colspan="4" class="text-center py-4 text-muted">Loading cart...</td>
                </tr>
            </tbody>
          </table>
        </div>

          <div class="cart-footer border-top p-3 bg-light">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="m-0"><strong>Total:</strong></h6>
                <h6 class="m-0" id="cartTotal">$0.00</h6>
            </div>

            <a href="{{ route('cart') }}" class="btn btn-outline-dark btn-block mb-2">
                <i class="fa fa-shopping-cart mr-2"></i> View Full Cart
            </a>

            <a href="{{ route('checkout') }}" class="btn btn-danger btn-block">
                <i class="fa fa-credit-card mr-2"></i> Order To Process
            </a>
        </div>

        <div class="modal fade" id="welcomeModal" tabindex="-1" role="dialog" aria-labelledby="welcomeModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                  <div class="modal-header bg-danger text-white text-center">
                    <h5 class="modal-title w-100" id="welcomeModalLabel">
                      <i class="fas fa-hand-paper mr-2"></i>স্বাগতম
                    </h5>
                  </div>
                  <div class="modal-body text-center py-4">
                    <h4 class="mb-3">আসসালামু আলাইকুম</h4>
                    <p class="lead mb-0">আপনাকে স্বাগতম আমাদের পেইজে</p>
                  </div>
                  <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-danger px-5" id="closeWelcomeModal">
                      <i class="fas fa-check-circle mr-2"></i>ধন্যবাদ
                    </button>
                  </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Sticky Navbar Functionality
    $(document).ready(function() {
        const navbar = $('#mainNavbar');
        const topbarHeight = $('.container-fluid').first().outerHeight();
        
        $(window).scroll(function() {
            if ($(window).scrollTop() > topbarHeight) {
                navbar.addClass('scrolled');
            } else {
                navbar.removeClass('scrolled');
            }
        });
        
        // Mobile bottom nav active state
        $('.mobile-bottom-nav .nav-item').on('click', function() {
            $('.mobile-bottom-nav .nav-item').removeClass('active');
            $(this).addClass('active');
        });
        
        // Connect mobile bottom nav buttons to existing functionality
        $('#wishlistToggleMobileBottom').on('click', function() {
            $('#wishlistToggleMobile').trigger('click');
        });
        
        $('#openCartMobile').on('click', function() {
            $('#openCart').trigger('click');
        });
        
        // Update mobile badge counts
        function updateMobileBadges() {
            // Get counts from desktop badges
            const wishlistCount = $('#wishlistCount').text();
            const cartCount = $('#cartCount').text();
            
            // Update mobile badges
            $('#wishlistCountMobile').text(wishlistCount);
            $('#cartCountMobile').text(cartCount);
        }
        
        // Update badges initially and whenever cart/wishlist changes
        updateMobileBadges();
        setInterval(updateMobileBadges, 1000);
    });

    // Welcome Modal
    $(document).ready(function() {
        const hasVisited = localStorage.getItem('hasVisitedBefore');
        
        if (!hasVisited) {
            $('#welcomeModal').modal('show');
            
            $('#closeWelcomeModal').on('click', function() {
                localStorage.setItem('hasVisitedBefore', 'true');
                $('#welcomeModal').modal('hide');
            });
        }
    });

    // Auto-close alerts
    setTimeout(() => {
        $('.alert').alert('close');
    }, 3000);
    </script>

    <script>
    $(document).ready(function() {
        const overlay = $('#cartOverlay');
        const sidebar = $('#cartSidebar');

        // Function to show floating alerts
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
            setTimeout(() => { alert.alert('close'); }, 4000);
        }

        function updateCartCountEverywhere() {
            $.ajax({
                url: "{{ route('cart.data') }}",
                method: "GET",
                success: function(response) {
                    const cartCountElements = document.querySelectorAll('#cartCount, .cart-count, [id*="cartCount"], #cartCountMobile');
                    cartCountElements.forEach(span => {
                        span.textContent = response.items.length;
                    });
                },
                error: function() {
                    console.error('Failed to update cart count');
                }
            });
        }

        function loadCartItems() {
            $.ajax({
                url: "{{ route('cart.data') }}",
                method: "GET",
                success: function(response) {
                    let tableRows = '';
                    if (response.items.length > 0) {
                        response.items.forEach(item => {
                            tableRows += `
                            <tr>
                                <td class="align-middle">
                                <img src="${item.image}" alt="${item.name}" style="width:40px; height:40px; object-fit:cover;">
                                <br>${item.name}
                                ${item.size ? `<br><small class="text-muted">Size: ${item.size}</small>` : ''}
                                ${item.color ? `<br><small class="text-muted">Color: ${item.color}</small>` : ''}
                                </td>
                                <td class="align-middle">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="btn btn-danger decreaseQty" data-id="${item.id}">−</button>
                                    <button class="btn btn-light" disabled>${item.quantity}</button>
                                    <button class="btn btn-danger increaseQty" data-id="${item.id}" data-max="${item.max_stock}" data-current="${item.quantity}">+</button>
                                </div>
                                <br><small class="text-muted">Stock: ${item.max_stock}</small>
                                </td>
                                <td class="align-middle">$${(item.price * item.quantity).toFixed(2)}</td>
                                <td class="align-middle">
                                <button class="btn btn-sm btn-danger removeItem" data-id="${item.id}">
                                    <i class="fa fa-times"></i>
                                </button>
                                </td>
                            </tr>`;
                        });
                        $('#cartTableBody').html(tableRows);
                        $('#cartTotal').text(`$${response.total}`);
                        $('#cartCount').text(response.items.length);
                    } else {
                        $('#cartTableBody').html('<tr><td colspan="4" class="text-center py-4 text-muted">Your cart is empty</td></tr>');
                        $('#cartTotal').text('$0.00');
                        $('#cartCount').text('0');
                    }
                },
                error: function() {
                    $('#cartTableBody').html('<tr><td colspan="4" class="text-center text-danger py-4">Failed to load cart data</td></tr>');
                }
            });
        }

        $(document).on('click', 'a#openCart, #openCartMobile', function(e) {
            e.preventDefault();
            loadCartItems();
            sidebar.addClass('active');
            overlay.addClass('active');
        });

        $('#closeCart, #cartOverlay').on('click', function() {
            sidebar.removeClass('active');
            overlay.removeClass('active');
        });

        $(document).on('click', '.increaseQty', function() {
            const id = $(this).data('id');
            const maxStock = parseInt($(this).data('max'));
            const currentQty = parseInt($(this).data('current'));
            
            if (currentQty >= maxStock) {
                showFloatingAlert(`Maximum stock reached! Only ${maxStock} items available.`, 'warning');
                return;
            }

            $.post("{{ route('cart.addOne') }}", { 
                _token: "{{ csrf_token() }}", 
                product_id: id 
            }, function(response) {
                loadCartItems();
                updateCartCountEverywhere();
                if (response.success === false) {
                    showFloatingAlert(response.message || 'Cannot add more items', 'warning');
                }
            }).fail(function() {
                showFloatingAlert('Failed to update cart', 'danger');
            });
        });

        $(document).on('click', '.decreaseQty', function() {
            const id = $(this).data('id');
            $.post("{{ url('/cart/remove-one') }}/" + id, { 
                _token: "{{ csrf_token() }}" 
            }, function() {
                loadCartItems();
                updateCartCountEverywhere();
            });
        });

        $(document).on('click', '.removeItem', function() {
            const id = $(this).data('id');
            $.get("{{ url('/cart/remove') }}/" + id, function() {
                loadCartItems();
                updateCartCountEverywhere();
                showFloatingAlert('Product removed from cart', 'success');
            });
        });

        $(document).on('click', '.addToCart', function(e) {
            e.preventDefault();
            const productId = $(this).data('id');

            $.ajax({
                url: "{{ route('cart.add') }}",
                method: "POST",
                data: { _token: "{{ csrf_token() }}", product_id: productId },
                success: function(response) {
                    if (response.success) {
                        showFloatingAlert(response.message, 'success');
                        updateCartCountEverywhere();
                        // Also update the cart sidebar if it's open
                        if (sidebar.hasClass('active')) {
                            loadCartItems();
                        }
                    } else {
                        showFloatingAlert(response.message, 'warning');
                    }
                },
                error: function() {
                    showFloatingAlert('Failed to add product.', 'danger');
                }
            });
        });

        // Initialize cart count on page load
        updateCartCountEverywhere();
    });
    </script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Function to show floating alerts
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
            setTimeout(() => { alert.remove(); }, 4000);
        }

        function updateWishlistCountEverywhere() {
            fetch("{{ route('wishlist.get') }}")
                .then(res => res.json())
                .then(items => {
                    document.querySelectorAll('#wishlistCount, .wishlist-count, [id*="wishlistCount"], #wishlistCountMobile').forEach(span => {
                        span.textContent = items.length;
                    });
                })
                .catch(err => console.error('Wishlist count load failed:', err));
        }

        document.body.addEventListener('click', function(e) {
            const target = e.target.closest('a.btn-outline-dark i.fa-heart, button.btn-outline-dark i.fa-heart');
            if (!target) return;

            e.preventDefault();

            const productItem = target.closest('.product-item');
            const productId = productItem?.querySelector('input[name="product_id"]')?.value;
            if (!productId) return;

            const btn = target.closest('a') || target.closest('button');
            btn.classList.add('disabled');

            fetch("{{ route('wishlist.add') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ product_id: productId })
            })
            .then(res => res.json())
            .then(data => {
                switch (data.status) {
                    case 'added':
                        showFloatingAlert('Added to wishlist! ', 'success');
                        updateWishlistCountEverywhere();
                        loadWishlist();
                        break;

                    case 'exists':
                        showFloatingAlert('Already in wishlist ', 'warning');
                        break;

                    default:
                        showFloatingAlert('Failed to add ❌', 'danger');
                        break;
                }
            })
            .catch(err => console.error(err))
            .finally(() => {
                btn.classList.remove('disabled');
            });
        });

        const wishlistSidebar = document.getElementById('wishlistSidebar');
        const closeWishlist = document.getElementById('closeWishlist');
        const wishlistOverlay = document.getElementById('wishlistOverlay');

        ['wishlistToggleDesktop', 'wishlistToggleMobile', 'wishlistToggleMobileBottom'].forEach(id => {
            const btn = document.getElementById(id);
            if (btn) {
                btn.addEventListener('click', function() {
                    wishlistSidebar.style.right = '0';
                    wishlistOverlay.style.display = 'block';
                    loadWishlist();
                });
            }
        });

        closeWishlist.addEventListener('click', function() {
            wishlistSidebar.style.right = '-400px';
            wishlistOverlay.style.display = 'none';
        });

        wishlistOverlay.addEventListener('click', function() {
            wishlistSidebar.style.right = '-400px';
            wishlistOverlay.style.display = 'none';
        });

        function loadWishlist() {
            fetch("{{ route('wishlist.get') }}")
            .then(res => res.json())
            .then(items => {
                const productUrlBase = "{{ url('product') }}";
                const container = document.getElementById('wishlistItems');
                
                updateWishlistCountEverywhere();

                container.innerHTML = '';
                if (items.length === 0) {
                    container.innerHTML = '<p class="text-center text-muted">No items in wishlist.</p>';
                    return;
                }
                items.forEach(item => {
                    const product = item.product;
                    const div = document.createElement('div');
                    div.classList.add('d-flex', 'align-items-center', 'mb-3', 'border-bottom', 'pb-2');
                    div.innerHTML = `
                        <img src="{{ asset('uploads/product/full') }}/${product.main_image ?? 'no-image.jpg'}" width="60" height="60" class="mr-3 rounded">
                        <div class="flex-fill">
                            <h6 class="mb-1">${product.name}</h6>
                            <p class="mb-1">$${parseFloat(product.discount_price).toFixed(2)}</p>
                            <div>
                                <a href="${productUrlBase}/${product.slug}" class="btn btn-sm btn-danger">Buy Now</a>
                                <button class="btn btn-sm btn-outline-danger remove-wishlist" data-id="${product.id}">Remove</button>
                            </div>
                        </div>
                    `;
                    container.appendChild(div);
                });

                // Add event listeners to remove buttons
                document.querySelectorAll('.remove-wishlist').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const id = this.getAttribute('data-id');
                        fetch(`{{ url('/wishlist/remove') }}/${id}`, {
                            method: 'DELETE',
                            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                showFloatingAlert('Removed from wishlist', 'success');
                                updateWishlistCountEverywhere();
                                loadWishlist(); // Reload the wishlist sidebar
                            } else {
                                showFloatingAlert('Failed to remove from wishlist', 'danger');
                            }
                        })
                        .catch(err => {
                            console.error('Error removing from wishlist:', err);
                            showFloatingAlert('Failed to remove from wishlist', 'danger');
                        });
                    });
                });
            })
            .catch(err => {
                console.error('Error loading wishlist:', err);
                document.getElementById('wishlistItems').innerHTML = '<p class="text-center text-danger">Failed to load wishlist</p>';
            });
        }

        // Initialize wishlist count on page load
        updateWishlistCountEverywhere();
    });
    </script>

    <script>
    $(document).ready(function() {
        let searchTimeout;
        const searchInput = $('#searchInput');
        const searchForm = $('#searchForm');
        const searchResultsDiv = $('#searchResults');

        searchInput.on('input', function() {
            const query = $(this).val().trim();
            
            clearTimeout(searchTimeout);
            
            if (query.length < 2) {
                searchResultsDiv.hide().empty();
                return;
            }

            searchTimeout = setTimeout(function() {
                performSearch(query);
            }, 300);
        });

        searchForm.on('submit', function(e) {
            e.preventDefault();
            const query = searchInput.val().trim();
            if (query.length >= 2) {
                window.location.href = "{{ route('search.page') }}?query=" + encodeURIComponent(query);
            }
        });

        $(document).on('click', function(e) {
            if (!$(e.target).closest('#searchForm').length) {
                searchResultsDiv.hide();
            }
        });

        searchInput.on('focus', function() {
            if (searchInput.val().trim().length >= 2 && searchResultsDiv.html() !== '') {
                searchResultsDiv.show();
            }
        });

        function performSearch(query) {
            $.ajax({
                url: "{{ route('search.api') }}",
                method: 'GET',
                data: { query: query },
                beforeSend: function() {
                    searchResultsDiv.html(`
                        <div class="p-3 text-center">
                            <i class="fa fa-spinner fa-spin"></i> Searching...
                        </div>
                    `).show();
                },
                success: function(response) {
                    displayResults(response);
                },
                error: function(xhr, status, error) {
                    console.error('Search error:', error);
                    searchResultsDiv.html(`
                        <div class="p-3 text-danger text-center">
                            <i class="fa fa-exclamation-circle"></i> Search failed. Please try again.
                        </div>
                    `).show();
                }
            });
        }

        function displayResults(response) {
            if (!response.success || response.results.length === 0) {
                searchResultsDiv.html(`
                    <div class="p-4 text-center text-muted">
                        <i class="fa fa-search fa-2x mb-2"></i>
                        <p class="mb-0">No products found for "<strong>${escapeHtml(response.query)}</strong>"</p>
                    </div>
                `).show();
                return;
            }

            let html = `
                <div class="p-2 bg-light border-bottom">
                    <small class="text-muted">
                        Found <strong>${response.total}</strong> result(s) for "<strong>${escapeHtml(response.query)}</strong>"
                    </small>
                </div>
            `;

            response.results.forEach(product => {
                const relevanceColor = getRelevanceColor(parseFloat(product.relevance_score));
                const imageUrl = "{{ asset('uploads/product/full') }}/" + (product.main_image || 'no-image.jpg');
                
                html += `
                    <a href="${product.url}" class="d-block p-3 border-bottom search-result-item" style="text-decoration: none; color: inherit;">
                        <div class="d-flex align-items-center">
                            <img src="${imageUrl}" 
                                 alt="${escapeHtml(product.name)}" 
                                 style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;" 
                                 onerror="this.src='{{ asset('frontend/assets/img/logo.jpg') }}'">
                            
                            <div class="ml-3 flex-grow-1">
                                <h6 class="mb-1">${escapeHtml(product.name)}</h6>
                                <div class="d-flex align-items-center mb-1">
                                    <span class="badge badge-${relevanceColor} mr-2">
                                        ${product.match_percentage} Match
                                    </span>
                                    ${product.category ? `<small class="text-muted mr-2"><i class="fa fa-tag"></i> ${escapeHtml(product.category)}</small>` : ''}
                                    ${product.rating > 0 ? `<small class="text-warning"><i class="fa fa-star"></i> ${product.rating}</small>` : ''}
                                </div>
                                <div>
                                    ${product.discount_price < product.price ? 
                                        `<span class="text-danger font-weight-bold">$${parseFloat(product.discount_price).toFixed(2)}</span>
                                         <span class="text-muted" style="text-decoration: line-through; font-size: 0.85em;">$${parseFloat(product.price).toFixed(2)}</span>` 
                                        : 
                                        `<span class="text-danger font-weight-bold">$${parseFloat(product.price).toFixed(2)}</span>`
                                    }
                                </div>
                            </div>
                            
                            <div class="text-right">
                                <i class="fa fa-chevron-right text-muted"></i>
                            </div>
                        </div>
                    </a>
                `;
            });

            html += `
                <div class="p-2 text-center bg-light">
                    <a href="{{ route('search.page') }}?query=${encodeURIComponent(response.query)}" 
                       class="btn btn-sm btn-danger">
                        View All Results (${response.total})
                    </a>
                </div>
            `;

            searchResultsDiv.html(html).show();
        }

        function getRelevanceColor(score) {
            if (score >= 80) return 'success';
            if (score >= 60) return 'info';
            if (score >= 40) return 'warning';
            return 'secondary';
        }

        function escapeHtml(text) {
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return String(text).replace(/[&<>"']/g, function(m) { return map[m]; });
        }
    });
    </script>

    <script>
    function setCookie(name, value, days) {
        let expires = "";
        if (days) {
            let date = new Date();
            date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
            expires = "; expires=" + date.toUTCString();
        }
        document.cookie = name + "=" + (value || "") + expires + "; path=/; domain=" + window.location.hostname;
    }

    function getCookie(name) {
        let nameEQ = name + "=";
        let ca = document.cookie.split(';');
        for(let i = 0; i < ca.length; i++) {
            let c = ca[i];
            while (c.charAt(0) == ' ') c = c.substring(1, c.length);
            if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length, c.length);
        }
        return null;
    }

    function deleteCookie(name) {
        document.cookie = name + "=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/; domain=" + window.location.hostname;
        document.cookie = name + "=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
    }

    function changeLanguage(lang) {
        deleteCookie('googtrans');
        deleteCookie('googtrans');
        
        if (lang === 'bn') {
            document.getElementById('currentFlag').src = 'https://flagcdn.com/w20/bd.png';
            document.getElementById('currentLang').textContent = 'বাংলা';
            
            setCookie('googtrans', '/en/bn', 30);
            document.cookie = 'googtrans=/en/bn; path=/';
            
            localStorage.setItem('selectedLanguage', 'bn');
            
        } else {
            document.getElementById('currentFlag').src = 'https://flagcdn.com/w20/gb.png';
            document.getElementById('currentLang').textContent = 'English';
            
            deleteCookie('googtrans');
            
            localStorage.setItem('selectedLanguage', 'en');
        }
        
        setTimeout(function() {
            window.location.reload();
        }, 100);
    }

    document.addEventListener('DOMContentLoaded', function() {
        const savedLang = localStorage.getItem('selectedLanguage');
        const googtransCookie = getCookie('googtrans');
        
        console.log('Saved Language:', savedLang);
        console.log('Cookie:', googtransCookie);
        
        if (savedLang === 'bn') {
            document.getElementById('currentFlag').src = 'https://flagcdn.com/w20/bd.png';
            document.getElementById('currentLang').textContent = 'বাংলা';
            
            if (!googtransCookie || !googtransCookie.includes('bn')) {
                setCookie('googtrans', '/en/bn', 30);
                document.cookie = 'googtrans=/en/bn; path=/';
            }
        } else {
            document.getElementById('currentFlag').src = 'https://flagcdn.com/w20/gb.png';
            document.getElementById('currentLang').textContent = 'English';
            
            if (googtransCookie && googtransCookie.includes('bn')) {
                deleteCookie('googtrans');
                localStorage.setItem('selectedLanguage', 'en');
                setTimeout(function() {
                    window.location.reload();
                }, 100);
            }
        }
    });

    window.addEventListener('load', function() {
        setTimeout(function() {
            const savedLang = localStorage.getItem('selectedLanguage');
            
            if (savedLang === 'bn') {
                const selectElement = document.querySelector('.goog-te-combo');
                if (selectElement && selectElement.value !== 'bn') {
                    selectElement.value = 'bn';
                    selectElement.dispatchEvent(new Event('change'));
                }
            }
        }, 1500);
        
        const googleFrame = document.querySelector('.goog-te-banner-frame');
        if (googleFrame) {
            googleFrame.style.display = 'none';
        }
        
        document.body.style.top = '0';
        document.body.style.position = 'static';
        
        const skipTranslateElements = document.querySelectorAll('.skiptranslate');
        skipTranslateElements.forEach(element => {
            if (!element.classList.contains('goog-te-combo')) {
                element.style.display = 'none';
            }
        });
    });

    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            mutation.addedNodes.forEach(function(node) {
                if (node.nodeType === 1) {
                    if (node.classList && node.classList.contains('goog-te-banner-frame')) {
                        node.style.display = 'none';
                    }
                    if (node.classList && node.classList.contains('skiptranslate')) {
                        if (!node.classList.contains('goog-te-combo')) {
                            node.style.display = 'none';
                        }
                    }
                    if (node.tagName === 'IFRAME' && node.classList && node.classList.contains('skiptranslate')) {
                        node.style.display = 'none';
                    }
                }
            });
        });
    });

    observer.observe(document.body, {
        childList: true,
        subtree: true
    });

    setInterval(function() {
        if (document.body.style.top !== '0px') {
            document.body.style.top = '0';
            document.body.style.position = 'static';
        }
    }, 100);
    </script>

</body>

</html>