<x-app-layout>
    <div class="p-6">
        <h3 class="text-xl font-bold mb-4">Data Dokter</h3>

        <a href="{{ route('doctors.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">
            Tambah Dokter
        </a>

        <table class="w-full mt-4 border">
            <tr class="bg-gray-100">
                <th class="border p-2">Nama</th>
                <th class="border p-2">Spesialis</th>
                <th class="border p-2">No HP</th>
                <th class="border p-2">Aksi</th>
            </tr>

            @foreach($doctors as $d)
            <tr>
                <td class="border p-2">{{ $d->nama_dokter }}</td>
                <td class="border p-2">{{ $d->spesialis }}</td>
                <td class="border p-2">{{ $d->no_hp }}</td>
                <td class="border p-2">
                    <a href="{{ route('doctors.edit',$d->id) }}" class="text-yellow-500">Edit</a>

                    <form action="{{ route('doctors.destroy',$d->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-500 ml-2">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
</x-app-layout>
