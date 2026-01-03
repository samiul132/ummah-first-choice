@extends('admin.layouts.app')

@section('content') 

    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-flex align-items-center justify-content-between">
                        <h4 class="mb-0 font-size-18">Order List</h4>

                        <div class="page-title-right">
                            <a href="{{ url('admin/order/create') }}" class="btn btn-primary">Add New</a>

                        </div>
                        
                    </div>
                </div>
            </div>     
            <!-- end page title -->

            <!-- start message title -->
            <div class="row">
                <div class="col-12">
                    @include('admin/layouts/flash-message')
                    @include('admin/layouts/validation-message')
                </div>
            </div>     
            <!-- end message title -->


            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <table id="data-table" class="table  dt-responsive nowrap w-100 data-table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Action</th>
                                        <th>Ordered Products</th>
                                        <th>Order Number</th>
                                        <th>Full Name</th>
                                        <th>Email</th>
                                        <th>Mobile</th>
                                        <th>Payment Method</th>
                                        <th>Transction ID</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Payment Status</th>
                                        <th>Delivery Status</th>
                                        <th>Order At</th>
                                    </tr>
                                </thead>
                            
                                <tbody>
                                </tbody>
                            </table>

                        </div> <!-- end card body-->
                    </div> <!-- end card -->
                </div><!-- end col-->
            </div>
            <!-- end row-->

        </div> <!-- container-fluid -->
    </div>
<!-- end main content-->

@endsection 

@section('custom_script')
<script>
$(document).ready(function() {
    $('#data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ url('admin/order') }}",
        columns: [
            { data: 'id', name: 'id' },
            { data: 'action', name: 'action', orderable: false, searchable: false },
            { data: 'order_items', name: 'order_items', orderable: false, searchable: false },
            { data: 'order_number', name: 'order_number' },
            { data: 'full_name', name: 'full_name' },
            { data: 'email', name: 'email' },
            { data: 'mobile', name: 'mobile' },
            { data: 'payment_method', name: 'payment_method' },
            { data: 'transaction_id', name: 'transaction_id' },
            { data: 'total', name: 'total' },
            { data: 'status', name: 'status' },
            { data: 'payment_status', name: 'payment_status' },
            { data: 'delivery_status', name: 'delivery_status' },
            { data: 'created_at', name: 'created_at' }
        ]
    });
});
</script>
@endsection
