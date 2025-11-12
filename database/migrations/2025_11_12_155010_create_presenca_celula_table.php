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
        Schema::create('presenca_celula', function (Blueprint $table) {
            $table->id();
            $table->foreignId('celula_id')->constrained('celulas')->cascadeOnDelete();
            $table->foreignId('usuario_id')->constrained('users')->cascadeOnDelete();
            $table->date('data_presenca'); // Data da presença semanal
            $table->boolean('presente')->default(false);
            $table->text('observacoes')->nullable();
            $table->timestamps();
            
            // Evitar duplicatas: um membro só pode ter uma presença registrada por data em cada célula
            $table->unique(['celula_id', 'usuario_id', 'data_presenca']);
            
            // Índices para melhor performance
            $table->index('celula_id');
            $table->index('data_presenca');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presenca_celula');
    }
};
