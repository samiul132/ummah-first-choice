@extends('admin.layouts.app')

@section('content') 
<div class="page-content">
    <div class="container-fluid">

        <!-- Page title -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0 font-size-18">Dashboard</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ url('/admin/dashboard')}}">Matlabuttar Diabetic Somittie</a></li>
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row">
            <div class="col-md-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-3">TOTAL SERVICES</h5>
                        <h2></h2>
                        <div class="progress" style="height:5px;">
                            <div class="progress-bar bg-success" style="width:100%"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-3">TOTAL TEST</h5>
                        <h2></h2>
                        <div class="progress" style="height:5px;">
                            <div class="progress-bar bg-warning" style="width:100%"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-3">TOTAL DOCTORS</h5>
                        <h2></h2>
                        <div class="progress" style="height:5px;">
                            <div class="progress-bar bg-danger" style="width:100%"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-3">TOTAL APPOINTMENTS</h5>
                        <h2></h2>
                        <div class="progress" style="height:5px;">
                            <div class="progress-bar bg-info" style="width:100%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>  


@endsection