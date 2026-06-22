@extends('admin.layout.login-layout')

@push('title', 'Admin Login')

@section('content')
<section class="auth bg-base d-flex flex-wrap">  
    <div class="auth-left d-lg-block d-none">
        <div class="d-flex align-items-center flex-column h-100 justify-content-center position-relative">
            <img src="{{ asset('/assets/admin/images/hero-bg.jpg')}}" alt="" class="login-img">
            <div class="log-overlay"></div>
        </div>
    </div>
    <div class="auth-right py-32 px-24 d-flex flex-column justify-content-center">
        <div class="max-w-464-px mx-auto w-100">
            <div>   
                <a href="index.php" class="mb-40 max-w-290-px">
                    <img src="{{ asset(env('LOGO_PATH')) }}" alt="">
                </a>
                <h4 class="mb-12">Admin Sign In</h4>
            </div>
            <form id="loginForm" action="{{ route('admin.check.login') }}" method="POST">
                @csrf

                <div class="icon-field mb-16">
                    <span class="icon top-50 translate-middle-y">
                        <iconify-icon icon="mage:email"></iconify-icon>
                    </span>
                    <input type="email" name="email"
                        class="form-control h-56-px bg-neutral-50 radius-12"
                        placeholder="Email" required>
                    <small class="text-danger error-text email_error"></small>
                </div>

                <div class="position-relative mb-20">
                    <div class="icon-field">
                        <span class="icon top-50 translate-middle-y">
                            <iconify-icon icon="solar:lock-password-outline"></iconify-icon>
                        </span>
                        <input type="password" name="password"
                            class="form-control h-56-px bg-neutral-50 radius-12"
                            id="your-password"
                            placeholder="Password" required>
                    </div>
                    <small class="text-danger error-text password_error"></small>
                </div>

                <div class="">
                    <div class="d-flex justify-content-between gap-2">
                        <div class="form-check style-check d-flex align-items-center">
                            <input class="form-check-input border border-neutral-300" type="checkbox" value="" id="remeber" required>
                            <label class="form-check-label" for="remeber">Remember me </label>
                        </div>
                        <a href="{{ route('admin.forgot.password') }}" class="text-primary-600 fw-medium">Forgot Password?</a>
                    </div>
                </div>

                <button type="submit"
                        id="loginBtn"
                        class="btn btn-primary text-sm btn-sm px-12 py-16 w-100 radius-12 mt-32">
                    Sign In
                </button>
            </form>
           
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function showSweetAlert(icon, title, message, callback = null) {
    Swal.fire({
        icon: icon,
        title: title,
        text: message,
        confirmButtonText: 'OK'
    }).then(() => {
        if (typeof callback === 'function') callback();
    });
}

$(document).ready(function () {

    $('#loginForm').on('submit', function (e) {
        e.preventDefault();

        let form = this;
        let btn = $('#loginBtn');
        let oldText = btn.html();

        $('.error-text').text('');
        $('.is-invalid').removeClass('is-invalid');

        $.ajax({
            url: $(form).attr('action'),
            type: 'POST',
            data: new FormData(form),
            processData: false,
            contentType: false,

            beforeSend: function () {
                btn.prop('disabled', true).html(`
                    <span class="spinner-border spinner-border-sm me-2" style="background-color:#00173f"></span>
                    Processing...
                `);
            },

            success: function (res) {
                if (res.status == 1 || res.status === "1") {
                    const redirectUrl = res.data?.redirect || res.redirect;

                    showSweetAlert(
                        'success',
                        'Success',
                        res.message || 'Login successful',
                        function () {
                            if (redirectUrl) {
                                window.location.href = redirectUrl;
                            }
                        }
                    );
                } else {
                    showSweetAlert('error', 'Error', res.message || 'Invalid credentials');
                }
            },

            error: function (xhr) {
                // Validation messages normal field ke niche hi rahenge
                if (xhr.status === 422 && xhr.responseJSON?.errors) {
                    $.each(xhr.responseJSON.errors, function (key, value) {
                        $('[name="' + key + '"]').addClass('is-invalid');
                        $('.' + key + '_error').text(value[0]);
                    });
                    return;
                }

                // Baaki sab errors SweetAlert me
                showSweetAlert(
                    'error',
                    'Error',
                    xhr.responseJSON?.message || 'Something went wrong'
                );
            },

            complete: function () {
                btn.prop('disabled', false).html(oldText);
            }
        });
    });

});
</script>
@endpush