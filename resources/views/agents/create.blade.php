<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Novo agente</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('agents.store') }}"
                  class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 space-y-4">
                @csrf

                <div>
                    <x-input-label for="name" value="Nome" />
                    <x-text-input id="name" name="name" class="block mt-1 w-full" :value="old('name')" required autofocus />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="provider" value="Provedor" />
                    <select id="provider" name="provider"
                        class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
                        <option value="anthropic">Anthropic (Claude)</option>
                        <option value="openai">OpenAI (ChatGPT)</option>
                        <option value="google">Google (Gemini)</option>
                        <option value="outro">Outro</option>
                    </select>
                    <x-input-error :messages="$errors->get('provider')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="model" value="Modelo (opcional)" />
                    <x-text-input id="model" name="model" class="block mt-1 w-full" :value="old('model')" />
                </div>

                <div>
                    <x-input-label for="role">Fun&ccedil;&atilde;o do agente</x-input-label>
                    <textarea id="role" name="role" rows="3"
                        class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">{{ old('role') }}</textarea>
                </div>

                <div>
                    <input type="hidden" name="is_active" value="0">
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded">
                        <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">Ativo</span>
                    </label>
                </div>

                <x-primary-button>Salvar</x-primary-button>
            </form>
        </div>
    </div>
</x-app-layout>