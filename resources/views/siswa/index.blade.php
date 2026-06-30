<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Data Siswa') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- HEADER + BUTTON --}}
            <div class="p-4 sm:p-6 bg-white dark:bg-gray-800 shadow sm:rounded-lg flex justify-between items-center">
                <div>
                    <h1 class="text-lg font-bold text-white-900 text-white">
                        Daftar Siswa
                    </h1>
                    <p class="text-base text-gray-600 dark:text-gray-400">
                        Informasi lengkap siswa dan ekstrakurikuler
                    </p>
                </div>

                <a href="{{ route('siswa.create') }}"
                   class="bg-blue-600 hover:bg-blue-500 text-white font-semibold px-4 py-2 rounded-lg shadow">
                    + Tambah
                </a>
            </div>

            {{-- ALERT --}}
            @if(session('success'))
                <div class="p-4 bg-green-100 text-green-700 rounded-lg shadow">
                    {{ session('success') }}
                </div>
            @endif

            {{-- TABLE --}}
            <div class="p-4 sm:p-6 bg-white dark:bg-gray-800 shadow sm:rounded-lg overflow-x-auto">

    <table class="w-full text-center mt-5 text-m">
        <thead>
            <tr class="border-b dark:border-gray-700 text-gray-700 dark:text-gray-300 uppercase text-base">
                <th class="px-4 py-3 text-center">Nama</th>
                <th class="px-4 py-3 text-center">NIS</th>
                <th class="px-4 py-3 text-center">No HP</th>
                <th class="px-4 py-3 text-center">Alamat</th>
                <th class="px-4 py-3 text-center">Gender</th>
                <th class="px-4 py-3 text-center">Ekstrakurikuler</th>
                <th class="px-4 py-3 text-center">Foto</th>
                <th class="px-4 py-3 text-center">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y dark:divide-gray-700">
            @foreach($siswas as $siswa)
            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition text-center">

                {{-- NAMA --}}
                <td class="px-2 py-3 font-medium text-white">
                    {{ $siswa->first_name }} {{ $siswa->last_name }}
                </td>

                {{-- NIS --}}
                <td class="px-4 py-3 text-gray-700 dark:text-gray-300">
                    {{ $siswa->nis }}
                </td>

                {{-- PHONE --}}
                <td class="px-4 py-3 text-gray-700 dark:text-gray-300">
                    {{ $siswa->phone }}
                </td>
                
                {{-- ALAMAT --}}
                <td class="px-4 py-3 text-gray-700 dark:text-gray-300">
                    {{ $siswa->address }}
                </td>

                {{-- GENDER --}}
                <td class="px-4 py-3">
                    <span class="px-3 py-1 text-base rounded bg-gray-200 dark:bg-gray-600 dark:text-white">
                        {{ $siswa->gender }}
                    </span>
                </td>

                {{-- EKSTRAKURIKULER (KE BAWAH) --}}
                <td class="px-4 py-3">
                    <div class="flex flex-col items-center gap-1">
                        @forelse($siswa->ekstrakurikulers as $e)
                            <span class="bg-blue-500 text-white px-2 py-0.5 rounded text-base">
                                {{ $e->name }} ({{ $e->pivot->tahun_mulai }})
                            </span>
                        @empty
                            <span class="text-gray-400 italic">-</span>
                        @endforelse
                    </div>
                </td>

                {{-- FOTO --}}
                <td class="px-4 py-4">
                    @if($siswa->photo)
                        <img src="{{ asset('storage/' . $siswa->photo) }}"
                             class="w-6 h-6 object-cover rounded-full mx-auto border">
                    @else
                        <div class="w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center text-base text-gray-600 mx-auto">
                            N/A
                        </div>
                    @endif
                </td>

                {{-- AKSI --}}
                <td class="px-4 py-3">
                    <div class="flex justify-center items-center gap-2">
                        
                        {{-- EDIT (KIRI, KUNING) --}}
                        <a href="{{ route('siswa.edit', $siswa->id) }}"
                           class="bg-blue-600 bg-blue-500 text-white px-3 py-1 rounded text-base font-semibold">
                            Edit
                        </a>

                        {{-- HAPUS --}}
                        <form action="{{ route('siswa.destroy', $siswa->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Hapus data siswa ini?')"
                                    class="bg-red-600 hover:bg-red-500 text-white px-3 py-1 rounded text-base font-semibold">
                                Hapus
                            </button>
                        </form>

                    </div>
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>

</div>

            {{-- FOOTER --}}
            <div class="p-4 sm:p-6 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <a href="{{ route('dashboard') }}"
                   class="text-base text-gray-600 dark:text-gray-400 hover:underline">
                    ← Kembali ke Dashboard
                </a>
            </div>

        </div>
    </div>
</x-app-layout>