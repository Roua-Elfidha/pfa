<?php

namespace App\Models;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Equipement extends Model
{
     use HasFactory;

    protected $table = 'equipements';

    protected $primaryKey = 'id_equipement';

    protected $fillable = [
        'Reference',
        'Marque',
        'Type',
        'Description'
    ];

    public function mouvements()
{
    return $this->hasMany(Mouvement::class, 'id_equipement', 'id_equipement');
}
 public function personnels()
    {
        return $this->belongsToMany(PersonnelIT::class, 'personnel_equipement', 'id_equipement', 'id_personnel');
    }
}
