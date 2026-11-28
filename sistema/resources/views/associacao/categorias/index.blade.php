<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Associação — Categorias
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 p-4 rounded-md bg-green-100 text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                        Categorias cadastradas
                    </h3>

                    <a href="{{ route('associacao.categorias.create') }}"
                       class="px-4 py-2 bg-green-600 text-white rounded-md text-sm font-semibold">
                        Nova categoria
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left text-gray-700 dark:text-gray-300">
                        <thead class="text-xs uppercase text-gray-500 border-b dark:border-gray-700">
                            <tr>
                                <th class="py-3 pr-4">Nome</th>
                                <th class="py-3 pr-4">Mensalidade</th>
                                <th class="py-3 pr-4">Isenção</th>
                                <th class="py-3 pr-4">Situação</th>
                                <th class="py-3 text-right">Ações</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($categorias as $categoria)
                                <tr class="border-b border-gray-100 dark:border-gray-700">
                                    <td class="py-3 pr-4 font-medium">
                                        {{ $categoria->nome }}
                                    </td>

                                    <td class="py-3 pr-4">
                                        R$ {{ number_format((float) $categoria->valor_mensalidade, 2, ',', '.') }}
                                    </td>

                                    <td class="py-3 pr-4">
                                        {{ $categoria->isenta ? 'Sim' : 'Não' }}
                                    </td>

                                    <td class="py-3 pr-4">
                                        {{ $categoria->ativo ? 'Ativa' : 'Inativa' }}
                                    </td>

                                    <td class="py-3 text-right whitespace-nowrap">
                                        <a href="{{ route('associacao.categorias.edit', $categoria) }}"
                                           class="text-indigo-600 underline">
                                            Editar
                                        </a>

                                        <form method="POST"
                                              action="{{ route('associacao.categorias.alternar-status', $categoria) }}"
                                              class="inline"
                                              onsubmit="return confirm('Confirma a alteração da situação desta categoria?')">
                                            @csrf
                                            <button type="submit"
                                                    class="ml-3 {{ $categoria->ativo ? 'text-red-600' : 'text-green-600' }} underline">
                                                {{ $categoria->ativo ? 'Desativar' : 'Ativar' }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-gray-500">
                                        Nenhuma categoria cadastrada.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $categorias->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>