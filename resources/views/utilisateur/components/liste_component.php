<div class="card shadow border-0 rounded-4">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center rounded-top-4 px-4 py-3">
        <h5 class="mb-0">
            <i class="bi bi-person-lines-fill me-2"></i> Liste des utilisateurs actifs
        </h5>
        <div class="input-group w-auto">
            <input type="text" class="form-control form-control-sm rounded-start" placeholder="Rechercher...">
            <span class="input-group-text bg-white border-start-0 rounded-end">
                <i class="bi bi-search text-muted"></i>
            </span>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 5%">#</th>
                        <th style="width: 45%">Nom</th>
                        <th style="width: 40%">Email</th>
                     
                        <th style="width: 10%" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($utilisateurs as $index => $utilisateur)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <i class="bi bi-person-circle me-2 text-primary"></i>
                                {{ $utilisateur->name }}
                            </td>
                            <td>
                                <i class="bi bi-envelope-at me-2 text-secondary"></i>
                                {{ $utilisateur->email }}
                            </td>
                            
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-warning me-2 btn-edit" data-id="{{ $utilisateur->id }}">
                                    <i class="bi bi-pencil-square me-1"></i> Modifier
                                </button>
                                <button class="btn btn-sm btn-outline-danger btn-delete" data-id="{{ $utilisateur->id }}">
                                    <i class="bi bi-trash-fill me-1"></i> Supprimer
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                <i class="bi bi-exclamation-circle me-2"></i> Aucun utilisateur actif trouvé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
