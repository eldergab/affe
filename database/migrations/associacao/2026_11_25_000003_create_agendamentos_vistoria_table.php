<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'associacao';

    public function up(): void
    {
        Schema::connection($this->connection)->create('agendamentos_vistoria', function (Blueprint $table) {
            $table->id();
            $table->foreignId('associado_id')
                  ->constrained('associados')
                  ->cascadeOnDelete();
            $table->foreignId('imovel_id')
                  ->constrained('imoveis_associados')
                  ->cascadeOnDelete();
            $table->foreignId('profissional_id')
                  ->nullable()
                  ->constrained('profissionais_vistoria')
                  ->nullOnDelete();
            $table->date('data_agendada')->index();
            $table->string('janela_horario', 30)->nullable();
            $table->unsignedTinyInteger('ordem_rota')->nullable();
            $table->string('status', 30)->default('pendente_validacao')->index();
            $table->string('motivo_bloqueio', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection($this->connection)->dropIfExists('agendamentos_vistoria');
    }
};
