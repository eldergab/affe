<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center gap-3">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Agentes</h2>
            <div class="flex items-center gap-3">
                <form method="POST" action="{{ route('agents.seed') }}"
                      onsubmit="return confirm('Criar os 6 agentes padr&atilde;o que ainda n&atilde;o existem?')">
                    @csrf
                    <button class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-md text-xs font-semibold uppercase tracking-widest">
                        Criar equipe padr&atilde;o
                    </button>
                </form>
                <a href="{{ route('agents.create') }}"
                   class="px-4 py-2 bg-gray-800 dark:bg-gray-200 text-white dark:text-gray-800 rounded-md text-xs font-semibold uppercase tracking-widest">
                    Novo agente
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ session('status') }}</div>
            @endif

            @forelse ($agents as $agent)
                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 flex justify-between gap-4">
                    <div>
                        <h3 class="font-semibold text-gray-900 dark:text-gray-100">{{ $agent->name }}</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            {{ ucfirst($agent->provider) }}@if ($agent->model) &middot; {{ $agent->model }}@endif
                        </p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ $agent->role }}</p>
                        <span class="mt-2 inline-block text-xs text-gray-500">
                            {{ $agent->is_active ? 'ativo' : 'inativo' }}
                        </span>
                    </div>
                    <form method="POST" action="{{ route('agents.destroy', $agent) }}"
                          onsubmit="return confirm('Remover este agente?')">
                        @csrf
                        @method('DELETE')
                        <button class="text-sm text-red-600 hover:underline">Remover</button>
                    </form>
                </div>
            @empty
                <p class="text-gray-600 dark:text-gray-400">Nenhum agente ainda.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>