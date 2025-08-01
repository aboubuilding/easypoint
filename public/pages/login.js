$(document).ready(function () {
    // Soumission du formulaire de login
    $('#form').on('submit', function (e) {
        e.preventDefault();
        loginUser();
    });

    // Toggle affichage mot de passe
    $('.toggle-password').on('click', function () {
        const input = $('#password');
        const icon = $(this).find('i');
        const type = input.attr('type') === 'password' ? 'text' : 'password';

        input.attr('type', type);
        icon.toggleClass('ti-eye ti-eye-off');
    });
});

function loginUser() {
    const email = $('#email').val().trim();
    const password = $('#password').val().trim();

    // Validation basique avant envoi
    if (email === '' || password === '') {
        toastr.error('Veuillez remplir tous les champs.');
        return;
    }

    const btn = $('#authentifier');
    const spinner = btn.find('.spinner-border');
    btn.prop('disabled', true);
    spinner.removeClass('d-none');

    $.ajax({
        url: '/login',
        type: 'POST',
        data: {
            email: email,
            password: password,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function (res) {
            if (res.status === 'success') {
                toastr.success(res.message);
                setTimeout(() => {
                    window.location.href = res.redirect;
                }, 1000);
            } else {
                toastr.error(res.message);
                resetButton();
            }
        },
        error: function (xhr) {
            if (xhr.status === 422) {
                const errors = xhr.responseJSON.errors;
                for (const key in errors) {
                    toastr.error(errors[key][0]);
                }
            } else {
                const msg = xhr.responseJSON?.message || "Erreur serveur.";
                toastr.error(msg);
            }
            resetButton();
        }
    });
}

function resetButton() {
    const btn = $('#authentifier');
    btn.prop('disabled', false);
    btn.find('.spinner-border').addClass('d-none');
}
