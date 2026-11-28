<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagamentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cobranca_id')
                  ->constrained('cobrancas')
                  ->restrictOnDelete();

            $table->decimal('valor_pago', 10, 2);          // permite pagamento parcial
            $table->date('data_pagamento')->index();
            $table->enum('forma_pagamento', ['dinheiro', 'pix', 'transferencia', 'outro'])
                  ->default('dinheiro');
            $table->string('observacao', 255)->nullable();

            // Quem registrou o pagamento (ID do usuário – sem FK para o banco do CIDP)
	    $table->unsignedBigInteger('registrado_por')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagamentos');
    }
};