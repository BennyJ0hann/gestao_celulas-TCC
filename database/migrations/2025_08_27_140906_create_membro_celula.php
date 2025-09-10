<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('membro_celula', function (Blueprint $table) {
            $table->foreignId('usuario_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('celula_id')->constrained('celulas')->cascadeOnDelete();
            $table->dateTime('data_entrada')->nullable();
            $table->enum('status_participacao', ['ativo', 'inativo'])->default('ativo');
            $table->primary(['usuario_id', 'celula_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('membro_celula');
    }
};
