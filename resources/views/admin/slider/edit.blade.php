@extends('admin.layouts.app')

@section('content')
<div class="page-content">
    <div class="container-fluid">

        <!-- Page Title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0 font-size-18">Edit Slider</h4>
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
                        <form action="{{ url('admin/slider/' . $slider->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-lg-6 form-group">
                                    <label for="title">Title</label>
                                    <input type="text" name="title" class="form-control" value="{{ $slider->title }}" required>
                                </div>

                                <div class="col-lg-6 form-group">
                                    <label for="title">Button Text</label>
                                    <input type="text" name="button_text" class="form-control" value="{{ $slider->button_text }}" required>
                                </div>

                                <div class="col-lg-6 form-group">
                                    <label for="title">Button Link</label>
                                    <input type="url" name="button_link" class="form-control" value="{{ $slider->button_link }}" required>
                                </div>
                            </div>

                            <div class="col-lg-12 form-group">
                                <label for="sub_title">Sub Title </label>
                                <div class="quill-textarea" style="height:200px;">{!! $slider->sub_title !!}
                                </div>

                                <input type="hidden" name="sub_title" id="sub_title" value="{!! $slider->sub_title !!}">
                            </div>

                            <div class="row">
                                <div class="col-lg-6 form-group">
                                    <label for="image">Change Image</label>

                                    <input type="file" name="image" class="dropify form-control-file" data-max-file-size="1M" />
                                </div>
                                <div class="form-group">
                                    <label>Current Image</label><br>
                                    @if($slider->image)
                                        <img src="{{ asset('uploads/slider/full/' . $slider->image) }}" width="100">
                                    @else
                                        <img src="{{ asset('uploads/slider/no-image.jpg') }}" width="100">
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
        $('#sub_title').val(quill.container.firstChild.innerHTML);
    });

});
</script>
@endsection