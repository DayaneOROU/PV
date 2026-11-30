<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pvs', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->foreignId('filiere_id')->constrained('filieres');
            $table->foreignId('niveau_id')->constrained('niveaux');
            $table->foreignId('annee_academique_id')->constrained('annees_academiques');
            $table->foreignId('uploaded_by')->constrained('users');
            $table->enum('statut', ['brouillon', 'valide', 'archive'])->default('brouillon');
            $table->date('date_deliberation')->nullable();
            $table->string('fichier_path');
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('classe_id')->nullable()->constrained('classes')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pvs');
    }
};
