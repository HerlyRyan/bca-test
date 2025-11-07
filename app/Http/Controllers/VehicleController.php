<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    // 🔹 Menampilkan semua data kendaraan
    public function index()
    {
        $vehicles = Vehicle::latest()->get();
        return view('vehicles.index', compact('vehicles'));
    }

    // 🔹 Form tambah kendaraan
    public function create()
    {
        return view('vehicles.create');
    }

    // 🔹 Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'dealer' => 'required|string|max:255',
            'merk' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'tipe' => 'required|string|max:100',
            'warna' => 'required|string|max:50',
            'harga' => 'required|numeric|min:0',
        ]);

        Vehicle::create($request->all());

        return redirect()->route('vehicles.index')->with('success', 'Data kendaraan berhasil ditambahkan.');
    }

    // 🔹 Menampilkan detail kendaraan
    public function show(Vehicle $vehicle)
    {
        return view('vehicles.show', compact('vehicle'));
    }

    // 🔹 Form edit kendaraan
    public function edit(Vehicle $vehicle)
    {
        return view('vehicles.edit', compact('vehicle'));
    }

    // 🔹 Update data kendaraan
    public function update(Request $request, Vehicle $vehicle)
    {
        $request->validate([
            'dealer' => 'required|string|max:255',
            'merk' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'tipe' => 'required|string|max:100',
            'warna' => 'required|string|max:50',
            'harga' => 'required|numeric|min:0',
        ]);

        $vehicle->update($request->all());

        return redirect()->route('vehicles.index')->with('success', 'Data kendaraan berhasil diperbarui.');
    }

    // 🔹 Hapus data kendaraan
    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();

        return redirect()->route('vehicles.index')->with('success', 'Data kendaraan berhasil dihapus.');
    }
}
