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
        $table->foreignId('acessorio_id')->constrained()->after('id');
    });
}

    public function down(): void
    {
        Schema::table('vendas', function (Blueprint $table) {
            $table->dropForeign(['acessorio_id']);
            $table->dropColumn('acessorio_id');
        });
    }
};
