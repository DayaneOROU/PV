<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classe extends Model
{
    use HasFactory;

    protected $fillable = [
        'filiere_id',
        'niveau_id',
        'nom',
    ];

    /**
     * Relation : Une classe appartient à une filière.
     */
    public function filiere()
    {
        return $this->belongsTo(Filiere::class);
    }

    /**
     * Relation : Une classe appartient à un niveau.
     */
    public function niveau()
    {
        return $this->belongsTo(Niveau::class);
    }

    /**
     * Relation : Une classe peut avoir plusieurs PV.
     */
    public function pvs()
    {
        return $this->hasMany(Pv::class);
    }
}