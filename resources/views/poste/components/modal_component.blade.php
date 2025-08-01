<!-- Modal Ajouter/Modifier Poste -->
<div class="modal fade" id="addPoste" tabindex="-1" aria-labelledby="modalPosteLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content shadow-lg rounded-4 border-0">
            <div class="modal-header bg-success text-white rounded-top-4">
                <h5 class="modal-title" id="modalPosteLabel">
                    <i class="bi bi-briefcase-fill me-2"></i> Gestion d’un poste
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>

            <form id="form-poste" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="poste_id">

                <div class="modal-body">

                    <div class="mb-3">
                        <label for="intitule" class="form-label fw-semibold">
                            <i class="bi bi-card-heading me-1 text-success"></i> Intitulé du poste <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control rounded-3" id="intitule" name="intitule" placeholder="Ex : Comptable">
                        <div class="text-danger" id="err-intitule"></div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">
                            <i class="bi bi-journal-text me-1 text-success"></i> Description
                        </label>
                        <textarea class="form-control rounded-3" id="description" name="description" rows="3" placeholder="Ex : Responsable de la gestion comptable de l'entreprise..."></textarea>
                        <div class="text-danger" id="err-description"></div>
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
