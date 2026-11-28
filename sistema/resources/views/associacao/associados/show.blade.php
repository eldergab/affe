<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Ficha do Associado
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <div class="flex flex-wrap justify-between gap-4">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
                            {{ $associado->nome }}
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Matrícula: {{ $associado->matricula }}
                        </p>
                    </div>

                    <div class="flex gap-3 items-start">
                        <a href="{{ route('associacao.associados.edit', $associado) }}"
                           class="px-4 py-2 bg-blue-600 text-white rounded-md text-sm">
                            Editar cadastro
                        </a>
                        <a href="{{ route('associacao.associados.index') }}"
                           class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md text-sm">
                            Voltar
                        </a>
                    </div>
                </div>

                <hr class="my-5">

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 text-sm">
                    <div><strong>Categoria</strong><p>{{ $associado->categoria?->nome ?? 'Não informada' }}</p></div>
                    <div><strong>Situação</strong><p>{{ ucfirst($associado->situacao) }}</p></div>
                    <div><strong>Data de ingresso</strong><p>{{ $associado->data_ingresso?->format('d/m/Y') ?? '—' }}</p></div>
                    <div><strong>Telefone</strong><p>{{ $associado->telefone ?: '—' }}</p></div>
                    <div><strong>E-mail</strong><p>{{ $associado->email ?: '—' }}</p></div>
                    <div><strong>Endereço</strong><p>{{ $associado->endereco ?: '—' }}</p></div>
                    <div><strong>Data de desligamento</strong><p>{{ $associado->data_desligamento?->format('d/m/Y') ?? '—' }}</p></div>
                    <div class="md:col-span-2"><strong>Observações</strong><p>{{ $associado->observacoes ?: 'Nenhuma observação cadastrada.' }}</p></div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-5">
                    <p class="text-sm text-gray-500">Total cobrado</p>
                    <p class="text-xl font-bold mt-2">R$ {{ number_format($totalCobrado, 2, ',', '.') }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-5">
                    <p class="text-sm text-gray-500">Total pago</p>
                    <p class="text-xl font-bold text-green-600 mt-2">R$ {{ number_format($totalPago, 2, ',', '.') }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-5">
                    <p class="text-sm text-gray-500">Saldo pendente</p>
                    <p class="text-xl font-bold text-red-600 mt-2">R$ {{ number_format($totalPendente, 2, ',', '.') }}</p>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-100">
                    Histórico de cobranças e pagamentos
                </h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left">
                        <thead class="border-b text-gray-500">
                            <tr>
                                <th class="py-3 pr-4">Tipo</th>
                                <th class="py-3 pr-4">Competência</th>
                                <th class="py-3 pr-4">Vencimento</th>
                                <th class="py-3 pr-4">Valor</th>
                                <th class="py-3 pr-4">Pago</th>
                                <th class="py-3 pr-4">Saldo</th>
                                <th class="py-3">Situação</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($associado->cobrancas->sortByDesc('vencimento') as $cobranca)
                                @php
                                    $pago = $cobranca->pagamentos->sum('valor_pago');
                                    $saldo = max(0, (float) $cobranca->valor - $pago);
                                @endphp
                                <tr class="border-b border-gray-100 dark:border-gray-700">
                                    <td class="py-3 pr-4">{{ $cobranca->tipo?->nome ?? '—' }}</td>
                                    <td class="py-3 pr-4">{{ $cobranca->competencia }}</td>
                                    <td class="py-3 pr-4">{{ $cobranca->vencimento?->format('d/m/Y') ?? '—' }}</td>
                                    <td class="py-3 pr-4">R$ {{ number_format($cobranca->valor, 2, ',', '.') }}</td>
                                    <td class="py-3 pr-4 text-green-600">R$ {{ number_format($pago, 2, ',', '.') }}</td>
                                    <td class="py-3 pr-4">R$ {{ number_format($saldo, 2, ',', '.') }}</td>
                                    <td class="py-3">{{ ucfirst($cobranca->status) }}</td>
                                </tr>

                                @if ($cobranca->pagamentos->isNotEmpty())
                                    <tr class="bg-gray-50 dark:bg-gray-900">
                                        <td colspan="7" class="px-4 py-3">
                                            <strong>Pagamentos registrados:</strong>
                                            @foreach ($cobranca->pagamentos->sortBy('data_pagamento') as $pagamento)
                                                <div class="mt-1">
                                                    {{ $pagamento->data_pagamento?->format('d/m/Y') ?? '—' }}
                                                    — R$ {{ number_format($pagamento->valor_pago, 2, ',', '.') }}
                                                    — {{ ucfirst($pagamento->forma_pagamento) }}
                                                </div>
                                            @endforeach
                                        </td>
                                    </tr>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="7" class="py-8 text-center text-gray-500">
                                        Nenhuma cobrança registrada para este associado.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>