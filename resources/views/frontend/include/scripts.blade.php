<!-- Jquery Library File -->
<script src="{{ asset('assets/frontend/js/jquery-3.7.1.min.js') }}"></script>
<!-- Bootstrap js file -->
<script src="{{ asset('assets/frontend/js/bootstrap.min.js') }}"></script>
<!-- Validator js file -->
<script src="{{ asset('assets/frontend/js/validator.min.js') }}"></script>
<!-- SlickNav js file -->
<script src="{{ asset('assets/frontend/js/jquery.slicknav.js') }}"></script>
<!-- Swiper js file -->
<script src="{{ asset('assets/frontend/js/swiper-bundle.min.js') }}"></script>
<!-- Counter js file -->
<script src="{{ asset('assets/frontend/js/jquery.waypoints.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/jquery.counterup.min.js') }}"></script>
<!-- Magnific js file -->
<script src="{{ asset('assets/frontend/js/jquery.magnific-popup.min.js') }}"></script>
<!-- SmoothScroll -->
<script src="{{ asset('assets/frontend/js/SmoothScroll.js') }}"></script>
<!-- Parallax js -->
<script src="{{ asset('assets/frontend/js/parallaxie.js') }}"></script>
<!-- MagicCursor js file -->
<script src="{{ asset('assets/frontend/js/gsap.min.js') }}"></script>
<!-- Text Effect js file -->
<script src="{{ asset('assets/frontend/js/SplitText.js') }}"></script>
<script src="{{ asset('assets/frontend/js/ScrollTrigger.min.js') }}"></script>
<!-- YTPlayer js File -->
<script src="{{ asset('assets/frontend/js/jquery.mb.YTPlayer.min.js') }}"></script>
<!-- Wow js file -->
<script src="{{ asset('assets/frontend/js/wow.js') }}"></script>
<!-- Main Custom js file -->
<script src="{{ asset('assets/frontend/js/function.js') }}"></script>
<script src="{{ asset('assets/frontend/js/theme-panel.js') }}"></script>

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener("DOMContentLoaded", function(){

    let currentStep = 0;

    const steps = document.querySelectorAll(".form-step");
    const indicators = document.querySelectorAll(".step");

    function showStep(step){

        // Form steps
        steps.forEach(item => {
            item.classList.remove("active");
        });

        steps[step].classList.add("active");

        // Indicators
        indicators.forEach(item => {
            item.classList.remove("active");
        });

        indicators[step].classList.add("active");
    }

    document.querySelectorAll(".next-btn").forEach(btn => {
        btn.addEventListener("click", function(){

            if(currentStep < steps.length - 1){
                currentStep++;
                showStep(currentStep);
            }

        });
    });

    document.querySelectorAll(".prev-btn").forEach(btn => {
        btn.addEventListener("click", function(){

            if(currentStep > 0){
                currentStep--;
                showStep(currentStep);
            }

        });
    });

    showStep(0);

});
   
    
    

    function showSweetAlert(icon, title, text, callback = null) {
        Swal.fire({
            icon: icon,
            title: title,
            text: text
        }).then(function(result) {
            if (callback && result.isConfirmed) {
                callback();
            }
        });
    }

    // Global CSRF setup for all jQuery AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'X-Requested-With': 'XMLHttpRequest'
        }
    });

    function clearFormErrors(form) {
        $(form).find('.error-text').text('');
        $(form).find('.is-invalid').removeClass('is-invalid');
    }

    function applyValidationErrors(form, errors) {
        $.each(errors, function(key, value) {
            $(form).find('.' + key + '_error').text(value[0]);
            $(form).find('[name="' + key + '"]').addClass('is-invalid');
        });
    }

    /**
     * Common AJAX submit
     * Usage:
     * commonAjaxSubmit(event, 'contact-form', '#', 'contactFormBtn');
     */
    function commonAjaxSubmit(event, formId, url, buttonId = null, options = {}) {
        event.preventDefault();

        const form = document.getElementById(formId);
        if (!form) return;

        const btn = buttonId ? $('#' + buttonId) : null;
        const btnText = btn ? btn.html() : null;

        const settings = {
            method: options.method || 'POST',
            loadingText: options.loadingText || 'Processing...',
            resetOnSuccess: options.resetOnSuccess !== false,
            reloadOnSuccess: options.reloadOnSuccess || false,
            redirectOnSuccess: options.redirectOnSuccess !== false,
            onSuccess: options.onSuccess || null,
            onError: options.onError || null,
            onFinally: options.onFinally || null
        };

        $.ajax({
            url: url,
            type: settings.method,
            data: new FormData(form),
            processData: false,
            contentType: false,

            beforeSend: function() {
                clearFormErrors(form);
                if (btn) btn.html(settings.loadingText).prop('disabled', true);
            },

            success: function(res) {
                if (res.status == 1 || res.status === '1') {
                    const redirectUrl = res.data?.redirect || res.redirect || null;

                    showSweetAlert('success', 'Success', res.message || 'Saved successfully', function() {
                        if (typeof settings.onSuccess === 'function') {
                            settings.onSuccess(res, form);
                            return;
                        }

                        if (settings.redirectOnSuccess && redirectUrl) {
                            window.location.href = redirectUrl;
                            return;
                        }

                        if (settings.reloadOnSuccess) {
                            location.reload();
                            return;
                        }

                        if (settings.resetOnSuccess) {
                            form.reset();
                            clearFormErrors(form);
                        }
                    });
                } else {
                    showSweetAlert('error', 'Error', res.message || 'Something went wrong');
                    if (typeof settings.onError === 'function') {
                        settings.onError(res, form);
                    }
                }
            },

            error: function(xhr) {
                if (xhr.status === 422 && xhr.responseJSON?.errors) {
                    applyValidationErrors(form, xhr.responseJSON.errors);
                } else {
                    const message = xhr.responseJSON?.message || 'An error occurred. Please try again.';
                    showSweetAlert('error', 'Error', message);
                }

                if (typeof settings.onError === 'function') {
                    settings.onError(xhr, form);
                }
            },

            complete: function() {
                if (btn) btn.html(btnText).prop('disabled', false);
                if (typeof settings.onFinally === 'function') {
                    settings.onFinally(form);
                }
            }
        });
    }

    /**
     * Common confirm + AJAX
     * Safe for POST/PUT/PATCH/DELETE because CSRF header is already sent globally.
     */
    function confirmAndAjax(options) {
        const {
            url,
            type = 'POST',
            data = {},
            dataType = 'json',

            confirmTitle = 'Are you sure?',
            confirmText = 'Do you want to continue?',
            confirmIcon = 'warning',
            confirmButtonText = 'Yes',
            cancelButtonText = 'No',

            buttonId = null,
            loadingText = 'Processing...',

            onSuccess = null,
            onError = null,
            onFinally = null,

            successReload = true
        } = options;

        Swal.fire({
            title: confirmTitle,
            text: confirmText,
            icon: confirmIcon,
            showCancelButton: true,
            confirmButtonText: confirmButtonText,
            cancelButtonText: cancelButtonText
        }).then((result) => {
            if (!result.isConfirmed) return;

            const btn = buttonId ? $('#' + buttonId) : null;
            const btnHtml = btn ? btn.html() : null;

            $.ajax({
                url: url,
                type: type,
                data: data,
                dataType: dataType,

                beforeSend: function() {
                    if (btn) btn.html(loadingText).prop('disabled', true);
                },

                success: function(res) {
                    if (res.status == 1 || res.status === '1') {
                        showSweetAlert('success', 'Success', res.message || 'Done', function() {
                            if (typeof onSuccess === 'function') {
                                onSuccess(res);
                            } else if (successReload) {
                                location.reload();
                            }
                        });
                    } else {
                        showSweetAlert('error', 'Error', res.message || 'Something went wrong');
                        if (typeof onError === 'function') onError(res);
                    }
                },

                error: function(xhr) {
                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        const firstError = Object.values(xhr.responseJSON.errors)[0]?.[0] || 'Validation failed.';
                        showSweetAlert('error', 'Error', firstError);
                    } else {
                        const msg = xhr.responseJSON?.message || 'Something went wrong. Please try again.';
                        showSweetAlert('error', 'Error', msg);
                    }

                    if (typeof onError === 'function') onError(xhr);
                },

                complete: function() {
                    if (btn) btn.html(btnHtml).prop('disabled', false);
                    if (typeof onFinally === 'function') onFinally();
                }
            });
        });
    }
</script>