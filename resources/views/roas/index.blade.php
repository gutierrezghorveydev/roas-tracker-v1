<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Upload Ad Analytics CSV') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">

                {{-- 1. Agregamos x-data y x-on:submit aquí --}}
                <form action="{{ route('roas.store') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="space-y-6"
                    x-data="{ uploading: false }"
                    @submit="uploading = true">
                    @csrf

                    <div>
                        <x-input-label for="csv_file" :value="__('Archivo CSV')" />
                        <input type="file" name="csv_file" id="csv_file"
                            class="mt-1 block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400"
                            required>

                        @error('csv_file')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-400 font-bold italic">
                            ⚠️ {{ $message }}
                        </p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-4">
                        {{-- 2. Quitamos el x-primary-button redundante y dejamos solo el inteligente --}}
                        <button type="submit"
                            :disabled="uploading"
                            class="relative inline-flex items-center justify-center px-6 py-3 font-bold text-white bg-indigo-600 rounded-lg transition-all duration-200 w-[220px] h-[48px] overflow-hidden"
                            :class="uploading ? 'bg-indigo-400 cursor-not-allowed' : 'hover:bg-indigo-700 shadow-lg hover:shadow-indigo-500/30'">

                            <span x-show="!uploading"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0"
                                x-transition:enter-end="opacity-100"
                                class="flex items-center justify-center">
                                🚀 Procesar Analytics
                            </span>

                            <div x-show="uploading"
                                x-cloak
                                class="absolute inset-0 flex items-center justify-center bg-indigo-400"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0"
                                x-transition:enter-end="opacity-100">

                                <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span class="ml-3 text-sm">Procesando...</span>
                            </div>
                        </button>

                        {{-- 2. Botón Cancelar con Blindaje de Estado --}}
                        <a href="{{ route('dashboard') }}"
                            :class="uploading ? 'opacity-40 pointer-events-none grayscale' : ''"
                            class="inline-flex items-center justify-center px-6 py-3 text-sm font-semibold text-gray-600 dark:text-gray-300 bg-transparent border border-gray-200 dark:border-gray-700 rounded-xl transition-all duration-300 hover:bg-gray-50 dark:hover:bg-gray-800 hover:border-gray-300 dark:hover:border-gray-600 h-[52px]">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            Cancelar y volver
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>