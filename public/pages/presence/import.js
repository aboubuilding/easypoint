$(document).ready(function () {

    // 🔐 Ajout du token CSRF dans tous les appels AJAX
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // 🧾 Soumission du formulaire d'importation
    $('#form-import').on('submit', function (e) {
        e.preventDefault();

        let formData = new FormData(this);

        // Réinitialiser les erreurs
        $('#fichier-error').text('');

        $.ajax({
            url: "/presences/import",
            method: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                showToast(response.message, true);
                setTimeout(function () {
                    window.location.href = response.redirect;
                }, 1500);
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    // Erreurs de validation
                    let errors = xhr.responseJSON.errors;
                    if (errors && errors.fichier) {
                        $('#fichier-error').text(errors.fichier[0]);
                    }
                } else {
                    showToast('Erreur lors de l’importation.', false);
                }
            }
        });
    });

    // 🔔 Affichage de toast de succès ou d’erreur
    function showToast(message, isSuccess) {
        let toast = $('#toast-message');
        $('#toast-body').text(message);
        toast.removeClass('bg-success bg-danger')
             .addClass(isSuccess ? 'bg-success' : 'bg-danger')
             .toast({ delay: 3000 })
             .toast('show');
    }
});
