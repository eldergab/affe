<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Editar categoria
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                <form method="POST" action="{{ route('associacao.categorias.update', $categoria) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Nome da categoria</label>
                        <input type="text" name="nome"
                               value="{{ old('nome', $categoria->nome) }}" required
                               class="w-full rounded-md border-gray-300 dark:bg-gray-900 dark:text-white">
                        @error('nome')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Valor da mensalidade (R$)</label>
                        <input type="number" name="valor_mensalidade"
                               value="{{ old('valor_mensalidade', $categoria->valor_mensalidade) }}"
                               min="0" step="0.01" required
                               class="w-full rounded-md border-gray-300 dark:bg-gray-900 dark:text-white">
                        @error('valor_mensalidade')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <input type="hidden" name="isenta" value="0">
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="isenta" value="1"
                                   @checked(old('isenta', $categoria->isenta))
                                   class="rounded border-gray-300">
                            <span class="text-sm">Esta categoria é isenta de mensalidade</span>
                        </label>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                                class="px-5 py-2 bg-indigo-600 text-white rounded-md font-semibold">
                            Salvar alterações
                        </button>

                        <a href="{{ route('associacao.categorias.index') }}"
                           class="px-5 py-2 bg-gray-200 text-gray-800 rounded-md">
                            Voltar
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>