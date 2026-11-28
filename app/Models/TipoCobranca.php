<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoCobranca extends Model
{
    use HasFactory;

    protected $connection = 'associacao';
    protected $table = 'tipos_cobranca';

    protected $fillable = ['nome', 'recorrente', 'ativo'];

    protected $casts = [
        'recorrente' => 'boolean',
        'ativo' => 'boolean',
    ];

    public function cobrancas(): HasMany
    {
        return $this->hasMany(Cobranca::class, 'tipo_cobranca_id');
    }
}