<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pv_ocr_matricules', function (Blueprint $table) {
            $table->foreignId('etudiant_id')
                ->nullable()
                ->after('matricule')
                ->constrained('etudiants')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pv_ocr_matricules', function (Blueprint $table) {
            $table->dropForeign(['etudiant_id']);
            $table->dropColumn('etudiant_id');
        });
    }
};
