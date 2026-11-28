@php
    $campo = 'mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 text-sm';
    $rotulo = 'block text-sm font-medium text-gray-700 dark:text-gray-300';
    $erro = 'mt-1 text-sm text-red-600';
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <label for="matricula" class="{{ $rotulo }}">Matrícula *</label>
        <input id="matricula" name="matricula" type="text" maxlength="20" required
               value="{{ old('matricula', $associado->matricula) }}" class="{{ $campo }}">
        @error('matricula') <p class="{{ $erro }}">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="nome" class="{{ $rotulo }}">Nome *</label>
        <input id="nome" name="nome" type="text" maxlength="150" required
               value="{{ old('nome', $associado->nome) }}" class="{{ $campo }}">
        @error('nome') <p class="{{ $erro }}">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="categoria_id" class="{{ $rotulo }}">Categoria *</label>
        <select id="categoria_id" name="categoria_id" required class="{{ $campo }}">
            <option value="">Selecione</option>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->id }}" data-valor="{{ $categoria->valor_mensalidade }}" data-isenta="{{ $categoria->isenta ? '1' : '0' }}"
                    @selected((int) old('categoria_id', $associado->categoria_id) === $categoria->id)>
                    {{ $categoria->nome }}
                </option>
            @endforeach
        </select>
<div id="resumo-mensalidade" class="mt-2 text-sm text-gray-600 dark:text-gray-300">
    Selecione uma categoria para consultar a mensalidade.
</div>
        @error('categoria_id') <p class="{{ $erro }}">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="data_ingresso" class="{{ $rotulo }}">Data de ingresso *</label>
        <input id="data_ingresso" name="data_ingresso" type="date" required
               value="{{ old('data_ingresso', $associado->data_ingresso?->format('Y-m-d') ?? now()->format('Y-m-d')) }}"
               class="{{ $campo }}">
        @error('data_ingresso') <p class="{{ $erro }}">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="telefone" class="{{ $rotulo }}">Telefone</label>
        <input id="telefone" name="telefone" type="text" maxlength="20"
               value="{{ old('telefone', $associado->telefone) }}" class="{{ $campo }}">
        @error('telefone') <p class="{{ $erro }}">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="email" class="{{ $rotulo }}">E-mail</label>
        <input id="email" name="email" type="email" maxlength="150"
               value="{{ old('email', $associado->email) }}" class="{{ $campo }}">
        @error('email') <p class="{{ $erro }}">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="endereco" class="{{ $rotulo }}">Endereço</label>
        <input id="endereco" name="endereco" type="text" maxlength="255"
               value="{{ old('endereco', $associado->endereco) }}" class="{{ $campo }}">
        @error('endereco') <p class="{{ $erro }}">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="situacao" class="{{ $rotulo }}">Situação *</label>
        <select id="situacao" name="situacao" required class="{{ $campo }}">
            @foreach (['ativo' => 'Ativo', 'inativo' => 'Inativo', 'desligado' => 'Desligado'] as $valor => $texto)
                <option value="{{ $valor }}" @selected(old('situacao', $associado->situacao) === $valor)>{{ $texto }}</option>
            @endforeach
        </select>
        @error('situacao') <p class="{{ $erro }}">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="data_desligamento" class="{{ $rotulo }}">Data de desligamento</label>
        <input id="data_desligamento" name="data_desligamento" type="date"
               value="{{ old('data_desligamento', $associado->data_desligamento?->format('Y-m-d')) }}"
               class="{{ $campo }}">
        <p class="mt-1 text-xs text-gray-500">Usada só quando a situação é Desligado (se vazia, vale a data de hoje).</p>
        @error('data_desligamento') <p class="{{ $erro }}">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="observacoes" class="{{ $rotulo }}">Observações</label>
        <textarea id="observacoes" name="observacoes" rows="3" maxlength="2000"
                  class="{{ $campo }}">{{ old('observacoes', $associado->observacoes) }}</textarea>
        @error('observacoes') <p class="{{ $erro }}">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-6 flex items-center gap-4">
    <button type="submit"
            class="px-4 py-2 bg-gray-800 dark:bg-gray-200 text-white dark:text-gray-800 rounded-md text-sm font-semibold">
        Salvar
    </button>
    <a href="{{ route('associacao.associados.index') }}"
       class="text-sm text-gray-600 dark:text-gray-400 underline">Cancelar</a>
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