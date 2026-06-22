@extends('admin.layout.layout')

@push('title', 'Content Management')

@push('styles')
<link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" rel="stylesheet">

<style>
    .preview-box {
        width: 200px;
        height: 140px;
        border: 1px solid #ddd;
        border-radius: 8px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f8f9fa;
        margin-top: 8px;
    }

    .preview-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .section-title {
        font-weight: 700;
        font-size: 16px;
        color: #111;
    }

    .form-label {
        font-weight: 600;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .card-header h5 {
        color: #111 !important;
        font-weight: 600;
        margin: 0;
    }
</style>
@endpush

@section('content')

<div class="dashboard-main-body">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-semibold">Content Management</h4>
            <p class="text-muted">Manage homepage sections</p>
        </div>
    </div>

    <form id="home-cms-form" enctype="multipart/form-data">
        @csrf

        {{-- ================= BANNER ================= --}}
        <div class="card mb-4">
            <div class="card-header"><h5>Banner Section</h5></div>

            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="banner_title" class="form-control"
                        value="{{ $homeContent->banner_title ?? '' }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="banner_description" class="form-control" rows="4">{{ $homeContent->banner_description ?? '' }}</textarea>
                </div>

                @php
                    $banner = !empty($homeContent->banner_image)
                        ? asset('storage/'.$homeContent->banner_image)
                        : null;
                @endphp

                <div class="mb-3">
                    <label class="form-label">Image</label>
                    <input type="file" name="banner_image" class="form-control image-input" data-preview="#bannerPreview">

                    <div class="preview-box">
                        <a href="{{ $banner }}" data-lightbox="banner" style="width:100%;height:100%">
                            <img id="bannerPreview"
                                 src="{{ $banner }}"
                                 data-original="{{ $banner }}"
                                 class="{{ !$banner ? 'd-none' : '' }}">
                        </a>
                    </div>
                </div>

            </div>
        </div>

        {{-- ================= ABOUT ================= --}}
        <div class="card mb-4">
            <div class="card-header"><h5>About Us Section</h5></div>

            <div class="card-body">

                <div class="mb-2">
                    <label class="form-label">Subtitle</label>
                    <input type="text" name="about_subtitle" class="form-control"
                        value="{{ $homeContent->about_subtitle ?? '' }}">
                </div>

                <div class="mb-2">
                    <label class="form-label">Title</label>
                    <input type="text" name="about_title" class="form-control"
                        value="{{ $homeContent->about_title ?? '' }}">
                </div>

                <div class="mb-2">
                    <label class="form-label">Description</label>
                    <textarea name="about_description" class="form-control" rows="4">{{ $homeContent->about_description ?? '' }}</textarea>
                </div>

                <div class="mb-2">
                    <label class="form-label">Experience Years</label>
                    <input type="text" name="about_experience_years" class="form-control"
                        value="{{ $homeContent->about_experience_years ?? '' }}">
                </div>

                <div class="mb-2">
                    <label class="form-label">Contact Number</label>
                    <input type="text" name="about_contact_number" class="form-control"
                        value="{{ $homeContent->about_contact_number ?? '' }}">
                </div>

                @php
                    $about = !empty($homeContent->about_image)
                        ? asset('storage/'.$homeContent->about_image)
                        : null;
                @endphp

                <div class="mb-3">
                    <label class="form-label">About Image</label>
                    <input type="file" name="about_image" class="form-control image-input" data-preview="#aboutPreview">

                    <div class="preview-box">
                        <a href="{{ $about }}" data-lightbox="about">
                            <img id="aboutPreview"
                                 src="{{ $about }}"
                                 data-original="{{ $about }}"
                                 class="{{ !$about ? 'd-none' : '' }}">
                        </a>
                    </div>
                </div>

            </div>
        </div>

        {{-- ================= WHY CHOOSE ================= --}}
        <div class="card mb-4">
            <div class="card-header"><h5>Why Choose Section</h5></div>

            <div class="card-body">

                <div class="mb-2">
                    <label class="form-label">Subtitle</label>
                    <input type="text" name="why_choose_subtitle" class="form-control"
                        value="{{ $homeContent->why_choose_subtitle ?? '' }}">
                </div>

                <div class="mb-2">
                    <label class="form-label">Title</label>
                    <input type="text" name="why_choose_title" class="form-control"
                        value="{{ $homeContent->why_choose_title ?? '' }}">
                </div>

                <div class="mb-2">
                    <label class="form-label">Description</label>
                    <textarea name="why_choose_description" class="form-control" rows="4">{{ $homeContent->why_choose_description ?? '' }}</textarea>
                </div>

                <div class="mb-2">
                    <label class="form-label">Feature 1</label>
                    <input type="text" name="why_choose_point_one" class="form-control"
                        value="{{ $homeContent->why_choose_point_one ?? '' }}">
                </div>

                <div class="mb-2">
                    <label class="form-label">Feature 2</label>
                    <input type="text" name="why_choose_point_two" class="form-control"
                        value="{{ $homeContent->why_choose_point_two ?? '' }}">
                </div>

                <div class="mb-2">
                    <label class="form-label">Feature 3</label>
                    <input type="text" name="why_choose_point_three" class="form-control"
                        value="{{ $homeContent->why_choose_point_three ?? '' }}">
                </div>

                @php
                    $why1 = !empty($homeContent->why_choose_image_one)
                        ? asset('storage/'.$homeContent->why_choose_image_one)
                        : null;

                    $why2 = !empty($homeContent->why_choose_image_two)
                        ? asset('storage/'.$homeContent->why_choose_image_two)
                        : null;
                @endphp

                {{-- Image 1 --}}
                <div class="mb-3">
                    <label class="form-label">Image 1</label>
                    <input type="file" class="form-control image-input" data-preview="#whyImg1">

                    <div class="preview-box">
                        <a href="{{ $why1 }}" data-lightbox="why1">
                            <img
                                id="whyImg1"
                                src="{{ $why1 }}"
                                data-original="{{ $why1 }}"
                                class="{{ !$why1 ? 'd-none' : '' }}">
                        </a>
                    </div>
                </div>

                {{-- Image 2 --}}
                <div class="mb-3">
                    <label class="form-label">Image 2</label>
                    <input type="file" class="form-control image-input" data-preview="#whyImg2">

                    <div class="preview-box">
                        <a href="{{ $why2 }}" data-lightbox="why2">
                            <img
                                id="whyImg2"
                                src="{{ $why2 }}"
                                data-original="{{ $why2 }}"
                                class="{{ !$why2 ? 'd-none' : '' }}">
                        </a>
                    </div>
                </div>

            </div>
        </div>

        <div class="text-center m-4">
            <button type="submit" id="saveHomeCmsBtn" class="btn btn-primary px-4">
                Save Content
            </button>
        </div>

    </form>

</div>

@endsection

@push('scripts')

<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>

<script>
/* ================= IMAGE PREVIEW SYSTEM ================= */
$(document).on('change', '.image-input', function () {

    const input = this;
    const preview = $($(this).data('preview'));

    const original = preview.data('original');

    if (input.files && input.files[0]) {

        const reader = new FileReader();

        reader.onload = function (e) {
            preview.attr('src', e.target.result);
            preview.removeClass('d-none');
        };

        reader.readAsDataURL(input.files[0]);

    } else {
        if (original) {
            preview.attr('src', original);
            preview.removeClass('d-none');
        } else {
            preview.addClass('d-none');
        }
    }
});

/* ================= AJAX FORM ================= */
$(document).ready(function () {

    $('#home-cms-form').on('submit', function (e) {

        commonAjaxSubmit(
            e,
            'home-cms-form',
            "{{ route('admin.home.cms.update') }}",
            'saveHomeCmsBtn',
            {
                method: 'POST',
                loadingText: 'Saving Content...',
                resetOnSuccess: false,
                reloadOnSuccess: false,
                redirectOnSuccess: false,
            }
        );

    });

});
</script>

@endpush