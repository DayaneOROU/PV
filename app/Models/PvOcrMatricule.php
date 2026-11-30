<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PvOcrMatricule extends Model
{
    protected $table = 'pv_ocr_matricules';

    protected $fillable = ['pv_ocr_id', 'matricule', 'etudiant_id', 'page', 'confiance', 'valide'];

    protected function casts(): array
    {
        return [
            'confiance' => 'float',
            'valide' => 'boolean',
        ];
    }

    public function pvOcr()
    {
        return $this->belongsTo(PvOcr::class);
    }

    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class);
    }
}
