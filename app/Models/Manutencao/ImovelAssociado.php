<?php

namespace App\Models\Manutencao;

use App\Models\Associado;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ImovelAssociado extends Model
{
    protected $connection = 'associacao';
    protected $table = 'imoveis_associados';

    protected $fillable = [
        'associado_id',
        'apelido',
        'cep',
        'logradouro',
        'numero',
        'complemento',
        'bairro',
        'cidade',
        'uf',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    public function associado(): BelongsTo
    {
        return $this->belongsTo(Associado::class, 'associado_id');
    }

    public function agendamentos(): HasMany
    {
        return $this->hasMany(AgendamentoVistoria::class, 'imovel_id');
    }
}
