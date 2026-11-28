<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('associados', function (Blueprint $table) {
            $table->id();
            $table->string('matricula', 20)->unique();
            $table->string('nome', 150)->index();
            $table->string('email', 150)->nullable();
            $table->string('telefone', 20)->nullable();
            $table->string('endereco', 255)->nullable();
            $table->date('data_ingresso');

            // restrictOnDelete: impede apagar uma categoria que ainda tem associados.
            $table->foreignId('categoria_id')
                  ->constrained('categorias_associado')
                  ->restrictOnDelete();

            $table->enum('situacao', ['ativo', 'inativo', 'desligado'])->default('ativo');
            $table->date('data_desligamento')->nullable();
            $table->text('observacoes')->nullable();

            $table->timestamps();
            $table->softDeletes();          // preserva o histórico financeiro

            $table->index('situacao');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('associados');
    }
};