@extends('admin.layouts.app')

@section('content')
    <div class="page-content">
        <div class="container-fluid">

            <!-- Page Title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-flex align-items-center justify-content-between">
                        <h4 class="mb-0 font-size-18">Add New Category</h4>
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
                            <form action="{{ url('admin/category') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="row">
                                    <div class="col-lg-6 form-group">
                                        <label for="category_name">Category Name </label>
                                        <input type="text" name="category_name" id="category_name" class="form-control" required>
                                    </div>
                                    <div class="col-lg-6 form-group">
                                        <label for="category_name">Slug </label>
                                        <input type="text" name="slug" id="slug" class="form-control" >
                                    </div>

                                    <div class=" col-lg-12 form-group">
                                        <label>Description</label>
                                        <div class="quill-textarea" style="height:200px;"></div>
                                        <input id="description" type="hidden" name="description">
                                    </div>
                                </div>

                                <div class="col-lg-6 form-group">
                                    <label for="image">Image</label>
                                     <input type="file" name="image" class="dropify form-control-file" data-max-file-size="1M" />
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
        console.log(quill.container.firstChild.innerHTML)
        $('#description').val(quill.container.firstChild.innerHTML);
    });

});
</script>
@endsection
