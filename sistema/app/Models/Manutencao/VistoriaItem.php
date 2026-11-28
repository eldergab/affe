<?php

namespace App\Models\Manutencao;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VistoriaItem extends Model
{
    protected $connection = 'associacao';
    protected $table = 'vistoria_itens';

    protected $fillable = [
        'vistoria_id',
        'item_checklist_id',
        'situacao',
        'severidade_aplicada',
        'observacao_item',
    ];

    protected $casts = [
        'severidade_aplicada' => 'integer',
    ];

    public function vistoria(): BelongsTo
    {
        return $this->belongsTo(Vistoria::class, 'vistoria_id');
    }

    public function itemChecklist(): BelongsTo
    {
        return $this->belongsTo(ItemChecklist::class, 'item_checklist_id');
    }

    public function fotos(): HasMany
    {
        return $this->hasMany(VistoriaFoto::class, 'vistoria_item_id');
    }
}
