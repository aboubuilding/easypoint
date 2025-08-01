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
                <table class="table datatable " id="listeEleves">
                    <thead class="thead-light">
                    <tr>
                        <th class="no-sort" style="width: 5%">
                            
                        </th>
                       
                       
                    <th style="width: 60%">Intitule Poste </th>
                    <th style="width: 20%">Nombre employes</th>
                   
                    <th style="width: 15%">Actions</th>
                    </tr>
                    </thead>
                    <tbody >

                     @foreach( $postes as $poste )
                    <tr>
                        <td>
                          
                        </td>
                        <td>
                            <div class="d-flex align-items-center">

                               {{ $poste['intitule'] }}
                            </div>
                        </td>

                        <td>
                            <div class="d-flex align-items-center">

                              {{ $poste['nombre_employes'] ?? '-' }}
                            </div>
                        </td>

                        


                       


                        <td class="text-center">

                        <button class="btn btn-sm btn-warning btn-edit modifierPoste" data-id="{{ $poste['id'] }}">Modifier</button>
                        <button class="btn btn-sm btn-danger btn-delete supprimerPoste" data-id="{{ $poste['id'] }}">Supprimer</button>


                           
                            
                        </td>
                    </tr>

                  @endforeach

                

                    </tbody>
                </table>
            </div>
        </div>
    </div>
