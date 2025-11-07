<?php

namespace App\Http\Controllers;

use App\Models\Receivable;
use Illuminate\Http\Request;

class ReceivableController extends Controller
{
    // 🔹 Menampilkan semua data kredit
    public function index()
    {
        $receivables = Receivable::latest()->get();
        return view('receivables.index', compact('receivables'));
    }

    // 🔹 Form tambah data kredit
    public function create()
    {
        return view('receivables.create');
    }

    // 🔹 Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'asuransi' => 'required|string|max:100',
            'down_payment' => 'required|date',
            'lama_kredit' => 'required|integer|min:1',
            'angsuran' => 'required|numeric|min:0',
        ]);

        Receivable::create($request->all());

        return redirect()->route('receivables.index')->with('success', 'Data kredit berhasil ditambahkan.');
    }

    // 🔹 Detail data kredit
    public function show(Receivable $receivable)
    {
        return view('receivables.show', compact('receivable'));
    }

    // 🔹 Form edit data kredit
    public function edit(Receivable $receivable)
    {
        return view('receivables.edit', compact('receivable'));
    }

    // 🔹 Update data kredit
    public function update(Request $request, Receivable $receivable)
    {
        $request->validate([
            'asuransi' => 'required|string|max:100',
            'down_payment' => 'required|date',
            'lama_kredit' => 'required|integer|min:1',
            'angsuran' => 'required|numeric|min:0',
        ]);

        $receivable->update($request->all());

        return redirect()->route('receivables.index')->with('success', 'Data kredit berhasil diperbarui.');
    }

    // 🔹 Hapus data kredit
    public function destroy(Receivable $receivable)
    {
        $receivable->delete();

        return redirect()->route('receivables.index')->with('success', 'Data kredit berhasil dihapus.');
    }
}
