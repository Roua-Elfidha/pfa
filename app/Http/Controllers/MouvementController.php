<?php

namespace App\Http\Controllers;

use App\Models\Mouvement;
use App\Models\Equipement;
use App\Models\Departement;
use App\Models\Personnel;
use App\Notifications\EquipementNotification;
use App\Models\Poste; // Ajoutez cette importation
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MouvementController extends Controller
{
    public function consultMouv()
    {
        $mouvements = Mouvement::with(['equipement', 'departement', 'poste'])->get();
        return view('pages.consultmouv', compact('mouvements'));
    }

    public function changerEtat($id_equipement)
    {
        $equipement = Equipement::findOrFail($id_equipement);
        $departements = Departement::select('id_departement', 'Nom_departement')->get();

        $postesParDep = DB::table('postes')
            ->select('id_poste', 'id_departement', 'num_poste')
            ->orderBy('num_poste')
            ->get()
            ->groupBy('id_departement')
            ->map(function($group) {
                return $group->map(function($poste){
                    return ['id_poste' => $poste->id_poste, 'num_poste' => $poste->num_poste];
                })->toArray();
            })
            ->toArray();

        $mouvement = Mouvement::where('id_equipement', $id_equipement)
            ->orderBy('created_at', 'desc')
            ->first();

        $isNew = !$mouvement;
        if ($isNew) {
            $mouvement = new Mouvement();
        }

        return view('pages.changeretat', compact('equipement', 'departements', 'postesParDep', 'mouvement', 'isNew'));
    }

    public function storemouv(Request $request, $id_equipement)
    {
        $validated = $request->validate([
            'id_departement' => 'required|exists:departements,id_departement',
            'type_mouvement' => 'required|in:En stock,Affecté,En panne,En réparation,Hors service',
            'description_mouvement' => 'nullable|string',
            'date_mouvement' => 'required|date',
            'id_poste' => 'required|exists:postes,id_poste' // Changé de num_poste à id_poste
        ]);

        $mouvement = Mouvement::create([
            'id_equipement' => $id_equipement,
            'id_departement' => $validated['id_departement'],
            'id_poste' => $validated['id_poste'], // Changé ici
            'Type_mouvement' => $validated['type_mouvement'],
            'Description_mouvement' => $validated['description_mouvement'] ?? '',
            'date_mouvement' => $validated['date_mouvement'],
        ]);

        $message = "L'équipement ({$mouvement->equipement->Reference}) a été  {$mouvement->Type_mouvement}";

        $this->notifyAll($message);
        return redirect(url('accueil/login/dashboard/consultmouv'))
            ->with('success', 'Mouvement ajouté avec succès ✅');
    }

    public function updateMouv(Request $request, $id_equipement, $id_mouvement)
    {
        $validated = $request->validate([
            'id_departement' => 'required|exists:departements,id_departement',
            'type_mouvement' => 'required|string|max:255',
            'description_mouvement' => 'nullable|string',
            'date_mouvement' => 'required|date',
            'id_poste' => 'required|exists:postes,id_poste' // Changé de num_poste à id_poste
        ]);

        $mouvement = Mouvement::where('id_mouvement', $id_mouvement)
            ->where('id_equipement', $id_equipement)
            ->firstOrFail();

        
        $mouvement->update([
            'id_departement' => $validated['id_departement'],
            'id_poste' => $validated['id_poste'], // Changé ici
            'Type_mouvement' => $validated['type_mouvement'],
            'Description_mouvement' => $validated['description_mouvement'] ?? '',
            'date_mouvement' => $validated['date_mouvement'],
        ]);

        $message = "L'équipement ({$mouvement->equipement->Reference}) a été modifié : {$mouvement->Type_mouvement}";

        $this->notifyAll($message);


        return redirect(url('accueil/login/dashboard/consultmouv'))
            ->with('success', 'Mouvement mis à jour avec succès ✏️');
    }
    private function notifyAll(string $message)
    {
        $personnels = Personnel::all(); // ou ->whereIn('role', ['admin', 'IT'])->get()
        foreach ($personnels as $personnel) {
            $personnel->notify(new EquipementNotification($message));
        }
    }
}