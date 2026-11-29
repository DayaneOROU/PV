<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('niveaux', function (Blueprint $table) {
            $table->string('nom')->nullable()->after('code');
        });

        // Mise à jour des niveaux existants avec les noms complets
        $mappings = [
            'L1' => 'Licence 1',
            'L2' => 'Licence 2',
            'L3' => 'Licence 3',
            'M1' => 'Master 1',
            'M2' => 'Master 2',
        ];

        foreach ($mappings as $code => $nom) {
            DB::table('niveaux')->where('code', $code)->update(['nom' => $nom]);
        }

        // Pour les éventuels autres niveaux, initialiser avec le code
        DB::table('niveaux')->whereNull('nom')->update(['nom' => DB::raw('code')]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('niveaux', function (Blueprint $table) {
            $table->dropColumn('nom');
        });
    }
};
