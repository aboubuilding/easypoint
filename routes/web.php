<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\EmployeController;
use App\Http\Controllers\PosteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PresenceController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Routes de login  

 Route::middleware('guest')->group(function () {
        Route::get('/login', [UtilisateurController::class, 'showLogin'])->name('admin.login');
        Route::post('/login', [UtilisateurController::class, 'validerLogin'])->name('admin.login.post');
        Route::get('/register', [UtilisateurController::class, 'showRegister'])->name('admin.register');
        Route::post('/register', [UtilisateurController::class, 'validerRegister'])->name('admin.register.post');
       
    });


 Route::middleware(['utilisateur'])->group(function () {


// Tableau de bord
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');



// 📂 Presence  
Route::get('/presences/liste', [PresenceController::class, 'liste'])->name('admin_presences_liste');
Route::get('/presences/import', [PresenceController::class, 'import'])->name('admin_presences_import');

Route::post('/presences/import', [PresenceController::class, 'valider'])->name('admin_presences_upload');
Route::get('/presences/reporting', [PresenceController::class, 'reporting'])->name('admin_presences_reporting');



// 📂 Employes 

Route::get('/employes/liste', [EmployeController::class, 'liste'])->name('admin_employes_liste');

Route::post('/employes/save', [EmployeController::class, 'store'])->name('admin_employes_store');
Route::get('/employes/modifier/{id}', [EmployeController::class, 'show'])->name('admin_employes_edit');
Route::post('/employes/update/{id}', [EmployeController::class, 'update'])->name('admin_employesemployes_update');
Route::post('/employes/delete/{id}', [EmployeController::class, 'destroy'])->name('admin_employes_delete');




// 📂 Utilisateurs 

Route::get('/utilisateurs/liste', [EmployeController::class, 'liste'])->name('admin_utilisateurs_liste');

Route::post('/utilisateurs/save', [EmployeController::class, 'store'])->name('admin_utilisateurs_store');
Route::get('/utilisateurs/modifier/{id}', [EmployeController::class, 'show'])->name('admin_utilisateurs_edit');
Route::post('/utilisateurs/update/{id}', [EmployeController::class, 'update'])->name('admin_utilisateurs_update');
Route::post('/utilisateurs/delete/{id}', [EmployeController::class, 'destroy'])->name('admin_utilisateurs_delete');
 Route::get('/logout', [UtilisateurController::class, 'logout'])->name('admin.logout');



// 📂 Postes 

Route::get('/postes/liste', [PosteController::class, 'liste'])->name('admin_postes_liste');

Route::post('/postes/save', [PosteController::class, 'store'])->name('admin_postes_store');
Route::get('/postes/modifier/{id}', [PosteController::class, 'show'])->name('admin_postes_edit');
Route::post('/postes/update/{id}', [PosteController::class, 'update'])->name('admin_postes_update');
Route::post('/postes/delete/{id}', [PosteController::class, 'destroy'])->name('admin_postes_delete');



});	