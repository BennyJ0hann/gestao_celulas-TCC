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
        Schema::table('participacao_campanha', function (Blueprint $table) {
            $table->enum('status', ['pendente', 'aprovada', 'rejeitada'])->default('pendente')->after('observacoes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('participacao_campanha', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
