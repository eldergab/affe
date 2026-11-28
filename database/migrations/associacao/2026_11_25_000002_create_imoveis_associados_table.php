<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'associacao';

    public function up(): void
    {
        Schema::connection($this->connection)->create('imoveis_associados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('associado_id')
                  ->constrained('associados')
                  ->cascadeOnDelete();
            $table->string('apelido', 80)->default('Imóvel Principal');
            $table->string('cep', 10)->index();
            $table->string('logradouro', 180);
            $table->string('numero', 20);
            $table->string('complemento', 100)->nullable();
            $table->string('bairro', 100);
            $table->string('cidade', 100);
            $table->char('uf', 2);
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection($this->connection)->dropIfExists('imoveis_associados');
    }
};
