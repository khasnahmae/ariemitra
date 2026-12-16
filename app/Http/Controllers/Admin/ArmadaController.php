<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Armada;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ArmadaController extends Controller
{
    public function index(Request $request)
    {
        $query = Armada::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('jenis_armada', 'like', "%{$search}%")
                    ->orWhere('nama_po', 'like', "%{$search}%")
                    ->orWhere('rute_tujuan', 'like', "%{$search}%");
            });
        }

        $armadaList = $query->latest()->get();

        return view('admin.armada.index', compact('armadaList'));
    }

    public function create()
    {
        return view('admin.armada.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_armada'     => 'required|string|max:100',
            'nama_po'          => 'required|string|max:100',
            'kapasitas'        => 'required|integer|min:1',
            'rute_tujuan'      => [
                'required',
                'string',
                'max:150',
                Rule::unique('armada')->where(function ($query) use ($request) {
                    return $query->where('jenis_armada', $request->jenis_armada)
                        ->where('nama_po', $request->nama_po)
                        ->where('kapasitas', $request->kapasitas)
                        ->where('rute_tujuan', $request->rute_tujuan);
                }),
            ],
            'is_include_solar' => 'required|in:ya,tidak',
            'harga_sewa'       => 'required|numeric|min:0',
        ], [
            'rute_tujuan.unique' => 'Tarif untuk kombinasi Jenis Armada, PO, Kapasitas, dan Rute Tujuan tersebut sudah terdaftar.'
        ]);

        Armada::create($validated);

        return redirect()->route('admin.armada.index')
            ->with('success', 'Data tarif armada berhasil ditambahkan!');
    }

    public function edit(Armada $armada)
    {
        return view('admin.armada.edit', compact('armada'));
    }

    public function update(Request $request, Armada $armada)
    {
        $validated = $request->validate([
            'jenis_armada'     => 'required|string|max:100',
            'nama_po'          => 'required|string|max:100',
            'kapasitas'        => 'required|integer|min:1',
            'rute_tujuan'      => [
                'required',
                'string',
                'max:150',
                Rule::unique('armada')->where(function ($query) use ($request) {
                    return $query->where('jenis_armada', $request->jenis_armada)
                        ->where('nama_po', $request->nama_po)
                        ->where('kapasitas', $request->kapasitas)
                        ->where('rute_tujuan', $request->rute_tujuan);
                })->ignore($armada->id),
            ],
            'is_include_solar' => 'required|in:ya,tidak',
            'harga_sewa'       => 'required|numeric|min:0',
        ], [
            'rute_tujuan.unique' => 'Tarif untuk kombinasi Jenis Armada, PO, Kapasitas, dan Rute Tujuan tersebut sudah terdaftar.'
        ]);

        $armada->update($validated);

        return redirect()->route('admin.armada.index')
            ->with('success', 'Data tarif armada berhasil diperbarui!');
    }

    public function destroy(Armada $armada)
    {
        try {
            $armada->delete();
            return redirect()->route('admin.armada.index')
                ->with('success', 'Data armada berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('admin.armada.index')
                ->with('error', 'Gagal menghapus! Armada digunakan dalam proposal transaksi.');
        }
    }
}
