<!-- Modal Ajouter/Modifier Employé -->
<div class="modal fade" id="addEmploye" tabindex="-1" aria-labelledby="modalEmployeLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content shadow-lg rounded-4 border-0">
            <div class="modal-header bg-primary text-white rounded-top-4">
                <h5 class="modal-title" id="modalEmployeLabel">
                    <i class="bi bi-person-plus-fill me-2"></i> Gestion d’un employé
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>

            <form id="form-employe" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <input type="hidden" id="employe_id">

                    <div class="mb-3">
                        <label for="nom_complet" class="form-label fw-semibold">
                            <i class="bi bi-person-lines-fill me-1 text-primary"></i> Nom complet <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control rounded-3" id="nom_complet" name="nom_complet" placeholder="Ex : Koffi Mensah">
                        <div class="text-danger" id="err-nom_complet"></div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">
                            <i class="bi bi-envelope-at-fill me-1 text-primary"></i> Adresse email
                        </label>
                        <input type="email" class="form-control rounded-3" id="email" name="email" placeholder="exemple@domaine.com">
                        <div class="text-danger" id="err-email"></div>
                    </div>

                    <div class="mb-3">
                        <label for="telephone" class="form-label fw-semibold">
                            <i class="bi bi-telephone-fill me-1 text-primary"></i> Téléphone
                        </label>
                        <input type="text" class="form-control rounded-3" id="telephone" name="telephone" placeholder="+228 90 00 00 00">
                        <div class="text-danger" id="err-telephone"></div>
                    </div>

                    <div class="mb-3">
                        <label for="poste_id" class="form-label fw-semibold">
                            <i class="bi bi-briefcase-fill me-1 text-primary"></i> Poste <span class="text-danger">*</span>
                        </label>
                        <select class="form-select rounded-3" id="poste_id" name="poste_id">
                            <option value="">-- Sélectionner un poste --</option>
                            @foreach(\App\Models\Poste::where('etat', 1)->get() as $poste)
                            <option value="{{ $poste->id }}">{{ $poste->intitule }}</option>
                            @endforeach
                        </select>
                        <div class="text-danger" id="err-poste_id"></div>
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
