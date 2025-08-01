


@extends('layout')

@section('title')

    EASY POINT   | Upload de fichier 

@endsection

@section('css')


@endsection

@section('contenu')

<div class="content">

    
      @include('presence.components.import_component')
    
  
    

    
</div>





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
     
    <script src="{{asset('pages/presence/import.js')}}"></script>

@endsection
