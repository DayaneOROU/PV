<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class AnneeAcademique extends Model
{
    protected $table = 'annees_academiques';

    protected $fillable = ['libelle', 'est_active'];

    protected function casts(): array
    {
        return [
            'est_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('est_active', true);
    }

    public static function active(): ?self
    {
        return static::where('est_active', true)->first();
    }

    /**
     * Années triées de la plus proche de l'année courante à la plus éloignée,
     * pour que le choix le plus probable arrive en tête des listes déroulantes.
     */
    public static function trieesParProximite(): Collection
    {
        $anneeCourante = (int) date('Y');

        return static::all()
            ->sortBy([
                fn (self $a, self $b) => abs($a->anneeDebut() - $anneeCourante) <=> abs($b->anneeDebut() - $anneeCourante),
                fn (self $a, self $b) => $b->anneeDebut() <=> $a->anneeDebut(),
            ])
            ->values();
    }

    /** Première année à 4 chiffres trouvée dans le libellé (« 2026-2027 » → 2026). */
    public function anneeDebut(): int
    {
        preg_match('/\d{4}/', (string) $this->libelle, $trouve);

        return (int) ($trouve[0] ?? 0);
    }
    

    public function pvs()
    {
        return $this->hasMany(Pv::class);
    }
}
