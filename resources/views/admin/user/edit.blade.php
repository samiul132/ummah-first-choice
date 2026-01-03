@extends('admin.layouts.app')

@section('content')
<div class="page-content">
    <div class="container-fluid">

        <!-- Page Title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0 font-size-18">Edit User</h4>
                    <a href="{{ url('admin/user') }}" class="btn btn-primary">Back to List</a>
                </div>
            </div>
        </div>

        <!-- start message title -->
        <div class="row">
            <div class="col-12">
                @include('admin/layouts/flash-message')
                @include('admin/layouts/validation-message')
            </div>
        </div>     
        <!-- end message title -->

        <!-- Form -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ url('admin/user/' . $user->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-lg-6 form-group">
                                    <label for="name">Name</label>
                                    <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                                </div>

                                <div class="col-lg-6 form-group">
                                    <label for="email">Email</label>
                                    <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                                </div>
                            </div>  

                            <div class="col-lg-4 form-group position-relative" style="padding-left: 0px;">
                                <label for="old_password">Current Password</label>
                                <input type="password" id="old_password" name="old_password" class="form-control" placeholder="Enter current password">
                                <span toggle="#old_password" class="fa fa-fw fa-eye field-icon toggle-password" style="position:absolute; top:38px; right:20px; cursor:pointer;"></span>
                            </div>

                            <div class="col-lg-4 form-group position-relative" style="padding-left: 0px;">
                                <label for="password">New Password</label>
                                <input type="password" id="password" name="password" class="form-control" placeholder="Enter new password">
                                <span toggle="#password" class="fa fa-fw fa-eye field-icon toggle-password" style="position:absolute; top:38px; right:20px; cursor:pointer;"></span>
                            </div>

                            <div class="col-lg-4 form-group position-relative" style="padding-left: 0px;">
                                <label for="password_confirmation">Confirm New Password</label>
                                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Confirm new password">
                                <span toggle="#password_confirmation" class="fa fa-fw fa-eye field-icon toggle-password" style="position:absolute; top:38px; right:20px; cursor:pointer;"></span>
                            </div>


                            <button type="submit" class="btn btn-primary">Update</button>
                        </form>
                    </div> <!-- end card-body -->
                </div> <!-- end card -->
            </div> <!-- end col -->
        </div> <!-- end row -->
    </div>
</div>
@endsection



@section('custom_script')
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
@endsection