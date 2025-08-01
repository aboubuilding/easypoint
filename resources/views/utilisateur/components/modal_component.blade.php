<!-- Modal Ajouter/Modifier Utilisateur -->
<div class="modal fade" id="addUtilisateur" tabindex="-1" aria-labelledby="modalUtilisateurLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content shadow-lg rounded-4 border-0">
            <div class="modal-header bg-primary text-white rounded-top-4">
                <h5 class="modal-title" id="modalUtilisateurLabel">
                    <i class="bi bi-person-badge-fill me-2"></i> Gestion d’un utilisateur
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>

            <form id="form-utilisateur" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="utilisateur_id">

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nom" class="form-label fw-semibold">
                            <i class="bi bi-person-fill me-1 text-primary"></i> Nom complet <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control rounded-3" id="nom" name="nom" placeholder="Ex : Kossi Mensah">
                        <div class="text-danger" id="err-nom"></div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">
                            <i class="bi bi-envelope-at-fill me-1 text-primary"></i> Adresse email <span class="text-danger">*</span>
                        </label>
                        <input type="email" class="form-control rounded-3" id="email" name="email" placeholder="exemple@domaine.com">
                        <div class="text-danger" id="err-email"></div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">
                            <i class="bi bi-shield-lock-fill me-1 text-primary"></i> Mot de passe <span class="text-danger" id="password-required">*</span>
                        </label>
                        <input type="password" class="form-control rounded-3" id="password" name="password" placeholder="••••••••">
                        <div class="text-danger" id="err-password"></div>
                    </div>
                </div>

                <div class="modal-footer border-0 d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary px-4 rounded-pill" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i> Annuler
                    </button>

                    <div>
                        <button type="submit" id="btn-ajouter" class="btn btn-success px-4 rounded-pill me-2 d-none">
                            <i class="bi bi-plus-circle-fill me-1"></i> Ajouter
                        </button>
                        <button type="submit" id="btn-modifier" class="btn btn-warning text-white px-4 rounded-pill d-none">
                            <i class="bi bi-pencil-square me-1"></i> Modifier
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
