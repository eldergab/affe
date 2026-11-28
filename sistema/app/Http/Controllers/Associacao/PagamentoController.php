<?php

namespace App\Http\Controllers\Associacao;

use App\Http\Controllers\Controller;
use App\Models\Cobranca;
use App\Models\Pagamento;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PagamentoController extends Controller
{
    // Formulário para registrar um pagamento de uma cobrança em aberto.
    public function create(Cobranca $cobranca)
    {
        if ($cobranca->status !== 'aberta') {
            return $this->naoEstaEmAberto();
        }

        $cobranca->load(['associado', 'tipo']);

        return view('associacao.cobrancas.pagamento', [
            'cobranca' => $cobranca,
            'totalPago' => $cobranca->totalPago(),
            'saldo' => $this->saldo($cobranca),
        ]);
    }

    public function store(Request $request, Cobranca $cobranca)
    {
        if ($cobranca->status !== 'aberta') {
            return $this->naoEstaEmAberto();
        }

        $saldo = $this->saldo($cobranca);

        $dados = $request->validate(
            [
                // Não permite pagar mais do que o saldo devido.
                'valor_pago' => ['required', 'numeric', 'min:0.01', 'max:' . $saldo],
                'data_pagamento' => ['required', 'date', 'before_or_equal:today'],
                'forma_pagamento' => ['required', Rule::in(['dinheiro', 'pix', 'transferencia', 'outro'])],
                'observacao' => ['nullable', 'string', 'max:255'],
            ],
            [
                'required' => 'O campo :attribute é obrigatório.',
                'numeric' => 'Informe um valor numérico.',
                'min.numeric' => 'O valor deve ser maior que zero.',
                'max.numeric' => 'O valor não pode passar do saldo de R$ ' . number_format($saldo, 2, ',', '.') . '.',
                'date' => 'Informe uma data válida.',
                'before_or_equal' => 'A data do pagamento não pode ser futura.',
                'in' => 'Forma de pagamento inválida.',
                'max.string' => 'O campo :attribute deve ter no máximo :max caracteres.',
            ],
            [
                'valor_pago' => 'valor pago',
                'data_pagamento' => 'data do pagamento',
                'forma_pagamento' => 'forma de pagamento',
                'observacao' => 'observação',
            ]
        );

        // A quitação automática (status "paga") é feita pelo model Pagamento.
        Pagamento::create($dados + [
            'cobranca_id' => $cobranca->id,
            'registrado_por' => $request->user()->id,
        ]);

        return redirect()->route('associacao.cobrancas.index')
            ->with('status', 'Pagamento registrado com sucesso.');
    }

    // Saldo devido = valor da cobrança - pagamentos já registrados.
    private function saldo(Cobranca $cobranca): float
    {
        return round((float) $cobranca->valor - $cobranca->totalPago(), 2);
    }

    private function naoEstaEmAberto()
    {
        return redirect()->route('associacao.cobrancas.index')
            ->with('erro', 'Esta cobrança não está em aberto.');
    }
}