<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Pasien
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <a href="{{ route('patients.create') }}"
               class="inline-block mb-4 px-4 py-2 bg-blue-600 text-white rounded">
                Tambah Pasien
            </a>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="table-auto w-full border">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border px-3 py-2">Nama</th>
                                <th class="border px-3 py-2">No HP</th>
                                <th class="border px-3 py-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($patients as $p)
                            <tr>
                                <td class="border px-3 py-2">{{ $p->nama_pasien }}</td>
                                <td class="border px-3 py-2">{{ $p->no_hp }}</td>
                                <td class="border px-3 py-2">
                                    <a href="{{ route('patients.edit', $p->id) }}"
                                       class="text-blue-600">Edit</a>

                                    <form action="{{ route('patients.destroy', $p->id) }}"
                                          method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600 ml-2"
                                                onclick="return confirm('Hapus data?')">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
