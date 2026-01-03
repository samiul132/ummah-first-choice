@extends('admin.layouts.app')

@section('content')
<div class="page-content">
    <div class="container-fluid">

        <!-- Page Title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0 font-size-18">Edit Product</h4>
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
                        <form action="{{ url('admin/product/' . $product->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <h5 class="mb-3 mt-2">🧾 Basic Info</h5>
                            <div class="row">
                                <div class="col-lg-6 form-group">
                                    <label>Product Name</label>
                                    <input type="text" name="name" id="name" value="{{ $product->name }}" class="form-control">
                                </div>

                                <div class="col-lg-6 form-group">
                                    <label>Slug</label>
                                    <input type="text" name="slug" id="slug" value="{{ $product->slug }}" class="form-control">
                                </div>

                                <div class="col-lg-12 form-group">
                                    <label for="description">Description</label>
                                    <div id="description-editor" class="quill-textarea" style="height:200px;">{!! $product->description !!}</div>
                                    <input type="hidden" name="description" id="description" value="{!! $product->description !!}">
                                </div>

                                <div class="col-lg-12 form-group">
                                    <label for="short_description">Short Description</label>
                                    <div id="short-description-editor" class="quill-textarea" style="height:200px;">{!! $product->short_description !!}</div>
                                    <input type="hidden" name="short_description" id="short_description" value="{!! $product->short_description !!}">
                                </div>
                            </div>

                            <hr>

                            <h5 class="mb-3 mt-4">🖼 Product Images</h5>
                            <div class="row">
                                <div class="col-lg-6 form-group">
                                    <label>Main Image</label>
                                    <input type="file" name="main_image" class="dropify form-control-file" data-max-file-size="2M"
                                        data-default-file="{{ $product->main_image ? asset('uploads/product/full/' . $product->main_image) : '' }}" />
                                </div>
                                <div class="col-lg-6 form-group">
                                    <label>Gallery Images</label>
                                    <input type="file" name="gallery_images[]" multiple id="gallery_images" class="dropify form-control-file" data-max-file-size="2M" accept="image/*" />

                                    <!-- Existing gallery images preview -->
                                    @if($product->gallery_images)
                                        <div id="existing_gallery" style="margin-top:10px; display:flex; flex-wrap:wrap; gap:10px;">
                                            @foreach(json_decode($product->gallery_images, true) as $img)
                                                <div class="image-preview-item">
                                                    <img src="{{ asset('uploads/product/gallery/' . $img) }}" width="80" height="80" class="rounded border">
                                                    <button type="button" class="remove-existing" data-image="{{ $img }}">×</button>
                                                    <input type="hidden" name="keep_gallery_images[]" value="{{ $img }}">
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif

                                    <!-- New selected gallery preview -->
                                    <div id="gallery_preview" style="margin-top:10px; display:flex; flex-wrap:wrap; gap:10px;"></div>
                                </div>
                            </div>

                            <hr>

                            <h5 class="mb-3 mt-4">💰 Base Price Info</h5>
                            <div class="row">
                                <div class="col-lg-4 form-group">
                                    <label>Base Price</label>
                                    <input type="number" step="0.01" name="price" value="{{ $product->price }}" class="form-control">
                                </div>
                                <div class="col-lg-4 form-group">
                                    <label>Discount Price</label>
                                    <input type="number" step="0.01" name="discount_price" value="{{ $product->discount_price }}" class="form-control">
                                </div>
                                <div class="col-lg-4 form-group">
                                    <label>Base SKU</label>
                                    <input type="text" name="sku" value="{{ $product->sku }}" class="form-control">
                                </div>
                            </div>

                            <hr>

                            <!-- 🎨 Product Variants Section -->
                            <h5 class="mb-3 mt-4">🎨 Product Variants (Size, Color, Stock)</h5>
                            <div class="alert alert-info">
                                <strong>Note:</strong> Edit or add new combinations of Size, Color, and Dimensions with their specific stock quantities.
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
                                        @if($product->variants && $product->variants->count() > 0)
                                            @foreach($product->variants as $index => $variant)
                                                <tr class="variant-row">
                                                    <td>
                                                        <input type="text" name="variants[{{ $index }}][size]" value="{{ $variant->size }}" class="form-control" placeholder="e.g., M">
                                                    </td>
                                                    <td>
                                                        <input type="text" name="variants[{{ $index }}][color]" value="{{ $variant->color }}" class="form-control" placeholder="e.g., Red">
                                                    </td>
                                                    <td>
                                                        <input type="text" name="variants[{{ $index }}][dimensions]" value="{{ $variant->dimensions }}" class="form-control" placeholder="e.g., 20x15x2">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="variants[{{ $index }}][stock]" value="{{ $variant->stock }}" class="form-control" placeholder="0" required>
                                                    </td>
                                                    <td>
                                                        <input type="number" step="0.01" name="variants[{{ $index }}][price]" value="{{ $variant->price }}" class="form-control" placeholder="Optional">
                                                    </td>
                                                    <td>
                                                        <input type="text" name="variants[{{ $index }}][sku]" value="{{ $variant->sku }}" class="form-control" placeholder="Optional">
                                                    </td>
                                                    <td>
                                                        <button type="button" class="btn btn-sm btn-danger remove-variant">
                                                            <i class="mdi mdi-delete"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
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
                                        @endif
                                    </tbody>
                                </table>
                            </div>

                            <hr>

                            <h5 class="mb-3 mt-4">📦 General Attributes</h5>
                            <div class="row">
                                <div class="col-lg-3 form-group">
                                    <label>Material</label>
                                    <input type="text" name="material" value="{{ $product->material }}" class="form-control">
                                </div>
                                <div class="col-lg-3 form-group">
                                    <label>Gender</label>
                                    <select name="gender" class="form-control">
                                        <option value="">Select</option>
                                        <option value="Men" {{ $product->gender == 'Men' ? 'selected' : '' }}>Men</option>
                                        <option value="Women" {{ $product->gender == 'Women' ? 'selected' : '' }}>Women</option>
                                        <option value="Unisex" {{ $product->gender == 'Unisex' ? 'selected' : '' }}>Unisex</option>
                                    </select>
                                </div>
                                <div class="col-lg-3 form-group">
                                    <label>Weight (kg)</label>
                                    <input type="number" step="0.01" name="weight" value="{{ $product->weight }}" class="form-control">
                                </div>
                                <div class="col-lg-3 form-group">
                                    <label>Rating</label>
                                    <select name="rating" class="form-control">
                                        <option value="">Select Rating</option>
                                        @for($i = 0.5; $i <= 5; $i += 0.5)
                                            <option value="{{ $i }}" {{ isset($product) && $product->rating == $i ? 'selected' : '' }}>
                                                ★ {{ $i }}
                                            </option>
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
                                            <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                                                {{ $cat->category_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-lg-3 form-group">
                                    <label>Brand</label>
                                    <select name="brand_id" class="form-control brand-select">
                                        <option value="">Select or Type Brand</option>
                                        @foreach($brands as $brand)
                                            <option value="{{ $brand->id }}" 
                                                {{ $product->brand_id == $brand->id ? 'selected' : '' }}>
                                                {{ $brand->name }}
                                            </option>
                                        @endforeach

                                        {{-- if the brand is missing from the list but product has one, show it --}}
                                        @if($product->brand_id && !$brands->contains('id', $product->brand_id))
                                            <option value="{{ $product->brand_id }}" selected>
                                                {{ optional($product->brand)->name }}
                                            </option>
                                        @endif
                                    </select>
                                </div>

                                <div class="col-lg-3 form-group">
                                    <label>Tags (comma separated)</label>
                                    <input type="text" name="tags" class="form-control" value="{{ $product->tags }}">
                                </div>

                                <div class="col-lg-3 form-group">
                                    <label>Status</label>
                                    <select name="status" class="form-control">
                                        <option value="active" {{ $product->status == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ $product->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                            </div>

                            <hr>

                            <h5 class="mb-3 mt-4">🚚 Other Info</h5>
                            <div class="row">
                                <div class="col-lg-6 form-group">
                                    <label>Featured</label>
                                    <select name="featured" class="form-control">
                                        <option value="0" {{ $product->featured == 0 ? 'selected' : '' }}>No</option>
                                        <option value="1" {{ $product->featured == 1 ? 'selected' : '' }}>Yes</option>
                                    </select>
                                </div>
                            </div>

                            <div class="text-end mt-4">
                                <button type="submit" class="btn btn-success btn-lg">Update Product</button>
                            </div>
                        </form>
                    </div> <!-- end card-body -->
                </div> <!-- end card -->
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
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

/* ❌ Remove button styling */
.image-preview-item .remove-existing,
.image-preview-item .remove-new {
    position: absolute;
    top: -6px;
    right: -6px;
    width: 22px;
    height: 22px;
    line-height: 18px;
    padding: 0;
    border: none;
    border-radius: 50%;
    background: red;
    color: #fff;
    font-weight: bold;
    font-size: 14px;
    cursor: pointer;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    transition: all 0.2s ease;
}

.image-preview-item .remove-existing:hover,
.image-preview-item .remove-new:hover {
    background: #c00;
    transform: scale(1.1);
}
</style>

<script>
// Gallery Images Preview & Remove
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('gallery_images');
    const preview = document.getElementById('gallery_preview');

    // Preview new selected gallery images
    input.addEventListener('change', function(event) {
        const files = event.target.files;
        preview.innerHTML = '';

        Array.from(files).forEach((file) => {
            const reader = new FileReader();
            reader.onload = (e) => {
                const div = document.createElement('div');
                div.classList.add('image-preview-item');
                div.innerHTML = `
                    <img src="${e.target.result}" alt="preview">
                    <button type="button" class="remove-new">×</button>
                `;
                preview.appendChild(div);

                div.querySelector('.remove-new').addEventListener('click', () => div.remove());
            };
            reader.readAsDataURL(file);
        });
    });

    // Remove existing gallery image
    document.querySelectorAll('.remove-existing').forEach(button => {
        button.addEventListener('click', function() {
            const img = this.getAttribute('data-image');
            this.closest('.image-preview-item').remove();
            document.querySelectorAll(`input[value="${img}"]`).forEach(input => input.remove());
        });
    });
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
        theme: 'snow',
        modules: { toolbar: quillToolbarOptions() }
    });
    quillDescription.on('text-change', function() {
        $('#description').val(quillDescription.root.innerHTML);
    });

    var quillShort = new Quill('#short-description-editor', {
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
    // Get the highest existing index
    let variantIndex = {{ $product->variants ? $product->variants->count() : 1 }};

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