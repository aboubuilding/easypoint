


@extends('layout')

@section('title')

    EASY POINT   | Utilisateurs 

@endsection

@section('css')


@endsection

@section('contenu')

<div class="content">
    <div class="page-header">
        <div class="add-item d-flex">
            <div class="page-title">
                <h4 class="fw-bold">Utilisateurs  </h4>
                <h6>Listes des utilisateurs   </h6>
            </div>
        </div>
        <ul class="table-top-head">
            <li>
                <a href="#" id="exportPdf" data-bs-toggle="tooltip" data-bs-placement="top" title="Exporter en Pdf"><img src="{{asset('app')}}/assets/img/icons/pdf.svg" alt="PDF"></a>
            </li>
            <li>
                <a href="#" id="exportExcel" data-bs-toggle="tooltip" data-bs-placement="top" title="Exporter en Excel"><img src="{{asset('app')}}/assets/img/icons/excel.svg" alt="Excel"></a>
            </li>

        </ul>

        <div class="page-btn">
            <a href="#" class="btn btn-primary text-white" id="lancerUtilisateur"><i class="ti ti-circle-plus me-1"></i>Ajouter un utilisateur </a>
        </div>
        <div class="page-btn">


        </div>
    </div>
    <!-- /product list -->
    
      @include('utilisateur.components.liste_component')
    
  
    
        

    
</div>



@include('utilisateur.components.modal_component')


@endsection


@section('js')

<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Toastr (version compatible) -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

     <script src="https://cdn.jsdelivr.net/jquery.validation/1.19.5/jquery.validate.min.js"></script>
    <script src="{{asset('pages/utilisateur.js')}}"></script>

@endsection
