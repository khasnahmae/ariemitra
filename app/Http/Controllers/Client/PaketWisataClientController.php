<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaketWisataClientController extends Controller
{
    public function index(Request $request)
    {
        $query = Proposal::where('status', 'publish')
            ->with(['PaketWisata', 'proposalDestinasi.destinasi'])
            ->withCount('bookings');

        if ($request->filled('search')) {
            $keyword = trim($request->search);
            $lowerKeyword = strtolower($keyword);

            // Deteksi pola durasi hari (misal: "2 hari", "3h", "1 day", atau angka 1-14)
            $durasiHari = null;
            if (preg_match('/^(\d{1,2})\s*(hari|h|day|days)?$/i', $lowerKeyword, $matchDurasi)) {
                $durasiHari = (int) $matchDurasi[1];
            }

            // Deteksi pola harga (misal: "350000", "350.000", "350rb", "350k", "1jt", "1.5jt")
            $nominalHarga = null;
            $cleanPriceStr = str_replace(['rp', ' ', ','], ['', '', '.'], $lowerKeyword);
            if (preg_match('/^(\d+(?:\.\d+)?)\s*(rb|ribu|k)$/i', $cleanPriceStr, $matchRb)) {
                $nominalHarga = (float) $matchRb[1] * 1000;
            } elseif (preg_match('/^(\d+(?:\.\d+)?)\s*(jt|juta|m)$/i', $cleanPriceStr, $matchJt)) {
                $nominalHarga = (float) $matchJt[1] * 1000000;
            } else {
                $digitsOnly = preg_replace('/[^0-9]/', '', $keyword);
                if ($digitsOnly !== '' && strlen($digitsOnly) >= 4) {
                    $nominalHarga = (float) $digitsOnly;
                }
            }

            $query->where(function ($q) use ($keyword, $durasiHari, $nominalHarga) {
                // 1. Cari berdasarkan Nama Sub Paket & Nama Paket Wisata
                $q->whereRaw('LOWER(nama_sub_paket) LIKE ?', ['%' . strtolower($keyword) . '%'])
                    ->orWhereHas('PaketWisata', function ($p) use ($keyword) {
                        $p->where('nama_paket', 'like', "%{$keyword}%");
                    })
                    // 2. Cari berdasarkan Nama Destinasi atau Lokasi
                    ->orWhereHas('proposalDestinasi.destinasi', function ($d) use ($keyword) {
                        $d->where('nama_destinasi', 'like', "%{$keyword}%")
                            ->orWhere('lokasi', 'like', "%{$keyword}%");
                    });

                // 3. Cari berdasarkan Durasi Hari
                if (!is_null($durasiHari)) {
                    $q->orWhere('jumlah_hari', $durasiHari);
                }

                // 4. Cari berdasarkan Harga (cocok persis / kisaran budget <= nominal yang dicari)
                if (!is_null($nominalHarga) && $nominalHarga > 0) {
                    $q->orWhere('harga_akhir_per_pax', '<=', $nominalHarga);
                }
            });
        }

        // Urutkan dari yang paling sering dipesan (populer), lalu terbaru
        $proposalList = $query
            ->orderByDesc('bookings_count')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        // Hitung ambang batas populer (top 3 paket dengan minimal 1 pesanan)
        $topPopularIds = DB::table('bookings')
            ->join('proposal', 'bookings.proposal_id', '=', 'proposal.id')
            ->where('proposal.status', 'publish')
            ->select('bookings.proposal_id', DB::raw('COUNT(*) as total'))
            ->groupBy('bookings.proposal_id')
            ->orderByDesc('total')
            ->limit(3)
            ->pluck('bookings.proposal_id')
            ->toArray();

        return view('client.paket.index', compact('proposalList', 'topPopularIds'));
    }

    public function show($uuid)
    {
        $paket = Proposal::where('status', 'publish')
            ->where('uuid', $uuid)
            ->with([
                'PaketWisata',
                'proposalDestinasi.destinasi',
                'proposalArmada.armada',
                'proposalBiayaKomponen'
            ])
            ->withCount('bookings')
            ->firstOrFail();

        return view('client.paket.show', compact('paket'));
    }
}
