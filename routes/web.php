<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

// Controllers
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PersonnelController;
use App\Http\Controllers\EquipementController;
use App\Http\Controllers\MouvementController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Mail\MonEmail;


Route::get('/', fn() => view('pages.accueil'));
Route::get('/accueil', fn() => view('pages.accueil'));


route::middleware('personnel_it')->group(function () {
   
    Route::get('/accueil/login/dashboardpersonnel', [DashboardController::class, 'dashboardPersonnel'])
      ->name('dashboard.personnel');

});

    Route::middleware('admin_or_personnel')->group(function () {
       
   Route::get('/accueil/login/dashboard/consultequip', [EquipementController::class, 'consultEquip'])
            ->name('consultequip');
        Route::get('/accueil/login/dashboard/consultequip/ajoutequip', [EquipementController::class, 'ajoutequip']);
        Route::post('/accueil/login/dashboard/ajoutequip/storeequip', [EquipementController::class, 'storeEquip']);
        Route::get('/accueil/login/dashboard/consultequip/{id_equipement}/modifequip', [EquipementController::class, 'modifEquip']);
        Route::put('/accueil/login/dashboard/modifequip/{id_equipement}/editequip', [EquipementController::class, 'editEquip']);

        Route::get('/accueil/login/dashboard/consultequip/{id_equipement}/supprimequip', [EquipementController::class, 'supprimEquip']);
        Route::delete('/accueil/login/dashboard/consultequip/supprimequip/{id_equipement}/deleteequip', [EquipementController::class, 'deleteEquip']);

          Route::get('/accueil/login/dashboard/consultmouv', [MouvementController::class, 'consultMouv']);

        Route::get('/accueil/login/dashboard/consultequip/{id_equipement}/changeretat', [MouvementController::class, 'changerEtat']);
        Route::post('/accueil/login/dashboard/consultequip/{id_equipement}/storemouv', [MouvementController::class, 'storeMouv']);
        Route::put('/accueil/login/dashboard/consultmouv/updatemouv/{id_equipement}/{id_mouvement}', [MouvementController::class, 'updateMouv']);
    });

   

 


    Route::get('/send-mail', function () {
        $details = [
            'titre' => 'Bienvenue dans mon projet Laravel',
            'message' => 'Ceci est un test.'
        ];
        Mail::to('elfidharoua1s3@gmail.com')->send(new MonEmail($details));
        return "Email envoyé !";
    });

   
    Route::get('lang/{locale}', function ($locale) {
        if (in_array($locale, ['fr', 'de'])) {
            session(['locale' => $locale]);
        }
        return redirect()->back();
    })->name('setLocale');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

require __DIR__.'/auth.php';
require __DIR__.'/../routes/admin.php';