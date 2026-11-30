<?php

namespace Database\Seeders;

use App\Models\Filiere;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EtudiantSeeder extends Seeder
{
    /** Fichier source attendu : matricule;nom;prenoms;filiere (délimiteur « ; »). */
    public function run(): void
    {
        $csvFile = database_path('seeders/etudiants_a_importer.csv');

        if (! file_exists($csvFile)) {
            $this->command->error("Fichier CSV introuvable : {$csvFile}");

            return;
        }

        $filieres = Filiere::pluck('id', 'code');
        $handle = fopen($csvFile, 'r');

        if ($handle === false) {
            $this->command->error("Impossible d'ouvrir le fichier CSV : {$csvFile}");

            return;
        }

        // Première ligne = en-têtes, on l'ignore.
        fgetcsv($handle, 0, ';');

        $importes = 0;

        while (($row = fgetcsv($handle, 0, ';')) !== false) {
            $matricule = trim((string) ($row[0] ?? ''));

            if ($matricule === '') {
                continue;
            }

            $codeFiliere = $this->codeFiliere(trim((string) ($row[3] ?? '')));

            DB::table('etudiants')->updateOrInsert(
                ['matricule' => $matricule],
                fn (bool $existe) => array_merge(
                    [
                        'nom' => trim((string) ($row[1] ?? '')),
                        'prenoms' => trim((string) ($row[2] ?? '')),
                        'filiere_id' => $filieres[$codeFiliere] ?? null,
                        'updated_at' => now(),
                    ],
                    $existe ? [] : ['created_at' => now()]
                )
            );

            $importes++;
        }

        fclose($handle);

        $this->command->info("{$importes} étudiant(s) importé(s) depuis le CSV.");
    }

    /** Correspondance libellé libre du CSV → code de filière en base. */
    private function codeFiliere(string $libelle): string
    {
        $texte = mb_strtolower($libelle);

        return match (true) {
            str_contains($texte, 'grh') => 'GRH',
            str_contains($texte, 'statistique') => 'STAT',
            str_contains($texte, 'informatique') => 'IG',
            default => 'GFC',
        };
    }
}
