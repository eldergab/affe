<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'associacao';

    public function up(): void
    {
        Schema::connection($this->connection)->create('profissionais_vistoria', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('usuario_associacao_id')->nullable()->index();
            $table->string('nome', 150);
            $table->string('telefone', 20);
            $table->unsignedTinyInteger('capacidade_diaria')->default(6);
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection($this->connection)->dropIfExists('profissionais_vistoria');
    }
};