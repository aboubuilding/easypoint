$(document).ready(function () {
    $('#form-register').on('submit', function (e) {
        e.preventDefault();

        // Bouton en chargement
        let $btn = $('#btn-register');
        let $spinner = $btn.find('.spinner-border');
        $spinner.removeClass('d-none');
        $btn.prop('disabled', true);

        // Reset toastr
        toastr.clear();

        const formData = {
            nom: $('#nom').val(),
            email: $('#email').val(),
            password: $('#password').val(),
            password_confirmation: $('#password_confirmation').val(),
            _token: $('meta[name="csrf-token"]').attr('content')
        };

        $.ajax({
            type: 'POST',
            url: '/valider-register',
            data: formData,
            success: function (res) {
                if (res.status === 'success') {
                    toastr.success(res.message);
                    setTimeout(() => {
                        window.location.href = '/login';
                    }, 2000);
                } else {
                    toastr.error(res.message || 'Erreur inconnue.');
                }
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    Object.values(errors).forEach(errArray => {
                        errArray.forEach(msg => toastr.error(msg));
                    });
                } else {
                    toastr.error('Une erreur est survenue. Veuillez réessayer.');
                }
            },
            complete: function () {
                $spinner.addClass('d-none');
                $btn.prop('disabled', false);
            }
        });
    });
});
