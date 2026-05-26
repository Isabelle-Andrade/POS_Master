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
            $table->integer('quantidade')->nullable()->change();
            $table->enum('tipo', ['entrada', 'saida'])->nullable()->change();
            $table->string('lote')->nullable()->change();
            $table->date('data_validade')->nullable()->change();
            $table->string('principio_ativo')->nullable()->change();
            $table->boolean('controlado')->nullable()->change();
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
