@extends('admin.layouts.app')

@section('content') 

    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-flex align-items-center justify-content-between">
                        <h4 class="mb-0 font-size-18">Products List</h4>

                        <div class="page-title-right">
                            <a href="{{ url('admin/product/create') }}" class="btn btn-primary">Add New</a>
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
                            <table id="data-table" class="table dt-responsive nowrap w-100 data-table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Action</th>
                                        <th>Product Name</th>
                                        <th>Slug</th>
                                        <th>Description</th>
                                        <th>Short Description</th>
                                        <th>Main Image</th>
                                        <th>Gallery Image</th>
                                        <th>Price</th>
                                        <th>Discount Price</th>
                                        <th>Total Stock</th>
                                        <th>Variants</th>
                                        <th>SKU</th>
                                        <th>Material</th>
                                        <th>Gender</th>
                                        <th>Category</th>
                                        <th>Brand</th>
                                        <th>Tags</th>
                                        <th>Weight</th>
                                        <th>Ratings</th>
                                        <th>Status</th>
                                        <th>Featured</th>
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
<style>
.gallery-preview {
    position: relative;
    display: inline-block;
}

.gallery-preview img {
    border-radius: 6px;
    cursor: pointer;
    transition: transform 0.3s ease;
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
}

.gallery-preview:hover img {
    transform: scale(1.05);
}

.gallery-hover {
    display: none;
    position: absolute;
    left: 0;
    bottom: 70px; 
    background: rgba(255, 255, 255, 0.95);
    border: 1px solid #ddd;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    padding: 6px 8px;
    white-space: nowrap; 
    overflow-x: auto;
    max-width: 300px;
    z-index: 999;
}

.gallery-preview:hover .gallery-hover {
    display: flex;
    align-items: center;
    gap: 6px;
}

.gallery-hover img {
    width: 45px;
    height: 45px;
    object-fit: cover;
    border-radius: 5px;
    transition: transform 0.2s ease;
}

.gallery-hover img:hover {
    transform: scale(1.3);
}

.badge-stock {
    font-size: 13px;
    padding: 5px 10px;
}

.variant-badge {
    display: inline-block;
    font-size: 11px;
    padding: 3px 8px;
    margin: 2px;
    border-radius: 4px;
    background: #f0f0f0;
    color: #333;
}
</style>

<script>
$(document).ready(function() { 
    $('#data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ url('admin/product') }}",
        columns: [
            { data: 'id', name: 'id' },
            { data: 'action', name: 'action', orderable: false, searchable: false },
            { data: 'name', name: 'name' },                  
            { data: 'slug', name: 'slug' },
            { data: 'description', name: 'description' },
            { data: 'short_description', name: 'short_description' },
            { data: 'main_image', name: 'main_image' },
            { data: 'gallery_images', name: 'gallery_images'},
            { data: 'price', name: 'price' },
            { data: 'discount_price', name: 'discount_price' },
            { data: 'total_stock', name: 'total_stock' },
            { data: 'variants_info', name: 'variants_info', orderable: false },
            { data: 'sku', name: 'sku' },
            { data: 'material', name: 'material' },
            { data: 'gender', name: 'gender' },
            { data: 'category_name', name: 'category_name' },
            { data: 'brand', name: 'brand' },
            { data: 'tags', name: 'tags' },
            { data: 'weight', name: 'weight' },
            { data: 'rating', name: 'rating' },
            { data: 'status', name: 'status' },
            { data: 'featured', name: 'featured' }
        ]
    });
});
</script>
@endsection