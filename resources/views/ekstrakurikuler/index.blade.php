<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Data Ekstrakurikuler') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-9xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- HEADER BOX (Konsisten dengan halaman Siswa) --}}
            <div class="p-4 sm:p-6 bg-white dark:bg-gray-800 shadow sm:rounded-lg flex justify-between items-center">
                <div>
                    <h1 class="text-lg font-bold text-gray-900 text-white">
                        Daftar Ekstrakurikuler
                    </h1>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Kelola unit kegiatan siswa dan penanggung jawabnya
                    </p>
                </div>

                <a href="{{ route('ekstrakurikuler.create') }}"
                   class="bg-white hover:bg-indigo-500 text-indigo-500 font-semibold px-4 py-2 rounded-lg">
                    + Tambah Ekskul
                </a>
            </div>

            {{-- TABLE CONTAINER --}}
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg overflow-hidden mx-auto">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        {{-- THEAD --}}
                        <thead>
                            <tr class="text-center border-b dark:border-gray-700 bg-gray-50 dark:bg-gray-700/50">
                                <th class="px-6 py-4 text-base font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Nama Ekskul</th>
                                <th class="px-6 py-4 text-base font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Penanggung Jawab</th>
                                <th class="px-6 py-4 text-base font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-base font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>

                        {{-- TBODY --}}
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($ekskuls as $e)
                                <tr class="hover:bg-gray-700 dark:hover:bg-gray-700/40 transition">
                                    
                                    {{-- NAMA --}}
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-base font-semibold text-white-500 text-white">
                                            {{ $e->name }}
                                        </div>
                                    </td>

                                    {{-- PJ --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-base text-white-600 text-white">
                                        {{ $e->penanggung_jawab }}
                                    </td>

                                    {{-- STATUS --}}
<td class="px-6 py-4 whitespace-nowrap text-center">
    @if($e->status == 'aktif')
        <span class="inline-flex items-center px-3 py-1 rounded-md text-base font-semibold
            bg-gray-400 text-green-600 
            bg-gray-200 dark:text-green-300 
            border border-gray-300 dark:border-green-600">
            Aktif
        </span>
    @else
        <span class="inline-flex items-center px-3 py-1 rounded-md text-base font-semibold
            bg-red-100 text-red-600 
            dark:bg-gray-700 text-red-500 
            border border-gray-300 dark:border-red-600">
            Tidak Aktif
        </span>
    @endif
</td>

                                    {{-- AKSI --}}
<td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
    <div class="flex justify-center items-center gap-2">
        
        {{-- Tombol Edit (Kuning) --}}
        <a href="{{ route('ekstrakurikuler.edit', $e->id) }}" 
           class="inline-block bg-blue-500 hover:bg-500 text-white px-4 py-2 rounded-md text-sm font-bold transition duration-200 shadow-sm">
            Edit
        </a>

        {{-- Form & Tombol Delete (Merah) --}}
        <form action="{{ route('ekstrakurikuler.destroy', $e->id) }}" method="POST" class="inline">
            @csrf
            @method('DELETE')
            <button type="submit" 
                    onclick="return confirm('Hapus ekskul {{ $e->name }}?')"
                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-bold transition duration-200 shadow-sm">
                Hapus
            </button>
        </form>
        
    </div>
</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center">
                                            <span class="text-gray-400 dark:text-gray-500 italic text-base">
                                                Belum ada data ekstrakurikuler yang terdaftar.
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- FOOTER --}}
                <div class="px-6 py-4 bg-gray-700 dark:bg-gray-700/30 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('dashboard') }}"
                       class="text-sm text-gray-500 text-gray-500 hover:text-indigo-600 dark:hover:text-indigo-400 flex items-center gap-1 transition">
                        ← Kembali ke Dashboard
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>