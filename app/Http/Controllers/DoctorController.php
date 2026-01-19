<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::all();
        return view('doctor.index', compact('doctors'));
    }

    public function create()
    {
        return view('doctor.create');
    }

    public function store(Request $request)
    {
        Doctor::create($request->all());
        return redirect()->route('doctors.index')->with('success', 'Data dokter berhasil ditambahkan');
    }

    public function edit($id)
    {
        $doctor = Doctor::findOrFail($id);
        return view('doctor.edit', compact('doctor'));
    }

    public function update(Request $request, $id)
    {

            $doctor = Doctor::findOrFail($id);

    $doctor->update([
        'nama_dokter'    => $request->nama_dokter,
        'spesialis'      => $request->spesialis,
        'jadwal_praktek' => $request->jadwal_praktek,
    ]);

    return redirect()
        ->route('doctors.index')
        ->with('success', 'Data dokter berhasil diupdate');
    }


    public function destroy($id)
    {
        Doctor::destroy($id);
        return redirect()->route('doctors.index')->with('success', 'Data dokter berhasil dihapus');
    }
}
