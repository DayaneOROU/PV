<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class JournalAcces extends Model
{
    protected $table = 'journal_acces';

    protected $fillable = ['user_id', 'pv_id', 'action', 'details', 'ip_address', 'date'];

    protected function casts(): array
    {
        return [
            'date' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function pv()
    {
        return $this->belongsTo(Pv::class)->withTrashed();
    }

    /**
     * Enregistre une action dans le journal d'audit.
     */
    public static function enregistrer(string $action, ?int $pvId = null, ?string $details = null, ?int $userId = null): ?self
    {
        $actorId = $userId ?? Auth::id();

        if (!$actorId) {
            return null;
        }

        return static::create([
            'user_id' => $actorId,
            'pv_id' => $pvId,
            'action' => $action,
            'details' => $details,
            'ip_address' => app()->runningInConsole() ? null : request()?->ip(),
            'date' => now(),
        ]);
    }

    /**
     * Retourne le libellé et les styles associés au type d'action.
     *
     * @return array{label: string, bg: string, color: string, border: string}
     */
    public static function actionMeta(string $action): array
    {
        return match ($action) {
            'connexion' => ['label' => 'Connexion', 'bg' => '#dcfce7', 'color' => '#166534', 'border' => '#bbf7d0'],
            'deconnexion' => ['label' => 'Déconnexion', 'bg' => '#f1f5f9', 'color' => '#475569', 'border' => '#e2e8f0'],
            'upload' => ['label' => 'Upload PV', 'bg' => '#dbeafe', 'color' => '#1e40af', 'border' => '#bfdbfe'],
            'consultation' => ['label' => 'Consultation', 'bg' => '#e0f2fe', 'color' => '#0369a1', 'border' => '#bae6fd'],
            'telechargement' => ['label' => 'Téléchargement', 'bg' => '#ede9fe', 'color' => '#5b21b6', 'border' => '#ddd6fe'],
            'validation' => ['label' => 'Validation', 'bg' => '#dcfce7', 'color' => '#15803d', 'border' => '#bbf7d0'],
            'archivage' => ['label' => 'Archivage', 'bg' => '#f3e8ff', 'color' => '#6b21a8', 'border' => '#e9d5ff'],
            'creation' => ['label' => 'Création', 'bg' => '#eff6ff', 'color' => '#1d4ed8', 'border' => '#bfdbfe'],
            'modification' => ['label' => 'Modification', 'bg' => '#fef3c7', 'color' => '#92400e', 'border' => '#fde68a'],
            'suppression' => ['label' => 'Suppression', 'bg' => '#fee2e2', 'color' => '#991b1b', 'border' => '#fecaca'],
            'restauration' => ['label' => 'Restauration', 'bg' => '#dcfce7', 'color' => '#15803d', 'border' => '#bbf7d0'],
            'recherche' => ['label' => 'Recherche', 'bg' => '#f0fdfa', 'color' => '#115e59', 'border' => '#99f6e4'],
            default => ['label' => ucfirst($action), 'bg' => '#f1f5f9', 'color' => '#334155', 'border' => '#cbd5e1'],
        };
    }
}
