<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    private function getFilteredReportData(Request $request): array
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
        $status = $request->input('status');

        // Query utama berdasarkan periode keberangkatan
        $query = Booking::with('proposal')
            ->whereDate('tanggal_keberangkatan', '>=', $startDate)
            ->whereDate('tanggal_keberangkatan', '<=', $endDate);

        if (!empty($status)) {
            $query->where('status', $status);
        }

        // Ambil data booking sesuai filter aktif
        $bookings = (clone $query)
            ->orderBy('tanggal_keberangkatan', 'asc')
            ->get();

        // 1. Kinerja Keuangan (KPI Eksekutif) sesuai periode & filter
        $validBookings = $bookings->whereIn('status', ['booked', 'lunas']);

        // Pendapatan Masuk (Real) = uang DP 1 + DP 2 yang sudah masuk
        $totalOmset = $validBookings->sum(function ($b) {
            return (float) $b->dp_1 + (float)$b->dp_2;
        });

        // Total Nilai Kontrak / Sewa Bruto
        $totalNilaiSewa = $validBookings->sum('biaya_sewa');

        // Total Laba Bersih = margin_per_pax x jumlah_peserta
        $totalLabaBersih = $validBookings->sum(function ($b) {
            if ($b->proposal) {
                return (float) $b->proposal->margin_per_pax * (int)$b->proposal->jumlah_peserta;
            }
            return 0;
        });

        // Piutang (Sisa Tagihan Belum Lunas)
        $totalPiutang = $validBookings->sum('sisa_pembayaran');

        // 2. Volume & Status Pemesanan (sesuai periode & filter)
        $totalTransaksi = $bookings->count();
        $totalLunas = $bookings->where('status', 'lunas')->count();
        $totalBooked = $bookings->where('status', 'booked')->count();
        $totalBatal = $bookings->whereIn('status', ['cancelled', 'rejected'])->count();
        $totalPending = $bookings->where('status', 'pending')->count();
        $totalPendVer = $bookings->where('status', 'pending_verification')->count();

        $rasioPelunasan = $totalTransaksi > 0 ? round(($totalLunas / $totalTransaksi) * 100, 1) : 0;

        // 3. Data Grafik Tren Pendapatan Bulanan (mengikuti periode & filter aktif)
        $grafikRaw = (clone $query)
            ->whereIn('status', ['booked', 'lunas'])
            ->selectRaw("DATE_FORMAT(tanggal_keberangkatan, '%Y-%m') as ym, SUM(dp_1 + dp_2) as total")
            ->groupBy('ym')
            ->orderBy('ym', 'asc')
            ->pluck('total', 'ym')
            ->toArray();

        $grafikLabels = [];
        $grafikValues = [];
        $cursor = Carbon::parse($startDate)->startOfMonth();
        $endMonth = Carbon::parse($endDate)->startOfMonth();

        while ($cursor->lte($endMonth)) {
            $ymKey = $cursor->format('Y-m');
            $grafikLabels[] = $cursor->isoFormat('MMM YYYY');
            $grafikValues[] = (float) ($grafikRaw[$ymKey] ?? 0);
            $cursor->addMonth();
        }

        // 4. Top 5 Performing Tour Packages (mengikuti periode & filter aktif)
        $topPackages = (clone $query)
            ->whereIn('status', ['booked', 'lunas'])
            ->select(
                'tujuan_wisata',
                DB::raw('COUNT(*) as total_pemesanan'),
                DB::raw('SUM(biaya_sewa) as total_omset'),
                DB::raw('SUM(dp_1 + dp_2) as total_pendapatan_real')
            )
            ->groupBy('tujuan_wisata')
            ->orderBy('total_omset', 'desc')
            ->take(5)
            ->get();

        return compact(
            'bookings',
            'startDate',
            'endDate',
            'status',
            'totalOmset',
            'totalNilaiSewa',
            'totalLabaBersih',
            'totalPiutang',
            'totalTransaksi',
            'totalLunas',
            'totalBooked',
            'totalBatal',
            'totalPending',
            'totalPendVer',
            'rasioPelunasan',
            'grafikLabels',
            'grafikValues',
            'topPackages'
        );
    }

    public function index(Request $request)
    {
        $data = $this->getFilteredReportData($request);
        return view('owner.laporan.index', $data);
    }

    public function cetak(Request $request)
    {
        $data = $this->getFilteredReportData($request);
        return view('owner.laporan.cetak', $data);
    }
}
