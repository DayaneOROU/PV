<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('journal_acces', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('pv_id')->nullable()->constrained('pvs')->nullOnDelete();
            $table->string('action');
            $table->text('details')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->datetime('date');
            $table->timestamps();

            $table->index(['user_id', 'date']);
            $table->index('action');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journal_acces');
    }
};
