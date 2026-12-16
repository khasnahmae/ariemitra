<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Proposal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function store(Request $request, $proposalUuid)
    {
        $proposal = Proposal::where('uuid', $proposalUuid)->firstOrFail();
        $minDate = Carbon::today()->addDays(7)->format('Y-m-d');
        $request->validate([
            'alamat_penjemputan' => 'required|string',
            'jam_penjemputan' => 'nullable|date_format:H:i',
            'tanggal_keberangkatan' => 'required|date|after_or_equal:' . $minDate,
            'telepon_pemesan' => 'required|string|max:20',
        ]);

        $namaPaket = $proposal->PaketWisata->nama_paket ?? ($proposal->paketWisata->nama_paket ?? 'Paket Wisata');
        $subPaket = $proposal->nama_sub_paket ?? '';
        $tujuanWisata = $namaPaket . ($subPaket ? ' - ' . $subPaket : '');

        // PENCEGAHAN BENTROK TANGGAL
        $isBooked = Booking::where('tujuan_wisata', $tujuanWisata)
            ->where('tanggal_keberangkatan', $request->tanggal_keberangkatan)
            ->whereIn('status', ['booked', 'lunas'])
            ->exists();

        if ($isBooked) {
            return back()->withInput()->withErrors([
                'tanggal_keberangkatan' => 'Maaf, tanggal keberangkatan untuk paket ini sudah dipesan oleh rombongan lain.'
            ]);
        }

        $totalSewa = $proposal->harga_akhir_per_pax * $proposal->jumlah_peserta;
        $noInvoice = 'INV/' . date('Ymd') . '/' . rand(100, 999);

        Booking::create([
            'no_invoice' => $noInvoice,
            'user_id' => Auth::id(),
            'proposal_id' => $proposal->id,
            'nama_pemesan' => Auth::user()->nama,
            'telepon_pemesan' => $request->telepon_pemesan,
            'alamat_penjemputan' => $request->alamat_penjemputan,
            'jam_penjemputan' => $request->jam_penjemputan,
            'tanggal_keberangkatan' => $request->tanggal_keberangkatan,
            'tujuan_wisata' => $tujuanWisata,
            'biaya_sewa' => $totalSewa,
            'sisa_pembayaran' => $totalSewa,
            'status' => 'pending',
        ]);

        return redirect()->route('client.riwayat')->with('success', 'Permintaan booking berhasil diajukan!');
    }

    public function riwayat()
    {
        Booking::autoRejectExpired(Auth::id());

        $bookings = Booking::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('client.riwayat', compact('bookings'));
    }

    public function uploadPembayaran(Request $request, $uuid)
    {
        Booking::autoRejectExpired(Auth::id());
        $booking = Booking::where('uuid', $uuid)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if (in_array($booking->status, ['rejected', 'cancelled'])) {
            return redirect()->route('client.riwayat')
                ->withErrors(['pembayaran' => 'Maaf, pemesanan otomatis ditolak (Rejected) karena melewati batas pelunasan / tanggal keberangkatan.  Hubungi petugas untuk info selengkapnya']);
        }
        $today = Carbon::today();
        $tglBerangkat = Carbon::parse($booking->tanggal_keberangkatan);
        $selisihHari = $today->diffInDays($tglBerangkat, false);

        // Hitung Sisa Tagihan Sebenarnya yang Belum Diverifikasi
        $sisaReal = $booking->sisa_pembayaran;

        $minBayar = 2000000;
        if ($selisihHari <= 7 || $booking->dp_1 > 0) {
            $minBayar = $sisaReal;
        }

        $limitMin = min($minBayar, $sisaReal);

        $request->validate([
            'metode_pembayaran' => 'required|in:transfer,tunai',
            'jumlah_bayar' => 'required|numeric|min:' . $limitMin . '|max:' . $sisaReal,
            'bukti_pembayaran' => 'required_if:metode_pembayaran,transfer|nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->metode_pembayaran === 'transfer' && $request->hasFile('bukti_pembayaran')) {
            try {
                if (class_exists('CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary')) {
                    $uploadedFileUrl = Cloudinary::upload($request->file('bukti_pembayaran')->getRealPath(), [
                        'folder' => 'bukti_pembayaran'
                    ])->getSecurePath();
                    $booking->bukti_pembayaran = $uploadedFileUrl;
                } else {
                    $booking->bukti_pembayaran = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');
                }
            } catch (\Exception $e) {
                $booking->bukti_pembayaran = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');
            }
        }

        // SIMPAN KEDALAM FIELD METODE MASING-MASING TAHAP
        if ($booking->dp_1 == 0) {
            $booking->dp_1 = $request->jumlah_bayar;
            $booking->metode_dp_1 = $request->metode_pembayaran;
        } else {
            $booking->dp_2 = $request->jumlah_bayar;
            $booking->metode_dp_2 = $request->metode_pembayaran;
        }

        $booking->metode_pembayaran = $request->metode_pembayaran;
        $booking->status = 'pending_verification';
        $booking->save();

        return redirect()->route('client.riwayat')->with('success', 'Konfirmasi pembayaran dikirim! Menunggu verifikasi admin.');
    }
    public function ajukanReschedule(Request $request, $uuid)
    {
        $booking = Booking::where('uuid', $uuid)->where('user_id', Auth::id())->firstOrFail();
        $minDate = Carbon::today()->addDays(7)->format('Y-m-d');
        $request->validate([
            'tanggal_reschedule' => 'required|date|after_or_equal:' . $minDate,
        ]);

        // Cek Bentrok Tanggal Baru
        $isBooked = Booking::where('tujuan_wisata', $booking->tujuan_wisata)
            ->where('tanggal_keberangkatan', $request->tanggal_reschedule)
            ->whereIn('status', ['booked', 'lunas'])
            ->exists();

        if ($isBooked) {
            return back()->withErrors(['tanggal_reschedule' => 'Jadwal PO Bus pada tanggal tersebut sudah penuh.']);
        }

        $booking->tanggal_reschedule = $request->tanggal_reschedule;
        $booking->status_reschedule = 'pending';
        $booking->save();

        return back()->with('success', 'Pengajuan jadwal ulang berhasil dikirim ke Admin!');
    }
    public function batalkanBooking($uuid)
    {
        $booking = Booking::where('uuid', $uuid)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Validasi Keamanan: Hanya bisa dibatalkan jika BELUM ADA DP yang diverifikasi admin
        if ($booking->dp_1 > 0 || in_array($booking->status, ['booked', 'lunas'])) {
            return back()->withErrors([
                'batal' => 'Pemesanan yang sudah dikonfirmasi DP tidak dapat dibatalkan (Non-Refundable).'
            ]);
        }

        // Ubah status transaksi menjadi cancelled (Batal)
        $booking->status = 'cancelled';
        $booking->save();

        return back()->with('success', 'Pemesanan berhasil dibatalkan.');
    }
}
