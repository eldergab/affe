<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Tarefas</h2>
            <a href="{{ route('tasks.create') }}"
               class="px-4 py-2 bg-gray-800 dark:bg-gray-200 text-white dark:text-gray-800 rounded-md text-xs font-semibold uppercase tracking-widest">
                Nova tarefa
            </a>
        </div>
    </x-slot>

    @php
        $labels = [
            'rascunho' => 'Rascunho',
            'aguardando_aprovacao' => 'Aguardando aprova&ccedil;&atilde;o',
            'aprovada' => 'Aprovada',
            'rejeitada' => 'Rejeitada',
            'concluida' => 'Conclu&iacute;da',
        ];
        $cores = [
            'rascunho' => 'bg-gray-100 text-gray-700',
            'aguardando_aprovacao' => 'bg-yellow-100 text-yellow-800',
            'aprovada' => 'bg-green-100 text-green-800',
            'rejeitada' => 'bg-red-100 text-red-800',
            'concluida' => 'bg-blue-100 text-blue-800',
        ];
    @endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ session('status') }}</div>
            @endif

            @forelse ($tasks as $task)
                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 flex justify-between gap-4">
                    <div>
                        <h3 class="font-semibold text-gray-900 dark:text-gray-100">{{ $task->title }}</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            {{ $task->project->name }} &middot; {{ $task->agent?->name ?? 'sem agente' }}
                        </p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ $task->description }}</p>
                        <span class="mt-2 inline-block text-xs px-2 py-1 rounded {{ $cores[$task->status] ?? 'bg-gray-100 text-gray-700' }}">
                            {!! $labels[$task->status] ?? e($task->status) !!}
                        </span>
                    </div>

                    <div class="flex flex-col items-end gap-2 text-sm">
                        @if ($task->status === 'rascunho')
                            <form method="POST" action="{{ route('tasks.submit', $task) }}">
                                @csrf
                                <button class="text-indigo-600 hover:underline">Enviar para aprova&ccedil;&atilde;o</button>
                            </form>
                        @endif

                        @if ($task->status === 'aguardando_aprovacao')
                            <form method="POST" action="{{ route('tasks.approve', $task) }}">
                                @csrf
                                <button class="text-green-700 hover:underline">Aprovar</button>
                            </form>
                            <form method="POST" action="{{ route('tasks.reject', $task) }}">
                                @csrf
                                <button class="text-orange-700 hover:underline">Rejeitar</button>
                            </form>
                        @endif

                        @if (in_array($task->status, ['aprovada', 'concluida']))
                            <a href="{{ route('tasks.show', $task) }}" class="text-indigo-600 hover:underline">Abrir</a>
                        @endif
                        <a href="{{ route('tasks.edit', $task) }}" class="text-indigo-600 hover:underline">Editar</a>
                        <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                              onsubmit="return confirm('Remover esta tarefa?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 hover:underline">Remover</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-gray-600 dark:text-gray-400">Nenhuma tarefa ainda.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>