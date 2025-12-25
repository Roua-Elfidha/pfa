<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Personnel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth; // ✅ bien avant la classe
use App\Notifications\EquipementNotification;


class PersonnelController extends Controller
{
    public function consultPers()
    {
        $personnels = Personnel::all();
        return view('pages.consultpers', compact('personnels'));
    }

    public function ajoutPers()
    {
        return view('pages.ajoutpers');
    }

    public function storePers(Request $request)
    {
        $validatedData = $request->validate([
            'matricule' => 'required|integer|unique:personnels,Matricule',
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:personnels,email',
            'password' => 'required|string|max:25',
            'telephone' => 'required|string|max:8',
            'position' => 'required|string|max:255',
        ]);

        $personnel = new Personnel();
        $personnel->Matricule = $validatedData['matricule'];
        $personnel->Nom = $validatedData['nom'];
        $personnel->Prenom = $validatedData['prenom'];
        $personnel->email = $validatedData['email'];
        $personnel->password = Hash::make($validatedData['password']);
        $personnel->Telephone = $validatedData['telephone'];
        $personnel->Position = $validatedData['position'];
        $personnel->save();

        $personnels = Personnel::all();
        $message = "Un nouveau personnel ({$personnel->Position}) a été ajouté : {$personnel->Nom} {$personnel->Prenom}";

       // Notifier tous les admins et IT
$destinataires = Personnel::whereIn('role', ['admin', 'personnel_IT'])->get();

foreach ($destinataires as $dest) {
    $dest->notify(new EquipementNotification($message));
}


        return redirect()->route('consultpers')->with('success', 'Personnel ajouté avec succès');
    }

    public function modifPers($id_personnel)
    {
        $personnel = Personnel::findOrFail($id_personnel);
        return view('pages.modifpers', compact('personnel'));
    }

    public function editPers(Request $request, $id_personnel)
    {
        $validatedData = $request->validate([
            'matricule' => [
                'sometimes',
                'integer',
                Rule::unique('personnels', 'Matricule')->ignore($id_personnel, 'id_personnel'),
            ],
            'nom' => 'sometimes|string|max:255',
            'prenom' => 'sometimes|string|max:255',
            'email' => [
                'sometimes',
                'email',
                Rule::unique('personnels', 'email')->ignore($id_personnel, 'id_personnel'),
            ],
            'password' => 'sometimes|string|max:25',
            'telephone' => 'sometimes|string|max:8',
            'position' => 'sometimes|string|max:255',
        ]);

        $personnel = Personnel::findOrFail($id_personnel);

        foreach ($validatedData as $key => $value) {
            if ($key === 'password') {
                if (!empty($value)) { // uniquement si l'utilisateur a renseigné un nouveau mot de passe
                    $personnel->$key = Hash::make($value);
                }
        // sinon on garde l'ancien mot de passe
            } else {
                 $personnel->$key = $value;
            }
        }
        $personnel->save();

       
       $message = "Le personnel ({$personnel->Position}) a été modifié : {$personnel->Nom} {$personnel->Prenom}";

        // Notifier tous les admins et IT
$destinataires = Personnel::whereIn('role', ['admin', 'personnel_IT'])->get();

foreach ($destinataires as $dest) {
    $dest->notify(new EquipementNotification($message));
}


        return redirect()->route('consultpers')->with('success', 'Personnel mis à jour avec succès');
    }

    public function supprimPers($id_personnel)
    {
        $personnel = Personnel::findOrFail($id_personnel);
        return view('pages.supprimpers', compact('personnel'));
    }

    public function deletePers($id_personnel)
    {
        $personnel = Personnel::findOrFail($id_personnel);
        $personnel->delete();

        $personnels = Personnel::all();
       $message = "Le personnel ({$personnel->Position}) a été supprimé : {$personnel->Nom} {$personnel->Prenom}";

        // Notifier tous les admins et IT
$destinataires = Personnel::whereIn('role', ['admin', 'personnel_IT'])->get();

foreach ($destinataires as $dest) {
    $dest->notify(new EquipementNotification($message));
}


        return redirect()->route('consultpers')->with('success', 'Personnel supprimé avec succès');
    }

  


}

