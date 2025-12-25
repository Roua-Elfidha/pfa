<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Equipement;
use App\Models\Personnel;
use App\Models\Mouvement;

class DashboardController extends Controller
{
    public function dashboardAdmin()
    {
        $user = Auth::user();

        

        return view('pages.dashboard_admin', [
            'notifications'     => $user->notifications()->latest()->take(5)->get(),
            'equipementsCount'  => Equipement::count(),
            'personnelsCount'   => Personnel::count(),
            'mouvementsCount'   => Mouvement::count(),
        ]);
    }

    public function dashboardPersonnel()
    {
        $user = Auth::user();

        if (!in_array($user->role, ['personnel_it', 'membre'])) {
            abort(403, "Accès non autorisé");
        }

        return view('pages.dashboard_personnel', [
            'notifications'     => $user->notifications()->latest()->take(5)->get(),
            'equipementsCount'  => Equipement::count(),
            'mouvementsCount'   => Mouvement::count(),
        ]);
    }
}
