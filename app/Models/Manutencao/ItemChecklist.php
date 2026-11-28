<?php

namespace App\Models\Manutencao;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ItemChecklist extends Model
{
    protected $connection = 'associacao';
    protected $table = 'itens_checklist';

    protected $fillable = [
        'categoria_id',
        'descricao',
        'severidade_padrao',
        'ativo',
    ];

    protected $casts = [
        'severidade_padrao' => 'integer',
        'ativo' => 'boolean',
    ];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(CategoriaChecklist::class, 'categoria_id');
    }

    public function vistoriaItens(): HasMany
    {
        return $this->hasMany(VistoriaItem::class, 'item_checklist_id');
    }
}
