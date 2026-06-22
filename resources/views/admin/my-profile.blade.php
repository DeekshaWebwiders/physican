@extends('admin.layout.layout')

@push('title')
    My Profile
@endpush

@push('styles')
<style>
    .profile-preview-img {
        width: 200px;
        height: 200px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #ffffff;
    }

    img#sideProfilePreview {
        height: 200px;
        width: 200px;
        object-fit: cover;
        border-radius: 100px;
    }
    
</style>
@endpush

@section('content')
@php
    $defaultImage = asset('assets/admin/images/user-grid/user-grid-img14.png');

    $profileImage = !empty($user->profile_image)
        ? asset('storage/' . $user->profile_image)
        : $defaultImage;
@endphp

<div class="dashboard-main-body">

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <h6 class="fw-semibold mb-0">MY Profile</h6>
        <ul class="d-flex align-items-center gap-2">
            <li class="fw-medium">
                <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                </a>
            </li>
            <li>-</li>
            <li class="fw-medium">MY Profile</li>
        </ul>
    </div>

    <div class="row gy-4">

        <div class="col-lg-4">
            <div class="user-grid-card position-relative border radius-16 overflow-hidden bg-base h-100">
                <img src="{{ asset('assets/admin/images/user-grid/user-grid-bg1.png') }}" alt="" class="w-100 object-fit-cover">

                <div class="pb-24 ms-16 mb-24 me-16 mt--100">
                    <div class="text-center border border-top-0 border-start-0 border-end-0">
                        <img src="{{ $profileImage }}"
                             id="sideProfilePreview"
                             alt="Profile Image"
                             class="profile-preview-img">

                        <h6 class="mb-0 mt-16">{{ $user->name ?? 'Admin' }}</h6>
                        <span class="text-secondary-light mb-16">{{ $user->email ?? '-' }}</span>
                    </div>

                    <div class="mt-24">
                        <h6 class="text-xl mb-16">Personal Info</h6>
                        <ul>
                            <li class="d-flex align-items-center gap-1 mb-12">
                                <span class="w-30 text-md fw-semibold text-primary-light">Full Name</span>
                                <span class="w-70 text-secondary-light fw-medium">: {{ $user->name ?? '-' }}</span>
                            </li>

                            <li class="d-flex align-items-center gap-1 mb-12">
                                <span class="w-30 text-md fw-semibold text-primary-light">Email</span>
                                <span class="w-70 text-secondary-light fw-medium">: {{ $user->email ?? '-' }}</span>
                            </li>

                           
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-body p-24">

                    <ul class="nav border-gradient-tab nav-pills mb-20 d-inline-flex" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link d-flex align-items-center px-24 active"
                                    data-bs-toggle="pill"
                                    data-bs-target="#pills-edit-profile"
                                    type="button">
                                Edit Profile
                            </button>
                        </li>

                        <li class="nav-item" role="presentation">
                            <button class="nav-link d-flex align-items-center px-24"
                                    data-bs-toggle="pill"
                                    data-bs-target="#pills-change-password"
                                    type="button">
                                Change Password
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content">

                        <div class="tab-pane fade show active" id="pills-edit-profile">
                            <form id="edit-profile-form" enctype="multipart/form-data">
                                @csrf

                                <h6 class="text-md text-primary-light mb-16">Profile Image</h6>

                                <div class="mb-24">
                                    <input type="file"
                                        name="profile_image"
                                        id="profileImageInput"
                                        class="form-control radius-8"
                                        accept="image/png,image/jpg,image/jpeg">

                                    <span class="text-danger error-text profile_image_error"></span>
                                </div>

                                <div class="row">

                                    <!-- Name -->
                                    <div class="col-md-6">
                                        <div class="mb-20">
                                            <label class="form-label">Full Name *</label>
                                            <input type="text"
                                                name="name"
                                                class="form-control"
                                                value="{{ old('name',$user->name) }}">
                                            <span class="text-danger error-text name_error"></span>
                                        </div>
                                    </div>

                                    <!-- Email -->
                                    <div class="col-md-6">
                                        <div class="mb-20">
                                            <label class="form-label">Email *</label>
                                            <input type="email"
                                                name="email"
                                                class="form-control"
                                                value="{{ old('email',$user->email) }}">
                                            <span class="text-danger error-text email_error"></span>
                                        </div>
                                    </div>

                                    <!-- Phone -->
                                    <div class="col-md-6">
                                        <div class="mb-20">
                                            <label class="form-label">Phone</label>
                                            <input type="text"
                                                name="phone"
                                                class="form-control"
                                                value="{{ old('phone',$user->phone) }}">
                                            <span class="text-danger error-text phone_error"></span>
                                        </div>
                                    </div>

                                    <!-- Alternate Phone -->
                                    <div class="col-md-6">
                                        <div class="mb-20">
                                            <label class="form-label">Alternate Phone</label>
                                            <input type="text"
                                                name="alternate_phone"
                                                class="form-control"
                                                value="{{ old('alternate_phone',$user->alternate_phone) }}">
                                            <span class="text-danger error-text alternate_phone_error"></span>
                                        </div>
                                    </div>

                                    <!-- Contact Email -->
                                    <div class="col-md-6">
                                        <div class="mb-20">
                                            <label class="form-label">Contact Email</label>
                                            <input type="email"
                                                name="contact_email"
                                                class="form-control"
                                                value="{{ old('contact_email',$user->contact_email) }}">
                                            <span class="text-danger error-text contact_email_error"></span>
                                        </div>
                                    </div>

                                    <!-- Sales Email -->
                                    <div class="col-md-6">
                                        <div class="mb-20">
                                            <label class="form-label">Sales Email</label>
                                            <input type="email"
                                                name="sales_email"
                                                class="form-control"
                                                value="{{ old('sales_email',$user->sales_email) }}">
                                            <span class="text-danger error-text sales_email_error"></span>
                                        </div>
                                    </div>

                                    <!-- Address -->
                                    <div class="col-md-12">
                                        <div class="mb-20">
                                            <label class="form-label">Address</label>
                                            <textarea name="address"
                                                    rows="3"
                                                    class="form-control">{{ old('address',$user->address) }}</textarea>
                                            <span class="text-danger error-text address_error"></span>
                                        </div>
                                    </div>

                                   <!-- Monday - Thursday -->
                                    <div class="col-md-6">
                                        <div class="mb-20">
                                            <label class="form-label">Monday - Thursday Hours</label>
                                            <input type="text"
                                                name="monday_thursday_hours"
                                                class="form-control"
                                                placeholder="7 AM - 7 PM"
                                                value="{{ old('monday_thursday_hours', $user->monday_thursday_hours) }}">
                                            <span class="text-danger error-text monday_thursday_hours_error"></span>
                                        </div>
                                    </div>

                                    <!-- Friday -->
                                    <div class="col-md-6">
                                        <div class="mb-20">
                                            <label class="form-label">Friday Hours</label>
                                            <input type="text"
                                                name="friday_hours"
                                                class="form-control"
                                                placeholder="7 AM - 5 PM"
                                                value="{{ old('friday_hours', $user->friday_hours) }}">
                                            <span class="text-danger error-text friday_hours_error"></span>
                                        </div>
                                    </div>

                                    <!-- Saturday -->
                                    <div class="col-md-6">
                                        <div class="mb-20">
                                            <label class="form-label">Saturday Hours</label>
                                            <input type="text"
                                                name="saturday_hours"
                                                class="form-control"
                                                placeholder="By Appointment"
                                                value="{{ old('saturday_hours', $user->saturday_hours) }}">
                                            <span class="text-danger error-text saturday_hours_error"></span>
                                        </div>
                                    </div>

                                    <!-- Sunday -->
                                    <div class="col-md-6">
                                        <div class="mb-20">
                                            <label class="form-label">Sunday Hours</label>
                                            <input type="text"
                                                name="sunday_hours"
                                                class="form-control"
                                                placeholder="By Appointment"
                                                value="{{ old('sunday_hours', $user->sunday_hours) }}">
                                            <span class="text-danger error-text sunday_hours_error"></span>
                                        </div>
                                    </div>

                                    <!-- Facebook -->
                                    <div class="col-md-6">
                                        <div class="mb-20">
                                            <label class="form-label">Facebook</label>
                                            <input type="text"
                                                name="facebook"
                                                class="form-control"
                                                value="{{ old('facebook',$user->facebook) }}">
                                            <span class="text-danger error-text facebook_error"></span>
                                        </div>
                                    </div>

                                    <!-- LinkedIn -->
                                    <div class="col-md-6">
                                        <div class="mb-20">
                                            <label class="form-label">LinkedIn</label>
                                            <input type="text"
                                                name="linkedin"
                                                class="form-control"
                                                value="{{ old('linkedin',$user->linkedin) }}">
                                            <span class="text-danger error-text linkedin_error"></span>
                                        </div>
                                    </div>

                                    <!-- Instagram -->
                                    <div class="col-md-6">
                                        <div class="mb-20">
                                            <label class="form-label">Instagram</label>
                                            <input type="text"
                                                name="instagram"
                                                class="form-control"
                                                value="{{ old('instagram',$user->instagram) }}">
                                            <span class="text-danger error-text instagram_error"></span>
                                        </div>
                                    </div>

                                    <!-- Youtube -->
                                    <div class="col-md-6">
                                        <div class="mb-20">
                                            <label class="form-label">YouTube</label>
                                            <input type="text"
                                                name="youtube"
                                                class="form-control"
                                                value="{{ old('youtube',$user->youtube) }}">
                                            <span class="text-danger error-text youtube_error"></span>
                                        </div>
                                    </div>

                                    <!-- Doctor Email Unique Check -->
                                    <div class="col-md-6">
                                        <div class="form-check mb-20">
                                            <input class="form-check-input"
                                                type="checkbox"
                                                name="doctor_email_unique_check"
                                                value="1"
                                                {{ $user->doctor_email_unique_check ? 'checked' : '' }}>
                                            <label class="form-check-label">
                                                Doctor Email Unique Check
                                            </label>
                                        </div>
                                    </div>

                                    <!-- Patient Email Unique Check -->
                                    <div class="col-md-6">
                                        <div class="form-check mb-20">
                                            <input class="form-check-input"
                                                type="checkbox"
                                                name="patient_email_unique_check"
                                                value="1"
                                                {{ $user->patient_email_unique_check ? 'checked' : '' }}>
                                            <label class="form-check-label">
                                                Patient Email Unique Check
                                            </label>
                                        </div>
                                    </div>

                                </div>

                                <div class="text-center mt-4">
                                    <button type="button"
                                            id="editProfileBtn"
                                            onclick="return updateProfile()"
                                            class="btn btn-primary">
                                        Save Profile
                                    </button>
                                </div>

                            </form>
                        </div>

                        <div class="tab-pane fade" id="pills-change-password">
                          <form id="change-password-form">
                                    @csrf

                                    <div class="mb-20">
                                        <label class="form-label fw-semibold text-primary-light text-sm mb-8">
                                            Current Password <span class="text-danger-600">*</span>
                                        </label>
                                        <div class="position-relative">
                                            <input type="password"
                                                name="old_password"
                                                id="current-password"
                                                class="form-control radius-8"
                                                placeholder="Enter Current Password">
                                            <span class="toggle-password ri-eye-line cursor-pointer position-absolute end-0 top-50 translate-middle-y me-16 text-secondary-light"
                                                data-toggle="#current-password"></span>
                                        </div>
                                        <span class="text-danger error-text old_password_error"></span>
                                    </div>

                                    <div class="mb-20">
                                        <label class="form-label fw-semibold text-primary-light text-sm mb-8">
                                            New Password <span class="text-danger-600">*</span>
                                        </label>
                                        <div class="position-relative">
                                            <input type="password"
                                                name="new_password"
                                                id="new-password"
                                                class="form-control radius-8"
                                                placeholder="Enter New Password">
                                            <span class="toggle-password ri-eye-line cursor-pointer position-absolute end-0 top-50 translate-middle-y me-16 text-secondary-light"
                                                data-toggle="#new-password"></span>
                                        </div>
                                        <span class="text-danger error-text new_password_error"></span>
                                    </div>

                                    <div class="mb-20">
                                        <label class="form-label fw-semibold text-primary-light text-sm mb-8">
                                            Confirm Password <span class="text-danger-600">*</span>
                                        </label>
                                        <div class="position-relative">
                                            <input type="password"
                                                name="new_password_confirmation"
                                                id="confirm-password"
                                                class="form-control radius-8"
                                                placeholder="Confirm Password">
                                            <span class="toggle-password ri-eye-line cursor-pointer position-absolute end-0 top-50 translate-middle-y me-16 text-secondary-light"
                                                data-toggle="#confirm-password"></span>
                                        </div>
                                        <span class="text-danger error-text new_password_confirmation_error"></span>
                                    </div>

                                    <div class="d-flex align-items-center justify-content-center gap-3">
                                        <button type="button"
                                                id="changePasswordBtn"
                                                onclick="return changePassword()"
                                                class="btn btn-primary">
                                            Change Password
                                        </button>
                                    </div>
                                </form>
                        </div>

                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
