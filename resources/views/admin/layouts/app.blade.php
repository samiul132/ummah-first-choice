<!DOCTYPE html>
<html lang="en">

<head>
        <meta charset="utf-8" />
        <title>Ummah Firft Choice || Admin</title>
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta content="Ummah Firft Choice - Admin Dashboard" name="description" />
        <meta content="MyraStudio" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />

        <!-- App favicon -->
        <link rel="shortcut icon" href="{{ URL::asset('admin/assets/images/logo.jpg')}}">

        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

        <!-- App css -->
        <link href="{{ URL::asset('admin/assets/css/bootstrap.min.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{ URL::asset('admin/assets/css/icons.min.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{ URL::asset('admin/assets/css/theme.min.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{ URL::asset('admin/assets/css/style.min.css')}}" rel="stylesheet" type="text/css" />
        <!-- Sweet Alerts css -->
        <link href="{{ URL::asset('admin/assets/plugins/sweetalert2/sweetalert2.min.css')}}" rel="stylesheet" type="text/css" />

        <link href="{{ URL::asset('admin/assets/plugins/quill/quill.core.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{ URL::asset('admin/assets/plugins/quill/quill.bubble.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{ URL::asset('admin/assets/plugins/quill/quill.snow.css')}}" rel="stylesheet" type="text/css" />

        <link href="{{ URL::asset('admin/assets/plugins/dropify/dropify.min.css')}}" rel="stylesheet" type="text/css" />

    </head>

    <body>

        <!-- Begin page -->
        <div id="layout-wrapper">
            <div class="header-border"></div>
            <header id="page-topbar">
                <div class="navbar-header">
                    <div class="mt-2">
                        <h2>Ummah Firft Choice</h2>
                    </div>
                    <div class="d-flex align-items-left">
                        <button type="button" class="btn btn-sm mr-2 d-lg-none px-3 font-size-16 header-item waves-effect"
                            id="vertical-menu-btn">
                            <i class="fa fa-fw fa-bars"></i>
                        </button>
                    </div>

                    <div class="d-flex align-items-center">
                        <div class="intro-x relative mr-3 sm:mr-6">
                            <a target="_blank" href="{{ url('/') }}" class="btn btn-warning"> View Website</a>
                        </div>
                        <div class="dropdown d-inline-block ml-2">
                            <button type="button" class="btn header-item waves-effect"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <img class="rounded-circle header-profile-user" src="{{ url('admin/assets/images/users/profile.png')}}"
                                    alt="Header Avatar">
                                <span class="d-none d-sm-inline-block ml-1">{{ Auth::user()->name }}</span>
                                <i class="mdi mdi-chevron-down d-none d-sm-inline-block"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item d-flex align-items-center justify-content-between"
                                    href="{{ url('admin/dashboard')}}">
                                    <span>Profile</span>
                                </a>
                                <a class="dropdown-item d-flex align-items-center justify-content-between"
                                    href="{{ url('logout')}}">
                                    <span>Log Out</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            <!-- ========== Left Sidebar Start ========== -->
            <div class="vertical-menu">
                <div data-simplebar class="h-100">
                    <div class="navbar-brand-box">
                        <a href="{{ url('admin/dashboard')}}" class="logo">
                            <img src="{{ url('admin/assets/images/logo.jpg')}}" style="height: 90px; margin-top: 20px;">
                        </a>
                    </div>
                    <!--- Sidemenu -->
                    <div id="sidebar-menu">
                        <!-- Left Menu Start -->
                        <ul class="metismenu list-unstyled" id="side-menu">
                            <li class="menu-title">Menu</li>
                            <li>
                                <a href="{{ url('admin/dashboard')}}" class="waves-effect"><i class="mdi mdi-home-analytics"></i><span>Dashboard</span></a>
                            </li>
                            <li>
                                <a href="{{ url('admin/order')}}" class=" waves-effect">  <i class="fas fa-file-invoice"></i><span>Order</span></a>
                            </li>
                            <li>
                                <a href="{{ url('admin/slider')}}" class=" waves-effect">  <i class="fas fa-images"></i><span>Slider</span></a>
                            </li>
                            <li>
                                <a href="{{ url('admin/special-offer')}}" class=" waves-effect">  <i class="fas fa-gift"></i><span>Special Offer</span></a>
                            </li>
                            <li>
                                <a href="{{ url('admin/product')}}" class=" waves-effect">  <i class="fas fa-shopping-cart"></i><span>Products</span></a>
                            </li>
                            <li>
                                <a href="{{ url('admin/category')}}" class=" waves-effect">  <i class="fas fa-th-large"></i><span>Category</span></a>
                            </li>
                            <li>
                                <a href="{{ url('admin/user')}}" class=" waves-effect">  <i class="fas fa-user"></i><span>User</span></a>
                            </li> 
                        </ul>
                    </div>
                    <!-- Sidebar -->
                </div>
            </div>
            <!-- Left Sidebar End -->    

        <div class="main-content">




         @yield('content')



            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            © Copyright 2025 by <a href="{{url('/')}}" target="_blank">Ummah First Choice</a>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-sm-right d-none d-sm-block">
                                Design & Develop by <a href="https://www.designcodeit.com/" target="_blank">Designcode IT</a>
                            </div>
                        </div>
                    </div>
                </div>
            </footer>

        </div>
        <!-- END layout-wrapper -->

        <!-- Overlay-->
        <div class="menu-overlay"></div>


        <!-- jQuery  -->
        <script src="{{ URL::asset('admin/assets/js/jquery.min.js')}}"></script>
        <script src="{{ URL::asset('admin/assets/js/bootstrap.bundle.min.js')}}"></script>
        <script src="{{ URL::asset('admin/assets/js/metismenu.min.js')}}"></script>
        <script src="{{ URL::asset('admin/assets/js/waves.js')}}"></script>
        <script src="{{ URL::asset('admin/assets/js/simplebar.min.js')}}"></script>

        <script src="{{ URL::asset('admin/assets/plugins/quill/quill.min.js')}}"></script>
        <script src="{{ URL::asset('admin/assets/plugins/katex/katex.min.js')}}"></script>

        <script src="{{ URL::asset('admin/assets/pages/quilljs-demo.js')}}"></script>


        <!-- Sparkline Js-->
        <script src="{{ URL::asset('admin/assets/plugins/jquery-sparkline/jquery.sparkline.min.js')}}"></script>

        <!-- Chart Js-->
        <script src="{{ URL::asset('admin/assets/plugins/jquery-knob/jquery.knob.min.js')}}"></script>

        <!-- Chart Custom Js-->
        <script src="{{ URL::asset('admin/assets/pages/knob-chart-demo.js')}}"></script>


        <!-- Morris Js-->
        <script src="{{ URL::asset('admin/assets/plugins/morris-js/morris.min.js')}}"></script>

        <!-- Raphael Js-->
        <script src="{{ URL::asset('admin/assets/plugins/raphael/raphael.min.js')}}"></script>
        
        <!-- Custom Js -->
        <script src="{{ URL::asset('admin/assets/pages/dashboard-demo.js')}}"></script>

        <script src="{{ URL::asset('admin/assets/js/theme.js')}}"></script>

        <script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script>
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/dataTables.bootstrap5.min.css" />
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <!-- Sweet Alerts Js-->
        <script src="{{ URL::asset('admin/assets/plugins/sweetalert2/sweetalert2.min.js')}}"></script>

        <!--dropify-->
        <script src="{{ URL::asset('admin/assets/plugins/dropify/dropify.min.js')}}"></script>
        
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <!-- Init js-->
        <script src="{{ URL::asset('admin/assets/pages/fileuploads-demo.js')}}"></script>


        <script>
            $('body').on('click', '.delete-row', function() {
            event.preventDefault();
            delete_url = $(this).attr('href');
            console.log(delete_url);
            Swal.fire({ 
                title: "Are you sure want to delete?", 
                text: "You won't be able to revert this!", 
                type: "warning", 
                showCancelButton: !0, 
                confirmButtonColor: "#3085d6", 
                cancelButtonColor: "#d33", 
                confirmButtonText: "Yes, delete it!" 
            }).then(function (isConfirm) {
                if (isConfirm.value) {
                    $.ajax({
                        url: delete_url,
                        type: "DELETE",
                        //dataType: "html",
                        data: {
                            "_token": "{{ csrf_token() }}",
                        },
                        success: function (res) {
                            if (res.status=='success') {
                                isConfirm.value && Swal.fire("Deleted!", res.message, "success");
                                $('.data-table').DataTable().ajax.reload();
                            } else {
                                isConfirm.value && Swal.fire("Failed!", res.message, "error");
                            }
                        },
                        error: function (xhr, ajaxOptions, thrownError) {
                            isConfirm.value && Swal.fire("Failed!", "Data could not be deleted. Please try again or contact with support team.", "warning");
                        }
                    });
                }
            });
        });
        </script>


        @yield('custom_script')
        

    </body>

</html>