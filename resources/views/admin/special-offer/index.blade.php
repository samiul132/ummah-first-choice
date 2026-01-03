@extends('admin.layouts.app')

@section('content') 

    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-flex align-items-center justify-content-between">
                        <h4 class="mb-0 font-size-18">Special Offer List</h4>

                        <div class="page-title-right">
                            <a href="{{ url('admin/special-offer/create') }}" class="btn btn-primary">Add New</a>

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
                                        <th>Image</th>
                                        <th>Offer Title</th>
                                        <th>Title</th>
                                        <th>Button Text</th>
                                        <th>Button Link</th>
                                        <th>Status</th>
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
        ajax: "{{ url('admin/special-offer') }}",
        columns: [
            { data: 'id', name: 'id' },
            { data: 'action', name: 'action', orderable: false, searchable: false },
            { data: 'image', name: 'image' },
            { data: 'offer_text', name: 'offer_text' },
            { data: 'sub_title', name: 'sub_title' },
            { data: 'button_text', name: 'button_text' },
            { data: 'button_link', name: 'button_link' },
            { data: 'status', name: 'status' }
        ]
    });
});
</script>
@endsection
