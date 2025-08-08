<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();
             $table->string('codigo', 30)->unique();
            $table->string('descricao', 60);
            $table->timestamps();
            $table->softDeletes(); // cria o campo deleted_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};
