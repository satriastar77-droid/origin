<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Speaker
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            {{-- Alert Error --}}
            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white shadow sm:rounded-lg p-6">

                <form action="{{ route('speakers.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Foto --}}
                    <div class="mb-4">
                        <label class="block font-medium text-gray-700 mb-1">Foto</label>
                        <input type="file" name="foto"
                            class="border-gray-300 rounded-md shadow-sm w-full h-10 p-2">
                    </div>

                    {{-- Nama Speaker --}}
                    <div class="mb-4">
                        <label class="block font-medium text-gray-700 mb-1">Nama Speaker</label>
                        <input type="text" name="nama_speaker" value="{{ old('nama_speaker') }}"
                            class="border-gray-300 rounded-md shadow-sm w-full">
                    </div>

                    {{-- Instansi --}}
                    <div class="mb-4">
                        <label class="block font-medium text-gray-700 mb-1">Asal Instansi</label>
                        <input type="text" name="asal_instansi" value="{{ old('asal_instansi') }}"
                            class="border-gray-300 rounded-md shadow-sm w-full">
                    </div>

                    {{-- Topik --}}
                    <div class="mb-4">
                        <label class="block font-medium text-gray-700 mb-1">Topik</label>
                        <input type="text" name="topic" value="{{ old('topic') }}"
                            class="border-gray-300 rounded-md shadow-sm w-full">
                    </div>

                    {{-- SUMMARY --}}
                    <div class="mb-4">
                        <x-input-label for="summary" :value="'Summary'" />
                        <textarea id="summary" name="summary" rows="4"
                            class="border-gray-300 rounded-md shadow-sm w-full"
                            required>{{ old('summary') }}</textarea>
                        <x-input-error :messages="$errors->get('summary')" class="mt-2" />
                    </div>

                    <div class="flex justify-end space-x-3">
                        {{-- Tombol Batal --}}
                        <a href="{{ route('speakers.index') }}"
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
                            Batal
                        </a>

                        {{-- Tombol Simpan --}}
                        <x-primary-button>
                            Simpan
                        </x-primary-button>
                    </div>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>
