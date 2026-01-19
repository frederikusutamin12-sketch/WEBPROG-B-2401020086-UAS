<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Form Pendaftaran Pasien
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">

                <form method="POST" action="{{ route('patients.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block mb-1">Nama Pasien</label>
                        <input type="text" name="nama_pasien"
                               class="w-full border rounded px-3 py-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block mb-1">Alamat</label>
                        <textarea name="alamat"
                                  class="w-full border rounded px-3 py-2"></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block mb-1">No HP</label>
                        <input type="text" name="no_hp"
                               class="w-full border rounded px-3 py-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block mb-1">Keluhan</label>
                        <textarea name="keluhan"
                                  class="w-full border rounded px-3 py-2"></textarea>
                    </div>

                    <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded">
                        Simpan
                    </button>

                    <a href="{{ route('patients.index') }}"
                       class="ml-3 text-gray-600">
                        Kembali
                    </a>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
