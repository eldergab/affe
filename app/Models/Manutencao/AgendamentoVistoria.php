<?php

namespace App\Models\Manutencao;

use App\Models\Associado;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AgendamentoVistoria extends Model
{
    protected $connection = 'associacao';
    protected $table = 'agendamentos_vistoria';

    protected $fillable = [
        'associado_id',
        'imovel_id',
        'profissional_id',
        'data_agendada',
        'janela_horario',
        'ordem_rota',
        'status',
        'motivo_bloqueio',
    ];

    protected $casts = [
        'data_agendada' => 'date',
        'ordem_rota' => 'integer',
    ];

    public function associado(): BelongsTo
    {
        return $this->belongsTo(Associado::class, 'associado_id');
    }

    public function imovel(): BelongsTo
    {
        return $this->belongsTo(ImovelAssociado::class, 'imovel_id');
    }

    public function profissional(): BelongsTo
    {
        return $this->belongsTo(ProfissionalVistoria::class, 'profissional_id');
    }

    public function vistoria(): HasOne
    {
        return $this->hasOne(Vistoria::class, 'agendamento_id');
    }
}
