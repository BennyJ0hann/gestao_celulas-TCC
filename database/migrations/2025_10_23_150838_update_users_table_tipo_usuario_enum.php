<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Primeiro, atualizar os dados existentes
        DB::table('users')->where('tipo_usuario', 'lider')->update(['tipo_usuario' => 'Lider']);
        DB::table('users')->where('tipo_usuario', 'participante')->update(['tipo_usuario' => 'Membro']);
        DB::table('users')->whereNull('tipo_usuario')->update(['tipo_usuario' => 'Membro']);
        
        Schema::table('users', function (Blueprint $table) {
            $table->enum('tipo_usuario', ['Membro', 'Lider'])->default('Membro')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('tipo_usuario')->nullable()->change();
        });
    }
};
