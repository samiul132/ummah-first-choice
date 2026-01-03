<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  
<head>
        <meta charset="utf-8" />
        <title>Ummah First Choice</title>
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta content="" name="description" />
        <meta content="MatlabUttar Diabetic Somittie" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />

        <!-- App favicon -->
        <link rel="shortcut icon" href="{{ URL::asset('admin/assets/images/logo.jpg')}}">

        <!-- App css -->
        <link href="{{ URL::asset('admin/assets/css/bootstrap.min.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{ URL::asset('admin/assets/css/icons.min.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{ URL::asset('admin/assets/css/theme.min.css')}}" rel="stylesheet" type="text/css" />

    </head>

<body>
<div>
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex align-items-center min-vh-100">
                <div class="w-100 d-block bg-white shadow-lg rounded my-5">
                    <div class="row">
                        <div class="col-lg-5 d-none d-lg-block bg-login rounded-left"></div>
                        <div class="col-lg-7">
                            <div class="p-5">
                                <div class="text-center mb-5">
                                    <a href="{{ url('/')}}" class="text-dark font-size-22 font-family-secondary">
                                        <img src="{{ url('admin/assets/images/logo.jpg')}}" style="height: 80px;"> <b class="ml-2">Ummah Firft Choice</b>
                                    </a>
                                </div>
                                <h1 class="h5 mb-1">Welcome Back!</h1>
                                <p class="text-muted mb-4">Enter your email address and password to access admin panel.</p>
                                <form method="POST" action="{{ route('login') }}">
                                    @csrf
                                    <div class="form-group">
                                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="Email Address" autofocus>

                                        @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group position-relative">
                                        <input id="password" type="password"
                                               class="form-control @error('password') is-invalid @enderror"
                                               name="password" required autocomplete="current-password" placeholder="Password">

                                        <span toggle="#password" class="fa fa-fw fa-eye field-icon toggle-password"
                                              style="position:absolute; top:12px; right:15px; cursor:pointer; color:#999;"></span>

                                        @error('password')
                                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                            <label class="form-check-label" for="remember">
                                                Remember Me
                                            </label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-success btn-block waves-effect waves-light">
                                            Login
                                        </button>
                                    </div>
                                    
                                    
                                    
                                </form>

                                <div class="row mt-4">
                                    <div class="col-12 text-center">
                                        @if (Route::has('password.request'))
                                            <p class="text-muted mb-2"><a href="{{ route('password.request') }}" class="text-muted font-weight-medium ml-1">Forgot your password?</a></p>
                                        @endif 
                                        
                                        <p class="text-muted mb-0">Don't have an account? <a href="{{ route('register') }}" class="text-muted font-weight-medium ml-1"><b>Sign Up</b></a></p>
                                    </div> <!-- end col -->
                                </div>
                                <!-- end row -->
                            </div> <!-- end .padding-5 -->
                        </div> <!-- end col -->
                    </div> <!-- end row -->
                </div> <!-- end .w-100 -->
            </div> <!-- end .d-flex -->
        </div> <!-- end col-->
    </div> <!-- end row -->
</div>
<!-- end container -->
</div>
    <!-- end page -->

    
    <!-- jQuery  -->
    <script src="{{ URL::asset('admin/assets/js/jquery.min.js')}}"></script>
    <script src="{{ URL::asset('admin/assets/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{ URL::asset('admin/assets/js/metismenu.min.js')}}"></script>
    <script src="{{ URL::asset('admin/assets/js/waves.js')}}"></script>
    <script src="{{ URL::asset('admin/assets/js/simplebar.min.js')}}"></script>

    <!-- App js -->
    <script src="{{ URL::asset('admin/assets/js/theme.js')}}"></script>
    <script>
    document.querySelectorAll('.toggle-password').forEach(function(element) {
        element.addEventListener('click', function () {
            const input = document.querySelector(this.getAttribute('toggle'));
            if (input.type === "password") {
                input.type = "text";
                this.classList.remove('fa-eye');
                this.classList.add('fa-eye-slash');
            } else {
                input.type = "password";
                this.classList.remove('fa-eye-slash');
                this.classList.add('fa-eye');
            }
        });
    });
    </script>

</body>

</html>
