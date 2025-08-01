jQuery(document).ready(function () {
    // Lancer le modal pour ajouter un employé
    $("#lancerEmploye").click(function (event) {
        event.preventDefault();
        lancerEmploye();
    });

    // Validation personnalisée
    $.validator.addMethod("phone", function (value, element) {
        return this.optional(element) || /^\+?[0-9\s-]+$/.test(value);
    }, "Numéro invalide.");

    // Valider formulaire employé
    $('#form-employe').validate({
        rules: {
            nom_complet: {
                required: true,
                maxlength: 255
            },
            email: {
                email: true
            },
            telephone: {
                phone: true
            },
            poste_id: {
                required: true
            }
        },
        messages: {
            nom_complet: {
                required: "Le nom complet est obligatoire.",
                maxlength: "Ne doit pas dépasser 255 caractères."
            },
            email: {
                email: "Adresse email invalide."
            },
            telephone: {
                phone: "Numéro de téléphone invalide."
            },
            poste_id: {
                required: "Veuillez choisir un poste."
            }
        },
        invalidHandler: function (event, validator) {
            let erreurs = validator.errorList.map(e => e.message);
            verifierFormulaire(erreurs);
        },
        errorPlacement: function () { return false; }
    });

    // Ajout employé
    $('#btn-ajouter').click(function (event) {
        event.preventDefault();
        if ($('#form-employe').valid()) {
            enregistrerEmploye();
        }
    });

    // Modifier employé
    $('#btn-modifier').click(function (event) {
        event.preventDefault();
        if ($('#form-employe').valid()) {
            modifierEmploye();
        }
    });

    // Remplir form pour modification
    $(document).on('click', '.modifierEmploye', function () {
        const id = $(this).data('id');
        $.get("/employes/modifier/" + id, function (res) {
            if (res.status === 'success') {
                $('#employe_id').val(res.data.id);
                $('#nom_complet').val(res.data.nom_complet);
                $('#email').val(res.data.email);
                $('#telephone').val(res.data.telephone);
                $('#poste_id').val(res.data.poste_id);
                $('#modalEmployeLabel').text("Modifier un employé");
                $('#btn-ajouter').addClass('d-none');
                $('#btn-modifier').removeClass('d-none');
                $('#addEmploye').modal('show');
            } else {
                toastr.error(res.message);
            }
        });
    });

    // Supprimer employé
    $(document).on('click', '.supprimerEmploye', function () {
        const id = $(this).data('id');
        Swal.fire({
            title: "Supprimer cet employé ?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: "Oui, supprimer",
            cancelButtonText: "Annuler"
        }).then((result) => {
            if (result.isConfirmed) {
                $.post("/employes/delete/" + id, { _token: $('meta[name="csrf-token"]').attr('content') }, function (res) {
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

function lancerEmploye() {
    clearEmployeForm();
    $('#modalEmployeLabel').text('Ajouter un employé');
    $('#btn-ajouter').removeClass('d-none');
    $('#btn-modifier').addClass('d-none');
    $('#addEmploye').modal('show');
}

function clearEmployeForm() {
    $('#form-employe')[0].reset();
    $('#employe_id').val('');
    $('.error-text').text('');
}

function enregistrerEmploye() {
    let form = document.getElementById('form-employe');
    let formData = new FormData(form);

    $.ajax({
        type: 'POST',
        url: "/employes/save",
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

function modifierEmploye() {
    let form = document.getElementById('form-employe');
    let id = $('#employe_id').val();
    let formData = new FormData(form);

    $.ajax({
        type: 'POST',
        url: "/employes/update/" + id,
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



//------------------------ Verifier formulaire

function verifierFormulaire(erreurs) {
    toastr.options = {
        "closeButton": true,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "timeOut": "3000"
    };

    erreurs.forEach(function(message) {
        toastr.error(message);
    });
}


function notifierSuccesEtRecharger(message = "Traitement effectué avec succès !") {
    toastr.options = {
        closeButton: true,
        progressBar: true,
        positionClass: "toast-top-right",
        timeOut: "2000", // 2 secondes
        onHidden: function() {
            location.reload();
        }
    };

    toastr.success(message);
}


function afficherErreurServeur(xhr, titre = "Erreur serveur") {
    let message = "Une erreur est survenue.";
    if (xhr.responseJSON) {
        message = xhr.responseJSON.message || xhr.responseJSON.error || message;
    }
    toastr.error(message, titre);
    console.error(`${titre} :`, message);
}

