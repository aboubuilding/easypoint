jQuery(document).ready(function () {
    
    $('#listeEleves').DataTable();
    // Lancer le modal pour ajouter un poste
    $("#lancerPoste").click(function (event) {
        event.preventDefault();
        lancerPoste();
    });

    // Validation formulaire poste
    $('#form-poste').validate({
        rules: {
            intitule: {
                required: true,
                maxlength: 255
            },
            description: {
                maxlength: 1000
            }
        },
        messages: {
            intitule: {
                required: "L'intitulé du poste est requis.",
                maxlength: "L'intitulé ne doit pas dépasser 255 caractères."
            },
            description: {
                maxlength: "La description est trop longue."
            }
        },
        invalidHandler: function (event, validator) {
            let erreurs = validator.errorList.map(e => e.message);
            verifierFormulaire(erreurs);
        },
        errorPlacement: function () { return false; }
    });

    // Ajout poste
    $('#btn-ajouter').click(function (event) {
        event.preventDefault();
        if ($('#form-poste').valid()) {
            enregistrerPoste();
        }
    });

    // Modifier poste
    $('#btn-modifier').click(function (event) {
        event.preventDefault();
        if ($('#form-poste').valid()) {
            modifierPoste();
        }
    });

    // Remplir form pour modification
    $(document).on('click', '.modifierPoste', function () {
        const id = $(this).data('id');
        $.get("/postes/modifier/" + id, function (res) {
            if (res.status === 'success') {
                $('#poste_id').val(res.data.id);
                $('#intitule').val(res.data.intitule);
                $('#description').val(res.data.description);
                $('#modalPosteLabel').text("Modifier un poste");
                $('#btn-ajouter').addClass('d-none');
                $('#btn-modifier').removeClass('d-none');
                $('#addPoste').modal('show');
            } else {
                toastr.error(res.message);
            }
        });
    });

    // Supprimer poste
    $(document).on('click', '.supprimerPoste', function () {
        const id = $(this).data('id');
        Swal.fire({
            title: "Supprimer ce poste ?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: "Oui, supprimer",
            cancelButtonText: "Annuler"
        }).then((result) => {
            if (result.isConfirmed) {
                $.post("/postes/delete/" + id, { _token: $('meta[name="csrf-token"]').attr('content') }, function (res) {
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

function lancerPoste() {
    clearPosteForm();
    $('#modalPosteLabel').text('Ajouter un poste');
    $('#btn-ajouter').removeClass('d-none');
    $('#btn-modifier').addClass('d-none');
    $('#addPoste').modal('show');
}

function clearPosteForm() {
    $('#form-poste')[0].reset();
    $('#poste_id').val('');
    $('.error-text').text('');
}

function enregistrerPoste() {
    let form = document.getElementById('form-poste');
    let formData = new FormData(form);

    $.ajax({
        type: 'POST',
        url: "/postes/save",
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

function modifierPoste() {
    let form = document.getElementById('form-poste');
    let id = $('#poste_id').val();
    let formData = new FormData(form);

    $.ajax({
        type: 'POST',
        url: "/postes/update/" + id,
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

