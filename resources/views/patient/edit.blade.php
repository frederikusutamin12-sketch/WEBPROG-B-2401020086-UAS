<form method="POST" action="{{ route('patients.update', $patient->id) }}">
    @csrf
    @method('PUT')

    <div class="mb-4">
        <label>Nama Pasien</label>
        <input type="text" name="nama_pasien"
               value="{{ $patient->nama_pasien }}"
               class="w-full border rounded px-3 py-2">
    </div>

    <div class="mb-4">
        <label>Alamat</label>
        <textarea name="alamat"
                  class="w-full border rounded px-3 py-2">{{ $patient->alamat }}</textarea>
    </div>

    <div class="mb-4">
        <label>No HP</label>
        <input type="text" name="no_hp"
               value="{{ $patient->no_hp }}"
               class="w-full border rounded px-3 py-2">
    </div>

    <div class="mb-4">
        <label>Keluhan</label>
        <textarea name="keluhan"
                  class="w-full border rounded px-3 py-2">{{ $patient->keluhan }}</textarea>
    </div>

    <button type="submit"
            class="px-4 py-2 bg-yellow-500 text-white rounded">
        Update
    </button>

    <a href="{{ route('patients.index') }}" class="ml-3 text-gray-600">
        Kembali
    </a>
</form>
