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
    Schema::table('produtos', function (Blueprint $table) {
        $table->unique('codigo'); // cria índice único
    });
}

public function down(): void
{
    Schema::table('produtos', function (Blueprint $table) {
        // você pode usar o nome automático ou a forma por coluna
        // $table->dropUnique(['codigo']); // funciona também
        $table->dropUnique('produtos_codigo_unique'); // nome padrão do índice no MySQL
    });
}

};
