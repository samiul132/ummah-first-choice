@extends('admin.layouts.app')

@section('content')
<div class="page-content">
    <div class="container-fluid">

        <!-- Page Title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0 font-size-18">Edit Category</h4>
                    <a href="{{ url('admin/category') }}" class="btn btn-primary">Back to List</a>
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
                        <form action="{{ url('admin/category/' . $category->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-lg-6 form-group">
                                <label for="name">Category Name</label>
                                <input type="text" name="category_name" id="category_name" class="form-control" value="{{ $category->category_name }}" required>
                            </div>

                            <div class="col-lg-6 form-group">
                                <label for="title">Slug </label>
                                <input type="text" name="slug" id="slug" class="form-control" value="{{ $category->slug }}" >
                            </div>

                            <div class="col-lg-12 form-group">
                                <label for="description">Description </label>
                                <div class="quill-textarea" style="height:200px;">{!! $category->description !!}
                                </div>

                                <input type="hidden" name="description" id="description" value="{!! $category->description !!}">
                            </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-6 form-group">
                                    <label for="image">Change Image</label>
                                    <input type="file" name="image" class="dropify form-control-file" data-max-file-size="1M" />
                                </div>

                                <div class="form-group">
                                    <label>Current Image</label><br>
                                    @if($category->image)
                                        <img src="{{ asset('uploads/category/full/' . $category->image) }}" width="100">
                                    @else
                                        <img src="{{ asset('uploads/category/no-image.jpg') }}" width="100">
                                    @endif
                                </div>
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
<script type="text/javascript">
function convertToSlug(text) {
  return text
    .toLowerCase()
    .replace(/[\u0980-\u09FF]/g, function(match) { return match; }) // Retain Bangla characters
    .replace(/[^a-z0-9\u0980-\u09FF\s-]/g, "") // Remove unwanted characters except Bangla
    .replace(/\s+/g, "-") // Replace spaces with -
    .replace(/-+/g, "-") // Collapse multiple dashes
    .replace(/^-+|-+$/g, ""); // Trim dashes from start and end
}

$('#category_name').on('keyup change paste', function () {
  var category_name = $(this).val();
  var slug = convertToSlug(category_name);
  $("#slug").val(slug);
});

</script>
<script type="text/javascript">
$(document).ready(function() {
    

    var quill = new Quill('.quill-textarea', {
        placeholder: 'Enter Detail',
        theme: 'snow',
        modules: {
            toolbar: [
                [{
                    font: []
                }, {
                    size: []
                }],
                ["bold", "italic", "underline", "strike"],
                [{
                    color: []
                }, {
                    background: []
                }],
                [{
                    script: "super"
                }, {
                    script: "sub"
                }],
                [{
                    header: [!1, 1, 2, 3, 4, 5, 6]
                }, "blockquote", "code-block"],
                [{
                    list: "ordered"
                }, {
                    list: "bullet"
                }, {
                    indent: "-1"
                }, {
                    indent: "+1"
                }],
                ["direction", {
                    align: []
                }],
                ["link", "image", "video", "formula"],
                ["clean"]
            ]
        }
    });

    quill.on('text-change', function(delta, oldDelta, source) {
        $('#description').val(quill.container.firstChild.innerHTML);
    });

});
</script>
@endsection