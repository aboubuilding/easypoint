<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>EASY POINT | Authentification</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;600;700&display=swap">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('app/assets/img/favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('app/assets/img/apple-touch-icon.png') }}">

    <!-- CSS Libs -->
    <link rel="stylesheet" href="{{ asset('app/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('app/assets/plugins/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('app/assets/plugins/tabler-icons/tabler-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('app/assets/css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <!-- Custom Style -->
    <style>
        .input-group .form-control {
            border-radius: 0.375rem;
        }
        .input-group-text {
            background-color: #f8f9fa;
            border-color: #ced4da;
        }
    </style>
</head>

<body class="account-page bg-white">
<div id="global-loader">
    <div class="whirly-loader"></div>
</div>

<!-- Wrapper -->
<div class="main-wrapper">
    <div class="account-content">
        <div class="row login-wrapper m-0">
            <!-- Form Column -->
            <div class="col-lg-6 p-0">
                <div class="login-content">
                    <form id="form">
                        @csrf
                        <div class="login-userset">
                            <div class="login-logo text-center mb-4">
                                <img src="{{ asset('app/assets/img/logo_easy.png') }}" alt="logo" style="height: 60px;">
                            </div>

                            <div class="login-userheading text-center mb-4">
                                <h3 class="fw-bold">EASY POINT | AUTHENTIFICATION</h3>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="ti ti-mail me-1 text-primary"></i> Adresse e-mail
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="ti ti-user text-primary"></i>
                                    </span>
                                    <input type="email" name="email" class="form-control" id="email" placeholder="exemple@domaine.com" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="ti ti-lock me-1 text-primary"></i> Mot de passe
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="ti ti-lock text-primary"></i>
                                    </span>
                                    <input type="password" name="password" class="form-control pass-input" id="password" placeholder="••••••••" required>
                                    <span class="input-group-text toggle-password" style="cursor:pointer">
                                        <i class="ti ti-eye-off text-secondary"></i>
                                    </span>
                                </div>
                            </div>

                            

                            <div class="form-login mt-4">
                                <button type="submit" class="btn btn-primary w-100" id="authentifier">
                                    <span class="spinner-border spinner-border-sm d-none me-2" role="status" aria-hidden="true"></span>
                                    <i class="ti ti-login me-2"></i> Se connecter
                                </button>
                            </div>

                            <div class="signinform text-center mt-4">
                                <h6 class="mb-0">Pas encore inscrit ?
                                    <a href="{{ url('/register') }}" class="text-primary fw-semibold hover-a">Créer un compte</a>
                                </h6>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Image Column -->
            <div class="col-lg-6 p-0 d-none d-lg-block">
                <div class="login-img h-100">
                    <img src="{{ asset('app/assets/img/authentication/authentication-01.svg') }}" alt="Connexion" class="img-fluid h-100 w-100" style="object-fit: cover;">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JS Libs -->
<script src="{{ asset('app/assets/js/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('app/assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('app/assets/js/feather.min.js') }}"></script>
<script src="{{ asset('app/assets/js/script.js') }}"></script>

<!-- Toastr -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<!-- Custom Login Script -->
<script src="{{ asset('pages/login.js') }}"></script>

</body>
</html>
