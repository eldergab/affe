<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Associação — Registrar pagamento
        </h2>
    </x-slot>

    @php
        $campo = 'mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 text-sm';
        $rotulo = 'block text-sm font-medium text-gray-700 dark:text-gray-300';
        $erro = 'mt-1 text-sm text-red-600';
    @endphp

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                {{-- Resumo da cobrança --}}
                <dl class="grid grid-cols-2 gap-4 mb-6 text-sm text-gray-700 dark:text-gray-300">
                    <div>
                        <dt class="text-xs uppercase text-gray-500">Associado</dt>
                        <dd class="font-medium">{{ $cobranca->associado->matricula }} — {{ $cobranca->associado->nome }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase text-gray-500">Cobrança</dt>
                        <dd>
                            {{ $cobranca->tipo->nome }}
                            @if ($cobranca->competencia) ({{ $cobranca->competencia->format('m/Y') }}) @endif
                            — vence em {{ $cobranca->vencimento->format('d/m/Y') }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase text-gray-500">Valor / Já pago</dt>
                        <dd>R$ {{ number_format((float) $cobranca->valor, 2, ',', '.') }} / R$ {{ number_format($totalPago, 2, ',', '.') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase text-gray-500">Saldo a pagar</dt>
                        <dd class="font-semibold">R$ {{ number_format($saldo, 2, ',', '.') }}</dd>
                    </div>
                </dl>

                <form method="POST" action="{{ route('associacao.cobrancas.pagamento.store', $cobranca) }}">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="valor_pago" class="{{ $rotulo }}">Valor pago (R$) *</label>
                            <input id="valor_pago" name="valor_pago" type="number" step="0.01" min="0.01" max="{{ $saldo }}" required
                                   value="{{ old('valor_pago', number_format($saldo, 2, '.', '')) }}" class="{{ $campo }}">
                            @error('valor_pago') <p class="{{ $erro }}">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="data_pagamento" class="{{ $rotulo }}">Data do pagamento *</label>
                            <input id="data_pagamento" name="data_pagamento" type="date" required max="{{ now()->format('Y-m-d') }}"
                                   value="{{ old('data_pagamento', now()->format('Y-m-d')) }}" class="{{ $campo }}">
                            @error('data_pagamento') <p class="{{ $erro }}">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="forma_pagamento" class="{{ $rotulo }}">Forma de pagamento *</label>
                            <select id="forma_pagamento" name="forma_pagamento" required class="{{ $campo }}">
                                @foreach (['dinheiro' => 'Dinheiro', 'pix' => 'Pix', 'transferencia' => 'Transferência', 'outro' => 'Outro'] as $valor => $texto)
                                    <option value="{{ $valor }}" @selected(old('forma_pagamento', 'dinheiro') === $valor)>{{ $texto }}</option>
                                @endforeach
                            </select>
                            @error('forma_pagamento') <p class="{{ $erro }}">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="observacao" class="{{ $rotulo }}">Observação</label>
                            <input id="observacao" name="observacao" type="text" maxlength="255"
                                   value="{{ old('observacao') }}" class="{{ $campo }}">
                            @error('observacao') <p class="{{ $erro }}">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="mt-6 flex items-center gap-4">
                        <button type="submit"
                                class="px-4 py-2 bg-gray-800 dark:bg-gray-200 text-white dark:text-gray-800 rounded-md text-sm font-semibold">
                            Registrar pagamento
                        </button>
                        <a href="{{ route('associacao.cobrancas.index') }}"
                           class="text-sm text-gray-600 dark:text-gray-400 underline">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>