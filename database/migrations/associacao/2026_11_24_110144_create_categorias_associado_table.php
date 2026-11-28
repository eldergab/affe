<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categorias_associado', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 50)->unique();
            $table->decimal('valor_mensalidade', 10, 2)->default(0);
            $table->boolean('isenta')->default(false);
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categorias_associado');
    }
};