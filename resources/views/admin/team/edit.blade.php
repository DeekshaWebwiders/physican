@extends('admin.layout.layout')

@push('title')
    Edit Team Member
@endpush

@section('content')

<div class="dashboard-main-body">

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">

        <h6 class="fw-semibold mb-0">
            Edit Team Member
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
                            value="{{ $team->name }}"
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
                            value="{{ $team->email }}"
                            class="form-control radius-8">
                        <small class="text-danger error-text email_error"></small>

                    </div>
                  
                    <div class="col-md-12 mb-20">

                        <label class="form-label">
                            Current Image
                        </label>

                        <br>

                        <img
                            id="imagePreview"
                            src="{{ asset('storage/' . $team->image) }}"
                            alt="Preview"
                            style="
                                width:120px;
                                height:120px;
                                object-fit:cover;
                                border-radius:10px;
                                border:1px solid #ddd;
                            ">

                    </div>

                    <div class="col-md-12 mb-20">

                        <label class="form-label">
                            Change Image
                        </label>

                        <input
                            type="file"
                            name="image"
                            id="imageInput"
                            class="form-control radius-8"
                            accept="image/*">
                        <small class="text-danger error-text image_error"></small>

                    </div>

                    <div class="col-md-6 mb-20">

                        <label class="form-label">
                            Status
                        </label>

                        <select
                            name="status"
                            class="form-control radius-8">

                            <option
                                value="1"
                                {{ $team->status == 1 ? 'selected' : '' }}>

                                Active

                            </option>

                            <option
                                value="0"
                                {{ $team->status == 0 ? 'selected' : '' }}>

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
                            class="form-control radius-8">{{ $team->description }}</textarea>
                        <small class="text-danger error-text description_error"></small>

                    </div>


                </div>

                <button
                    type="submit"
                    id="teamSubmitBtn"
                    class="btn btn-primary">

                    Update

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
                .attr('src', e.target.result);

        }

        reader.readAsDataURL(
            event.target.files[0]
        );

    });

    /*
    |-----------------------------------------
    | Update Form Submit
    |-----------------------------------------
    */
    $('#teamForm').on('submit', function(event){

        commonAjaxSubmit(

            event,

            'teamForm',

            "{{ route('admin.team.update', $team->id) }}",

            'teamSubmitBtn',

            {

                loadingText : 'Updating...',

                redirectOnSuccess : true

            }
        );

    });

</script>

@endpush

