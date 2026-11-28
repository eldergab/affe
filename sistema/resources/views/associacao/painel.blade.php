<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Associação — Painel
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ([
                    ['Associados ativos', $associadosAtivos, 'Cadastros com situação ativa'],
                    ['Cobranças em aberto', $cobrancasAbertas, 'Ainda não quitadas'],
                    ['Inadimplentes', $inadimplentes, 'Atraso de 30 dias ou mais'],
                    ['Total em atraso', 'R$ ' . number_format($totalEmAtraso, 2, ',', '.'), 'Saldo das cobranças vencidas'],
                ] as [$titulo, $valor, $descricao])
                    <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-sm font-medium text-gray-600 dark:text-gray-400">{{ $titulo }}</h3>
                        <p class="mt-2 text-3xl font-semibold text-gray-900 dark:text-gray-100">{{ $valor }}</p>
                        <p class="mt-1 text-xs text-gray-500">{{ $descricao }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>