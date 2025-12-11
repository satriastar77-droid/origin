<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Daftar Speakers
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Alert Success --}}
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Tombol Tambah --}}
            <div class="flex justify-start mb-4">
                <x-primary-button onclick="window.location='{{ route('speakers.create') }}'">
                    + Tambah Speaker
                </x-primary-button>


            </div>

            {{-- Tabel --}}
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <table class="min-w-full text-left">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3">ID</th>
                            <th class="px-6 py-3">Foto</th>
                            <th class="px-6 py-3">Nama</th>
                            <th class="px-6 py-3">Instansi</th>
                            <th class="px-6 py-3">Topik</th>
                            <th class="px-6 py-3">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200">
                        @forelse ($speakers as $speaker)
                            <tr>
                                <td class="px-6 py-4">{{ $speaker->id }}</td>
                                <td class="px-6 py-4">
                                    @if ($speaker->foto)
                                        <img src="{{ asset('storage/' . $speaker->foto) }}"
                                            class="h-12 w-12 rounded object-cover">
                                    @else
                                        <span class="text-gray-500">Tidak ada</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">{{ $speaker->nama_speaker }}</td>
                                <td class="px-6 py-4">{{ $speaker->asal_instansi }}</td>
                                <td class="px-6 py-4">{{ $speaker->topic }}</td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-4">

                                        {{-- Tombol Edit --}}
                                        <a href="{{ route('speakers.edit', $speaker->id) }}"
                                            class="px-3 py-1.5 rounded bg-yellow-300 text-black text-sm hover:bg-yellow-400 transition">
                                            Edit
                                        </a>

                                        {{-- Tombol Hapus --}}
                                        <form action="{{ route('speakers.destroy', $speaker->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin hapus speaker ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                class="px-3 py-1.5 rounded bg-red-600 text-white text-sm hover:bg-red-700 transition">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                    </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-600">
                                    Belum ada speaker.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</x-app-layout>
