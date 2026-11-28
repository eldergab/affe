<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cobrancas', function (Blueprint $table) {
            $table->id();

            // restrictOnDelete: não permite apagar associado/tipo que tenha cobranças.
            $table->foreignId('associado_id')
                  ->constrained('associados')
                  ->restrictOnDelete();
            $table->foreignId('tipo_cobranca_id')
                  ->constrained('tipos_cobranca')
                  ->restrictOnDelete();

            $table->date('competencia')->nullable();       // 1º dia do mês; nulo em contribuição avulsa
            $table->string('descricao', 150)->nullable();
            $table->decimal('valor', 10, 2);
            $table->date('vencimento');
            $table->enum('status', ['aberta', 'paga', 'cancelada'])->default('aberta');

            $table->timestamps();

            // Evita mensalidade duplicada do mesmo associado no mesmo mês.
            $table->unique(['associado_id', 'tipo_cobranca_id', 'competencia'], 'cobrancas_unica_competencia');
            // Acelera o relatório de inadimplência.
            $table->index(['status', 'vencimento']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cobrancas');
    }
};