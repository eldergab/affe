
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Associação — Novo associado
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-md bg-red-100 text-red-800">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $erro)
                                <li>{{ $erro }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('associacao.associados.store') }}">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <label class="block text-sm font-medium mb-1 dark:text-gray-200">
                                Matrícula *
                            </label>
                            <input type="text" name="matricula"
                                   value="{{ old('matricula') }}" required
                                   class="w-full rounded-md border-gray-300 dark:bg-gray-900 dark:text-white">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1 dark:text-gray-200">
                                Nome completo *
                            </label>
                            <input type="text" name="nome"
                                   value="{{ old('nome') }}" required
                                   class="w-full rounded-md border-gray-300 dark:bg-gray-900 dark:text-white">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1 dark:text-gray-200">
                                E-mail
                            </label>
                            <input type="email" name="email"
                                   value="{{ old('email') }}"
                                   class="w-full rounded-md border-gray-300 dark:bg-gray-900 dark:text-white">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1 dark:text-gray-200">
                                Telefone
                            </label>
                            <input type="text" name="telefone"
                                   value="{{ old('telefone') }}"
                                   class="w-full rounded-md border-gray-300 dark:bg-gray-900 dark:text-white">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium mb-1 dark:text-gray-200">
                                Endereço
                            </label>
                            <input type="text" name="endereco"
                                   value="{{ old('endereco') }}"
                                   class="w-full rounded-md border-gray-300 dark:bg-gray-900 dark:text-white">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1 dark:text-gray-200">
                                Categoria *
                            </label>
                            <select name="categoria_id" required
                                    class="w-full rounded-md border-gray-300 dark:bg-gray-900 dark:text-white">
                                <option value="">Selecione uma categoria</option>
                                @foreach ($categorias as $categoria)
                                    <option value="{{ $categoria->id }}" data-valor="{{ $categoria->valor_mensalidade }}" data-isenta="{{ $categoria->isenta ? '1' : '0' }}"
                                        @selected(old('categoria_id') == $categoria->id)>
                                        {{ $categoria->nome }}
                                    </option>
                                @endforeach
                            </select>
<div id="resumo-mensalidade" class="mt-2 text-sm text-gray-600 dark:text-gray-300">
    Selecione uma categoria para consultar a mensalidade.
</div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1 dark:text-gray-200">
                                Data de ingresso *
                            </label>
                            <input type="date" name="data_ingresso"
                                   value="{{ old('data_ingresso', date('Y-m-d')) }}"
                                   required
                                   class="w-full rounded-md border-gray-300 dark:bg-gray-900 dark:text-white">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium mb-1 dark:text-gray-200">
                                Observações
                            </label>
                            <textarea name="observacoes" rows="4"
                                      class="w-full rounded-md border-gray-300 dark:bg-gray-900 dark:text-white">{{ old('observacoes') }}</textarea>
                        </div>

                    </div>

                    <div class="flex justify-end gap-3 mt-8">
                        <a href="{{ route('associacao.associados.index') }}"
                           class="px-4 py-2 rounded-md bg-gray-200 text-gray-800">
                            Cancelar
                        </a>

                        <button type="submit"
                                class="px-5 py-2 rounded-md bg-green-600 text-white font-semibold hover:bg-green-700">
                            Salvar associado
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const select = document.querySelector('select[name="categoria_id"]');
    const resumo = document.getElementById('resumo-mensalidade');

    if (!select || !resumo) return;

    function atualizarMensalidade() {
        const opcao = select.options[select.selectedIndex];

        if (!opcao || !opcao.value) {
            resumo.textContent = 'Selecione uma categoria para consultar a mensalidade.';
            return;
        }

        const valor = Number(opcao.dataset.valor || 0);
        const isenta = opcao.dataset.isenta === '1';

        resumo.textContent = isenta
            ? 'Categoria isenta de mensalidade.'
            : 'Mensalidade: R$ ' + valor.toLocaleString('pt-BR', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
    }

    select.addEventListener('change', atualizarMensalidade);
    atualizarMensalidade();
});
</script>
</x-app-layout>
