<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RuteTol;
use Illuminate\Http\Request;

class RuteTolController extends Controller
{
    public function index(Request $request)
    {
        $query = RuteTol::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_rute', 'like', "%{$search}%");
        }

        $ruteTolList = $query->latest()->get();

        return view('admin.rute-tol.index', compact('ruteTolList'));
    }

    /**
     * Form tambah rute tol baru.
     */
    public function create()
    {
        return view('admin.rute-tol.create');
    }

    /**
     * Menyimpan data rute tol baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_rute'   => 'required|string|max:150|unique:rute_tol,nama_rute',
            'tarif_total' => 'required|numeric|min:0',
        ], [
            'nama_rute.unique' => 'Nama rute tol ini sudah terdaftar.',
        ]);

        RuteTol::create($validated);

        return redirect()->route('admin.rute-tol.index')
            ->with('success', 'Data rute tol berhasil ditambahkan!');
    }

    /**
     * Form edit data rute tol.
     */
    public function edit(RuteTol $ruteTol)
    {
        return view('admin.rute-tol.edit', compact('ruteTol'));
    }

    /**
     * Memperbarui data rute tol.
     */
    public function update(Request $request, RuteTol $ruteTol)
    {
        $validated = $request->validate([
            'nama_rute'   => 'required|string|max:150|unique:rute_tol,nama_rute,' . $ruteTol->id,
            'tarif_total' => 'required|numeric|min:0',
        ], [
            'nama_rute.unique' => 'Nama rute tol ini sudah terdaftar.',
        ]);

        $ruteTol->update($validated);

        return redirect()->route('admin.rute-tol.index')
            ->with('success', 'Data rute tol berhasil diperbarui!');
    }

    /**
     * Menghapus rute tol dari database.
     */
    public function destroy(RuteTol $ruteTol)
    {
        try {
            $ruteTol->delete();
            return redirect()->route('admin.rute-tol.index')
                ->with('success', 'Data rute tol berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('admin.rute-tol.index')
                ->with('error', 'Gagal menghapus! Rute tol masih digunakan pada proposal.');
        }
    }
}
