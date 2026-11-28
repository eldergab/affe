<?php

namespace App\Models\Manutencao;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vistoria extends Model
{
    protected $connection = 'associacao';
    protected $table = 'vistorias';

    protected $fillable = [
        'agendamento_id',
        'profissional_id',
        'iniciado_em',
        'finalizado_em',
        'observacoes_gerais',
        'status_relatorio',
    ];

    protected $casts = [
        'iniciado_em' => 'datetime',
        'finalizado_em' => 'datetime',
    ];

    public function agendamento(): BelongsTo
    {
        return $this->belongsTo(AgendamentoVistoria::class, 'agendamento_id');
    }

    public function profissional(): BelongsTo
    {
        return $this->belongsTo(ProfissionalVistoria::class, 'profissional_id');
    }

    public function itens(): HasMany
    {
        return $this->hasMany(VistoriaItem::class, 'vistoria_id');
    }

    public function fotos(): HasMany
    {
        return $this->hasMany(VistoriaFoto::class, 'vistoria_id');
    }
}
