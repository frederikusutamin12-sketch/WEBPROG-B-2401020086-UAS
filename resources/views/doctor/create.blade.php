<x-app-layout>
    <div class="p-6">
        <h3 class="text-xl font-bold mb-4">Tambah Dokter</h3>

        <form method="POST" action="{{ route('doctors.store') }}">
    @csrf

    <input type="text" name="nama_dokter" placeholder="Nama Dokter"
        class="border p-2 w-full mb-3">

    <input type="text" name="spesialis" placeholder="Spesialis"
        class="border p-2 w-full mb-3">

    <input type="text" name="jadwal_praktek" placeholder="Jadwal Praktek"
        class="border p-2 w-full mb-3">

    <button class="bg-blue-500 text-white px-4 py-2 rounded">
        Simpan
    </button>
</form>

    </div>
</x-app-layout>
