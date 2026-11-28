<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'associacao';

    public function up(): void
    {
        Schema::connection($this->connection)->create('categorias_checklist', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 100);
            $table->unsignedTinyInteger('ordem')->default(1);
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });

        Schema::connection($this->connection)->create('itens_checklist', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')
                  ->constrained('categorias_checklist')
                  ->cascadeOnDelete();
            $table->string('descricao', 255);
            $table->unsignedTinyInteger('severidade_padrao')->default(3);
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection($this->connection)->dropIfExists('itens_checklist');
        Schema::connection($this->connection)->dropIfExists('categorias_checklist');
    }
};
