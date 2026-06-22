@extends('admin.layout.layout')

@push('title')
Edit Service
@endpush

@push('styles')
<style>

    .ck-editor__editable{
        min-height:300px;
    }

    .service-image-preview{
        width:100%;
        height:100%;
        object-fit:cover;
        border-radius:8px;
        border:1px solid #ddd;
        display:block;
    }

    .image-preview-box{
        position:relative;
        width:80px;
        height:80px;
        overflow:hidden;
        flex-shrink:0;
    }

    .remove-old-image{
        position:absolute;
        top:-6px;
        right:-6px;
        border-radius:50%;
        width:22px;
        height:22px;
        padding:0;
        line-height:1;
        z-index:9;
    }

    .error-text{
        font-size:13px;
    }

</style>
@endpush


@section('content')

<div class="dashboard-main-body">

    <div class="d-flex justify-content-between mb-3">

        <h6>Edit Service</h6>

        <a href="{{ route('admin.service.index') }}"
           class="btn btn-dark">
            Back
        </a>

    </div>

    <div class="card">

        <div class="card-body">

            <form id="serviceForm" enctype="multipart/form-data">

                @csrf

                <div class="row">

                    {{-- TITLE --}}
                    <div class="col-md-6 mb-3">

                        <label>Title</label>

                        <input type="text"
                               name="title"
                               value="{{ $service->title }}"
                               class="form-control">

                        <small class="text-danger error-text title_error"></small>

                    </div>

                    {{-- STATUS --}}
                    <div class="col-md-6 mb-3">

                        <label>Status</label>

                        <select name="status" class="form-control">

                            <option value="1"
                                {{ $service->status == 1 ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0"
                                {{ $service->status == 0 ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>

                        <small class="text-danger error-text status_error"></small>

                    </div>

                    {{-- DESCRIPTION --}}
                    <div class="col-md-12 mb-3">

                        <label>Description</label>

                        <textarea name="description"
                                  id="description"
                                  class="form-control">{{ $service->description }}</textarea>

                        <small class="text-danger error-text description_error"></small>

                    </div>

                    {{-- IMAGES --}}
                    <div class="col-md-12 mb-3">

                        <label class="mb-2">Current Images</label>

                        <div id="oldImagesWrapper"
                             class="d-flex gap-3 flex-wrap mb-3">

                            @foreach($service->images as $img)

                                <div class="image-preview-box old-image-box"
                                     data-id="{{ $img->id }}">

                                    <img src="{{ asset('storage/'.$img->image) }}"
                                         class="service-image-preview">

                                    <button type="button"
                                        class="btn btn-danger btn-sm remove-old-image"
                                        style="
                                            position:absolute;
                                            top:-8px;
                                            right:-8px;
                                            border-radius:50%;
                                            width:24px;
                                            height:24px;
                                            padding:0;
                                            line-height:1;
                                        ">
                                        ×
                                    </button>

                                </div>

                            @endforeach

                        </div>

                        {{-- REMOVED IDS --}}
                        <input type="hidden"
                               name="removed_images"
                               id="removedImages">

                        <label>Add New Images</label>

                        <input type="file"
                               name="images[]"
                               id="imageInput"
                               class="form-control"
                               multiple>

                        <small class="text-muted d-block mt-1">
                            Maximum total images allowed: 2
                        </small>

                        {{-- ERROR --}}
                        <small class="text-danger error-text images_error d-block"></small>

                        {{-- NEW IMAGE PREVIEW --}}
                        <div id="preview"
                             class="d-flex gap-3 flex-wrap mt-3"></div>

                    </div>

                </div>

                <button type="submit"
                        id="serviceBtn"
                        class="btn btn-primary">
                    Update
                </button>

            </form>

        </div>

    </div>

</div>

@endsection



@push('scripts')

<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>

<script>

let removedImages = [];


// REMOVE OLD IMAGE
$(document).on('click', '.remove-old-image', function () {

    let parent = $(this).closest('.old-image-box');

    let imageId = parent.data('id');

    removedImages.push(imageId);

    $('#removedImages').val(removedImages.join(','));

    parent.remove();

});



// IMAGE PREVIEW
$('#imageInput').on('change', function () {

    $('#preview').html('');

    $('.images_error').text('');

    let oldImagesCount = $('.old-image-box').length;

    let files = this.files;

    // TOTAL VALIDATION
    if ((oldImagesCount + files.length) > 2) {

        $('.images_error').text('Maximum total 2 images allowed');

        this.value = '';

        return;
    }

    // FILE SIZE VALIDATION
    for (let i = 0; i < files.length; i++) {

        let fileSize = files[i].size / 1024 / 1024;

        if (fileSize > 2) {

            $('.images_error').text('Each image size must not exceed 2MB');

            this.value = '';

            $('#preview').html('');

            return;
        }
    }

    // PREVIEW
    for (let i = 0; i < files.length; i++) {

        let reader = new FileReader();

        reader.onload = function (e) {

            $('#preview').append(`

                <div class="image-preview-box">

                    <img src="${e.target.result}"
                         class="service-image-preview">

                </div>

            `);

        }

        reader.readAsDataURL(files[i]);

    }

});




// CKEDITOR
let descriptionEditor;

ClassicEditor
.create(document.querySelector('#description'))

.then(editor => {

    descriptionEditor = editor;

    editor.setData(`{!! $service->description !!}`);

})

.catch(error => {

    console.error(error);

});




// SUBMIT
$('#serviceForm').on('submit', function (e) {

    let remainingOldImages = $('.old-image-box').length;

    let newImages = $('#imageInput')[0].files.length;

    // MINIMUM 1 IMAGE REQUIRED
    if (remainingOldImages === 0 && newImages === 0) {

        e.preventDefault();

        $('.images_error').text('At least one image is required');

        return;
    }

    commonAjaxSubmit(

        e,
        'serviceForm',
        "{{ route('admin.service.update', $service->id) }}",
        'serviceBtn',
        {
            loadingText: 'Updating...',
            redirectOnSuccess: true
        }

    );

});

</script>

@endpush