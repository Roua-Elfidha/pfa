<?php
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PersonnelController;
Route::middleware('admin')->group(function () {

    Route::get('/accueil/login/dashboardadmin', [DashboardController::class, 'dashboardAdmin'])
       ->name('dashboard.admin');
       Route::get('/accueil/login/dashboard/consultpers', [PersonnelController::class, 'consultPers'])
            ->name('consultpers');

        Route::get('/accueil/login/dashboard/consultpers/ajoutpers', [PersonnelController::class, 'ajoutpers']);
        Route::post('/accueil/login/dashboard/consultpers/storepers', [PersonnelController::class, 'storePers']);

        Route::get('/accueil/login/dashboard/consultpers/{id_personnel}/modifpers', [PersonnelController::class, 'modifPers']);
        Route::put('/accueil/login/dashboard/consultpers/{id_personnel}/editpers', [PersonnelController::class, 'editPers'])
            ->name('editpers');

        Route::get('/accueil/login/dashboard/consultpers/{id_personnel}/supprimpers', [PersonnelController::class, 'supprimPers']);
        Route::delete('/accueil/login/dashboard/consultpers/{id_personnel}/deletepers', [PersonnelController::class, 'deletePers']);

   Route::get('/notifications', fn() => auth()->user()->notifications);
    Route::get('/unread-notifications', [NotificationController::class, 'unreadNotifications'])->name('unread.notifications');
    Route::get('/mark-as-read/{notificationId}', [NotificationController::class, 'markAsRead'])->name('mark.as.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');});
