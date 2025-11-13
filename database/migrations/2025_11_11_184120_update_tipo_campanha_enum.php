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
        // SQLite não suporta MODIFY COLUMN ou ENUM diretamente
        // Apenas atualizamos os valores existentes
        // O enum no SQLite é armazenado como string, então apenas atualizamos os valores
        
        \DB::table('campanhas')
            ->where('tipo_campanha', 'doacao')
            ->update(['tipo_campanha' => 'material']);
            
        \DB::table('campanhas')
            ->where('tipo_campanha', 'financeira')
            ->update(['tipo_campanha' => 'financeiro']);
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
    }
};
