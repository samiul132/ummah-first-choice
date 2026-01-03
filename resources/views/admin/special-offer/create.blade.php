@extends('admin.layouts.app')

@section('content')
    <div class="page-content">
        <div class="container-fluid">

            <!-- Page Title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-flex align-items-center justify-content-between">
                        <h4 class="mb-0 font-size-18">Add New Offer</h4>
                        <a href="{{ url('admin/slider') }}" class="btn btn-primary">Back to List</a>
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
                            <form action="{{ url('admin/special-offer') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="row">
                                    <div class="col-lg-6 form-group">
                                        <label for="title">Offer Title </label>
                                        <input type="text" name="offer_text" class="form-control" required>
                                    </div>
                                    <div class="col-lg-6 form-group">
                                        <label for="title">Title </label>
                                        <input type="text" name="sub_title" class="form-control" required>
                                    </div>

                                    <div class="col-lg-6 form-group">
                                        <label for="button_text">Button Text </label>
                                        <input type="text" name="button_text" class="form-control" required>
                                    </div>

                                    <div class="col-lg-6 form-group">
                                        <label for="button_link">Button Link </label>
                                        <input type="url" name="button_link" class="form-control">
                                    </div>

                                    <div class="col-lg-6 form-group">
                                        <label for="image">Image</label>
                                         <input type="file" name="image" class="dropify form-control-file" data-max-file-size="1M" />
                                    </div>

                                    <div class="col-lg-6 form-group" >
                                        <label for="status">Status</label>
                                        <select name="status" class="form-control">
                                            <option value="active">Active</option>
                                            <option value="inactive">Inactive</option>
                                        </select>
                                    </div>

                                </div>

                                <button type="submit" class="btn btn-primary">Submit</button>
                            </form>
                        </div> <!-- end card-body -->
                    </div> <!-- end card -->
                </div> <!-- end col -->
            </div> <!-- end row -->

        </div>
    </div>

@endsection

@section('custom_script')

@endsection
