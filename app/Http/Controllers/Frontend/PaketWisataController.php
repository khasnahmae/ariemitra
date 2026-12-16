<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use Illuminate\Http\Request;

class PaketWisataController extends Controller
{
    public function index(Request $request)
    {
        $query = Proposal::where('status', 'publish')
            ->with(['PaketWisata', 'proposalDestinasi.destinasi']);

        // Filter Pencarian: Nama Sub Paket, Nama Kategori Paket, atau Nama/Lokasi Destinasi
        if ($request->filled('search')) {
            $keyword = $request->search;
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_sub_paket', 'like', "%{$keyword}%")
                    ->orWhereHas('PaketWisata', function ($p) use ($keyword) {
                        $p->where('nama_paket', 'like', "%{$keyword}%");
                    })
                    ->orWhereHas('proposalDestinasi.destinasi', function ($d) use ($keyword) {
                        $d->where('nama_destinasi', 'like', "%{$keyword}%")
                            ->orWhere('lokasi', 'like', "%{$keyword}%");
                    });
            });
        }

        // Filter Durasi Waktu (Jumlah Hari)
        if ($request->filled('durasi')) {
            $query->where('jumlah_hari', $request->durasi);
        }

        // Filter Batas Harga Maksimal
        if ($request->filled('max_price')) {
            $query->where('harga_akhir_per_pax', '<=', $request->max_price);
        }

        $paketList = $query->join('paket_wisata', 'proposal.paket_wisata_id', '=', 'paket_wisata.id')
            ->select('proposal.*')
            ->orderByRaw('CAST(paket_wisata.nomor_paket AS UNSIGNED) ASC')
            ->orderBy('proposal.nama_sub_paket', 'asc')
            ->paginate(9)
            ->withQueryString();
        // Daftar pilihan durasi hari untuk dropdown filter
        $durasiList = Proposal::where('status', 'publish')
            ->select('jumlah_hari')
            ->distinct()
            ->orderBy('jumlah_hari', 'asc')
            ->pluck('jumlah_hari');

        return view('frontend.paket.index', compact('paketList', 'durasiList'));
    }

    public function show($uuid)
    {
        $paket = Proposal::where('status', 'publish')
            ->where('uuid', $uuid)
            ->with([
                'PaketWisata',
                'proposalDestinasi.destinasi',
                'proposalArmada.armada',
                'proposalBiayaKomponen',
                'testimonials' => function ($query) {
                    $query->where('is_published', true)
                        ->with(['booking', 'user'])
                        ->latest();
                },
            ])
            ->firstOrFail();

        $testimonials = $paket->testimonials;

        $namaLengkapPaket = "Paket " . ($paket->PaketWisata->nama_paket ?? '') . " (" . $paket->nama_sub_paket . ")";
        $waMessage = urlencode("Halo admin Biro Perjalanan, saya tertarik dengan paket wisata: *" . $namaLengkapPaket . "*. Bisakah kirimkan informasi lebih lanjut?");
        $waNumber = "6287722082751";
        $waLink = "https://wa.me/{$waNumber}?text={$waMessage}";

        return view('frontend.paket.show', compact('paket', 'testimonials', 'waLink'));
    }
}
