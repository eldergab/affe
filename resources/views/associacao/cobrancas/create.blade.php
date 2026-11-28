<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Associação — Nova cobrança
        </h2>
    </x-slot>

    @php
        $campo = 'mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 text-sm';
        $rotulo = 'block text-sm font-medium text-gray-700 dark:text-gray-300';
        $erro = 'mt-1 text-sm text-red-600';
    @endphp

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                <form method="POST" action="{{ route('associacao.cobrancas.store') }}"
                      x-data="{ jaPaga: {{ old('ja_paga') ? 'true' : 'false' }} }">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div class="md:col-span-2">
                            <label for="associado_id" class="{{ $rotulo }}">Associado *</label>
                            <select id="associado_id" name="associado_id" required class="{{ $campo }}">
                                <option value="">Selecione</option>
                                @foreach ($associados as $associado)
                                    <option value="{{ $associado->id }}" @selected((int) old('associado_id') === $associado->id)>
                                        {{ $associado->matricula }} — {{ $associado->nome }}@if ($associado->situacao !== 'ativo') ({{ $associado->situacao }})@endif
                                    </option>
                                @endforeach
                            </select>
                            @error('associado_id') <p class="{{ $erro }}">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="tipo_cobranca_id" class="{{ $rotulo }}">Tipo de cobrança *</label>
                            <select id="tipo_cobranca_id" name="tipo_cobranca_id" required class="{{ $campo }}">
                                <option value="">Selecione</option>
                                @foreach ($tipos as $tipo)
                                    <option value="{{ $tipo->id }}" @selected((int) old('tipo_cobranca_id') === $tipo->id)>{{ $tipo->nome }}</option>
                                @endforeach
                            </select>
                            @error('tipo_cobranca_id') <p class="{{ $erro }}">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="valor" class="{{ $rotulo }}">Valor (R$) *</label>
                            <input id="valor" name="valor" type="number" step="0.01" min="0.01" required
                                   value="{{ old('valor') }}" class="{{ $campo }}">
                            @error('valor') <p class="{{ $erro }}">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="vencimento" class="{{ $rotulo }}">Vencimento *</label>
                            <input id="vencimento" name="vencimento" type="date" required
                                   value="{{ old('vencimento', now()->format('Y-m-d')) }}" class="{{ $campo }}">
                            @error('vencimento') <p class="{{ $erro }}">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="competencia" class="{{ $rotulo }}">Competência (mês de referência)</label>
                            <input id="competencia" name="competencia" type="month"
                                   value="{{ old('competencia') }}" class="{{ $campo }}">
                            <p class="mt-1 text-xs text-gray-500">Opcional. Deixe vazio para contribuições avulsas.</p>
                            @error('competencia') <p class="{{ $erro }}">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="descricao" class="{{ $rotulo }}">Descrição</label>
                            <input id="descricao" name="descricao" type="text" maxlength="150"
                                   value="{{ old('descricao') }}" class="{{ $campo }}">
                            @error('descricao') <p class="{{ $erro }}">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="inline-flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                                <input type="checkbox" name="ja_paga" value="1" x-model="jaPaga"
                                       class="rounded border-gray-300">
                                Esta cobrança já foi paga (registrar o pagamento agora)
                            </label>
                        </div>

                        {{-- Só aparece quando "já foi paga" está marcado --}}
                        <div x-show="jaPaga" style="display: none;" class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="data_pagamento" class="{{ $rotulo }}">Data do pagamento</label>
                                <input id="data_pagamento" name="data_pagamento" type="date" max="{{ now()->format('Y-m-d') }}"
                                       value="{{ old('data_pagamento', now()->format('Y-m-d')) }}" class="{{ $campo }}">
                                @error('data_pagamento') <p class="{{ $erro }}">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="forma_pagamento" class="{{ $rotulo }}">Forma de pagamento</label>
                                <select id="forma_pagamento" name="forma_pagamento" class="{{ $campo }}">
                                    @foreach (['dinheiro' => 'Dinheiro', 'pix' => 'Pix', 'transferencia' => 'Transferência', 'outro' => 'Outro'] as $valor => $texto)
                                        <option value="{{ $valor }}" @selected(old('forma_pagamento', 'dinheiro') === $valor)>{{ $texto }}</option>
                                    @endforeach
                                </select>
                                @error('forma_pagamento') <p class="{{ $erro }}">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex items-center gap-4">
                        <button type="submit"
                                class="px-4 py-2 bg-gray-800 dark:bg-gray-200 text-white dark:text-gray-800 rounded-md text-sm font-semibold">
                            Salvar
                        </button>
                        <a href="{{ route('associacao.cobrancas.index') }}"
                           class="text-sm text-gray-600 dark:text-gray-400 underline">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>