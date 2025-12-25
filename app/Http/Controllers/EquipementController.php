<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Equipement;
use App\Models\Personnel;
use App\Notifications\EquipementNotification;

class EquipementController extends Controller
{
    /**
     * Afficher tous les équipements
     */
    public function consultEquip()
    {
        $equipements = Equipement::all(); 
        return view('pages.consultequi', compact('equipements'));
    }

    /**
     * Afficher le formulaire d'ajout
     */
    public function ajoutEquip()
    {
        return view('pages.ajoutEquip');
    }

    /**
     * Enregistrer un nouvel équipement
     */
    public function storeEquip(Request $request)
    {
        $validatedData = $request->validate([
            'reference'   => 'required|string|max:255',
            'marque'      => 'required|string|max:255',
            'type'        => 'required|string|max:255',
            'description' => 'required|string|max:255',
        ]);

        $equipement = Equipement::create([
            'Reference'   => $validatedData['reference'],
            'Marque'      => $validatedData['marque'],
            'Type'        => $validatedData['type'],
            'Description' => $validatedData['description'],
        ]);
        // 🔹 Créer automatiquement un mouvement par défaut "En stock"
    $departementIT = \App\Models\Departement::where('Nom_departement', 'IT')->first();

    // Récupérer un poste avec num_poste entre 20 et 27 (aléatoire ou premier trouvé)
    $poste = \App\Models\Poste::whereBetween('num_poste', [20, 27])->inRandomOrder()->first();

    if ($departementIT && $poste) {
        \App\Models\Mouvement::create([
            'id_equipement' => $equipement->id_equipement,
            'id_departement' => $departementIT->id_departement,
            'id_poste' => $poste->id_poste,
            'Type_mouvement' => 'En stock',
            'Description_mouvement' => 'En stock',
            'date_mouvement' => now(),
        ]);
    }
    // 🔔 Notification
    $this->notifyAll("Un nouvel équipement a été ajouté : {$equipement->Reference} (mis en stock)");

    return redirect()->route('consultequip')->with('success', 'Équipement ajouté avec succès !');
}

    /**
     * Afficher le formulaire de modification
     */
    public function modifEquip($id_equipement)
    {
        $equipement = Equipement::find($id_equipement);
        if (!$equipement) {
            return response()->json(['message' => 'Équipement non trouvé'], 404);
        }
        return view('pages.modifEquip', compact('equipement'));
    }

    /**
     * Modifier un équipement
     */
    public function editEquip(Request $request)
    {
        $validatedData = $request->validate([
            'id_equipement' => 'required|exists:equipements,id_equipement',
            'reference'     => 'sometimes|string|max:255',
            'marque'        => 'sometimes|string|max:255',
            'type'          => 'sometimes|string|max:255',
            'description'   => 'sometimes|string|max:255',
        ]);

        $equipement = Equipement::find($validatedData['id_equipement']);

        if (!empty($validatedData['reference'])) {
            $equipement->Reference = $validatedData['reference'];
        }
        if (!empty($validatedData['marque'])) {
            $equipement->Marque = $validatedData['marque'];
        }
        if (!empty($validatedData['type'])) {
            $equipement->Type = $validatedData['type'];
        }
        if (!empty($validatedData['description'])) {
            $equipement->Description = $validatedData['description'];
        }

        $equipement->save();

        // Notification
        $this->notifyAll("L’équipement {$equipement->Reference} a été modifié");

        return redirect()->route('consultequip')->with('success', 'Équipement modifié avec succès !');
    }

    /**
     * Afficher la confirmation de suppression
     */
    public function supprimEquip($id_equipement)
    {
        $equipement = Equipement::find($id_equipement);
        return view('pages.supprimequip', compact('equipement'));
    }

    /**
     * Supprimer un équipement
     */
    public function deleteEquip($id_equipement)
    {
        $equipement = Equipement::find($id_equipement);

        if (!$equipement) {
            return redirect()->route('consultequip')->with('error', 'Équipement introuvable.');
        }

        $equipement->delete();

        // Notification
        $this->notifyAll("L’équipement {$equipement->Reference} a été supprimé");

        return redirect()->route('consultequip')->with('success', 'Équipement supprimé avec succès !');
    }

    /**
     * Fonction privée pour notifier tous les personnels
     */
    private function notifyAll(string $message)
    {
        $personnels = Personnel::all(); // ou ->whereIn('role', ['admin', 'IT'])->get()
        foreach ($personnels as $personnel) {
            $personnel->notify(new EquipementNotification($message));
        }
    }
}
