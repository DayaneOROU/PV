<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('journal_acces', function (Blueprint $table) {
            $table->text('details')->nullable()->after('action');
            $table->string('ip_address', 45)->nullable()->after('details');

            $table->index(['user_id', 'date']);
            $table->index('action');
        });
    }

    public function down(): void
    {
        Schema::table('journal_acces', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'date']);
            $table->dropIndex(['action']);
            $table->dropColumn(['details', 'ip_address']);
        });
    }
};
