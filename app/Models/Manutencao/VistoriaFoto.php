<?php

namespace App\Models\Manutencao;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VistoriaFoto extends Model
{
    protected $connection = 'associacao';
    protected $table = 'vistoria_fotos';

    protected $fillable = [
        'vistoria_id',
        'vistoria_item_id',
        'caminho_arquivo',
        'latitude',
        'longitude',
        'capturado_em',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'capturado_em' => 'datetime',
    ];

    public function vistoria(): BelongsTo
    {
        return $this->belongsTo(Vistoria::class, 'vistoria_id');
    }

    public function vistoriaItem(): BelongsTo
    {
        return $this->belongsTo(VistoriaItem::class, 'vistoria_item_id');
    }
}
