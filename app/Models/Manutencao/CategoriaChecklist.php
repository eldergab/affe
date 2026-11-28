<?php

namespace App\Models\Manutencao;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CategoriaChecklist extends Model
{
    protected $connection = 'associacao';
    protected $table = 'categorias_checklist';

    protected $fillable = [
        'nome',
        'ordem',
        'ativo',
    ];

    protected $casts = [
        'ordem' => 'integer',
        'ativo' => 'boolean',
    ];

    public function itens(): HasMany
    {
        return $this->hasMany(ItemChecklist::class, 'categoria_id');
    }
}
