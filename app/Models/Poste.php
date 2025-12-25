<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Poste extends Model
{
    use HasFactory;

    protected $table = 'postes';
    protected $primaryKey = 'id_poste';
    public $timestamps = true;

    protected $fillable = [
        'id_departement',
        'num_poste'
    ];

    /**
     * Relation avec le département
     */
    public function departement()
    {
        return $this->belongsTo(Departement::class, 'id_departement', 'id_departement');
    }

    /**
     * Relation avec les mouvements
     */
    public function mouvements()
    {
        return $this->hasMany(Mouvement::class, 'id_poste', 'id_poste');
    }
    /**
     * Scope pour les postes avec numéro de poste
     */
    public function scopeAvecNumero($query)
    {
        return $query->whereNotNull('num_poste');
    }

    /**
     * Scope pour les postes d'un département spécifique
     */
    public function scopeParDepartement($query, $id_departement)
    {
        return $query->where('id_departement', $id_departement);
    }
}