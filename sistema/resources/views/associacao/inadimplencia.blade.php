<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Associação — Inadimplência
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                <p class="mb-6 text-sm text-gray-600 dark:text-gray-400">
                    Associados com cobrança em aberto vencida há {{ $diasTolerancia }} dias ou mais.
                    O valor devido já desconta pagamentos parciais.
                </p>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left text-gray-700 dark:text-gray-300">
                        <thead class="text-xs uppercase text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-gray-700">
                            <tr>
                                <th class="py-3 pr-4">Matrícula</th>
                                <th class="py-3 pr-4">Nome</th>
                                <th class="py-3 pr-4">Contato</th>
                                <th class="py-3 pr-4 text-right">Cobranças</th>
                                <th class="py-3 pr-4 text-right">Total devido</th>
                                <th class="py-3 pr-4">Mais antiga</th>
                                <th class="py-3 pr-4 text-right">Dias de atraso</th>
                                <th class="py-3"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($linhas as $linha)
                                <tr class="border-b border-gray-100 dark:border-gray-700">
                                    <td class="py-3 pr-4 font-medium">{{ $linha['matricula'] }}</td>
                                    <td class="py-3 pr-4">{{ $linha['nome'] }}</td>
                                    <td class="py-3 pr-4">{{ $linha['contato'] ?: '—' }}</td>
                                    <td class="py-3 pr-4 text-right">{{ $linha['qtd_cobrancas'] }}</td>
                                    <td class="py-3 pr-4 text-right">R$ {{ number_format($linha['total_devido'], 2, ',', '.') }}</td>
                                    <td class="py-3 pr-4">{{ $linha['mais_antigo']->format('d/m/Y') }}</td>
                                    <td class="py-3 pr-4 text-right {{ $linha['dias_atraso'] >= 90 ? 'text-red-600 font-semibold' : '' }}">
                                        {{ $linha['dias_atraso'] }}
                                    </td>
                                    <td class="py-3 text-right">
                                        <a href="{{ route('associacao.associados.edit', $linha['associado_id']) }}"
                                           class="text-indigo-600 dark:text-indigo-400 underline">Ficha</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-8 text-center text-gray-500">Nenhum associado inadimplente.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if ($linhas->isNotEmpty())
                            <tfoot>
                                <tr class="font-semibold text-gray-900 dark:text-gray-100">
                                    <td colspan="3" class="pt-4">{{ $linhas->count() }} associado(s) inadimplente(s)</td>
                                    <td></td>
                                    <td class="pt-4 pr-4 text-right">R$ {{ number_format($totalGeral, 2, ',', '.') }}</td>
                                    <td colspan="3"></td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>