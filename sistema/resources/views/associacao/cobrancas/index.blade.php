<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Associação — Cobranças
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('status'))
                <div class="mb-4 p-4 rounded-md bg-green-100 text-green-800 text-sm">{{ session('status') }}</div>
            @endif
            @if (session('erro'))
                <div class="mb-4 p-4 rounded-md bg-red-100 text-red-800 text-sm">{{ session('erro') }}</div>
            @endif
            {{-- Ações: gerar mensalidades e nova cobrança --}}
            <div class="mb-4 flex flex-wrap items-end justify-between gap-4 bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('associacao.cobrancas.gerar') }}"
                      class="flex flex-wrap items-end gap-3"
                      onsubmit="return confirm('Gerar as mensalidades do mês selecionado para os associados ativos?');">
                    @csrf
                    <div>
                        <label for="competencia_gerar" class="block text-xs uppercase text-gray-500">Gerar mensalidades de</label>
                        <input id="competencia_gerar" name="competencia" type="month" required
                               value="{{ now()->format('Y-m') }}"
                               class="mt-1 rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 text-sm">
                    </div>
                    <button type="submit"
                            class="px-4 py-2 bg-gray-800 dark:bg-gray-200 text-white dark:text-gray-800 rounded-md text-sm font-semibold">
                        Gerar mensalidades
                    </button>
                </form>

                <a href="{{ route('associacao.cobrancas.create') }}"
                   class="px-4 py-2 bg-green-600 text-white rounded-md text-sm font-semibold">
                    Nova cobrança
                </a>
            </div>
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                {{-- Busca e filtro --}}
                <form method="GET" action="{{ route('associacao.cobrancas.index') }}" class="flex flex-wrap gap-3 mb-6">
                    <input type="text" name="busca" value="{{ $busca }}" placeholder="Nome ou matrícula do associado"
                           class="rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 text-sm w-72">

                    <select name="status"
                            class="rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 text-sm">
                        <option value="">Todas as situações</option>
                        @foreach (['aberta' => 'Em aberto', 'vencida' => 'Vencidas', 'paga' => 'Pagas', 'cancelada' => 'Canceladas'] as $valor => $rotulo)
                            <option value="{{ $valor }}" @selected($status === $valor)>{{ $rotulo }}</option>
                        @endforeach
                    </select>

                    <button type="submit"
                            class="px-4 py-2 bg-gray-800 dark:bg-gray-200 text-white dark:text-gray-800 rounded-md text-sm font-semibold">
                        Buscar
                    </button>

                    @if ($busca !== '' || $status)
                        <a href="{{ route('associacao.cobrancas.index') }}"
                           class="px-4 py-2 text-sm text-gray-600 dark:text-gray-400 underline self-center">Limpar</a>
                    @endif
                </form>

                {{-- Tabela --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left text-gray-700 dark:text-gray-300">
                        <thead class="text-xs uppercase text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-gray-700">
                            <tr>
                                <th class="py-3 pr-4">Associado</th>
                                <th class="py-3 pr-4">Tipo</th>
                                <th class="py-3 pr-4">Competência</th>
                                <th class="py-3 pr-4">Vencimento</th>
                                <th class="py-3 pr-4 text-right">Valor</th>
                                <th class="py-3 pr-4 text-right">Pago</th>
                                <th class="py-3 pr-4 text-right">Saldo</th>
                                <th class="py-3 pr-4">Situação</th>
                                <th class="py-3"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($cobrancas as $cobranca)
                                @php
                                    $valor = (float) $cobranca->valor;
                                    $pago = (float) ($cobranca->total_pago ?? 0);
                                    $saldo = round($valor - $pago, 2);
                                    $vencida = $cobranca->status === 'aberta' && $cobranca->vencimento->lt(today());
                                    $rotuloStatus = $vencida ? 'Vencida' : ucfirst($cobranca->status);
                                    $corStatus = $vencida
                                        ? 'bg-red-100 text-red-800'
                                        : match ($cobranca->status) {
                                            'paga' => 'bg-green-100 text-green-800',
                                            'cancelada' => 'bg-gray-200 text-gray-700',
                                            default => 'bg-yellow-100 text-yellow-800',
                                        };
                                @endphp
                                <tr class="border-b border-gray-100 dark:border-gray-700">
                                    <td class="py-3 pr-4">
                                        <span class="font-medium">{{ $cobranca->associado->matricula }}</span>
                                        — {{ $cobranca->associado->nome }}
                                    </td>
                                    <td class="py-3 pr-4">{{ $cobranca->tipo->nome }}</td>
                                    <td class="py-3 pr-4">{{ $cobranca->competencia?->format('m/Y') ?? '—' }}</td>
                                    <td class="py-3 pr-4">{{ $cobranca->vencimento->format('d/m/Y') }}</td>
                                    <td class="py-3 pr-4 text-right">R$ {{ number_format($valor, 2, ',', '.') }}</td>
                                    <td class="py-3 pr-4 text-right">R$ {{ number_format($pago, 2, ',', '.') }}</td>
                                    <td class="py-3 pr-4 text-right">R$ {{ number_format($saldo, 2, ',', '.') }}</td>
                                    <td class="py-3 pr-4">
                                        <span class="px-2 py-1 text-xs rounded-full {{ $corStatus }}">{{ $rotuloStatus }}</span>
                                    </td>
                                    <td class="py-3 text-right">
                                        @if ($cobranca->status === 'aberta')
                                            <a href="{{ route('associacao.cobrancas.pagamento.create', $cobranca) }}"
                                               class="text-indigo-600 dark:text-indigo-400 underline whitespace-nowrap">Registrar pagamento</a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="py-8 text-center text-gray-500">Nenhuma cobrança encontrada.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $cobrancas->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>