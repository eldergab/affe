<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ $task->title }}</h2>
            <div class="flex items-center gap-4">
                <a href="{{ route('tasks.edit', $task) }}" class="text-sm text-indigo-600 hover:underline">Editar tarefa</a>
                <a href="{{ route('tasks.index') }}" class="text-sm text-indigo-600 hover:underline">Voltar</a>
            </div>
        </div>
    </x-slot>

    @php
        $nomeIa = $task->agent ? (['anthropic' => 'Claude', 'google' => 'Gemini'][$task->agent->provider] ?? null) : null;
        $campo = 'block w-full border border-gray-300 px-3 py-2 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm text-sm';

        // Passagem de bastão: estado atual e o que ainda pode ser alterado.
        $encaminhada = (bool) $task->handed_off_at;
        $podeAlterar = ! $encaminhada || ! $task->nextTask || $task->nextTask->status !== 'concluida';
        $agenteSelecionado = old('next_agent_id', $encaminhada ? ($task->next_agent_id ?? 'concluir') : '');
        $instrucao = old('next_instruction', $task->next_instruction);
    @endphp

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div class="p-4 bg-red-100 text-red-800 rounded-md">{{ session('error') }}</div>
            @endif

            {{-- Etapa 1: contexto recebido (somente leitura) --}}
            @if ($task->originTask)
                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 space-y-3">
                    <h3 class="font-semibold text-gray-900 dark:text-gray-100">1. Contexto recebido (somente leitura)</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Entrega da etapa anterior:
                        <a href="{{ route('tasks.show', $task->originTask) }}" class="text-indigo-600 hover:underline">{{ $task->originTask->title }}</a>
                        @if ($task->originTask->agent)
                            &mdash; {{ $task->originTask->agent->name }}
                        @endif
                    </p>
                    <textarea readonly rows="8" class="{{ $campo }}">{{ $task->originTask->result ?: 'A etapa anterior n&atilde;o tem resultado registrado.' }}</textarea>
                </div>
            @endif

            {{-- Etapa 2: execução atual --}}
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 space-y-2">
                <h3 class="font-semibold text-gray-900 dark:text-gray-100">{{ $task->originTask ? '2. ' : '' }}Execu&ccedil;&atilde;o atual</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Agente: <strong>{{ $task->agent?->name ?? 'sem agente' }}</strong>
                </p>
                @if ($task->description)
                    <p class="text-sm text-gray-700 dark:text-gray-300 whitespace-pre-line">{{ $task->description }}</p>
                @endif
            </div>

            @if ($nomeIa && ! $encaminhada)
                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 space-y-3">
                    <h3 class="font-semibold text-gray-900 dark:text-gray-100">Executar automaticamente</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Envia o pedido abaixo para o {{ $nomeIa }} pela API e salva a resposta nesta tarefa.
                        Cada execu&ccedil;&atilde;o usa a cota ou os cr&eacute;ditos da sua chave de API.
                    </p>
                    <form method="POST" action="{{ route('tasks.run', $task) }}"
                          onsubmit="if (!confirm('Enviar esta tarefa para o {{ $nomeIa }}? Isso usa a cota ou os cr&eacute;ditos da sua chave de API.')) { return false; } var b = this.querySelector('button'); b.disabled = true; b.textContent = 'Executando...'; return true;">
                        @csrf
                        <x-primary-button>Executar com o {{ $nomeIa }}</x-primary-button>
                    </form>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 space-y-3">
                <h3 class="font-semibold text-gray-900 dark:text-gray-100">Modo manual: copie o pedido</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Cole este texto no chat da IA que voc&ecirc; quiser (Claude, ChatGPT ou Gemini).
                </p>
                <textarea id="prompt-texto" readonly rows="10" class="{{ $campo }}">{{ $prompt }}</textarea>
                <button type="button" id="botao-copiar"
                    class="px-4 py-2 bg-gray-800 dark:bg-gray-200 text-white dark:text-gray-800 rounded-md text-xs font-semibold uppercase tracking-widest">
                    Copiar
                </button>
            </div>

            {{-- Resultado + etapa 3 (passagem de bastão): um único formulário com dois botões --}}
            <form method="POST" action="{{ route('tasks.result', $task) }}" class="space-y-6">
                @csrf

                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 space-y-3">
                    <h3 class="font-semibold text-gray-900 dark:text-gray-100">Resultado</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        A resposta da execu&ccedil;&atilde;o autom&aacute;tica aparece aqui. No modo manual, cole a resposta da IA.
                        Voc&ecirc; pode corrigir o texto a qualquer momento e salvar.
                    </p>

                    @if ($encaminhada && $task->nextTask)
                        <div class="p-3 bg-yellow-100 text-yellow-800 rounded-md text-sm">
                            Este resultado j&aacute; foi encaminhado. Ao corrigi-lo, a etapa seguinte
                            (&ldquo;{{ $task->nextTask->title }}&rdquo;) passa a receber o texto corrigido no pedido.
                            @if ($task->nextTask->status === 'concluida')
                                Aten&ccedil;&atilde;o: ela j&aacute; foi conclu&iacute;da com base na vers&atilde;o anterior &mdash; revise-a.
                            @endif
                        </div>
                    @endif

                    <textarea name="result" rows="12" required class="{{ $campo }}">{{ old('result', $task->result) }}</textarea>
                    <x-input-error :messages="$errors->get('result')" />
                    <x-primary-button>Salvar resultado</x-primary-button>
                    @if ($task->completed_at)
                        <p class="text-xs text-gray-500">Conclu&iacute;da em {{ $task->completed_at->format('d/m/Y H:i') }}</p>
                    @endif
                </div>

                {{-- Etapa 3: passagem de bastão (também permite corrigir um encaminhamento já feito) --}}
                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 space-y-4"
                     x-data="{ editar: {{ ($encaminhada && ! $errors->any()) ? 'false' : 'true' }} }">
                    <h3 class="font-semibold text-gray-900 dark:text-gray-100">{{ $task->originTask ? '3. ' : '' }}Passagem de bast&atilde;o</h3>

                    @if ($encaminhada)
                        <p class="text-sm text-gray-700 dark:text-gray-300">
                            Encaminhada em {{ $task->handed_off_at->format('d/m/Y H:i') }}.
                            @if ($task->next_agent_id)
                                Pr&oacute;ximo agente: <strong>{{ $task->nextAgent?->name }}</strong>.
                                @if ($task->nextTask)
                                    Etapa criada: {{ $task->nextTask->title }} ({{ $task->nextTask->status }}).
                                    @if (in_array($task->nextTask->status, ['aprovada', 'concluida'], true))
                                        <a href="{{ route('tasks.show', $task->nextTask) }}" class="text-indigo-600 hover:underline">Abrir</a>
                                    @else
                                        <a href="{{ route('tasks.index') }}" class="text-indigo-600 hover:underline">Ver na lista de tarefas</a>
                                    @endif
                                @else
                                    A etapa criada foi removida; use &ldquo;Alterar encaminhamento&rdquo; para cri&aacute;-la de novo.
                                @endif
                            @else
                                O projeto foi marcado como finalizado.
                            @endif
                        </p>
                        @if ($task->next_instruction)
                            <p class="text-sm text-gray-600 dark:text-gray-400 whitespace-pre-line">Instru&ccedil;&atilde;o enviada: {{ $task->next_instruction }}</p>
                        @endif

                        @if ($podeAlterar)
                            <button type="button" x-show="! editar" @click="editar = true"
                                    class="text-sm text-indigo-600 hover:underline">Alterar encaminhamento</button>
                        @else
                            <p class="text-xs text-gray-500">A etapa seguinte j&aacute; foi conclu&iacute;da; o encaminhamento n&atilde;o pode mais ser alterado.</p>
                        @endif
                    @endif

                    @if ($podeAlterar)
                        <div x-show="editar" style="display: none;" class="space-y-4">
                            <div>
                                <label for="next_agent_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Pr&oacute;ximo agente</label>
                                <select id="next_agent_id" name="next_agent_id" class="mt-1 {{ $campo }}">
                                    <option value="">Selecione</option>
                                    @foreach ($agents as $agente)
                                        <option value="{{ $agente->id }}" @selected((string) $agenteSelecionado === (string) $agente->id)>{{ $agente->name }}</option>
                                    @endforeach
                                    <option value="concluir" @selected((string) $agenteSelecionado === 'concluir')>Concluir projeto</option>
                                </select>
                                <x-input-error :messages="$errors->get('next_agent_id')" />
                            </div>

                            <div>
                                <label for="next_instruction" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Instru&ccedil;&atilde;o para o pr&oacute;ximo agente</label>
                                <textarea id="next_instruction" name="next_instruction" rows="5" class="mt-1 {{ $campo }}">{{ $instrucao }}</textarea>
                                <x-input-error :messages="$errors->get('next_instruction')" />
                            </div>

                            <button type="submit" formaction="{{ route('tasks.handoff', $task) }}"
                                onclick="var s = document.getElementById('next_agent_id'); return confirm(s.value === 'concluir' ? 'Marcar o projeto como finalizado?' : '{!! $encaminhada ? 'Atualizar o encaminhamento? A etapa seguinte ser&aacute; corrigida (ou recriada, se tiver sido removida).' : 'Encaminhar e criar a pr&oacute;xima etapa como rascunho?' !!}');"
                                class="px-4 py-2 bg-indigo-600 text-white rounded-md text-xs font-semibold uppercase tracking-widest">
                                @if ($encaminhada)
                                    Salvar novo encaminhamento
                                @else
                                    Salvar e encaminhar para pr&oacute;ximo agente
                                @endif
                            </button>
                        </div>
                    @endif
                </div>
            </form>

            @if ($runs->isNotEmpty())
                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 space-y-2">
                    <h3 class="font-semibold text-gray-900 dark:text-gray-100">Hist&oacute;rico de execu&ccedil;&otilde;es</h3>
                    @foreach ($runs as $run)
                        <div class="text-sm text-gray-600 dark:text-gray-400 border-t border-gray-100 dark:border-gray-700 pt-2">
                            {{ $run->created_at->format('d/m/Y H:i') }} &middot;
                            {{ $run->provider }} {{ $run->model }} &middot;
                            <span class="{{ $run->status === 'sucesso' ? 'text-green-700' : 'text-red-700' }}">{{ $run->status }}</span>
                            @if ($run->input_tokens !== null)
                                &middot; {{ $run->input_tokens }} tokens de entrada, {{ $run->output_tokens }} de sa&iacute;da
                            @endif
                            @if ($run->error)
                                <div class="text-red-700">{{ $run->error }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <script>
        document.getElementById('botao-copiar').addEventListener('click', function () {
            var campo = document.getElementById('prompt-texto');
            var botao = this;
            campo.select();
            if (navigator.clipboard) {
                navigator.clipboard.writeText(campo.value).then(function () {
                    botao.textContent = 'Copiado!';
                });
            } else {
                document.execCommand('copy');
                botao.textContent = 'Copiado!';
            }
        });
    </script>
</x-app-layout>