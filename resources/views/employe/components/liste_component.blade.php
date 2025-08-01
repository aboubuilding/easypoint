<div class="card">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
            <div class="search-set">
                <div class="search-input">
                    <span class="btn-searchset"><i class="ti ti-search fs-14 feather-search"></i></span>
                </div>
            </div>
            <div class="d-flex table-dropdown my-xl-auto right-content align-items-center flex-wrap row-gap-3">


            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table datatable" id="listeEleves">
                    <thead class="thead-light">
                    <tr>
                        <th class="no-sort" style="width: 5%">
                            
                        </th>
                       
                        <th style="width: 35%">Nom de l'employé</th>
                    <th style="width: 20%">Poste</th>
                    <th style="width: 15%">Dernière date</th>
                    <th style="width: 15%">Heure d'arrivée</th>
                    <th style="width: 10%">Actions</th>
                    </tr>
                    </thead>
                    <tbody >

                     @foreach($employes as $index => $employe)
                    <tr>
                        <td>
                            {{ $index + 1 }}
                        </td>
                        <td>
                            <div class="d-flex align-items-center">

                               {{ $employe['nom_complet'] }}
                            </div>
                        </td>

                        <td>
                            <div class="d-flex align-items-center">

                              {{ $employe['poste'] ?? '-' }}
                            </div>
                        </td>

                        <td>
                            <div class="d-flex align-items-center">

                              {{ $employe['date_presence'] ?? '-' }}
                            </div>
                        </td>


                        <td>
                            <div class="d-flex align-items-center">

                               {{ $employe['heure_arrivee'] ?? '-' }}
                            </div>
                        </td>


                       


                        <td class="text-center">

                        <button class="btn btn-sm btn-warning btn-edit modifierEmploye" data-id="{{ $employe['id'] }}">Modifier</button>
                        <button class="btn btn-sm btn-danger btn-delete supprimerEmploye" data-id="{{ $employe['id'] }}">Supprimer</button>


                           
                            
                        </td>
                    </tr>

                  @endforeach

               

                    </tbody>
                </table>
            </div>
        </div>
    </div>
