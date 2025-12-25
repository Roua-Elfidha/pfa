<?php

namespace App\Models;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mouvement extends Model
{
    use HasFactory;

    protected $table = 'mouvements';
    protected $primaryKey = 'id_mouvement';
    public $timestamps = true;

    protected $fillable = [
        'id_equipement',
        'id_departement',
        'id_poste', // NOUVEAU
        'Type_mouvement',
        'Description_mouvement',
        'date_mouvement'
    ];

    /**
     * Relation avec l'équipement
     */
    public function equipement()
    {
        return $this->belongsTo(Equipement::class, 'id_equipement', 'id_equipement');
    }

    /**
     * Relation avec le département
     */
    public function departement()
    {
        return $this->belongsTo(Departement::class, 'id_departement', 'id_departement');
    }

    /**
     * Relation avec le poste (NOUVELLE)
     */
    public function poste()
    {
        return $this->belongsTo(Poste::class, 'id_poste', 'id_poste');
    }
}