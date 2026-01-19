<x-app-layout>
    <div class="p-6">
        <h3 class="text-xl font-bold mb-4">Edit Dokter</h3>

        <form method="POST" action="{{ route('doctors.update',$doctor->id) }}">
    @csrf
    @method('PUT')

    <input type="text" name="nama_dokter"
        value="{{ $doctor->nama_dokter }}" class="border p-2 w-full mb-3">

    <input type="text" name="spesialis"
        value="{{ $doctor->spesialis }}" class="border p-2 w-full mb-3">

    <input type="text" name="jadwal_praktek"
        value="{{ $doctor->jadwal_praktek }}" class="border p-2 w-full mb-3">

    <button class="bg-green-500 text-white px-4 py-2 rounded">
        Update
    </button>
</form>
    </div>
</x-app-layout>
