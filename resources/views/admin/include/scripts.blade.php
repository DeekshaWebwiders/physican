<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Global CSRF setup for all AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'X-Requested-With': 'XMLHttpRequest'
        }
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

    function clearFormErrors(form) {
        $(form).find('.error-text').text('');
        $(form).find('.is-invalid').removeClass('is-invalid');
    }

    function applyValidationErrors(form, errors) {
        $.each(errors, function (field, messages) {

            let errorClass = field.replace(/\./g, '_') + '_error';
            let errorElement = $(form).find('.' + errorClass);

            let inputName = convertDotNameToInputName(field);
            let inputElement = $(form).find('[name="' + inputName + '"]');

            if (errorElement.length) {
                errorElement.text(messages[0]);
            }

            if (inputElement.length) {
                inputElement.addClass('is-invalid');
            }
        });
    }

    function convertDotNameToInputName(field) {
        let parts = field.split('.');
        let name = parts[0];

        for (let i = 1; i < parts.length; i++) {
            name += '[' + parts[i] + ']';
        }

        return name;
    }
    
    /**
     * COMMON AJAX SUBMIT FUNCTION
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
            loadingText: options.loadingText || 'Saving...',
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
                if (res.status == 1 || res.status === "1") {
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
     * COMMON CONFIRM + AJAX FUNCTION
     * Use for delete, logout, approve, block, etc.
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

            successReload = true,
        } = options;

        Swal.fire({
            title: confirmTitle,
            text: confirmText,
            icon: confirmIcon,
            showCancelButton: true,
            confirmButtonText: confirmButtonText,
            cancelButtonText: cancelButtonText,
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
                    if (res.status == 1 || res.status === "1") {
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

    /**
     * COMMON GET / VIEW FUNCTION
     * Use for view, edit, fetch details, etc.
     */
    function commonAjaxGet(options) {
        const {
            url,
            type = 'GET',
            data = {},
            dataType = 'json',

            button = null,
            loadingText = 'Loading...',

            onSuccess = null,
            onError = null,
            onFinally = null,
        } = options;

        const btn = button ? $(button) : null;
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
                if (res.status == 1 || res.status === "1") {
                    if (typeof onSuccess === 'function') {
                        onSuccess(res);
                    }
                } else {
                    showSweetAlert('error', 'Error', res.message || 'Something went wrong');
                    if (typeof onError === 'function') onError(res);
                }
            },

            error: function(xhr) {
                const msg = xhr.responseJSON?.message || 'Something went wrong. Please try again.';
                showSweetAlert('error', 'Error', msg);
                if (typeof onError === 'function') onError(xhr);
            },

            complete: function() {
                if (btn) btn.html(btnHtml).prop('disabled', false);
                if (typeof onFinally === 'function') onFinally();
            }
        });
    }

    /**
     * LOGOUT FUNCTION
     * Recommended route method: POST
     */
    function logoutUser() {
        confirmAndAjax({
            url: "{{ route('admin.logout') }}",
            type: "GET",
            data: {},

            confirmTitle: "Logout",
            confirmText: "Are you sure you want to logout?",
            confirmIcon: "warning",
            confirmButtonText: "Yes, Logout",
            cancelButtonText: "Cancel",

            buttonId: "logout-btn",
            loadingText: "Logging out...",

            onSuccess: function(res) {
                window.location.href = res.redirect || "{{ route('admin.index') }}";
            },
            successReload: false
        });
    }
</script>