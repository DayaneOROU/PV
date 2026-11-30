<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    protected $fillable = [
        'matricule',
        'nom',
        'prenoms',
        'date_naissance',
        'sexe',
        'filiere_id',
    ];

    protected function casts(): array
    {
        return [
            'date_naissance' => 'date',
        ];
    }

    public function filiere()
    {
        return $this->belongsTo(Filiere::class);
    }

    public function matricules()
    {
        return $this->hasMany(PvOcrMatricule::class);
    }

    /** Nom complet prêt à afficher. */
    public function nomComplet(): string
    {
        return trim($this->nom . ' ' . $this->prenoms);
    }
}
