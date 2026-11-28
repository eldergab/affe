<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Projetos</h2>
            <a href="{{ route('projects.create') }}"
               class="px-4 py-2 bg-gray-800 dark:bg-gray-200 text-white dark:text-gray-800 rounded-md text-xs font-semibold uppercase tracking-widest">
                Novo projeto
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ session('status') }}</div>
            @endif

            @forelse ($projects as $project)
                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 flex justify-between gap-4">
                    <div>
                        <h3 class="font-semibold text-gray-900 dark:text-gray-100">{{ $project->name }}</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ \Illuminate\Support\Str::limit($project->description, 200) }}</p>
                        <span class="mt-2 inline-block text-xs text-gray-500">
                            {{ str_replace('_', ' ', $project->status) }}
                        </span>
                    </div>
                    <div class="flex flex-col items-end gap-2 text-sm">
                        <a href="{{ route('projects.edit', $project) }}" class="text-indigo-600 hover:underline">Editar</a>
                        <form method="POST" action="{{ route('projects.destroy', $project) }}"
                              onsubmit="return confirm('Remover este projeto?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 hover:underline">Remover</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-gray-600 dark:text-gray-400">Nenhum projeto ainda.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>