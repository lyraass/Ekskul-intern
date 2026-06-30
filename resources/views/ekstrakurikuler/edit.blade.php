<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Ekstrakurikuler') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- ERROR --}}
            @if ($errors->any())
                <div class="p-4 bg-red-100 dark:bg-red-900 border border-red-300 dark:border-red-700 rounded-lg">
                    <ul class="text-sm text-red-600 dark:text-red-300 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- CARD --}}
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl mx-auto">

                    <form method="POST" action="{{ route('ekstrakurikuler.update', $ekskul->id) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        {{-- NAMA --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Nama Ekskul
                            </label>
                            <input type="text" name="name" value="{{ $ekskul->name }}"
                                class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 text-white shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        {{-- PENANGGUNG JAWAB --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Penanggung Jawab
                            </label>
                            <input type="text" name="penanggung_jawab" value="{{ $ekskul->penanggung_jawab }}"
                                class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 text-white shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        {{-- STATUS --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Status
                            </label>
                            <select name="status"
                                class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 text-white shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="aktif" {{ $ekskul->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="nonaktif" {{ $ekskul->status == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>

                        {{-- ACTION --}}
                        <div class="flex items-center gap-4 pt-2">
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-white hover:bg-indigo-700 transition">
                                Update Data
                            </button>

                            <a href="{{ route('ekstrakurikuler.index') }}"
                                class="text-sm text-gray-600 dark:text-gray-400 hover:underline">
                                Kembali
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>