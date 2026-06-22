@extends('admin.layout.layout')

@push('title')
    Add Team Member
@endpush

@section('content')

<div class="dashboard-main-body">

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">

        <h6 class="fw-semibold mb-0">
            Add Team Member
        </h6>

        <a
            href="{{ route('admin.team.index') }}"
            class="btn btn-dark">

            Back

        </a>

    </div>

    <div class="card h-100 p-0 radius-12">

        <div class="card-body p-24">

            <form
                id="teamForm"
                enctype="multipart/form-data">

                @csrf

                <div class="row">

                    <div class="col-md-6 mb-20">

                        <label class="form-label">
                            Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control radius-8">
                        <small class="text-danger error-text name_error"></small>

                    </div>

                    <div class="col-md-6 mb-20">

                        <label class="form-label">
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control radius-8">
                        <small class="text-danger error-text email_error"></small>
                    </div>
                   
                    <div class="col-md-6 mb-20">

                        <label class="form-label">
                            Image
                        </label>

                        <input
                            type="file"
                            name="image"
                            id="imageInput"
                            class="form-control radius-8"
                            accept="image/*">
                        <small class="text-danger error-text image_error"></small>

                        <!-- Preview -->
                        <div class="mt-3">

                            <img
                                id="imagePreview"
                                src=""
                                alt="Preview"
                                style="
                                    width:120px;
                                    height:120px;
                                    object-fit:cover;
                                    border-radius:10px;
                                    display:none;
                                    border:1px solid #ddd;
                                ">

                        </div>

                    </div>

                    <div class="col-md-6 mb-20">

                        <label class="form-label">
                            Status
                        </label>

                        <select
                            name="status"
                            class="form-control radius-8">

                            <option value="1">
                                Active
                            </option>

                            <option value="0">
                                Inactive
                            </option>

                        </select>

                    </div>
                    


                    <div class="col-md-12 mb-20">

                        <label class="form-label">
                            Description
                        </label>

                        <textarea
                            name="description"
                            rows="4"
                            class="form-control radius-8"></textarea>
                        <small class="text-danger error-text description_error"></small>

                    </div>

                   

                </div>

                <button
                    type="submit"
                    id="teamSubmitBtn"
                    class="btn btn-primary">

                    Save

                </button>

            </form>

        </div>

    </div>

</div>

@endsection

@push('scripts')

<script>

    /*
    |-----------------------------------------
    | Image Preview
    |-----------------------------------------
    */
    $('#imageInput').on('change', function(event){

        let reader = new FileReader();

        reader.onload = function(e){

            $('#imagePreview')
                .attr('src', e.target.result)
                .show();

        }

        reader.readAsDataURL(
            event.target.files[0]
        );

    });

    /*
    |-----------------------------------------
    | Form Submit
    |-----------------------------------------
    */
    $('#teamForm').on('submit', function(event){

        commonAjaxSubmit(

            event,

            'teamForm',

            "{{ route('admin.team.store') }}",

            'teamSubmitBtn',

            {

                loadingText : 'Saving...',

                redirectOnSuccess : true

            }
        );

    });

</script>

@endpush
