<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Editar tarefa</h2>
            <a href="{{ route('tasks.index') }}" class="text-sm text-indigo-600 hover:underline">Voltar</a>
        </div>
    </x-slot>

    @php
        $campo = 'mt-1 block w-full border border-gray-300 px-3 py-2 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm text-sm';
        $rotulo = 'block text-sm font-medium text-gray-700 dark:text-gray-300';
    @endphp

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if ($task->status === 'aprovada')
                <div class="p-4 bg-yellow-100 text-yellow-800 rounded-md text-sm">
                    Esta tarefa j&aacute; foi aprovada. As altera&ccedil;&otilde;es valem para a pr&oacute;xima execu&ccedil;&atilde;o e ela continua aprovada.
                </div>
            @endif

            @if ($task->status === 'concluida')
                <div class="p-4 bg-yellow-100 text-yellow-800 rounded-md text-sm">
                    Esta tarefa j&aacute; foi conclu&iacute;da. Corrigir o t&iacute;tulo, a descri&ccedil;&atilde;o ou o agente n&atilde;o altera o resultado salvo.
                    Para corrigir o <strong>resultado</strong>, use o campo Resultado na
                    <a href="{{ route('tasks.show', $task) }}" class="underline">p&aacute;gina da tarefa</a>.
                </div>
            @endif

            <form method="POST" action="{{ route('tasks.update', $task) }}"
                  class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 space-y-5">
                @csrf
                @method('PUT')

                <div class="text-sm text-gray-600 dark:text-gray-400">
                    Projeto: <strong>{{ $task->project->name }}</strong>
                    &middot; Situa&ccedil;&atilde;o: <strong>{{ $task->status }}</strong>
                    @if ($task->originTask)
                        <br>Esta tarefa recebe como contexto o resultado de
                        <strong>{{ $task->originTask->title }}</strong>; a descri&ccedil;&atilde;o abaixo &eacute; a instru&ccedil;&atilde;o para o agente.
                    @endif
                </div>

                <div>
                    <label for="agent_id" class="{{ $rotulo }}">Agente</label>
                    <select id="agent_id" name="agent_id" class="{{ $campo }}">
                        <option value="">Sem agente</option>
                        @foreach ($agents as $agente)
                            <option value="{{ $agente->id }}" @selected((string) old('agent_id', $task->agent_id) === (string) $agente->id)>
                                {{ $agente->name }}@unless ($agente->is_active) (inativo)@endunless
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('agent_id')" />
                </div>

                <div>
                    <label for="title" class="{{ $rotulo }}">T&iacute;tulo</label>
                    <input id="title" name="title" type="text" maxlength="255" required
                           value="{{ old('title', $task->title) }}" class="{{ $campo }}">
                    <x-input-error :messages="$errors->get('title')" />
                </div>

                <div>
                    <label for="description" class="{{ $rotulo }}">Descri&ccedil;&atilde;o</label>
                    <textarea id="description" name="description" rows="10" maxlength="5000" class="{{ $campo }}">{{ old('description', $task->description) }}</textarea>
                    <x-input-error :messages="$errors->get('description')" />
                </div>

                <div class="flex items-center gap-4">
                    <x-primary-button>Salvar altera&ccedil;&otilde;es</x-primary-button>
                    <a href="{{ route('tasks.index') }}" class="text-sm text-gray-600 dark:text-gray-400 underline">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>