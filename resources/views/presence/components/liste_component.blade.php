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
                        <th class="" style="width: 5%">
                            
                        </th>
                       
                        <th style="width: 35%">Nom de l'employé</th>
                    <th style="width: 15%">Date</th>
                    <th style="width: 15%">Heure d'arrivée</th>
                    <th style="width: 15%">Heure de départ</th>
                    <th style="width: 15%">Statut</th>
                    </tr>
                    </thead>
                    <tbody >

                   @foreach($presences as $index => $presence)
                    <tr>
                        <td>
                           
                        </td>
                        <td>
                            <div class="d-flex align-items-center">

                               {{ $presence->employe->nom_complet ?? 'Non défini' }}
                            </div>
                        </td>

                        <td>
                            <div class="d-flex align-items-center">

                               {{ \Carbon\Carbon::parse($presence->date_presence)->format('d/m/Y') }}
                            </div>
                        </td>

                        <td>
                            <div class="d-flex align-items-center">

                               {{ $presence->heure_arrivee ?? '-' }}
                            </div>
                        </td>


                        <td>
                            <div class="d-flex align-items-center">

                                {{ $presence->heure_depart ?? '-' }}
                            </div>
                        </td>


                       


                        <td class="text-center">

                        	 @if($presence->heure_arrivee)
                                <span class="badge bg-success">Présent</span>
                            @else
                                <span class="badge bg-danger">Absent</span>
                            @endif


                           
                            
                        </td>
                    </tr>

                     @endforeach

              

                    </tbody>
                </table>
            </div>
        </div>
    </div>
