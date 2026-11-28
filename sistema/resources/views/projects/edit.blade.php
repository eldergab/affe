<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Editar projeto</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('projects.update', $project) }}"
                  class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <x-input-label for="name" value="Nome" />
                    <x-text-input id="name" name="name" class="block mt-1 w-full" :value="old('name', $project->name)" required autofocus />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="description">Descri&ccedil;&atilde;o e contexto (enviados aos agentes em cada tarefa)</x-input-label>
                    <textarea id="description" name="description" rows="14"
                        class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">{{ old('description', $project->description) }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="status">Situa&ccedil;&atilde;o</x-input-label>
                    @php $situacao = old('status', $project->status); @endphp
                    <select id="status" name="status"
                        class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
                        <option value="planejamento" @selected($situacao === 'planejamento')>Planejamento</option>
                        <option value="em_andamento" @selected($situacao === 'em_andamento')>Em andamento</option>
                        <option value="concluido" @selected($situacao === 'concluido')>Conclu&iacute;do</option>
                    </select>
                    <x-input-error :messages="$errors->get('status')" class="mt-2" />
                </div>

                <div class="flex items-center gap-4">
                    <x-primary-button>Salvar</x-primary-button>
                    <a href="{{ route('projects.index') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:underline">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>