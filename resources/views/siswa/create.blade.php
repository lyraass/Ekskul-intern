<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Tambah Siswa') }}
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

            {{-- FORM CARD --}}
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl mx-auto">

                    <form action="{{ route('siswa.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf

                        {{-- NAMA --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="text-sm text-gray-600 dark:text-gray-300">Nama Depan</label>
                                <input type="text" name="first_name"
                                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 text-white shadow-sm focus:ring focus:ring-indigo-200">
                            </div>

                            <div>
                                <label class="text-sm text-gray-600 dark:text-gray-300">Nama Belakang</label>
                                <input type="text" name="last_name"
                                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 text-white shadow-sm focus:ring focus:ring-indigo-200">
                            </div>
                        </div>

                        {{-- NIS & HP --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="text-sm text-gray-600 dark:text-gray-300">NIS</label>
                                <input type="text" name="nis"
                                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 text-white shadow-sm focus:ring focus:ring-indigo-200">
                            </div>

                            <div>
                                <label class="text-sm text-gray-600 dark:text-gray-300">No HP</label>
                                <input type="text" name="phone"
                                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 text-white shadow-sm focus:ring focus:ring-indigo-200">
                            </div>
                        </div>

                        {{-- ALAMAT --}}
                        <div>
                            <label class="text-sm text-gray-600 dark:text-gray-300">Alamat</label>
                            <textarea name="address" rows="3"
                                class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 text-white shadow-sm focus:ring focus:ring-indigo-200"></textarea>
                        </div>

                        {{-- GENDER --}}
                        <div>
                            <label class="text-sm text-gray-600 dark:text-gray-300">Jenis Kelamin</label>
                            <select name="gender"
                                class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 text-white shadow-sm focus:ring focus:ring-indigo-200">
                                <option value="">Pilih Gender</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>

                        {{-- FOTO --}}
                        <div>
                            <label class="text-sm text-gray-600 dark:text-gray-300">Foto Profil</label>
                            <input type="file" name="photo"
                                class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 
                                file:rounded-md file:border-0 file:text-sm file:font-semibold 
                                file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        </div>

                        {{-- BUTTON --}}
                        <div class="flex items-center gap-4">
                            <button type="submit"
                                class="px-4 py-2 bg-indigo-600 text-white rounded-md font-semibold hover:bg-indigo-700 transition">
                                Simpan
                            </button>

                            <a href="{{ route('siswa.index') }}"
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