<?php

namespace App\Observers;

use App\Models\AnneeAcademique;
use App\Models\Departement;
use App\Models\Filiere;
use App\Models\JournalAcces;
use App\Models\Niveau;
use App\Models\Pv;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class AuditObserver
{
    /**
     * Champs techniques ignorés lors de la détection de modification.
     */
    private const IGNORED_FIELDS = ['updated_at', 'remember_token'];

    public function created(Model $model): void
    {
        [$label, $identifiant, $pvId] = $this->describe($model);

        $action = $model instanceof Pv ? 'upload' : 'creation';
        $details = $model instanceof Pv
            ? "Dépôt du PV {$identifiant}"
            : "Création {$label} : {$identifiant}";

        JournalAcces::enregistrer($action, $pvId, $details);
    }

    public function updated(Model $model): void
    {
        $changed = array_diff(array_keys($model->getChanges()), self::IGNORED_FIELDS);
        if (empty($changed)) {
            return;
        }

        [$label, $identifiant, $pvId] = $this->describe($model);

        if ($model instanceof Pv && $model->wasChanged('statut')) {
            $action = match ($model->statut) {
                'valide' => 'validation',
                'archive' => 'archivage',
                default => 'modification',
            };
            $details = "Statut du PV {$identifiant} passé à « {$model->statut} »";
        } else {
            $action = 'modification';
            $details = "Modification {$label} : {$identifiant}";
        }

        JournalAcces::enregistrer($action, $pvId, $details);
    }

    public function deleted(Model $model): void
    {
        [$label, $identifiant, $pvId] = $this->describe($model);

        // Suppression définitive : l'enregistrement n'existe plus, on ne lie pas
        // l'entrée du journal pour ne pas violer la clé étrangère.
        if (method_exists($model, 'isForceDeleting') && $model->isForceDeleting()) {
            $pvId = null;
        }

        JournalAcces::enregistrer(
            'suppression',
            $pvId,
            "Suppression {$label} : {$identifiant}"
        );
    }

    public function restored(Model $model): void
    {
        [$label, $identifiant, $pvId] = $this->describe($model);

        JournalAcces::enregistrer(
            'restauration',
            $pvId,
            "Restauration {$label} : {$identifiant}"
        );
    }

    /**
     * Retourne [libellé entité, nom lisible, pv_id éventuel].
     *
     * @return array{0: string, 1: string, 2: ?int}
     */
    private function describe(Model $model): array
    {
        return match (true) {
            $model instanceof Pv => ['du PV', $model->reference, $model->id],
            $model instanceof Filiere => ['de la filière', $model->nom, null],
            $model instanceof Departement => ['du département', $model->nom, null],
            $model instanceof Niveau => ['du niveau', $model->nom ?? $model->code ?? "#{$model->id}", null],
            $model instanceof AnneeAcademique => ['de l\'année académique', $model->libelle, null],
            $model instanceof User => ['de l\'utilisateur', "{$model->name} ({$model->email})", null],
            default => [class_basename($model), "#{$model->getKey()}", null],
        };
    }
}
