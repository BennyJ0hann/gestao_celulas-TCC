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
        Schema::create('participacao_campanha', function (Blueprint $table) {
            $table->foreignId('usuario_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('campanha_id')->constrained('campanhas')->cascadeOnDelete();
            $table->date('data_participacao')->nullable();
            $table->enum('tipo_participacao', ['financeira','voluntario','outro']);
            $table->decimal('valor_doado', 10, 2)->nullable();
            $table->integer('quantidade')->nullable();
            $table->text('observacoes')->nullable();
            $table->primary(['usuario_id', 'campanha_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('participacao_campanha');
    }
};
