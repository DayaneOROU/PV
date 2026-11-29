<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pvs', function (Blueprint $table) {
            // On supprime la colonne type_pv
            $table->dropColumn('type_pv');
        });
    }

    public function down(): void
    {
        Schema::table('pvs', function (Blueprint $table) {
            // En cas de rollback, on la recrée
            $table->enum('type_pv', ['semestriel', 'annuel', 'rattrapage'])->default('annuel');
        });
    }
};