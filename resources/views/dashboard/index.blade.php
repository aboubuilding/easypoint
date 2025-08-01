


@extends('layout')

@section('title')

    EASY_PILOT  | Tableau de  bord  

@endsection

@section('css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

@endsection

@section('contenu')

<div class="content">

    
     
 <div class="container py-5">
    <h2 class="mb-5 text-center fw-bold text-uppercase">Tableau de bord</h2>

    <div class="row g-4">

    @php
        $cards = [
            [
                'title' => 'Utilisateurs actifs',
                'icon' => 'ti ti-users',
                'icon_color' => 'text-primary',
                'value' => $donnees['nb_utilisateurs'],
                'delay' => '',
            ],
            [
                'title' => 'Postes',
                'icon' => 'ti ti-briefcase',
                'icon_color' => 'text-success',
                'value' => $donnees['nb_postes'],
                'delay' => 'animate__delay-1s',
            ],
            [
                'title' => 'Employés actifs',
                'icon' => 'ti ti-id-badge', // icône plus adaptée pour employés
                'icon_color' => 'text-info',
                'value' => $donnees['nb_employes_actifs'],
                'delay' => 'animate__delay-2s',
            ],
            [
                'title' => 'Employés présents aujourd\'hui',
                'icon' => 'ti ti-user-check',
                'icon_color' => 'text-warning',
                'value' => $donnees['nb_employes_presents_aujourdhui'],
                'delay' => 'animate__delay-3s',
            ],
        ];
    @endphp

    @foreach ($cards as $card)
        <div class="col-md-3">
            <div class="card border-0 shadow-lg rounded-4 bg-light h-100 animate__animated animate__fadeInUp {{ $card['delay'] }}">
                <div class="card-body text-center py-5">
                    <div class="mb-3">
                        <i class="{{ $card['icon'] }} {{ $card['icon_color'] }} fs-1"></i>
                    </div>
                    <h5 class="card-title {{ $card['icon_color'] }} fw-semibold mb-2">{{ $card['title'] }}</h5>
                    <p class="display-5 fw-bold text-dark">{{ $card['value'] }}</p>
                </div>
            </div>
        </div>
    @endforeach

</div>

</div>

  
    
        

    
</div>






@endsection


@section('js')


@endsection
