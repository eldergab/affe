<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Associado extends Model
{
    use HasFactory, SoftDeletes;

    protected $connection = 'associacao';

    protected $fillable = [
        'matricula', 'nome', 'email', 'telefone', 'endereco',
        'data_ingresso', 'categoria_id', 'situacao',
        'data_desligamento', 'observacoes',
    ];

    protected $casts = [
        'data_ingresso' => 'date',
        'data_desligamento' => 'date',
    ];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(CategoriaAssociado::class, 'categoria_id');
    }

    public function cobrancas(): HasMany
    {
        return $this->hasMany(Cobranca::class, 'associado_id');
    }

    public function scopeAtivos(Builder $query): Builder
    {
        return $query->where('situacao', 'ativo');
    }
}