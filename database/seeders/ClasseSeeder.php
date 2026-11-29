<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClasseSeeder extends Seeder
{
    public function run(): void
    {
        // On récupère toutes les filières et tous les niveaux
        $filieres = DB::table('filieres')->get();
        $niveaux = DB::table('niveaux')->get();

        $classes = [];

        // Pour chaque filière...
        foreach ($filieres as $filiere) {
            // ... et pour chaque niveau...
            foreach ($niveaux as $niveau) {
                // ... on crée deux classes : A et B
                foreach (['A', 'B'] as $suffixe) {
                    // On construit un nom sympa, ex: "IG L1 A" ou "STAT M2 B"
                    $nomClasse = $filiere->code . '-' . $niveau->code . '-' . $suffixe;
                    
                    $classes[] = [
                        'filiere_id' => $filiere->id,
                        'niveau_id' => $niveau->id,
                        'nom' => $nomClasse,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
        }

        // On insère tout d'un coup pour être plus rapide
        DB::table('classes')->insert($classes);
    }
}