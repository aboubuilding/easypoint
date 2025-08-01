jQuery(document).ready(function () {
    // Lancer le modal pour ajouter un utilisateur
    $("#lancerUtilisateur").click(function (event) {
        event.preventDefault();
        lancerUtilisateur();
    });

    // Validation formulaire utilisateur
    $('#form-utilisateur').validate({
        rules: {
            nom: {
                required: true,
                maxlength: 255
            },
            email: {
                required: true,
                email: true
            },
            password: {
                minlength: 6
            }
        },
        messages: {
            nom: {
                required: "Le nom est obligatoire.",
                maxlength: "Ne doit pas dépasser 255 caractères."
            },
            email: {
                required: "L'adresse email est obligatoire.",
                email: "Adresse email invalide."
            },
            password: {
                minlength: "Le mot de passe doit contenir au moins 6 caractères."
            }
        },
        invalidHandler: function (event, validator) {
            let erreurs = validator.errorList.map(e => e.message);
            verifierFormulaire(erreurs);
        },
        errorPlacement: function () { return false; }
    });

    // Ajout utilisateur
    $('#btn-ajouter').click(function (event) {
        event.preventDefault();
        if ($('#form-utilisateur').valid()) {
            enregistrerUtilisateur();
        }
    });

    // Modifier utilisateur
    $('#btn-modifier').click(function (event) {
        event.preventDefault();
        if ($('#form-utilisateur').valid()) {
            modifierUtilisateur();
        }
    });

    // Remplir form pour modification
    $(document).on('click', '.modifierUtilisateur', function () {
        const id = $(this).data('id');
        $.get("/utilisateurs/modifier" + id, function (res) {
            if (res.status === 'success') {
                $('#utilisateur_id').val(res.data.id);
                $('#nom').val(res.data.nom);
                $('#email').val(res.data.email);
                $('#password').val('');
                $('#password-required').addClass('d-none');

                $('#modalUtilisateurLabel').text("Modifier un utilisateur");
                $('#btn-ajouter').addClass('d-none');
                $('#btn-modifier').removeClass('d-none');
                $('#addUtilisateur').modal('show');
            } else {
                toastr.error(res.message);
            }
        });
    });

    // Supprimer utilisateur
    $(document).on('click', '.supprimerUtilisateur', function () {
        const id = $(this).data('id');
        Swal.fire({
            title: "Supprimer cet utilisateur ?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: "Oui, supprimer",
            cancelButtonText: "Annuler"
        }).then((result) => {
            if (result.isConfirmed) {
                $.post("/utilisateurs/delete/" + id, {
                    _token: $('meta[name="csrf-token"]').attr('content')
                }, function (res) {
                    if (res.status === 'success') {
                        notifierSuccesEtRecharger(res.message);
                    } else {
                        toastr.error(res.message);
                    }
                });
            }
        });
    });
});

function lancerUtilisateur() {
    clearUtilisateurForm();
    $('#modalUtilisateurLabel').text('Ajouter un utilisateur');
    $('#btn-ajouter').removeClass('d-none');
    $('#btn-modifier').addClass('d-none');
    $('#password-required').removeClass('d-none');
    $('#addUtilisateur').modal('show');
}

function clearUtilisateurForm() {
    $('#form-utilisateur')[0].reset();
    $('#utilisateur_id').val('');
    $('.error-text').text('');
}

function enregistrerUtilisateur() {
    let form = document.getElementById('form-utilisateur');
    let formData = new FormData(form);

    $.ajax({
        type: 'POST',
        url: "/utilisateurs/save",
        data: formData,
        processData: false,
        contentType: false,
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        success: function (res) {
            notifierSuccesEtRecharger(res.message);
        },
        error: function (xhr) {
            handleAjaxError(xhr);
        }
    });
}

function modifierUtilisateur() {
    let form = document.getElementById('form-utilisateur');
    let id = $('#utilisateur_id').val();
    let formData = new FormData(form);

    $.ajax({
        type: 'POST',
        url: "/utilisateurs/update/" + id,
        data: formData,
        processData: false,
        contentType: false,
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        success: function (res) {
            notifierSuccesEtRecharger(res.message);
        },
        error: function (xhr) {
            handleAjaxError(xhr);
        }
    });
}

function handleAjaxError(xhr) {
    if (xhr.status === 422) {
        let errors = xhr.responseJSON.errors;
        let messages = [];
        for (let field in errors) {
            messages = messages.concat(errors[field]);
        }
        verifierFormulaire(messages);
    } else {
        let msg = xhr.responseJSON?.message || "Erreur serveur inconnue.";
        toastr.error(msg);
    }
}

function verifierFormulaire(erreurs) {
    toastr.options = {
        closeButton: true,
        progressBar: true,
        positionClass: "toast-top-right",
        timeOut: "3000"
    };

    erreurs.forEach(function (message) {
        toastr.error(message);
    });
}

function notifierSuccesEtRecharger(message = "Traitement effectué avec succès !") {
    toastr.options = {
        closeButton: true,
        progressBar: true,
        positionClass: "toast-top-right",
        timeOut: "2000",
        onHidden: function () {
            location.reload();
        }
    };

    toastr.success(message);
}
