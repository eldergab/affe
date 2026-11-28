<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'associacao';

    public function up(): void
    {
        Schema::connection($this->connection)->create('vistorias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agendamento_id')
                  ->unique()
                  ->constrained('agendamentos_vistoria')
                  ->cascadeOnDelete();
            $table->foreignId('profissional_id')
                  ->constrained('profissionais_vistoria');
            $table->timestamp('iniciado_em')->nullable();
            $table->timestamp('finalizado_em')->nullable();
            $table->text('observacoes_gerais')->nullable();
            $table->string('status_relatorio', 20)->default('rascunho');
            $table->timestamps();
        });

        Schema::connection($this->connection)->create('vistoria_itens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vistoria_id')
                  ->constrained('vistorias')
                  ->cascadeOnDelete();
            $table->foreignId('item_checklist_id')
                  ->constrained('itens_checklist');
            $table->string('situacao', 20);
            $table->unsignedTinyInteger('severidade_aplicada')->default(3);
            $table->text('observacao_item')->nullable();
            $table->timestamps();
        });

        Schema::connection($this->connection)->create('vistoria_fotos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vistoria_id')
                  ->constrained('vistorias')
                  ->cascadeOnDelete();
            $table->foreignId('vistoria_item_id')
                  ->nullable()
                  ->constrained('vistoria_itens')
                  ->nullOnDelete();
            $table->string('caminho_arquivo', 255);
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->timestamp('capturado_em')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection($this->connection)->dropIfExists('vistoria_fotos');
        Schema::connection($this->connection)->dropIfExists('vistoria_itens');
        Schema::connection($this->connection)->dropIfExists('vistorias');
    }
};
