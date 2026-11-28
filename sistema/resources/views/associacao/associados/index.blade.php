<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Associação — Associados
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('status'))
                <div class="mb-4 p-4 rounded-md bg-green-100 text-green-800 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                <div class="flex flex-wrap items-start justify-between gap-3 mb-6">
                    {{-- Busca e filtro --}}
                    <form method="GET" action="{{ route('associacao.associados.index') }}" class="flex flex-wrap gap-3">
                        <input type="text" name="busca" value="{{ $busca }}" placeholder="Nome ou matrícula"
                               class="rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 text-sm w-64">

                        <select name="situacao"
                                class="rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 text-sm">
                            <option value="">Todas as situações</option>
                            @foreach (['ativo' => 'Ativo', 'inativo' => 'Inativo', 'desligado' => 'Desligado'] as $valor => $rotulo)
                                <option value="{{ $valor }}" @selected($situacao === $valor)>{{ $rotulo }}</option>
                            @endforeach
                        </select>

                        <button type="submit"
                                class="px-4 py-2 bg-gray-800 dark:bg-gray-200 text-white dark:text-gray-800 rounded-md text-sm font-semibold">
                            Buscar
                        </button>

                        @if ($busca !== '' || $situacao)
                            <a href="{{ route('associacao.associados.index') }}"
                               class="px-4 py-2 text-sm text-gray-600 dark:text-gray-400 underline self-center">Limpar</a>
                        @endif
                    </form>

                    <a href="{{ route('associacao.associados.create') }}"
                       class="px-4 py-2 bg-green-600 text-white rounded-md text-sm font-semibold">
                        Novo associado
                    </a>
                </div>

                {{-- Tabela --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left text-gray-700 dark:text-gray-300">
                        <thead class="text-xs uppercase text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-gray-700">
                            <tr>
                                <th class="py-3 pr-4">Matrícula</th>
                                <th class="py-3 pr-4">Nome</th>
                                <th class="py-3 pr-4">Categoria</th>
                                <th class="py-3 pr-4">Contato</th>
                                <th class="py-3 pr-4">Ingresso</th>
                                <th class="py-3 pr-4">Situação</th>
                                <th class="py-3"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($associados as $associado)
                                <tr class="border-b border-gray-100 dark:border-gray-700">
                                    <td class="py-3 pr-4 font-medium">{{ $associado->matricula }}</td>
                                    <td class="py-3 pr-4">{{ $associado->nome }}</td>
                                    <td class="py-3 pr-4">{{ $associado->categoria->nome }}</td>
                                    <td class="py-3 pr-4">{{ $associado->telefone ?: $associado->email ?: '—' }}</td>
                                    <td class="py-3 pr-4">{{ $associado->data_ingresso->format('d/m/Y') }}</td>
                                    <td class="py-3 pr-4">
                                        <span class="px-2 py-1 text-xs rounded-full
                                            {{ match ($associado->situacao) {
                                                'ativo' => 'bg-green-100 text-green-800',
                                                'inativo' => 'bg-yellow-100 text-yellow-800',
                                                default => 'bg-gray-200 text-gray-700',
                                            } }}">
                                            {{ ucfirst($associado->situacao) }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-right">
                                        <a href="{{ route('associacao.associados.show', $associado) }}" class="text-blue-600 underline">Ficha</a>
                                        <a href="{{ route('associacao.associados.edit', $associado) }}"
                                           class="text-indigo-600 dark:text-indigo-400 underline">Editar</a>
                                        @if ($associado->situacao === 'ativo')
                                            <form method="POST"
                                                  action="{{ route('associacao.associados.desligar', $associado) }}"
                                                  class="inline"
                                                  onsubmit="return confirm('Confirma o desligamento deste associado?')">
                                                @csrf
                                                <button type="submit"
                                                        class="ml-3 text-red-600 underline">
                                                    Desligar
                                                </button>
                                            </form>
                                        @elseif ($associado->situacao === 'desligado')
                                            <form method="POST"
                                                  action="{{ route('associacao.associados.reativar', $associado) }}"
                                                  class="inline"
                                                  onsubmit="return confirm('Confirma a reativação deste associado?')">
                                                @csrf
                                                <button type="submit"
                                                        class="ml-3 text-green-600 underline">
                                                    Reativar
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-8 text-center text-gray-500">Nenhum associado encontrado.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $associados->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>