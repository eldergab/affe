<?php

namespace App\Models\Manutencao;

use App\Models\Associado;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProfissionalVistoria extends Model
{
    protected $connection = 'associacao';
    protected $table = 'profissionais_vistoria';

    protected $fillable = [
        'usuario_associacao_id',
        'nome',
        'telefone',
        'capacidade_diaria',
        'ativo',
    ];

    protected $casts = [
        'capacidade_diaria' => 'integer',
        'ativo' => 'boolean',
    ];

    public function agendamentos(): HasMany
    {
        return $this->hasMany(AgendamentoVistoria::class, 'profissional_id');
    }

    public function vistorias(): HasMany
    {
        return $this->hasMany(Vistoria::class, 'profissional_id');
    }
}
