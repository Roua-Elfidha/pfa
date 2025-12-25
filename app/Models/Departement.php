<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Departement extends Model
{
    use HasFactory;

    protected $table = 'departements';
    protected $primaryKey = 'id_departement';
    public $timestamps = true;

    protected $fillable = [
        'Nom_departement'
    ];

    // Supprimer num_poste des fillable
    // protected $fillable = ['Nom_departement', 'num_poste']; // ANCIEN

    /**
     * Relation avec les postes
     */
    public function postes()
    {
        return $this->hasMany(Poste::class, 'id_departement', 'id_departement');
    }

    /**
     * Relation avec les mouvements
     */
    public function mouvements()
    {
        return $this->hasMany(Mouvement::class, 'id_departement', 'id_departement');
    }

    /**
     * Scope pour les départements avec postes
     */
    public function scopeAvecPostes($query)
    {
        return $query->whereHas('postes');
    }

    /**
     * Accesseur pour le nombre de postes
     */
    public function getNombrePostesAttribute()
    {
        return $this->postes()->count();
    }
}