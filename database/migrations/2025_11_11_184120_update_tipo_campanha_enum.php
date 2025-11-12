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
        // Primeiro, alterar o enum para incluir os novos valores
        \DB::statement("ALTER TABLE campanhas MODIFY COLUMN tipo_campanha ENUM('financeira', 'doacao', 'financeiro', 'material', 'outra') NOT NULL");
        
        // Depois, atualizar valores existentes
        \DB::table('campanhas')
            ->where('tipo_campanha', 'doacao')
            ->update(['tipo_campanha' => 'material']);
            
        \DB::table('campanhas')
            ->where('tipo_campanha', 'financeira')
            ->update(['tipo_campanha' => 'financeiro']);

        // Por fim, remover os valores antigos do enum
        \DB::statement("ALTER TABLE campanhas MODIFY COLUMN tipo_campanha ENUM('financeiro', 'material', 'outra') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverter valores
        \DB::table('campanhas')
            ->where('tipo_campanha', 'material')
            ->update(['tipo_campanha' => 'doacao']);
            
        \DB::table('campanhas')
            ->where('tipo_campanha', 'financeiro')
            ->update(['tipo_campanha' => 'financeira']);

        // Reverter o enum
        \DB::statement("ALTER TABLE campanhas MODIFY COLUMN tipo_campanha ENUM('financeira', 'doacao', 'outra') NOT NULL");
    }
};