@endsection
@push('scripts')
<script>
$(document).ready(function () {

    $('#profileImageInput').on('change', function () {
        let file = this.files[0];

        if (file) {
            let reader = new FileReader();
            reader.onload = function (e) {
                $('#sideProfilePreview').attr('src', e.target.result);
            };
            reader.readAsDataURL(file);
        }
    });

    $('.toggle-password').on('click', function () {
        let input = $($(this).attr('data-toggle'));
        input.attr('type', input.attr('type') === 'password' ? 'text' : 'password');
        $(this).toggleClass('ri-eye-off-line');
    });

});

window.updateProfile = function () {
    $('.error-text').text('');

    let form = document.getElementById('edit-profile-form');
    let formData = new FormData(form);

    $('#editProfileBtn').prop('disabled', true).text('Saving...');

    $.ajax({
        url: "{{ route('admin.profile.update') }}",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,

        success: function (res) {
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: res.message || 'Profile updated successfully'
            }).then(() => {
                location.reload();
            });
        },

        error: function (xhr) {
            if (xhr.status === 422) {
                $.each(xhr.responseJSON.errors, function (key, value) {
                    $('.' + key + '_error').text(value[0]);
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: xhr.responseJSON?.message || 'Something went wrong'
                });

               
            }
        },

        complete: function () {
            $('#editProfileBtn').prop('disabled', false).text('Save Profile');
        }
    });

    return false;
};

window.changePassword = function () {
    $('.error-text').text('');

    let form = document.getElementById('change-password-form');
    let formData = new FormData(form);

    $('#changePasswordBtn').prop('disabled', true).text('Changing...');

    $.ajax({
        url: "{{ route('admin.store-change-password') }}",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,

        success: function (res) {
            $('#change-password-form')[0].reset();
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: res.message || 'Password changed successfully'
            }).then(() => {
                location.reload();
            });
        },

       error: function (xhr) {
            $('.error-text').text('');

            if (xhr.status === 422) {
                $.each(xhr.responseJSON.errors, function (key, value) {
                    $('.' + key + '_error').text(value[0]);
                });
            } else {
                Swal.fire('Error', xhr.responseJSON?.message || 'Something went wrong', 'error');
            }
        },

        complete: function () {
            $('#changePasswordBtn').prop('disabled', false).text('Change Password');
        }
    });

    return false;
};

$('#homePageVideoInput').on('change', function () {
    let file = this.files[0];

    if (file) {
        let videoURL = URL.createObjectURL(file);

        $('#homePageVideoPreview source').attr('src', videoURL);
        $('#homePageVideoPreview')[0].load();
        $('#homePageVideoPreview').show();
    }
});

</script>
@endpush