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
        Schema::table('vendas', function (Blueprint $table) {
            $table->string('compatibilidade', 150)->nullable()->after('acessorio_id');
            $table->string('cor', 50)->nullable()->after('compatibilidade');
            $table->string('material', 100)->nullable()->after('cor');
            $table->boolean('garantia_estendida')->default(false)->after('material');
    
            // Remova colunas antigas que não usa mais, se existirem:
            // $table->dropColumn(['tipo', 'quantidade', 'lote', 'data_validade', 'principio_ativo', 'controlado']);
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendas', function (Blueprint $table) {
            //
        });
    }
};
