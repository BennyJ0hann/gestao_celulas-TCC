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
        Schema::table('solicitacoes_entrada_celula', function (Blueprint $table) {
            $table->foreignId('usuario_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('celula_id')->constrained('celulas')->cascadeOnDelete();
            $table->enum('status', ['pendente', 'aprovada', 'rejeitada'])->default('pendente');
            $table->text('mensagem')->nullable();
            $table->dateTime('data_solicitacao')->nullable();
            $table->dateTime('data_resposta')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('solicitacoes_entrada_celula', function (Blueprint $table) {
            $table->dropForeign(['usuario_id']);
            $table->dropForeign(['celula_id']);
            $table->dropColumn(['usuario_id', 'celula_id', 'status', 'mensagem', 'data_solicitacao', 'data_resposta']);
        });
    }
};

