<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
   // 🔹 Menampilkan semua data customer
    public function index()
    {
        $customers = Customer::latest()->get();
        return view('customers.index', compact('customers'));
    }

    // 🔹 Form tambah customer
    public function create()
    {
        return view('customers.create');
    }

    // 🔹 Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nik' => 'required|string|max:20|unique:customers,nik',
            'tanggal_lahir' => 'required|date',
            'status_perkawinan' => 'required|in:sudah,belum',
        ]);

        Customer::create($request->all());

        return redirect()->route('customers.index')->with('success', 'Data customer berhasil ditambahkan.');
    }

    // 🔹 Menampilkan detail customer
    public function show(Customer $customer)
    {
        return view('customers.show', compact('customer'));
    }

    // 🔹 Form edit customer
    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    // 🔹 Update data customer
    public function update(Request $request, Customer $customer)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nik' => 'required|string|max:20|unique:customers,nik,' . $customer->id,
            'tanggal_lahir' => 'required|date',
            'status_perkawinan' => 'required|in:sudah,belum',
        ]);

        $customer->update($request->all());

        return redirect()->route('customers.index')->with('success', 'Data customer berhasil diperbarui.');
    }

    // 🔹 Hapus data customer
    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Data customer berhasil dihapus.');
    }
}
