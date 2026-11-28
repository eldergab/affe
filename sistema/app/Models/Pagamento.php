<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pagamento extends Model
{
    use HasFactory;

    protected $connection = 'associacao';
    protected $table = 'pagamentos';

    protected $fillable = [
        'cobranca_id', 'valor_pago', 'data_pagamento',
        'forma_pagamento', 'observacao', 'registrado_por',
    ];

    protected $casts = [
        'valor_pago' => 'decimal:2',
        'data_pagamento' => 'date',
    ];

    protected static function booted(): void
    {
        static::saved(fn (Pagamento $pagamento) => $pagamento->cobranca->atualizarStatus());
        static::deleted(fn (Pagamento $pagamento) => $pagamento->cobranca->atualizarStatus());
    }

    public function cobranca(): BelongsTo
    {
        return $this->belongsTo(Cobranca::class, 'cobranca_id');
    }

    // Continua apontando para o User do CIDP (conexão padrão).
    // Como removemos a FK, não quebra o banco da associação.
    public function registradoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }
}