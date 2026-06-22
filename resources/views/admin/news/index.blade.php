@extends('admin.layout.layout')

@push('title')
News Management
@endpush

@push('styles')
<style>

    .ck-editor__editable{
        min-height:300px;
    }

    .news-image-preview{
        width:120px;
        height:120px;
        object-fit:cover;
        border-radius:8px;
        border:1px solid #ddd;
        display:block;
    }

</style>
@endpush


@section('content')

<div class="dashboard-main-body">

    <div class="d-flex justify-content-between mb-3">

        <h6>News Management</h6>

    </div>

    <div class="card">

        <div class="card-body">

            <form id="newsForm"
                  enctype="multipart/form-data">

                @csrf

                <div class="row">

                
                    {{-- DOCTOR NAME --}}
                    <div class="col-md-6 mb-3">

                        <label>Doctor Name</label>

                        <input type="text"
                               name="doctor_name"
                               value="{{ $news->doctor_name ?? '' }}"
                               class="form-control">

                        <small class="text-danger error-text doctor_name_error"></small>

                    </div>

                    {{-- DOCTOR EMAIL --}}
                    <div class="col-md-6 mb-3">

                        <label>Doctor Email</label>

                        <input type="email"
                               name="doctor_email"
                               value="{{ $news->doctor_email ?? '' }}"
                               class="form-control">

                        <small class="text-danger error-text doctor_email_error"></small>

                    </div>
                    
                    {{-- DOCTOR IMAGE --}}
                    <div class="col-md-6 mb-3">

                        <label>Doctor Image</label>

                        <input type="file"
                               name="doctor_image"
                               id="doctorImageInput"
                               class="form-control"
                               accept="image/*">

                        <small class="text-danger error-text doctor_image_error"></small>

                    </div>


                    {{-- DOCTOR DESIGNATION --}}
                    <div class="col-md-6 mb-3">

                        <label>Doctor Designation</label>

                        <input type="text"
                               name="doctor_designation"
                               value="{{ $news->doctor_designation ?? '' }}"
                               class="form-control">

                        <small class="text-danger error-text doctor_designation_error"></small>

                    </div>

                    {{-- IMAGE PREVIEW --}}
                    <div class="col-md-12 mb-3">

                        <div id="preview">

                            @if(!empty($news?->doctor_image))

                                <img src="{{ asset('storage/'.$news->doctor_image) }}"
                                     class="news-image-preview">

                            @endif

                        </div>

                    </div>



                    {{-- TITLE --}}
                    <div class="col-md-6 mb-3">

                        <label>Title</label>

                        <input type="text"
                               name="title"
                               value="{{ $news->title ?? '' }}"
                               class="form-control">

                        <small class="text-danger error-text title_error"></small>

                    </div>

                    {{-- STATUS --}}
                    <div class="col-md-6 mb-3">

                        <label>Status</label>

                        <select name="status"
                                class="form-control">

                            <option value="1"
                                {{ isset($news) && $news->status == 1 ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0"
                                {{ isset($news) && $news->status == 0 ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>

                    </div>

                    {{-- DESCRIPTION --}}
                    <div class="col-md-12 mb-3">

                        <label>Description</label>

                        <textarea name="description"
                                  id="description"
                                  class="form-control">{{ $news->description ?? '' }}</textarea>

                        <small class="text-danger error-text description_error"></small>

                    </div>

                </div>

                <button type="submit"
                        id="newsBtn"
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

let descriptionEditor;


// IMAGE PREVIEW
$('#doctorImageInput').on('change', function () {

    $('#preview').html('');

    let file = this.files[0];

    if (!file) {
        return;
    }

    // FILE SIZE VALIDATION
    if (file.size > 2097152) {

        $('.doctor_image_error').text(
            'Image size should be less than 2MB'
        );

        this.value = '';

        return;
    }

    let reader = new FileReader();

    reader.onload = function (e) {

        $('#preview').html(`

            <img src="${e.target.result}"
                 class="news-image-preview">

        `);

    };

    reader.readAsDataURL(file);

});




// CKEDITOR
ClassicEditor
.create(document.querySelector('#description'))

.then(editor => {

    descriptionEditor = editor;

    editor.setData(`{!! $news->description ?? '' !!}`);

})

.catch(error => {

    console.error(error);

});




// SUBMIT FORM
$('#newsForm').on('submit', function (e) {

    commonAjaxSubmit(

        e,
        'newsForm',
        "{{ route('admin.news.update') }}",
        'newsBtn',
        {
            loadingText: 'Updating...',
            redirectOnSuccess: true
        }

    );

});

</script>

@endpush