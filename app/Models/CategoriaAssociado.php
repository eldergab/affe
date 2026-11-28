<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CategoriaAssociado extends Model
{
    use HasFactory;

    protected $connection = 'associacao';
    protected $table = 'categorias_associado';

    protected $fillable = ['nome', 'valor_mensalidade', 'isenta', 'ativo'];

    protected $casts = [
        'valor_mensalidade' => 'decimal:2',
        'isenta' => 'boolean',
        'ativo' => 'boolean',
    ];

    public function associados(): HasMany
    {
        return $this->hasMany(Associado::class, 'categoria_id');
    }
}