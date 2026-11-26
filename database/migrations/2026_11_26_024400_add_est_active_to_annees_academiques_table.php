<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('annees_academiques', function (Blueprint $table) {
            $table->boolean('est_active')->default(false)->after('libelle');
        });

        $derniere = DB::table('annees_academiques')
            ->orderByDesc('libelle')
            ->orderByDesc('id')
            ->first();

        if ($derniere) {
            DB::table('annees_academiques')
                ->where('id', $derniere->id)
                ->update(['est_active' => true]);
        }
    }

    public function down(): void
    {
        Schema::table('annees_academiques', function (Blueprint $table) {
            $table->dropColumn('est_active');
        });
    }
};
