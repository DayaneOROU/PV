<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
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
    

    public function pvs()
    {
        return $this->hasMany(Pv::class);
    }
}
