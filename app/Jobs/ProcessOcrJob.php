<?php

namespace App\Jobs;

use App\Models\Pv;
use App\Services\OcrExtractor;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProcessOcrJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /** Une transcription complète peut dépasser largement la minute par défaut. */
    public $timeout = 3600;

    public $tries = 1;

    protected $pv;

    public function __construct(Pv $pv)
    {
        $this->pv = $pv;
    }

    public function handle(OcrExtractor $extracteur): void
    {
        $ocr = $this->pv->ocr()->updateOrCreate(
            ['pv_id' => $this->pv->id],
            ['statut' => 'en_cours', 'traite_le' => now()]
        );

        $pdfPath = str_replace('\\', '/', Storage::disk('public')->path($this->pv->fichier_path));
        $prefixe = str_replace('\\', '/', storage_path('app/public/temp_' . $this->pv->id . '_page_'));

        try {
            $resultat = $extracteur->analyser($pdfPath, $prefixe);

            $ocr->update([
                'texte_brut' => $resultat['texte'],
                'statut' => 'termine',
            ]);

            // Une relance ne doit pas dupliquer les matricules déjà enregistrés.
            $ocr->matricules()->delete();

            // Seuls les matricules présents au répertoire des étudiants sont conservés :
            // un candidat non reconnu est un bruit d'OCR, il ne doit pas entrer en base.
            $retenus = array_filter($resultat['matricules'], fn ($donnees) => $donnees['etudiant_id'] !== null);
            $ecartes = count($resultat['matricules']) - count($retenus);

            foreach ($retenus as $matricule => $donnees) {
                $ocr->matricules()->create([
                    'matricule' => (string) $matricule,
                    'etudiant_id' => $donnees['etudiant_id'],
                    'page' => $donnees['page'],
                    'confiance' => $donnees['confiance'],
                    'valide' => $donnees['confiance'] >= 1.0,
                ]);
            }

            Log::info("OCR PV {$this->pv->id} : " . count($retenus) . " matricule(s) vérifié(s) retenu(s), {$ecartes} écarté(s).");
        } catch (\Throwable $e) {
            Log::error("OCR PV {$this->pv->id} : " . $e->getMessage(), [
                'exception' => $e,
            ]);

            $ocr->update(['statut' => 'echoue']);
        } finally {
            // Aucune image temporaire ne doit rester sur le disque, même en cas d'échec.
            foreach (glob($prefixe . '*.png') ?: [] as $reste) {
                @unlink($reste);
            }
        }
    }
}
