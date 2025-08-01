

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center rounded-top-4">
                    <h4 class="mb-0">
                        <i class="ti ti-upload me-2"></i> Importation des présences
                    </h4>
                </div>
                <div class="card-body p-4">
                    <form id="form-import" enctype="multipart/form-data">
              
                        <div class="mb-4 text-center">
                            <label for="fichier" class="form-label fw-semibold">
                                <i class="ti ti-file-text me-2 text-primary"></i> Fichier Excel (.xlsx)
                            </label>
                            <input type="file" name="fichier" id="fichier" class="form-control form-control-lg rounded-3 text-center" required accept=".xls,.xlsx">
                            <div id="fichier-error" class="text-danger mt-2"></div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg rounded-pill">
                                <i class="ti ti-cloud-upload me-2"></i> Importer le fichier
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Toast -->
            <div class="toast align-items-center text-white bg-success border-0 mt-4 w-100" id="toast-message" role="alert" style="display:none">
                <div class="d-flex">
                    <div class="toast-body" id="toast-body">Upload réussi</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        </div>
    </div>
</div>


