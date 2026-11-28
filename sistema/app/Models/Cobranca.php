<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cobranca extends Model
{
    use HasFactory;

    protected $connection = 'associacao';
    protected $table = 'cobrancas';

    protected $fillable = [
        'associado_id', 'tipo_cobranca_id', 'competencia',
        'descricao', 'valor', 'vencimento', 'status',
    ];

    protected $casts = [
        'competencia' => 'date',
        'vencimento' => 'date',
        'valor' => 'decimal:2',
    ];

    public function associado(): BelongsTo
    {
        return $this->belongsTo(Associado::class, 'associado_id')->withTrashed();
    }

    public function tipo(): BelongsTo
    {
        return $this->belongsTo(TipoCobranca::class, 'tipo_cobranca_id');
    }

    public function pagamentos(): HasMany
    {
        return $this->hasMany(Pagamento::class, 'cobranca_id');
    }

    public function scopeVencidas(Builder $query): Builder
    {
        return $query->where('status', 'aberta')
                     ->where('vencimento', '<', now()->toDateString());
    }

    public function totalPago(): float
    {
        return (float) $this->pagamentos()->sum('valor_pago');
    }

    public function atualizarStatus(): void
    {
        if ($this->status === 'cancelada') {
            return;
        }

        $quitada = round($this->totalPago() * 100) >= round((float) $this->valor * 100);
        $novoStatus = $quitada ? 'paga' : 'aberta';

        if ($this->status !== $novoStatus) {
            $this->status = $novoStatus;
            $this->save();
        }
    }
}