@extends('admin.layout.layout')

@push('title')
Add Service
@endpush

@push('styles')
<style>

    .ck-editor__editable{
        min-height: 300px;
    }

    .service-image-preview{
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #ddd;
        display: block;
    }

    .image-preview-box{
        position: relative;
        width: 80px;
        height: 80px;
    }

</style>
@endpush


@section('content')

<div class="dashboard-main-body">

    <div class="d-flex justify-content-between mb-3">

        <h6>Add Service</h6>

        <a href="{{ route('admin.service.index') }}"
           class="btn btn-dark">
            Back
        </a>

    </div>

    <div class="card">

        <div class="card-body">

            <form id="serviceForm"
                  enctype="multipart/form-data">

                @csrf

                <div class="row">

                    {{-- TITLE --}}
                    <div class="col-md-6 mb-3">

                        <label>Title</label>

                        <input type="text"
                               name="title"
                               class="form-control">

                        <small class="text-danger error-text title_error"></small>

                    </div>


                    {{-- STATUS --}}
                    <div class="col-md-6 mb-3">

                        <label>Status</label>

                        <select name="status"
                                class="form-control">

                            <option value="1">Active</option>
                            <option value="0">Inactive</option>

                        </select>

                    </div>


                    {{-- DESCRIPTION --}}
                    <div class="col-md-12 mb-3">

                        <label>Description</label>

                        <textarea name="description"
                                  id="description"
                                  class="form-control"></textarea>

                        <small class="text-danger error-text description_error"></small>

                    </div>


                    {{-- IMAGES --}}
                    <div class="col-md-12 mb-3">

                        <label>Images (Min 1 - Max 2)</label>

                        <input type="file"
                               name="images[]"
                               id="imageInput"
                               class="form-control"
                               multiple
                               accept="image/*">

                        <small class="text-muted d-block mt-1">
                            Maximum total images allowed: 2
                        </small>

                        <small class="text-danger error-text images_error"></small>

                        {{-- IMAGE PREVIEW --}}
                        <div id="preview"
                             class="d-flex gap-3 flex-wrap mt-3"></div>

                    </div>

                </div>


                <button type="submit"
                        id="serviceBtn"
                        class="btn btn-primary">
                    Save
                </button>

            </form>

        </div>

    </div>

</div>

@endsection



@push('scripts')

<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>

<script>




// IMAGE PREVIEW
$('#imageInput').on('change', function () {

    $('#preview').html('');

    $('.images_error').text('');

    let files = this.files;


    // MAX 2 VALIDATION
    if (files.length > 2) {

        $('.images_error').text('Maximum 2 images allowed');

        this.value = '';

        return;
    }


    // AT LEAST 1 IMAGE
    if (files.length < 1) {

        $('.images_error').text('At least one image is required');

        return;
    }


    for (let i = 0; i < files.length; i++) {

        let file = files[i];


        // FILE SIZE VALIDATION
        if (file.size > 2097152) {

            $('.images_error').text('Each image must be less than 2MB');

            this.value = '';

            $('#preview').html('');

            return;
        }


        let reader = new FileReader();

        reader.onload = function (e) {

            $('#preview').append(`

                <div class="image-preview-box">

                    <img src="${e.target.result}"
                         class="service-image-preview">

                </div>

            `);

        };

        reader.readAsDataURL(file);

    }

});





// CKEDITOR
let descriptionEditor;

ClassicEditor
.create(document.querySelector('#description'))

.then(editor => {

    descriptionEditor = editor;

})

.catch(error => {

    console.error(error);

});





// SUBMIT FORM
$('#serviceForm').on('submit', function (e) {

    $('.error-text').text('');

    let imageCount = $('#imageInput')[0].files.length;


    // REQUIRED IMAGE VALIDATION
    if (imageCount === 0) {

        e.preventDefault();

        $('.images_error').text('At least one image is required');

        return;
    }


    commonAjaxSubmit(

        e,
        'serviceForm',
        "{{ route('admin.service.store') }}",
        'serviceBtn',
        {
            loadingText: 'Saving...',
            redirectOnSuccess: true
        }

    );

});

</script>

@endpush