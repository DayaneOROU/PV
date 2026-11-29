<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Création de la table des classes
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('filiere_id')->constrained('filieres')->onDelete('cascade');
            $table->foreignId('niveau_id')->constrained('niveaux')->onDelete('cascade');
            $table->string('nom'); // Ex: "IG1-A", "IG1-B"
            $table->timestamps();
        });

        // 2. Mise à jour de la table pvs
        Schema::table('pvs', function (Blueprint $table) {
            // On supprime les colonnes devenues inutiles ou obsolètes
            $table->dropForeign(['semestre_id']);
            $table->dropColumn(['semestre_id', 'session', 'groupe']);
            
            // On ajoute la classe
            $table->foreignId('classe_id')->nullable()->constrained('classes')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('pvs', function (Blueprint $table) {
            $table->foreignId('semestre_id')->nullable()->constrained('semestres');
            $table->enum('session', ['normale', 'rattrapage'])->default('normale');
            $table->string('groupe')->nullable();
            $table->dropForeign(['classe_id']);
            $table->dropColumn('classe_id');
        });

        Schema::dropIfExists('classes');
    }
};