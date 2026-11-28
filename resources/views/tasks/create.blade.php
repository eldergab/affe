<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Nova tarefa</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if ($projects->isEmpty())
                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 text-gray-700 dark:text-gray-300">
                    Voc&ecirc; precisa ter pelo menos um projeto.
                    <a href="{{ route('projects.create') }}" class="text-indigo-600 underline">Criar projeto</a>
                </div>
            @else
                <form method="POST" action="{{ route('tasks.store') }}"
                      class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 space-y-4">
                    @csrf

                    <div>
                        <x-input-label for="project_id" value="Projeto" />
                        <select id="project_id" name="project_id" required
                            class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}" @selected(old('project_id') == $project->id)>{{ $project->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('project_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="agent_id" value="Agente (opcional)" />
                        <select id="agent_id" name="agent_id"
                            class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
                            <option value="">Sem agente</option>
                            @foreach ($agents as $agent)
                                <option value="{{ $agent->id }}" @selected(old('agent_id') == $agent->id)>{{ $agent->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('agent_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="title">T&iacute;tulo</x-input-label>
                        <x-text-input id="title" name="title" class="block mt-1 w-full" :value="old('title')" required autofocus />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="description">Descri&ccedil;&atilde;o</x-input-label>
                        <textarea id="description" name="description" rows="4"
                            class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">{{ old('description') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <x-primary-button>Salvar</x-primary-button>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>