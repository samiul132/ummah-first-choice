@extends('admin.layouts.app')

@section('content')
<div class="page-content">
    <div class="container-fluid">

        <!-- Page Title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0 font-size-18">Add New Product</h4>
                    <a href="{{ url('admin/product') }}" class="btn btn-primary">Back to List</a>
                </div>
            </div>
        </div>

        <!-- Messages -->
        <div class="row">
            <div class="col-12">
                @include('admin/layouts/flash-message')
                @include('admin/layouts/validation-message')
            </div>
        </div>

        <!-- Form -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <form action="{{ url('admin/product') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <h5 class="mb-3 mt-2">🧾 Basic Info</h5>
                            <div class="row">
                                <div class="col-lg-6 form-group">
                                    <label>Product Name</label>
                                    <input type="text" name="name" id="name" class="form-control" placeholder="Enter product name">
                                </div>

                                <div class="col-lg-6 form-group">
                                    <label>Slug</label>
                                    <input type="text" name="slug" id="slug" class="form-control" placeholder="Auto or custom slug">
                                </div>

                                <div class="col-lg-12 form-group">
                                    <label for="description">Description</label>
                                    <div id="description-editor" class="quill-textarea" style="height:200px;"></div>
                                    <input type="hidden" name="description" id="description">
                                </div>

                                <div class="col-lg-12 form-group">
                                    <label for="short_description">Short Description</label>
                                    <div id="short-description-editor" class="quill-textarea" style="height:200px;"></div>
                                    <input type="hidden" name="short_description" id="short_description">
                                </div>
                            </div>

                            <hr>

                            <h5 class="mb-3 mt-4">🖼 Product Images</h5>
                            <div class="row">
                                <div class="col-lg-6 form-group">
                                    <label>Main Image</label>
                                    <input type="file" name="main_image" class="dropify form-control-file" data-max-file-size="2M" />
                                </div>
                                <div class="col-lg-6 form-group">
                                    <label>Gallery Images</label>
                                    <input type="file" name="gallery_images[]" multiple id="gallery_images" class="dropify form-control-file" accept="image/*">
                                    <div id="gallery_preview" style="margin-top:10px; display:flex; flex-wrap:wrap; gap:10px;"></div>
                                </div>
                            </div>

                            <hr>

                            <h5 class="mb-3 mt-4">💰 Base Price Info</h5>
                            <div class="row">
                                <div class="col-lg-4 form-group">
                                    <label>Base Price</label>
                                    <input type="number" step="0.01" name="price" class="form-control" placeholder="0.00">
                                </div>
                                <div class="col-lg-4 form-group">
                                    <label>Discount Price</label>
                                    <input type="number" step="0.01" name="discount_price" class="form-control" placeholder="0.00">
                                </div>
                                <div class="col-lg-4 form-group">
                                    <label>Base SKU</label>
                                    <input type="text" name="sku" class="form-control" placeholder="Unique code">
                                </div>
                            </div>

                            <hr>

                            <!-- 🎨 Product Variants Section -->
                            <h5 class="mb-3 mt-4">🎨 Product Variants (Size, Color, Stock)</h5>
                            <div class="alert alert-info">
                                <strong>Note:</strong> Add different combinations of Size, Color, and Dimensions with their specific stock quantities.
                            </div>
                            
                            <div class="table-responsive">
                                <table class="table table-bordered" id="variants-table">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Size</th>
                                            <th>Color</th>
                                            <th>Dimensions (L×W×H)</th>
                                            <th>Stock Quantity</th>
                                            <th>Price (Optional)</th>
                                            <th>SKU (Optional)</th>
                                            <th width="80">
                                                <button type="button" class="btn btn-sm btn-success add-variant">
                                                    <i class="mdi mdi-plus"></i> Add
                                                </button>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="variant-wrapper">
                                        <tr class="variant-row">
                                            <td>
                                                <input type="text" name="variants[0][size]" class="form-control" placeholder="e.g., M">
                                            </td>
                                            <td>
                                                <input type="text" name="variants[0][color]" class="form-control" placeholder="e.g., Red">
                                            </td>
                                            <td>
                                                <input type="text" name="variants[0][dimensions]" class="form-control" placeholder="e.g., 20x15x2">
                                            </td>
                                            <td>
                                                <input type="number" name="variants[0][stock]" class="form-control" placeholder="0" required>
                                            </td>
                                            <td>
                                                <input type="number" step="0.01" name="variants[0][price]" class="form-control" placeholder="Optional">
                                            </td>
                                            <td>
                                                <input type="text" name="variants[0][sku]" class="form-control" placeholder="Optional">
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-danger remove-variant">
                                                    <i class="mdi mdi-delete"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <hr>

                            <h5 class="mb-3 mt-4">📦 General Attributes</h5>
                            <div class="row">
                                <div class="col-lg-3 form-group">
                                    <label>Material</label>
                                    <input type="text" name="material" class="form-control" placeholder="Cotton, Polyester">
                                </div>
                                <div class="col-lg-3 form-group">
                                    <label>Gender</label>
                                    <select name="gender" class="form-control">
                                        <option value="">Select</option>
                                        <option value="Men">Men</option>
                                        <option value="Women">Women</option>
                                        <option value="Unisex">Unisex</option>
                                    </select>
                                </div>
                                <div class="col-lg-3 form-group">
                                    <label>Weight (kg)</label>
                                    <input type="number" step="0.01" name="weight" class="form-control">
                                </div>
                                <div class="col-lg-3 form-group">
                                    <label>Rating</label>
                                    <select name="rating" class="form-control">
                                        <option value="">Select Rating</option>
                                        @for($i = 0.5; $i <= 5; $i += 0.5)
                                            <option value="{{ $i }}">★ {{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>

                            <hr>

                            <h5 class="mb-3 mt-4">🏷 Category & Tags</h5>
                            <div class="row">
                                <div class="col-lg-3 form-group">
                                    <label>Category</label>
                                    <select name="category_id" class="form-control">
                                        <option value="">Select Category</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->category_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-lg-3 form-group">
                                    <label>Brand</label>
                                    <select name="brand_id" class="form-control brand-select">
                                        <option value="">Select or Type Brand</option>
                                        @foreach($brands as $brand)
                                            <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-lg-3 form-group">
                                    <label>Tags (comma separated)</label>
                                    <input type="text" name="tags" class="form-control" placeholder="e.g. streetwear, cotton, summer">
                                </div>

                                <div class="col-lg-3 form-group">
                                    <label>Status</label>
                                    <select name="status" class="form-control">
                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>
                                    </select>
                                </div>
                            </div>

                            <hr>

                            <h5 class="mb-3 mt-4">🚚 Other Info</h5>
                            <div class="row">
                                <div class="col-lg-6 form-group">
                                    <label>Featured</label>
                                    <select name="featured" class="form-control">
                                        <option value="0">No</option>
                                        <option value="1">Yes</option>
                                    </select>
                                </div>
                            </div>

                            <div class="text-end mt-4">
                                <button type="submit" class="btn btn-success btn-lg">Save Product</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('custom_script')
<style>
.image-preview-item {
    position: relative;
    display: inline-block;
}
.image-preview-item img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid #ddd;
}
.image-preview-item .remove-btn {
    position: absolute;
    top: -8px;
    right: -8px;
    background: red;
    color: white;
    border: none;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    line-height: 17px;
    text-align: center;
    font-size: 12px;
    cursor: pointer;
}
</style>

<script>
// Gallery Image Preview
document.getElementById('gallery_images').addEventListener('change', function(event) {
    const files = event.target.files;
    const previewContainer = document.getElementById('gallery_preview');
    previewContainer.innerHTML = '';

    const fileArray = Array.from(files);
    fileArray.forEach((file, index) => {
        const reader = new FileReader();
        reader.onload = function(e) {
            const div = document.createElement('div');
            div.classList.add('image-preview-item');

            const img = document.createElement('img');
            img.src = e.target.result;

            const btn = document.createElement('button');
            btn.classList.add('remove-btn');
            btn.innerHTML = '×';
            btn.addEventListener('click', function() {
                div.remove();
                removeFile(index);
            });

            div.appendChild(img);
            div.appendChild(btn);
            previewContainer.appendChild(div);
        }
        reader.readAsDataURL(file);
    });

    let removedFiles = [];
    function removeFile(index) {
        removedFiles.push(index);
        const dt = new DataTransfer();
        fileArray.forEach((file, i) => {
            if (!removedFiles.includes(i)) {
                dt.items.add(file);
            }
        });
        document.getElementById('gallery_images').files = dt.files;
    }
});

// Slug Generator
function convertToSlug(text) {
  return text
    .toLowerCase()
    .replace(/[\u0980-\u09FF]/g, function(match) { return match; })
    .replace(/[^a-z0-9\u0980-\u09FF\s-]/g, "")
    .replace(/\s+/g, "-")
    .replace(/-+/g, "-")
    .replace(/^-+|-+$/g, "");
}

$('#name').on('keyup change paste', function () {
  var name = $(this).val();
  var slug = convertToSlug(name);
  $("#slug").val(slug);
});

// Quill Editor
$(document).ready(function() {
    var quillDescription = new Quill('#description-editor', {
        placeholder: 'Enter Detail',
        theme: 'snow',
        modules: { toolbar: quillToolbarOptions() }
    });
    quillDescription.on('text-change', function() {
        $('#description').val(quillDescription.root.innerHTML);
    });

    var quillShort = new Quill('#short-description-editor', {
        placeholder: 'Enter Short Detail',
        theme: 'snow',
        modules: { toolbar: quillToolbarOptions() }
    });
    quillShort.on('text-change', function() {
        $('#short_description').val(quillShort.root.innerHTML);
    });

    function quillToolbarOptions() {
        return [
            [{ font: [] }, { size: [] }],
            ["bold", "italic", "underline", "strike"],
            [{ color: [] }, { background: [] }],
            [{ script: "super" }, { script: "sub" }],
            [{ header: [!1, 1, 2, 3, 4, 5, 6] }, "blockquote", "code-block"],
            [{ list: "ordered" }, { list: "bullet" }, { indent: "-1" }, { indent: "+1" }],
            ["direction", { align: [] }],
            ["link", "image", "video", "formula"],
            ["clean"]
        ];
    }
});

// Brand Select2
$(document).ready(function() {
    $('.brand-select').select2({
        tags: true,
        placeholder: "Select or Type Brand",
        allowClear: true,
        width: '100%'
    });
});

// 🎨 Dynamic Variant Rows
$(document).ready(function() {
    let variantIndex = 1;

    $('.add-variant').on('click', function() {
        let row = `<tr class="variant-row">
            <td>
                <input type="text" name="variants[${variantIndex}][size]" class="form-control" placeholder="e.g., M">
            </td>
            <td>
                <input type="text" name="variants[${variantIndex}][color]" class="form-control" placeholder="e.g., Red">
            </td>
            <td>
                <input type="text" name="variants[${variantIndex}][dimensions]" class="form-control" placeholder="e.g., 20x15x2">
            </td>
            <td>
                <input type="number" name="variants[${variantIndex}][stock]" class="form-control" placeholder="0" required>
            </td>
            <td>
                <input type="number" step="0.01" name="variants[${variantIndex}][price]" class="form-control" placeholder="Optional">
            </td>
            <td>
                <input type="text" name="variants[${variantIndex}][sku]" class="form-control" placeholder="Optional">
            </td>
            <td>
                <button type="button" class="btn btn-sm btn-danger remove-variant">
                    <i class="mdi mdi-delete"></i>
                </button>
            </td>
        </tr>`;
        
        $('.variant-wrapper').append(row);
        variantIndex++;
    });

    $(document).on('click', '.remove-variant', function() {
        if ($('.variant-row').length > 1) {
            $(this).closest('tr').remove();
        } else {
            alert('At least one variant is required!');
        }
    });
});
</script>
@endsection