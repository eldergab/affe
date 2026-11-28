<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            CIDP — Central Inteligente de Desenvolvimento de Projetos
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ([
                    ['Projetos', 'Planejamento e acompanhamento'],
                    ['Agentes', 'ChatGPT, Claude e Gemini'],
                    ['Tarefas', 'Análise e programação'],
                    ['Aprovações', 'Revisão humana antes de agir'],
                    ['Conversas', 'Histórico com as IAs'],
                    ['Arquivos', 'Documentos dos projetos'],
                    ['Provedores de IA', 'APIs e limites de uso'],
                    ['Histórico', 'Registro de ações'],
                ] as [$titulo, $descricao])
                    <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                        <h3 class="font-semibold text-gray-900 dark:text-gray-100">{{ $titulo }}</h3>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ $descricao }}</p>
                        <span class="mt-3 inline-block text-xs text-gray-500">Em breve</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
