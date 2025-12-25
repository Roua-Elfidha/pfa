<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Personnel extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'personnels';
    protected $primaryKey = 'id_personnel';

    protected $fillable = [
        'Matricule',
        'Nom',
        'Prenom',
        'email',
        'password',
        'Telephone',
        'Position',
        'role',
    ];

    protected $hidden = [
        'password',
    ];

    // Relation many-to-many avec équipements
    public function equipements()
    {
        return $this->belongsToMany(Equipement::class, 'personnel_equipement', 'id_personnel', 'id_equipement');
    }
     public function sendPasswordResetNotification($token)
{
    $this->notify(new \App\Notifications\ResetPasswordNotification($token));
}
}


